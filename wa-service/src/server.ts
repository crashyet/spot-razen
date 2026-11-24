import express, { Request, Response, NextFunction } from 'express';
import cors from 'cors';
import dotenv from 'dotenv';
import pino from 'pino';
import fs from 'fs';
import path from 'path';
import dns from 'dns';
import axios from 'axios';
import QRCode from 'qrcode';
import makeWASocket, {
  DisconnectReason,
  useMultiFileAuthState,
  fetchLatestBaileysVersion,
  makeCacheableSignalKeyStore,
  WAMessage,
  WASocket,
  ConnectionState,
  Browsers,
} from 'baileys';

// Prioritize IPv4 for DNS lookups to avoid IPv6 timeout (ENETUNREACH) on web.whatsapp.com
dns.setDefaultResultOrder('ipv4first');

dotenv.config();

const PORT = parseInt(process.env.SERVER_PORT || '8080', 10);
const GLOBAL_API_KEY = process.env.AUTHENTICATION_API_KEY || '429683C4C977415CAAFCCE10F7D57E11';
const SESSIONS_DIR = path.resolve(__dirname, '..', process.env.SESSIONS_DIR || './sessions');

if (!fs.existsSync(SESSIONS_DIR)) {
  fs.mkdirSync(SESSIONS_DIR, { recursive: true });
}

const logger = {
  info: (msg: string) => console.log(`[WA-SERVICE] [INFO] ${new Date().toLocaleTimeString()} - ${msg}`),
  warn: (msg: string) => console.warn(`[WA-SERVICE] [WARN] ${new Date().toLocaleTimeString()} - ${msg}`),
  error: (msg: string) => console.error(`[WA-SERVICE] [ERROR] ${new Date().toLocaleTimeString()} - ${msg}`),
  debug: (msg: string) => console.debug(`[WA-SERVICE] [DEBUG] ${new Date().toLocaleTimeString()} - ${msg}`),
};

interface InstanceData {
  name: string;
  sock: WASocket | null;
  state: 'open' | 'connecting' | 'close';
  qrCode: string | null;
  pairingCode: string | null;
  webhookUrl: string | null;
  reconnectAttempts: number;
}

const instances: Map<string, InstanceData> = new Map();
const connectingPromises: Map<string, Promise<InstanceData>> = new Map();
const reconnectTimers: Map<string, NodeJS.Timeout> = new Map();

// Helper to sanitize phone numbers into jid format
function toJid(number: string, instanceName?: string): string {
  if (typeof number === 'string' && (number.includes('@s.whatsapp.net') || number.includes('@lid') || number.includes('@g.us'))) {
    return number;
  }
  let cleaned = String(number).replace(/\D/g, '');
  if (cleaned.startsWith('0')) {
    cleaned = '62' + cleaned.slice(1);
  }

  // Check if this cleaned number is an LID (reverse mapping exists)
  if (instanceName) {
    const instanceDir = path.join(SESSIONS_DIR, instanceName);
    const lidReverseFile = path.join(instanceDir, `lid-mapping-${cleaned}_reverse.json`);
    if (fs.existsSync(lidReverseFile)) {
      return `${cleaned}@lid`;
    }
  }

  return `${cleaned}@s.whatsapp.net`;
}

// Auth Middleware (Evolution API Compatible Header format)
function authMiddleware(req: Request, res: Response, next: NextFunction): void {
  const apiKey = req.headers['apikey'] || req.query['apikey'] || req.headers['authorization'];
  if (!apiKey || (apiKey !== GLOBAL_API_KEY && apiKey !== `Bearer ${GLOBAL_API_KEY}`)) {
    res.status(401).json({
      status: 401,
      error: 'Unauthorized',
      message: 'Invalid API Key in header "apikey"',
    });
    return;
  }
  next();
}

// Function to initialize a Baileys session (Thread-safe with connection deduplication)
async function createOrConnectSocket(
  instanceName: string,
  options: { phoneNumber?: string; webhookUrl?: string } = {}
): Promise<InstanceData> {
  // If connection is already in progress, return the existing promise to prevent duplicate sockets & race conditions
  if (connectingPromises.has(instanceName)) {
    return connectingPromises.get(instanceName)!;
  }

  // Clear any pending reconnect timer so it does not trigger duplicate connections
  if (reconnectTimers.has(instanceName)) {
    clearTimeout(reconnectTimers.get(instanceName)!);
    reconnectTimers.delete(instanceName);
  }

  const promise = _executeCreateOrConnectSocket(instanceName, options);
  connectingPromises.set(instanceName, promise);
  try {
    return await promise;
  } finally {
    connectingPromises.delete(instanceName);
  }
}

async function _executeCreateOrConnectSocket(
  instanceName: string,
  options: { phoneNumber?: string; webhookUrl?: string } = {}
): Promise<InstanceData> {
  const instanceDir = path.join(SESSIONS_DIR, instanceName);
  if (!fs.existsSync(instanceDir)) {
    fs.mkdirSync(instanceDir, { recursive: true });
  }

  // Clean up corrupted or uncompleted credentials (hanya jika belum pernah scan QR / belum ada user id)
  const credsFile = path.join(instanceDir, 'creds.json');
  if (fs.existsSync(credsFile)) {
    try {
      const parsedCreds = JSON.parse(fs.readFileSync(credsFile, 'utf-8'));
      const existingInst = instances.get(instanceName);
      // Sesi sah jika sudah memiliki identitas nomor/akun (me.id) atau registered: true
      const isPaired = Boolean(parsedCreds && (parsedCreds.me?.id || parsedCreds.account || parsedCreds.registered === true));
      if (!isPaired && (!existingInst || existingInst.state === 'close')) {
        logger.warn(`[${instanceName}] Sesi sebelumnya belum pernah ditautkan (belum scan QR). Membersihkan session directory agar QR baru bersih.`);
        fs.rmSync(instanceDir, { recursive: true, force: true });
        fs.mkdirSync(instanceDir, { recursive: true });
      }
    } catch (_) {}
  }

  const { state, saveCreds } = await useMultiFileAuthState(instanceDir);
  let version = [2, 3000, 1043857760] as [number, number, number];
  try {
    const v = await Promise.race([
      fetchLatestBaileysVersion(),
      new Promise<any>((_, reject) => setTimeout(() => reject(new Error('timeout')), 4000)),
    ]);
    if (v && v.version) {
      version = v.version;
    }
  } catch (_) {}
  logger.info(`[${instanceName}] Starting Baileys v${version.join('.')}`);

  let instanceObj = instances.get(instanceName);
  if (!instanceObj) {
    instanceObj = {
      name: instanceName,
      sock: null,
      state: 'connecting',
      qrCode: null,
      pairingCode: null,
      webhookUrl: options.webhookUrl || process.env.WEBHOOK_GLOBAL_URL || 'http://localhost:8000/api/webhook/whatsapp',
      reconnectAttempts: 0,
    };
    instances.set(instanceName, instanceObj);
  } else {
    instanceObj.state = 'connecting';
    instanceObj.qrCode = null;
    instanceObj.pairingCode = null;
    if (instanceObj.sock) {
      try {
        instanceObj.sock.ev.removeAllListeners('connection.update');
        instanceObj.sock.ev.removeAllListeners('creds.update');
        instanceObj.sock.ev.removeAllListeners('messages.upsert');
        instanceObj.sock.end(undefined);
      } catch (_) {}
    }
  }

  // Silent logger for internal Baileys noise (e.g. group message decryption warnings)
  const baileysLogger = pino({ level: 'error' });

  const sock = makeWASocket({
    version,
    auth: {
      creds: state.creds,
      keys: makeCacheableSignalKeyStore(state.keys, baileysLogger),
    },
    logger: baileysLogger,
    printQRInTerminal: false,
    generateHighQualityLinkPreview: true,
    syncFullHistory: false, // Prevents loading giant historical group logs that cause decryption crashes
    fireInitQueries: false, // Prevents Baileys crash on fetchPrivacySettings (Cannot destructure content)
    markOnlineOnConnect: false,
    browser: Browsers.macOS('Desktop'),
    defaultQueryTimeoutMs: 60000,
    connectTimeoutMs: 60000,
    keepAliveIntervalMs: 25000,
  });

  instanceObj.sock = sock;

  // Listen to credentials update with safe async execution
  sock.ev.on('creds.update', async () => {
    try {
      await saveCreds();
    } catch (e: any) {
      logger.error(`[${instanceName}] Error saving creds: ${e.message}`);
    }
  });

  // Listen to connection state updates
  sock.ev.on('connection.update', async (update: Partial<ConnectionState>) => {
    const { connection, lastDisconnect, qr } = update;

    if (qr) {
      instanceObj!.state = 'connecting';
      try {
        instanceObj!.qrCode = await QRCode.toDataURL(qr);
        const terminalQR = await QRCode.toString(qr, { type: 'terminal', small: true });
        console.log(`\n======================================================`);
        console.log(`[${instanceName}] SCAN QR CODE DI TERMINAL / BROWSER:`);
        console.log(`======================================================\n`);
        console.log(terminalQR);
        logger.info(`[${instanceName}] New QR Code generated.`);
      } catch (err) {
        logger.error(`[${instanceName}] Error generating QR Code: ${err}`);
      }
    }

    if (connection === 'open') {
      instanceObj!.state = 'open';
      instanceObj!.qrCode = null;
      instanceObj!.pairingCode = null;
      instanceObj!.reconnectAttempts = 0;
      logger.info(`[${instanceName}] WhatsApp Connection OPEN & Ready!`);

      // Pastikan status registered tersimpan true agar sesi permanen
      if (sock.authState?.creds) {
        sock.authState.creds.registered = true;
        try {
          await saveCreds();
        } catch (_) {}
      }

      // Dispatch webhook
      dispatchWebhook(instanceObj!, 'connection.update', {
        instance: instanceName,
        state: 'open',
        user: sock.user,
      });
    }

    if (connection === 'close') {
      const statusCode = (lastDisconnect?.error as any)?.output?.statusCode;
      const isRestartRequired = statusCode === DisconnectReason.restartRequired || statusCode === 515;
      const isLoggedOut = statusCode === DisconnectReason.loggedOut;
      const shouldReconnect = !isLoggedOut;

      logger.warn(`[${instanceName}] Connection closed. StatusCode: ${statusCode}. Reconnecting: ${shouldReconnect} (RestartRequired: ${isRestartRequired})`);

      if (shouldReconnect) {
        // Keep state as 'connecting' during restart so UI polling doesn't restart socket prematurely
        instanceObj!.state = 'connecting';

        // Critical: immediately reconnect on restartRequired (QR scan finished!)
        const delay = isRestartRequired
          ? 300
          : Math.min(2000 * Math.pow(1.5, instanceObj!.reconnectAttempts), 30000);

        if (!isRestartRequired) {
          instanceObj!.reconnectAttempts += 1;
        } else {
          logger.info(`[${instanceName}] QR Scan berhasil terdeteksi (restartRequired). Menyelesaikan proses penautan WhatsApp...`);
        }

        logger.info(`[${instanceName}] Reconnecting in ${(delay / 1000).toFixed(1)}s (Attempt ${instanceObj!.reconnectAttempts})...`);

        if (reconnectTimers.has(instanceName)) {
          clearTimeout(reconnectTimers.get(instanceName)!);
        }

        const timer = setTimeout(() => {
          reconnectTimers.delete(instanceName);
          createOrConnectSocket(instanceName).catch((err) =>
            logger.error(`[${instanceName}] Reconnect failed: ${err.message}`)
          );
        }, delay);

        reconnectTimers.set(instanceName, timer);
      } else {
        instanceObj!.state = 'close';
        instanceObj!.qrCode = null;
        logger.warn(`[${instanceName}] Logged out. Clearing credentials.`);
        try {
          fs.rmSync(instanceDir, { recursive: true, force: true });
        } catch (_) { }
      }

      dispatchWebhook(instanceObj!, 'connection.update', {
        instance: instanceName,
        state: instanceObj!.state,
        reason: statusCode,
      });
    }
  });

  // Listen to inbound messages (for webhook & chatbot)
  sock.ev.on('messages.upsert', async (upsert: { messages: WAMessage[]; type: string }) => {
    for (const msg of upsert.messages) {
      if (!msg.message) continue;

      const remoteJid = msg.key.remoteJid || '';

      // HANYA LAYANI CHAT PRIBADI: Abaikan grup WhatsApp (@g.us), saluran, dan status broadcast
      if (
        !remoteJid ||
        remoteJid === 'status@broadcast' ||
        remoteJid.endsWith('@g.us') ||
        remoteJid.endsWith('@newsletter') ||
        remoteJid.endsWith('@broadcast')
      ) {
        continue;
      }

      // Filter out messages sent by ourselves!
      if (msg.key.fromMe) continue;

      // Extract text content
      const text =
        msg.message.conversation ||
        msg.message.extendedTextMessage?.text ||
        msg.message.imageMessage?.caption ||
        msg.message.videoMessage?.caption ||
        msg.message.documentMessage?.caption ||
        '';

      if (!text || text.trim() === '') continue;

      let senderPhone = '';
      if (msg.key.remoteJid?.endsWith('@lid')) {
        const lidNum = msg.key.remoteJid.split('@')[0];
        const instanceDir = path.join(SESSIONS_DIR, instanceName);
        const lidReverseFile = path.join(instanceDir, `lid-mapping-${lidNum}_reverse.json`);
        if (fs.existsSync(lidReverseFile)) {
          try {
            senderPhone = JSON.parse(fs.readFileSync(lidReverseFile, 'utf-8'));
          } catch (_) {}
        }
      }

      logger.info(`[${instanceName}] Message from ${msg.key.remoteJid}${senderPhone ? ` (${senderPhone})` : ''}: "${text.slice(0, 50)}"`);

      // Dispatch Evolution-compatible webhook
      dispatchWebhook(instanceObj!, 'messages.upsert', {
        instance: instanceName,
        data: {
          key: msg.key,
          pushName: msg.pushName || 'Customer',
          senderPhone: senderPhone || undefined,
          senderJid: msg.key.remoteJid,
          message: msg.message,
          messageType: Object.keys(msg.message)[0] || 'conversation',
          messageTimestamp: msg.messageTimestamp,
          text: text,
        },
      });
    }
  });

  return instanceObj;
}

// Helper to send webhook events to Laravel
async function dispatchWebhook(instance: InstanceData, event: string, payload: any) {
  if (!instance.webhookUrl) return;
  try {
    await axios.post(
      instance.webhookUrl,
      {
        event,
        instance: instance.name,
        ...payload,
      },
      {
        headers: { 'Content-Type': 'application/json', apikey: GLOBAL_API_KEY },
        timeout: 35000,
      }
    );
  } catch (err: any) {
    logger.warn(`Webhook dispatch to ${instance.webhookUrl} failed: ${err.message}`);
  }
}

// Express App Initialization
const app = express();
app.use(cors());
app.use(express.json({ limit: '50mb' }));
app.use(express.urlencoded({ extended: true, limit: '50mb' }));

// Healthcheck Route
app.get('/', (_req: Request, res: Response) => {
  res.json({
    name: 'Razen Smart WhatsApp Gateway (Baileys Dedicated Service)',
    version: '1.0.0',
    status: 'ONLINE',
    port: PORT,
    activeInstances: Array.from(instances.keys()),
  });
});

// Web UI for live QR Code Scan
app.get('/scan-data/:instance?', async (req: Request, res: Response) => {
  const instanceName = req.params.instance || 'razen-cs';
  let instance = instances.get(instanceName);
  if (
    !instance ||
    (!instance.sock && instance.state !== 'connecting') ||
    (instance.state === 'close' && !reconnectTimers.has(instanceName) && !connectingPromises.has(instanceName))
  ) {
    instance = await createOrConnectSocket(instanceName);
  }
  res.json({
    instance: instance.name,
    state: instance.state,
    qrCode: instance.qrCode,
    pairingCode: instance.pairingCode,
  });
});

app.get('/scan/:instance?', async (req: Request, res: Response) => {
  const instanceName = req.params.instance || 'razen-cs';
  let instance = instances.get(instanceName);
  if (!instance || !instance.sock || instance.state === 'close') {
    instance = await createOrConnectSocket(instanceName);
  }
  res.setHeader('Content-Type', 'text/html; charset=utf-8');
  res.send(`<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tautkan WhatsApp SPOT - ` + instanceName + `</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; }
    body { background: #0f172a; color: #f8fafc; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
    .card { background: #1e293b; border: 1px solid #334155; border-radius: 20px; padding: 32px; max-width: 440px; width: 100%; text-align: center; box-shadow: 0 20px 40px rgba(0,0,0,0.5); }
    h1 { font-size: 20px; font-weight: 700; margin-bottom: 8px; color: #fff; }
    p.desc { font-size: 13px; color: #94a3b8; margin-bottom: 20px; }
    .qr-container { background: #fff; padding: 16px; border-radius: 16px; display: inline-block; margin-bottom: 16px; }
    .qr-container img { width: 250px; height: 250px; display: block; border-radius: 8px; }
    .status { display: inline-block; padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 600; margin-bottom: 16px; }
    .status.connecting { background: rgba(245, 158, 11, 0.15); color: #fbbf24; }
    .status.open { background: rgba(34, 197, 94, 0.15); color: #4ade80; }
    .steps { background: #0f172a; border-radius: 12px; padding: 14px; text-align: left; font-size: 12px; color: #cbd5e1; line-height: 1.6; }
    .steps ol { padding-left: 18px; }
    .btn { margin-top: 16px; background: transparent; border: 1px solid #475569; color: #94a3b8; padding: 8px 14px; border-radius: 8px; font-size: 12px; cursor: pointer; }
    .btn:hover { background: #334155; color: #fff; }
  </style>
</head>
<body>
  <div class="card">
    <div id="statusBadge" class="status connecting">Memuat QR Code...</div>
    <h1 id="title">Hubungkan WhatsApp SPOT</h1>
    <p class="desc" id="subtitle">Pindai QR Code di bawah menggunakan WhatsApp di ponsel Anda.</p>
    <div id="qrBox" class="qr-container">
      <img id="qrImg" src="" alt="WhatsApp QR Code" style="display:none;">
      <div id="qrLoading" style="width:250px; height:250px; display:flex; align-items:center; justify-content:center; color:#64748b; font-size:13px;">Sedang menyiapkan QR...</div>
    </div>
    <div id="stepsBox" class="steps">
      <ol>
        <li>Buka WhatsApp di ponsel Anda.</li>
        <li>Buka <b>Pengaturan / Titik Tiga</b> &gt; <b>Perangkat Tertaut</b>.</li>
        <li>Ketuk <b>Tautkan Perangkat</b> dan arahkan kamera ke QR di atas.</li>
      </ol>
    </div>
    <div>
      <button class="btn" onclick="resetAndReload()">Reset / Buat QR Baru</button>
    </div>
  </div>
  <script>
    const inst = "` + instanceName + `";
    async function check() {
      try {
        const res = await fetch('/scan-data/' + inst);
        const data = await res.json();
        const badge = document.getElementById('statusBadge');
        const img = document.getElementById('qrImg');
        const load = document.getElementById('qrLoading');
        if (data.state === 'open') {
          badge.className = 'status open';
          badge.textContent = 'WhatsApp Terhubung';
          document.getElementById('title').textContent = 'WhatsApp Berhasil Terhubung!';
          document.getElementById('subtitle').textContent = 'Sesi tersimpan permanen di server SPOT.';
          document.getElementById('qrBox').style.display = 'none';
          document.getElementById('stepsBox').innerHTML = '<p style="color:#4ade80; text-align:center; font-weight:600;">Semua layanan WhatsApp SPOT siap digunakan.</p>';
          return;
        }
        if (data.qrCode) {
          img.src = data.qrCode;
          img.style.display = 'block';
          load.style.display = 'none';
          badge.textContent = 'Menunggu Scan...';
        }
      } catch (e) {}
    }
    async function resetAndReload() {
      await fetch('/instance/delete/' + inst, { method: 'DELETE', headers: { apikey: '429683C4C977415CAAFCCE10F7D57E11' } });
      window.location.reload();
    }
    check();
    setInterval(check, 2500);
  </script>
</body>
</html>`);
});

// ==========================================
// INSTANCE ROUTES (EVOLUTION API COMPATIBLE)
// ==========================================

// 1. Create Instance
app.post('/instance/create', authMiddleware, async (req: Request, res: Response) => {
  try {
    const { instanceName, phoneNumber, webhookUrl } = req.body;
    if (!instanceName) {
      res.status(400).json({ status: 400, error: 'instanceName is required' });
      return;
    }

    const instance = await createOrConnectSocket(instanceName, { phoneNumber, webhookUrl });

    res.status(201).json({
      instance: {
        instanceName: instance.name,
        status: 'created',
      },
      hash: { apikey: GLOBAL_API_KEY },
      webhook: instance.webhookUrl,
    });
  } catch (err: any) {
    res.status(500).json({ error: err.message });
  }
});

// 2. Connect / Get QR or Pairing Code
app.get('/instance/connect/:instance', authMiddleware, async (req: Request, res: Response) => {
  try {
    const instanceName = req.params.instance;
    const phoneNumber = req.query.number as string;

    let instance = instances.get(instanceName);
    if (
      !instance ||
      (!instance.sock && instance.state !== 'connecting') ||
      (instance.state === 'close' && !reconnectTimers.has(instanceName) && !connectingPromises.has(instanceName))
    ) {
      instance = await createOrConnectSocket(instanceName, { phoneNumber });
    }

    if (instance.state === 'open') {
      res.json({
        instance: instance.name,
        state: 'open',
        message: 'Already connected!',
      });
      return;
    }

    // If phone number is requested for 8-digit pairing code
    if (phoneNumber && instance.sock) {
      const cleaned = phoneNumber.replace(/\D/g, '');
      if (!instance.sock.authState.creds.registered) {
        await instance.sock.waitForConnectionUpdate(async (u) => Boolean(u.qr), 10000).catch(() => {});
      }
      const code = await instance.sock.requestPairingCode(cleaned);
      instance.pairingCode = code;
      res.json({
        instance: instance.name,
        pairingCode: code,
        state: 'connecting',
      });
      return;
    }

    res.json({
      instance: instance.name,
      base64: instance.qrCode,
      code: instance.pairingCode,
      state: instance.state,
    });
  } catch (err: any) {
    res.status(500).json({ error: err.message });
  }
});

// 3. Request 8-Digit Pairing Code explicitly
app.post('/instance/pairing-code/:instance', authMiddleware, async (req: Request, res: Response) => {
  try {
    const instanceName = req.params.instance;
    const { phoneNumber } = req.body;

    if (!phoneNumber) {
      res.status(400).json({ error: 'phoneNumber is required (e.g. 628123456789)' });
      return;
    }

    let instance = instances.get(instanceName);
    if (
      !instance ||
      (!instance.sock && instance.state !== 'connecting') ||
      (instance.state === 'close' && !reconnectTimers.has(instanceName) && !connectingPromises.has(instanceName))
    ) {
      instance = await createOrConnectSocket(instanceName, { phoneNumber });
    }

    const cleaned = phoneNumber.replace(/\D/g, '');
    if (!instance.sock!.authState.creds.registered) {
      await instance.sock!.waitForConnectionUpdate(async (u) => Boolean(u.qr), 10000).catch(() => {});
    }

    const code = await instance.sock!.requestPairingCode(cleaned);
    instance.pairingCode = code;

    res.json({
      instance: instance.name,
      pairingCode: code,
      state: 'connecting',
    });
  } catch (err: any) {
    res.status(500).json({ error: err.message });
  }
});

// 4. Connection State
app.get('/instance/connectionState/:instance', authMiddleware, (req: Request, res: Response) => {
  const instance = instances.get(req.params.instance);
  if (!instance) {
    res.json({
      instance: {
        instanceName: req.params.instance,
        state: 'close',
      },
    });
    return;
  }
  res.json({
    instance: {
      instanceName: instance.name,
      state: instance.state,
    },
  });
});

// 5. Fetch All Instances
app.get('/instance/fetchInstances', authMiddleware, (_req: Request, res: Response) => {
  const list = Array.from(instances.values()).map((inst) => ({
    name: inst.name,
    connectionStatus: inst.state,
    webhook: inst.webhookUrl,
  }));
  res.json(list);
});

// 6. Logout Instance
app.delete('/instance/logout/:instance', authMiddleware, async (req: Request, res: Response) => {
  const instanceName = req.params.instance;
  if (reconnectTimers.has(instanceName)) {
    clearTimeout(reconnectTimers.get(instanceName)!);
    reconnectTimers.delete(instanceName);
  }

  const instance = instances.get(instanceName);
  if (!instance) {
    res.status(404).json({ error: 'Instance not found' });
    return;
  }

  try {
    if (instance.sock) {
      await instance.sock.logout();
    }
  } catch (_) { }

  const instanceDir = path.join(SESSIONS_DIR, instance.name);
  try {
    fs.rmSync(instanceDir, { recursive: true, force: true });
  } catch (_) { }

  instances.delete(instance.name);
  res.json({ status: 'SUCCESS', message: `Instance ${instance.name} logged out and cleared.` });
});

// 7. Delete Instance
app.delete('/instance/delete/:instance', authMiddleware, async (req: Request, res: Response) => {
  const instanceName = req.params.instance;
  if (reconnectTimers.has(instanceName)) {
    clearTimeout(reconnectTimers.get(instanceName)!);
    reconnectTimers.delete(instanceName);
  }

  const instance = instances.get(instanceName);
  if (instance && instance.sock) {
    try {
      await instance.sock.end(new Error('Instance Deleted'));
    } catch (_) { }
  }

  const instanceDir = path.join(SESSIONS_DIR, instanceName);
  try {
    fs.rmSync(instanceDir, { recursive: true, force: true });
  } catch (_) { }

  instances.delete(instanceName);
  res.json({ status: 'SUCCESS', message: `Instance ${instanceName} deleted.` });
});

// ==========================================
// MESSAGING ROUTES (EVOLUTION API COMPATIBLE)
// ==========================================

// 1. Send Text Message (with Anti-Ban Human Emulation)
app.post('/message/sendText/:instance', authMiddleware, async (req: Request, res: Response) => {
  try {
    const instanceName = req.params.instance;
    const { number, text, options } = req.body;

    if (!number || !text) {
      res.status(400).json({ error: 'number and text are required' });
      return;
    }

    const instance = instances.get(instanceName);
    if (!instance || instance.state !== 'open' || !instance.sock) {
      res.status(400).json({ error: `Instance [${instanceName}] is not connected.` });
      return;
    }

    const jid = toJid(number, instanceName);

    // Human Emulation Engine (PRD 05): Simulate typing and dynamic jitter
    const delayMs = options?.delay || Math.floor(Math.random() * (2500 - 1200 + 1)) + 1200;
    try {
      await instance.sock.sendPresenceUpdate('composing', jid);
      await new Promise((resolve) => setTimeout(resolve, delayMs));
      await instance.sock.sendPresenceUpdate('paused', jid);
    } catch (_) { }

    // Send the message
    const result = await instance.sock.sendMessage(jid, { text });

    res.status(200).json({
      key: result?.key,
      message: result?.message,
      status: 'SENT',
    });
  } catch (err: any) {
    logger.error(`Error sending text: ${err.message}`);
    res.status(500).json({ error: err.message });
  }
});

// 2. Send Media Message (Document, Image, Audio, Video)
app.post('/message/sendMedia/:instance', authMiddleware, async (req: Request, res: Response) => {
  try {
    const instanceName = req.params.instance;
    const { number, media, mediatype, caption, fileName, mimetype } = req.body;

    if (!number || !media) {
      res.status(400).json({ error: 'number and media (URL or base64) are required' });
      return;
    }

    const instance = instances.get(instanceName);
    if (!instance || instance.state !== 'open' || !instance.sock) {
      res.status(400).json({ error: `Instance [${instanceName}] is not connected.` });
      return;
    }

    const jid = toJid(number, instanceName);
    let payload: any = {};

    // Support both URL or Base64 Buffer
    let mediaBufferOrUrl: any;
    if (typeof media === 'string' && media.startsWith('data:')) {
      const base64Data = media.split(',')[1];
      mediaBufferOrUrl = Buffer.from(base64Data, 'base64');
    } else if (typeof media === 'string' && (media.startsWith('http://') || media.startsWith('https://'))) {
      mediaBufferOrUrl = { url: media };
    } else {
      mediaBufferOrUrl = Buffer.from(media, 'base64');
    }

    const type = (mediatype || 'document').toLowerCase();
    if (type === 'image') {
      payload = { image: mediaBufferOrUrl, caption };
    } else if (type === 'video') {
      payload = { video: mediaBufferOrUrl, caption };
    } else if (type === 'audio') {
      payload = { audio: mediaBufferOrUrl, mimetype: mimetype || 'audio/mp4' };
    } else {
      // Document (PDF proposal / invoice)
      payload = {
        document: mediaBufferOrUrl,
        mimetype: mimetype || 'application/pdf',
        fileName: fileName || 'document.pdf',
        caption: caption || '',
      };
    }

    const result = await instance.sock.sendMessage(jid, payload);

    res.status(200).json({
      key: result?.key,
      message: result?.message,
      status: 'SENT',
    });
  } catch (err: any) {
    logger.error(`Error sending media: ${err.message}`);
    res.status(500).json({ error: err.message });
  }
});

// 3. Verify WhatsApp Numbers (Check if registered)
app.post('/chat/whatsappNumbers/:instance', authMiddleware, async (req: Request, res: Response) => {
  try {
    const instanceName = req.params.instance;
    const { numbers } = req.body;

    if (!Array.isArray(numbers)) {
      res.status(400).json({ error: 'numbers array is required' });
      return;
    }

    const instance = instances.get(instanceName);
    if (!instance || instance.state !== 'open' || !instance.sock) {
      res.status(400).json({ error: `Instance [${instanceName}] is not connected.` });
      return;
    }

    const results = [];
    for (const num of numbers) {
      const jid = toJid(num, instanceName);
      try {
        const [onWa] = await instance.sock.onWhatsApp(jid);
        results.push({
          number: num,
          exists: !!onWa?.exists,
          jid: onWa?.jid || jid,
        });
      } catch (_) {
        results.push({ number: num, exists: false, jid });
      }
    }

    res.json(results);
  } catch (err: any) {
    res.status(500).json({ error: err.message });
  }
});

// 4. Configure Webhook
app.post('/webhook/set/:instance', authMiddleware, (req: Request, res: Response) => {
  const instanceName = req.params.instance;
  const { url } = req.body;

  const instance = instances.get(instanceName);
  if (!instance) {
    res.status(404).json({ error: 'Instance not found' });
    return;
  }

  instance.webhookUrl = url;
  res.json({ status: 'SUCCESS', webhook: url });
});

// Auto-restore any existing sessions on startup
async function autoRestoreSessions() {
  if (!fs.existsSync(SESSIONS_DIR)) return;
  const dirs = fs.readdirSync(SESSIONS_DIR);
  for (const dir of dirs) {
    const fullPath = path.join(SESSIONS_DIR, dir);
    if (fs.statSync(fullPath).isDirectory() && fs.existsSync(path.join(fullPath, 'creds.json'))) {
      logger.info(`[Auto-Restore] Found saved session "${dir}". Reconnecting...`);
      createOrConnectSocket(dir).catch((err) =>
        logger.error(`[Auto-Restore] Failed to restore "${dir}": ${err.message}`)
      );
    }
  }
}

// Graceful shutdown to prevent Baileys connection wipe on Ctrl+C / kill
const handleShutdown = async (signal: string) => {
  logger.info(`Received ${signal}. Menutup koneksi WhatsApp secara aman tanpa menghapus sesi...`);
  for (const [name, inst] of instances.entries()) {
    if (inst.sock) {
      try {
        inst.sock.ev.removeAllListeners('connection.update');
        inst.sock.ev.removeAllListeners('creds.update');
        inst.sock.ev.removeAllListeners('messages.upsert');
        inst.sock.end(undefined);
      } catch (_) {}
    }
  }
  process.exit(0);
};

process.on('SIGINT', () => handleShutdown('SIGINT'));
process.on('SIGTERM', () => handleShutdown('SIGTERM'));

// Process Error Handlers to prevent abrupt crash
process.on('uncaughtException', (err: any) => {
  logger.error(`Uncaught Exception: ${err?.message || err}`);
});

process.on('unhandledRejection', (reason: any) => {
  logger.error(`Unhandled Rejection: ${reason?.message || reason}`);
});

// Start Server
app.listen(PORT, '0.0.0.0', () => {
  logger.info(`=======================================================`);
  logger.info(`🚀 Razen Baileys WhatsApp Gateway running on port ${PORT}`);
  logger.info(`🔑 API Key: ${GLOBAL_API_KEY}`);
  logger.info(`📂 Sessions Dir: ${SESSIONS_DIR}`);
  logger.info(`=======================================================`);
  autoRestoreSessions();
});

