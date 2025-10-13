import express from 'express';
import bodyParser from 'body-parser';
import cors from 'cors';
const app = express();
app.use(cors());
app.use(bodyParser.json());

// simple test endpoint
app.post('/vision/analyze', (req, res) => {
  const { image_url } = req.body;
  if (!image_url) return res.status(400).json({ error: 'image_url missing' });
  // mock data (you can replace later with Gemini/Genkit API)
  res.json({
    attributes: {
      skin_tone: 'fair',
      face_shape: 'oval',
      eye_color: 'brown',
      skin_condition: 'normal'
    }
  });
});

const PORT = 4000;
app.listen(PORT, () => console.log(`Proxy API running on port ${PORT}`));
