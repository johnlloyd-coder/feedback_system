import mysql from "mysql2/promise";
import { franc } from "franc";
import translate from "@iamtraction/google-translate";
import natural from "natural";
import Sentiment from "sentiment";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// 🧠 Paths & DB
const modelPath = path.join(__dirname, "trained_sentiment_model.json");
const dbConfig = {
  host: "localhost",
  user: "root",
  password: "",
  database: "capstonedb",
};

const translationCache = new Map();
const sentimentAnalyzer = new Sentiment();

async function safeTranslate(text) {
  if (translationCache.has(text)) return translationCache.get(text);
  await new Promise((r) => setTimeout(r, 1000));
  try {
    const res = await translate(text, { to: "en" });
    translationCache.set(text, res.text);
    return res.text;
  } catch (err) {
    console.warn(`⚠️ Translation failed for "${text.slice(0, 50)}...": ${err.message}`);
    return text;
  }
}

// 🧠 Load the trained model
const classifier = await new Promise((resolve, reject) => {
  natural.BayesClassifier.load(modelPath, null, (err, cl) => {
    if (err) reject(err);
    else resolve(cl);
  });
});

console.log("✅ Model loaded:", modelPath);

const conn = await mysql.createConnection(dbConfig);
console.log("✅ Connected to database.");

const [rows] = await conn.execute(`
  SELECT feedback_id, suggestions
  FROM feedback_tbl
  WHERE feedback_id NOT IN (SELECT feedback_id FROM sentiment_tbl)
`);

console.log(`📝 Found ${rows.length} new feedbacks to analyze.`);

for (const row of rows) {
  const fb_id = row.feedback_id;
  const text = (row.suggestions || "").trim();
  if (!text) continue;

  let lang = "unknown";
  try {
    const detected = franc(text);
    if (detected && detected !== "und") lang = detected;
  } catch {}

  let translated = text;
  if (lang !== "eng" && lang !== "unknown") {
    translated = await safeTranslate(text);
  }

  let nbCategory;
  try {
    nbCategory = classifier.classify(translated);
    nbCategory = nbCategory.charAt(0).toUpperCase() + nbCategory.slice(1);
    if (!["Positive", "Negative", "Neutral"].includes(nbCategory)) nbCategory = null;
  } catch {
    nbCategory = null;
  }

  const sentimentResult = sentimentAnalyzer.analyze(translated);
  const polarity = sentimentResult.comparative;
  let tbCategory = "Neutral";
  if (polarity > 0.1) tbCategory = "Positive";
  else if (polarity < -0.1) tbCategory = "Negative";

  let finalCategory;
  if (nbCategory === tbCategory) finalCategory = nbCategory;
  else finalCategory = polarity > 0 ? "Positive" : polarity < 0 ? "Negative" : "Neutral";
  
  try {
    await conn.execute(
      `INSERT INTO sentiment_tbl (feedback_id, category, sentiment_score, language)
       VALUES (?, ?, ?, ?)`,
      [fb_id, finalCategory, polarity, lang]
    );
    console.log(`✅ Feedback ${fb_id}: ${finalCategory} (${polarity.toFixed(3)})`);
  } catch (err) {
    console.error(`⚠️ Insert failed for feedback ${fb_id}: ${err.message}`);
  }
}

await conn.end();
console.log("🎯 Sentiment analysis complete. Connection closed.");
