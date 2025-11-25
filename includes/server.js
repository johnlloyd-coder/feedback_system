import express from "express";
import cors from "cors";
import trainingRouter from "./model_training.js";

const app = express();
const PORT = 3000;

// Middleware
app.use(cors());
app.use(express.json());

// Routes
app.use("/api", trainingRouter);

// Default route
app.get("/", (req, res) => {
  res.send("Node server is running...");
});

app.post("/api/stop", (req, res) => {
  res.json({ message: "Server shutting down..." });
  console.log("🛑 Training complete — shutting down Node.js server...");
  // Graceful exit after 1 second
  setTimeout(() => process.exit(0), 1000);
});

// Start server
app.listen(PORT, () => {
  console.log(`✅ Server running at http://localhost:${PORT}`);
});
