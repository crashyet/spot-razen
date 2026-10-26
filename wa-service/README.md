# 📱 Razen WhatsApp Service (Baileys Dedicated Engine)

Microservice WhatsApp Multi-Device Gateway mandiri yang dibangun khusus untuk **Sistem Pemasaran Otomatis Terpadu (SPOT)** — PT. Razen Smart Service.

Service ini dibangun murni menggunakan **`@whiskeysockets/baileys`** dan Express.js, dengan format API yang **100% kompatibel dengan Evolution API**.

---

## 🚀 Keunggulan
- **Ringan & Cepat**: RAM hanya ~50MB, startup instan (< 1 detik).
- **Bebas Crash**: Tidak menggunakan Prisma ORM atau database MySQL terpisah. Tidak ada error sinkronisasi grup lama.
- **Anti-Ban Human Emulation (PRD 05)**: Status 'sedang mengetik' (*composing*) dan jeda acak (*typing jitter*) otomatis.
- **Pairing Code 8-Digit & QR Code**: Bisa menghubungkan WhatsApp tanpa scan kamera ponsel.
- **Zero Re-Scan on Reboot**: Sesi disimpan lokal di `./sessions` dan otomatis tersambung kembali saat server di-restart.

---

## 🛠️ Cara Menjalankan

1. **Install dependensi**:
   ```bash
   npm install
   ```

2. **Jalankan di Mode Development**:
   ```bash
   npm run dev
   ```

3. **Jalankan di Mode Produksi**:
   ```bash
   npm start
   ```

Default Port: `8080`  
Default API Key: `429683C4C977415CAAFCCE10F7D57E11`
