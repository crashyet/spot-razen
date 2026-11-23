# 📱 Razen WhatsApp Gateway Service (Baileys Dedicated Engine)

Microservice WhatsApp Multi-Device Gateway mandiri untuk **SPOT (Sistem Pemasaran Otomatis Terpadu) — PT. Razen Smart Service**. Dibangun menggunakan **Node.js**, **TypeScript**, **Express**, dan socket engine **`@whiskeysockets/baileys`** dengan spesifikasi API yang 100% kompatibel dengan Evolution API format.

---

## Daftar Isi

- [Ikhtisar & Keunggulan](#ikhtisar--keunggulan)
- [Prasyarat Sistem](#prasyarat-sistem)
- [Cara Menjalankan](#cara-menjalankan)
- [Konfigurasi Variabel Lingkungan (.env)](#konfigurasi-variabel-lingkungan-env)
- [Metode Autentikasi WhatsApp](#metode-autentikasi-whatsapp)
- [Webhook Forwarder ke Core Laravel](#webhook-forwarder-ke-core-laravel)
- [Endpoint Penting](#endpoint-penting)
- [Dokumentasi Terkait](#dokumentasi-terkait)

---

## Ikhtisar & Keunggulan

- **Sangat Ringan**: Konsumsi memori hanya ~50MB RAM dengan waktu startup instan (< 1 detik).
- **Arsitektur Mandiri Tanpa Database Tambahan**: Sesi multi-device disimpan secara lokal terenkripsi di folder `./sessions`. Tidak membutuhkan database MySQL atau Redis terpisah.
- **Proteksi Anti-Ban (PRD 05)**: Dilengkapi mekanisme *typing jitter* (jeda ketik acak) dan status *composing* otomatis sebelum pesan dikirim untuk meniru perilaku manusia.
- **Dukungan Pairing Code & QR Code**: Menghubungkan nomor WhatsApp tanpa perlu memindai kode QR kamera melalui kode pairing 8-digit.
- **Zero Re-Scan on Reboot**: Sesi tersimpan aman; layanan langsung menyambung kembali secara otomatis saat server di-restart.

---

## Prasyarat Sistem

- Node.js 20+ atau 22+
- npm atau Bun

---

## Cara Menjalankan

```bash
# 1. Pindah ke direktori wa-service
cd wa-service

# 2. Salin environment file
cp .env.example .env

# 3. Pasang dependensi
npm install

# 4. Jalankan mode pengembangan (dengan hot-reload)
npm run dev

# Atau jalankan build dan start untuk produksi
npm run build
npm start
```

Default Port: `8002`  
URL Layanan: 👉 **[http://localhost:8002](http://localhost:8002)**

---

## Konfigurasi Variabel Lingkungan (.env)

| Variabel | Default | Keterangan |
|:---|:---|:---|
| `SERVER_PORT` | `8002` | Port listening HTTP server |
| `SERVER_URL` | `http://localhost:8002` | URL akses internal gateway |
| `AUTHENTICATION_API_KEY` | `429683C4C977415CAAFCCE10F7D57E11` | Kunci autentikasi header `apikey` |
| `WEBHOOK_GLOBAL_URL` | `http://localhost:8000/api/webhook/whatsapp` | Endpoint penerima event pesan di Laravel |
| `SESSIONS_DIR` | `./sessions` | Lokasi penyimpanan kredensial sesi WA |
| `LOG_LEVEL` | `info` | Tingkat detail logging (`debug`, `info`, `warn`, `error`) |

---

## Metode Autentikasi WhatsApp

Gateway mendukung dua metode penautan nomor WhatsApp:
1. **QR Code Scanning**: Buka endpoint sesi pada dasbor admin SPOT untuk menampilkan QR Code, lalu scan melalui WhatsApp di ponsel Anda.
2. **8-Digit Pairing Code**: Masukkan nomor telepon WhatsApp Anda, sistem akan mengembalikan kode 8-digit untuk dimasukkan pada menu *Linked Devices > Link with Phone Number*.

---

## Webhook Forwarder ke Core Laravel

Setiap pesan masuk (*Inbound Message*), status pengiriman (*Message ACK*: Sent, Delivered, Read), dan perubahan status koneksi (*Connection Update*) akan diforward secara otomatis via HTTP POST ke `WEBHOOK_GLOBAL_URL` di Laravel:

```json
{
  "event": "messages.upsert",
  "instance": "brand_utama",
  "data": {
    "key": {
      "remoteJid": "6281234567890@s.whatsapp.net",
      "fromMe": false,
      "id": "BAE59A8B6C7D"
    },
    "message": {
      "conversation": "Halo, saya ingin menanyakan paket layanan."
    }
  }
}
```

---

## Endpoint Penting

| Metode | Endpoint Path | Fungsi |
|:---:|:---|:---|
| `GET` | `/instance/fetchInstances` | Daftar status seluruh instance nomor WA aktif |
| `POST` | `/instance/create` | Inisialisasi instance sesi WhatsApp baru |
| `GET` | `/instance/connect/:instance` | Mengambil QR Code atau Pairing Code sesi |
| `POST` | `/message/sendText/:instance` | Mengirim pesan teks dengan jeda anti-ban |
| `POST` | `/message/sendMedia/:instance` | Mengirim dokumen proposal PDF, gambar, atau audio |
| `DELETE` | `/instance/logout/:instance` | Memutus koneksi nomor WhatsApp dan menghapus sesi |

---

## Dokumentasi Terkait

- [Arsitektur Sistem & Alur Data](../docs/01-architecture-and-flows.md)
- [Modul Outbound & Broadcast](../docs/05-modules-outbound.md)
- [Chatbot & Inbox CS](../docs/06-chatbot-and-cs-pipeline.md)
- [Spesifikasi Webhook](../docs/07-api-and-webhooks.md)
