import express from "express";
import mysql from "mysql2/promise";
import { franc } from "franc";
import translate from "@iamtraction/google-translate";
import natural from "natural";
import path from "path";
import { fileURLToPath } from "url";

const router = express.Router();

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const dbConfig = {
    host: "localhost",
    user: "root",
    password: "",
    database: "capstonedb",
};

const modelPath = path.join(__dirname, "trained_sentiment_model.json");
const translationCache = new Map();

async function safeTranslate(text) {
    if (translationCache.has(text)) return translationCache.get(text);
    await new Promise((r) => setTimeout(r, 1000));

    try {
        const res = await translate(text, { to: "en" });
        translationCache.set(text, res.text);
        return res.text;
    } catch (err) {
        console.log(`Translation failed for: ${text.slice(0, 50)}... — ${err.message}`);
        return text;
    }
}

router.post("/train", async (req, res) => {
    try {
        console.log("Connecting to database...");
        const connection = await mysql.createConnection(dbConfig);

        const [rows] = await connection.execute(`
            SELECT feedback_text, sentiment FROM dataset_tbl
        `);

        console.log(`Retrieved ${rows.length} feedback entries from the database.`);

        const classifier = new natural.BayesClassifier();
        const trainData = [];

        for (const row of rows) {
            let feedback = (row.feedback_text || "").trim();
            let sentiment = (row.sentiment || "").trim().toLowerCase();

            if (!feedback || !sentiment) continue;

            let lang = "unknown";
            try {
                const detected = franc(feedback);
                if (detected && detected !== "und") lang = detected;
            } catch {
                lang = "unknown";
            }

            if (lang !== "eng") {
                console.log(`🌐 Translating non-English feedback: "${feedback.slice(0, 50)}..."`)
                feedback = await safeTranslate(feedback);
                console.log(`✅ Translated to: "${feedback.slice(0, 50)}..."`);
            }

            trainData.push({ feedback, sentiment });
        }

        console.log("Training Naive Bayes model...");
        trainData.forEach((item) => classifier.addDocument(item.feedback, item.sentiment));
        classifier.train();

        classifier.save(modelPath, (err) => {
            if (err) {
                console.error("Failed to save model:", err);
                res.status(500).json({ success: false, message: "Save failed" });
            } else {
                console.log(`Model trained and saved to: ${modelPath}`);
                res.json({ success: true, message: "Model trained successfully!" });

                setTimeout(() => {
                    console.log("Training complete — shutting down Node.js server...");
                    process.exit(0);
                }, 2000);
            }
        });

        await connection.end();
    } catch (error) {
        console.error("Error:", error);
        res.status(500).json({ success: false, message: "Training failed." });
    }
});

export default router;
