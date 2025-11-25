import mysql from "mysql2/promise";
import { franc } from "franc";
import translate from "@iamtraction/google-translate";
import natural from "natural";
import Sentiment from "sentiment";
import path from "path";
import { fileURLToPath } from "url";

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

// 🗄️ Database config
const dbConfig = {
  host: "localhost",
  user: "root",
  password: "",
  database: "capstonedb",
};

// 🧠 Paths
const modelPath = path.join(__dirname, "trained_sentiment_model.json");

// 🧠 Load your trained model
const classifier = await new Promise((resolve, reject) => {
  natural.BayesClassifier.load(modelPath, null, (err, cl) => {
    if (err) reject(err);
    else resolve(cl);
  });
});

const sentimentAnalyzer = new Sentiment();

// 🧩 Connect to database
const conn = await mysql.createConnection(dbConfig);
console.log("✅ Connected to database");

// 🔍 Get your labeled dataset from the database
const [rows] = await conn.execute(`
  SELECT feedback_text, sentiment
  FROM dataset_tbl
`);

console.log(`🧾 Retrieved ${rows.length} feedback entries from dataset_tbl.`);

console.log(
  `${"Feedback".padEnd(70)} | ${"Actual".padEnd(10)} | ${"TextBlob".padEnd(10)} | ${"NaiveBayes".padEnd(12)} | Lang`
);
console.log("-".repeat(130));

let tbCorrect = 0;
let nbCorrect = 0;
let total = 0;

for (const row of rows) {
  const feedback = (row.feedback_text || "").trim();
  const actualSentiment = (row.sentiment || "").trim().toLowerCase();
  if (!feedback) continue;

  // 🧠 Detect language
  let lang = "unknown";
  try {
    const detected = franc(feedback);
    if (detected && detected !== "und") lang = detected;
  } catch {}

  // 🌍 Translate if not English
  let translated = feedback;
  if (lang !== "eng" && lang !== "unknown") {
    try {
      const res = await translate(feedback, { to: "en" });
      translated = res.text;
    } catch (e) {
      console.warn(`⚠️ Translation failed: ${e.message}`);
    }
  }

  // 1️⃣ TextBlob equivalent (Sentiment.js polarity)
  const tbAnalysis = sentimentAnalyzer.analyze(translated);
  const polarity = tbAnalysis.comparative;
  let tbPred = "neutral";
  if (polarity > 0.1) tbPred = "positive";
  else if (polarity < -0.1) tbPred = "negative";

  // 2️⃣ Naive Bayes prediction
  let nbPred;
  try {
    nbPred = classifier.classify(translated).toLowerCase();
  } catch {
    nbPred = "neutral";
  }

  // ✅ Compare with actual sentiment
  if (tbPred === actualSentiment) tbCorrect++;
  if (nbPred === actualSentiment) nbCorrect++;
  total++;

  console.log(
    `${feedback.slice(0, 65).padEnd(70)} | ${actualSentiment.padEnd(10)} | ${tbPred.padEnd(10)} | ${nbPred.padEnd(12)} | ${lang}`
  );
}

console.log("-".repeat(130));
console.log(`📊 TextBlob (Sentiment.js) Accuracy: ${(tbCorrect / total * 100).toFixed(2)}%`);
console.log(`📊 Naive Bayes Accuracy: ${(nbCorrect / total * 100).toFixed(2)}%`);

await conn.end();
console.log("✅ Database connection closed.");
