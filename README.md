# 🚀 Razen Smart Service — Platform Pemasaran Otomatis Terpadu

> **Sistem pemasaran B2B berbasis AI** yang dirancang untuk mengotomatisasi seluruh siklus penjualan: dari penemuan prospek, riset mendalam berbasis AI, penulisan proposal, hingga pengiriman pesan WhatsApp massal dan pemantauan iklan berbayar — semua dalam satu platform.

---

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![Python](https://img.shields.io/badge/Python-3.12+-3776AB?style=for-the-badge&logo=python&logoColor=white)
![FastAPI](https://img.shields.io/badge/FastAPI-0.110+-009688?style=for-the-badge&logo=fastapi&logoColor=white)
![TypeScript](https://img.shields.io/badge/TypeScript-5.7+-3178C6?style=for-the-badge&logo=typescript&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-4.0-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)

---

## 📋 Daftar Isi

1. [Deskripsi Proyek](#1-deskripsi-proyek)
2. [Fitur Utama & Peran Pengguna](#2-fitur-utama--peran-pengguna)
3. [Tech Stack & Arsitektur](#3-tech-stack--arsitektur)
4. [Struktur Direktori](#4-struktur-direktori)
5. [Prasyarat & Cara Instalasi](#5-prasyarat--cara-instalasi)
6. [Akun Demo & Default Credentials](#6-akun-demo--default-credentials)
7. [Daftar Endpoint & Halaman Utama](#7-daftar-endpoint--halaman-utama)
8. [Panduan Troubleshooting](#8-panduan-troubleshooting)

---

## 1. Deskripsi Proyek

**Razen Smart Service** adalah platform SaaS (Software as a Service) pemasaran B2B yang membantu tim penjualan dan pemasaran mengelola prospek, mengotomatisasi pengiriman pesan, serta menganalisis kinerja kampanye — semuanya diperkuat oleh kecerdasan buatan (AI).

### 🎯 Masalah yang Diselesaikan

Banyak tim pemasaran B2B menghabiskan waktu berjam-jam untuk:
- Mencari dan memvalidasi data prospek secara manual
- Menulis proposal satu per satu
- Mengirim pesan WhatsApp ke ratusan kontak secara manual
- Memantau efektivitas iklan di berbagai platform (Meta, Google, TikTok)

Razen Smart Service **mengotomatisasi semua proses di atas** menjadi alur kerja yang efisien, terukur, dan berbasis data.

---

## 2. Fitur Utama & Peran Pengguna

### 👥 Peran Pengguna (User Roles)

Sistem menggunakan 5 peran internal dengan hak akses yang terpisah ketat:

| Role | Identifier | Deskripsi |
|------|-----------|-----------|
| 🛡️ **Super Admin** | `super_admin` | Akses penuh ke seluruh sistem, manajemen pengguna, brand, konfigurasi, dan keamanan |
| 📣 **Manajer Pemasaran** | `manajer_pemasaran` | Mengelola kampanye, produk, broadcast, laporan, iklan, dan pipeline penjualan |
| 🔍 **Staf Riset & Data** | `staf_riset_data` | Menemukan, mengimpor, dan mengelola prospek serta riset berbasis AI |
| 💬 **Staf CS / Sales** | `staf_cs_sales` | Menangani komunikasi WhatsApp dengan prospek, proposal, dan pipeline penjualan |
| 🎨 **Desainer / Konten** | `desainer_konten` | Membuat dan mengelola template pemasaran, aset brand, dan kepatuhan konten |

---

### ✅ Fitur Berdasarkan Peran

#### 🛡️ Super Admin
- **Manajemen Pengguna** — CRUD akun, aktivasi/nonaktivasi, assignment ke brand
- **Manajemen Brand/Multi-Tenant** — Kelola brand, profil perusahaan, logo, warna
- **Manajemen Tipe Produk Dinamis** — Konfigurasi tipe produk dengan bidang kustom
- **Template Riset** — Buat pertanyaan dan bobot skor untuk riset prospek AI
- **Log Audit** — Pantau seluruh aktivitas pengguna di sistem
- **Daftar Blokir Global** — Blokir nomor/email tertentu dari semua kampanye
- **Kebijakan Retensi Data** — Atur dan eksekusi penghapusan data otomatis (PDPA/GDPR)
- **Permintaan Penghapusan Data** — Kelola hak untuk dilupakan (right to be forgotten)
- **Pencadangan & Pemulihan Database** — Backup dan restore database via UI
- **Aturan Otomasi (Workflow Engine)** — Trigger + action berbasis event otomatis
- **Webhook Keluar** — Integrasi event real-time ke sistem eksternal

#### 📣 Manajer Pemasaran
- **Master Produk & Varian** — Kelola produk layanan, paket harga, dan status tayang
- **Basis Pengetahuan Produk (RAG)** — Upload dokumen ke Qdrant vector store untuk chatbot AI
- **Manajemen Kampanye** — Buat dan kelola kampanye beserta landing page publiknya
- **Undangan Komunitas** — Buat QR Code dan link undangan masuk komunitas
- **Broadcast WhatsApp** — Kirim pesan massal ke segmen prospek dengan pacing & A/B Test
- **Kampanye Drip (Nurture)** — Alur pesan otomatis bertahap untuk prospek
- **Peninjauan Riset Prospek** — Setujui/tolak laporan riset AI dari staf riset
- **Peninjauan Proposal** — Review dan setujui proposal yang dikirim ke prospek
- **Manajemen Pesanan & Pembayaran** — Monitor pesanan, proses refund, kirim ulang produk digital
- **Laporan Kinerja CS** — Analisis kecepatan respons dan kualitas layanan staf CS
- **Laporan Chatbot** — Statistik percakapan chatbot AI
- **Laporan Atribusi Multi-Touch** — Analisis jalur konversi dari iklan ke penjualan
- **Integrasi Iklan** — Sinkronisasi biaya iklan Google Ads, diagnostik konversi
- **Evaluasi Kualitas CS** — Nilai percakapan staf CS untuk pembinaan tim
- **Pipeline Penjualan (Kanban)** — Pantau pergerakan prospek antar tahapan penjualan

#### 🔍 Staf Riset & Data
- **Penemuan Lead Otomatis** — Cari bisnis via Google Places, scrape URL, impor ke sistem
- **Penjadwalan Pencarian** — Jadwalkan pencarian lead berulang dengan kuota harian
- **Impor Lead (CSV/XLSX)** — Import massal dengan validasi batch dan laporan gagal
- **OCR Kartu Nama AI** — Scan kartu nama bisnis dan ekstrak data otomatis
- **Manajemen Lead** — CRUD prospek, persetujuan PDPA, filter duplikat
- **Profil Perusahaan** — Kelola data perusahaan klien dengan enrichment otomatis
- **Segmentasi Prospek** — Buat segmen berdasarkan kriteria dan tag prospek
- **Riset Prospek AI** — Jalankan riset mendalam prospek dengan LLM (skor + rekomendasi produk)
- **Validasi Nomor WhatsApp** — Verifikasi nomor WA prospek secara batch

#### 💬 Staf CS / Sales
- **Pusat Komunikasi WhatsApp** — Balas pesan masuk, lihat riwayat percakapan
- **Balasan Cepat** — Simpan dan gunakan template pesan siap pakai
- **Pipeline Penjualan** — Pindahkan prospek antar tahapan Kanban
- **Proposal Massal** — Generate dan kirim proposal ke banyak prospek sekaligus
- **Jadwal Konsultasi** — Kelola jadwal pertemuan dengan prospek

#### 🎨 Desainer / Konten
- **Template Pemasaran** — Buat template landing page, email, dan WhatsApp dengan block editor
- **AI Draft Generator** — Generate draft konten otomatis via AI
- **Versi Template** — Riwayat perubahan dan restore ke versi sebelumnya
- **Kepatuhan Konten AI** — Audit real-time untuk pelanggaran klaim dan regulasi
- **Publikasi Template** — Alur review → approve → publish template
- **Submit ke Meta** — Kirim template WhatsApp ke Meta Business API
- **Aset Brand** — Upload dan kelola logo, gambar, font perusahaan
- **Laporan Kecepatan Landing Page** — Ukur dan pantau performa halaman produk

---

### 🌐 Halaman Publik (Tanpa Login)
- **Landing Page Produk** — Halaman produk dan katalog yang bisa dikunjungi calon pembeli
- **Checkout & Pembayaran** — Proses pemesanan dan pembayaran via Duitku
- **Halaman Proposal Publik** — Klien dapat melihat, menyetujui, dan mencetak proposal
- **Jadwal Konsultasi Publik** — Booking dan pembatalan jadwal oleh prospek
- **Undangan Komunitas** — Halaman pendaftaran via kode/QR Code
- **Unsubscribe Email 1-Klik** — Sesuai RFC 8058 untuk kepatuhan anti-spam

---

## 3. Tech Stack & Arsitektur

### 🏗️ Arsitektur Monorepo 3-Service

```
spot-razen/
├── fullstack/   ← Laravel (Web App + Backend Utama)   :8000
├── api/         ← FastAPI Python (AI Intelligence)    :8001
└── wa-service/  ← TypeScript/Express (WhatsApp GW)   :8002
```

Ketiga service berjalan bersamaan dan berkomunikasi via HTTP internal.

---

### 📦 Stack Teknologi

| Lapisan | Teknologi | Versi |
|---------|-----------|-------|
| **Backend Utama** | Laravel (PHP) | ^13.17 |
| **PHP** | PHP | ^8.3 |
| **Frontend Build** | Vite + TailwindCSS | Vite ^8, Tailwind ^4 |
| **AI Service** | FastAPI + Uvicorn | FastAPI ^0.110 |
| **LLM Routing** | LiteLLM | ^1.35 |
| **Vector DB** | Qdrant | ^1.8 (atau in-memory) |
| **WhatsApp Gateway** | Baileys (Multi-Device) | 7.0.0-rc.9 |
| **WA Gateway Runtime** | Express.js + TypeScript | ^4.21.2 / ^5.7 |
| **Database Utama** | MySQL (prod) / SQLite (dev) | 8.0+ |
| **Queue & Cache** | Laravel Database Driver | — |
| **Payment Gateway** | Duitku | — |
| **Iklan** | Google Ads API | ^35.2 |
| **QR Code** | bacon/bacon-qr-code | ^3.1 |
| **HTTP Client** | HTTPX (Python) / Axios (Node) | — |
| **Embedding** | text-embedding-3-small (OpenAI) | — |
| **Email Transaksional** | Resend API | — |

### 🤖 Integrasi AI & LLM

Platform mendukung multi-provider melalui LiteLLM:

| Provider | Penggunaan Default |
|----------|-------------------|
| Google Gemini 1.5 Flash | Model default (cepat & ekonomis) |
| OpenAI GPT-4o-mini | Fallback model |
| Anthropic Claude | Opsional |
| DeepSeek | Opsional |

### 🔗 Integrasi Pihak Ketiga

| Layanan | Fungsi |
|---------|--------|
| **Duitku** | Payment gateway (checkout & DP proposal) |
| **Google Ads API** | Sinkronisasi biaya iklan & konversi |
| **Meta Lead Ads** | Webhook prospek dari Facebook/Instagram Ads |
| **TikTok Lead Ads** | Webhook prospek dari TikTok Ads |
| **Resend** | Pengiriman email transaksional |
| **Google Places** | Pencarian & penemuan bisnis prospek |
| **WhatsApp (Baileys)** | Pesan masuk/keluar multi-device |

---

## 4. Struktur Direktori

```
spot-razen/
│
├── fullstack/                  # 🏠 Aplikasi Laravel (Web App Utama)
│   ├── app/
│   │   ├── Console/Commands/   # Perintah artisan terjadwal (broadcast, nurture, backup, dll.)
│   │   ├── Enums/              # Enum Role pengguna
│   │   ├── Http/
│   │   │   ├── Controllers/    # Controller per-role (SuperAdmin, ManajerPemasaran, dll.)
│   │   │   └── Middleware/     # Auth, Role Guard, 2FA Guard
│   │   ├── Models/             # Eloquent models
│   │   ├── Services/           # Business logic (Duitku, Broadcast, Drip, GoogleAds, dll.)
│   │   ├── Notifications/      # Notifikasi internal Laravel
│   │   └── Enums/Role.php      # Definisi 5 role pengguna
│   ├── database/
│   │   ├── migrations/         # 60+ file migrasi skema database
│   │   ├── seeders/            # Seeder akun demo (UserRoleSeeder, ProdukLayananSeeder, dll.)
│   │   └── factories/          # Factory untuk testing
│   ├── resources/views/        # Template Blade (per role + landing + komponen)
│   ├── routes/
│   │   ├── web.php             # Route publik & autentikasi utama
│   │   └── web/                # Route per role (super-admin, manajer-pemasaran, dll.)
│   ├── config/
│   │   └── smartservice.php    # Konfigurasi SLA, profil perusahaan, kuota WA
│   ├── public/                 # Asset publik & entry point web
│   ├── .env.example            # Template konfigurasi lingkungan
│   └── composer.json           # Dependensi PHP
│
├── api/                        # 🤖 AI Intelligence Service (Python/FastAPI)
│   ├── app/
│   │   ├── api/v1/endpoints/   # Endpoint: chat, research, knowledge, ocr, proposal, dll.
│   │   ├── services/           # AI engines: RAG, LLM, OCR, Compliance, Broadcast Copyman
│   │   ├── schemas/            # Pydantic request/response schemas
│   │   └── core/               # Config, security (bearer token), exceptions
│   ├── data/                   # Penyimpanan lokal Qdrant (qdrant_storage/)
│   ├── main.py                 # Entry point uvicorn
│   ├── requirements.txt        # Dependensi Python
│   └── .env.example            # Template konfigurasi AI service
│
├── wa-service/                 # 📱 WhatsApp Gateway (TypeScript/Express)
│   ├── src/server.ts           # Server utama + semua endpoint + manajemen sesi Baileys
│   ├── sessions/               # Kredensial sesi WhatsApp multi-device (otomatis dibuat)
│   ├── package.json            # Dependensi Node.js
│   └── .env.example            # Template konfigurasi WA gateway
│
├── docs/                       # 📄 Dokumen analisis SRS, laporan QA, panduan pengerjaan
├── json/                       # 📊 Data JSON (kredensial Google Ads service account, dll.)
├── data/                       # 💾 Data Qdrant bersama (untuk sinkronisasi dev)
├── tests/                      # 🧪 Test suite tambahan
├── Makefile                    # Perintah dev shortcut (make dev, make install, make stop)
└── .gitignore
```

---

## 5. Prasyarat & Cara Instalasi

### 🔧 Prasyarat Software

| Software | Versi Minimum | Catatan |
|----------|--------------|---------|
| PHP | 8.3+ | Dengan ekstensi: `pdo_mysql`, `sqlite3`, `mbstring`, `xml`, `curl`, `gd` |
| Composer | 2.x | Untuk manajemen dependensi PHP |
| Node.js | 20.x LTS+ | Untuk frontend build dan WA service |
| npm | 10.x+ | Tersedia bersama Node.js |
| Python | 3.12+ | Untuk AI service |
| MySQL | 8.0+ | Untuk database produksi (SQLite untuk dev minimal) |
| Git | 2.x | Untuk clone repo |

---

### 📥 Step 1 — Clone Repository

```bash
git clone https://github.com/crashyet/spot-razen
cd spot-razen
```

---

### 📦 Step 2 — Install Semua Dependensi Sekaligus

Gunakan `Makefile` atau `npm` dari root untuk menginstall ketiga service:

```bash
# Opsi A: Gunakan Makefile
make install

# Opsi B: Langsung via npm (dari root, jika ada package.json root)
# Lihat isi Makefile untuk perintah ekuivalen
```

Atau install satu per satu secara manual:

```bash
# 1. Install dependensi Laravel (PHP)
cd fullstack
composer install
npm install
cd ..

# 2. Install dependensi AI Service (Python)
cd api
python -m venv .venv
source .venv/bin/activate   # Linux/Mac
# atau: .venv\Scripts\activate  # Windows
pip install -r requirements.txt
cd ..

# 3. Install dependensi WA Service (Node.js/TypeScript)
cd wa-service
npm install
cd ..
```

---

### ⚙️ Step 3 — Konfigurasi File `.env`

#### 3.1 — Laravel (`fullstack/.env`)

```bash
cd fullstack
cp .env.example .env
php artisan key:generate
```

Buka `fullstack/.env` dan isi variabel berikut:

| Variabel | Contoh Nilai | Keterangan |
|----------|-------------|------------|
| `DB_CONNECTION` | `mysql` | Ganti ke `mysql` jika bukan SQLite |
| `DB_HOST` | `127.0.0.1` | Host database MySQL |
| `DB_PORT` | `3306` | Port MySQL |
| `DB_DATABASE` | `spot_razen` | Nama database (buat terlebih dahulu) |
| `DB_USERNAME` | `root` | Username MySQL |
| `DB_PASSWORD` | `yourpassword` | Password MySQL |
| `AI_SERVICE_URL` | `http://localhost:8001` | URL AI Python service |
| `AI_SERVICE_SECRET_KEY` | `token_rahasia_123` | ⚠️ **Wajib sama** dengan `.env` di `api/` |
| `WA_SERVICE_URL` | `http://localhost:8002` | URL WhatsApp gateway |
| `WA_SERVICE_API_KEY` | `KEY_API_WA_ANDA` | ⚠️ **Wajib sama** dengan `.env` di `wa-service/` |
| `WA_SERVICE_INSTANCE` | `razen-cs` | Nama instance WA yang digunakan |
| `COMPANY_NAME` | `PT. Nama Perusahaan` | Nama perusahaan tampil di UI |
| `WHATSAPP_BOT_NUMBER` | `628xxxxxxxxx` | Nomor WhatsApp bot (format internasional) |
| `COMPANY_EMAIL` | `email@domain.com` | Email perusahaan |
| `DUITKU_MERCHANT` | `DS12345` | *(Opsional)* Merchant ID Duitku |
| `DUITKU_API` | `xxxx` | *(Opsional)* API Key Duitku |
| `RESEND_API` | `re_xxxx` | *(Opsional)* API Key Resend untuk email |
| `GOOGLE_ADS_*` | *(lihat .env.example)* | *(Opsional)* Kredensial Google Ads API |
| `MAIL_MAILER` | `log` | Gunakan `log` untuk dev (tidak kirim email sungguhan) |

#### 3.2 — AI Service (`api/.env`)

```bash
cd api
cp .env.example .env
```

| Variabel | Keterangan |
|----------|------------|
| `AI_SERVICE_SECRET_KEY` | ⚠️ **Harus identik** dengan nilai di `fullstack/.env` |
| `DEFAULT_FAST_MODEL` | Model LLM utama (contoh: `gemini/gemini-1.5-flash`) |
| `GEMINI_API_KEY` | API Key Google Gemini (isi salah satu provider) |
| `OPENAI_API_KEY` | *(Opsional)* API Key OpenAI |
| `ANTHROPIC_API_KEY` | *(Opsional)* API Key Anthropic |
| `DEEPSEEK_API_KEY` | *(Opsional)* API Key DeepSeek |
| `QDRANT_URL` | Kosongkan untuk mode in-memory (dev), isi URL untuk cloud/production |
| `QDRANT_LOCAL_PATH` | Path lokal penyimpanan Qdrant (default: `./data/qdrant_storage`) |
| `EMBEDDING_MODEL` | Model embedding untuk vector search (contoh: `text-embedding-3-small`) |

#### 3.3 — WhatsApp Service (`wa-service/.env`)

```bash
cd wa-service
cp .env.example .env
```

| Variabel | Keterangan |
|----------|------------|
| `SERVER_PORT` | Port WA service (default: `8002`) |
| `AUTHENTICATION_API_KEY` | ⚠️ **Harus identik** dengan `WA_SERVICE_API_KEY` di `fullstack/.env` |
| `WEBHOOK_GLOBAL_URL` | URL webhook Laravel (contoh: `http://localhost:8000/api/webhook/whatsapp`) |

---

### 🗄️ Step 4 — Setup Database

```bash
cd fullstack

# Buat database MySQL terlebih dahulu (jika menggunakan MySQL):
# mysql -u root -p -e "CREATE DATABASE spot_razen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# Jalankan semua migrasi skema (~60+ tabel)
php artisan migrate

# Jalankan seeder untuk mengisi data demo (akun pengguna + contoh produk)
# ⚠️ JANGAN jalankan ini di lingkungan production!
php artisan db:seed
```

> [!NOTE]
> Seeder akan membuat 5 akun demo (satu per role), 1 brand default "PT. Razen Smart Service", serta data contoh produk layanan dan template riset.

---

### ▶️ Step 5 — Jalankan Server Development

**Jalankan semua service sekaligus (direkomendasikan):**

```bash
# Dari root direktori proyek
make dev
```

Atau jalankan masing-masing secara terpisah di terminal berbeda:

```bash
# Terminal 1: Laravel App
cd fullstack && php artisan serve --port=8000

# Terminal 2: Vite (asset frontend, berjalan di :5173)
cd fullstack && npm run dev

# Terminal 3: AI Python Service
cd api && source .venv/bin/activate && python main.py

# Terminal 4: WhatsApp Gateway
cd wa-service && npm run dev
```

**Build untuk Production:**

```bash
# Frontend build
cd fullstack && npm run build

# WA Service build
cd wa-service && npm run build
```

---

### 🌐 Step 6 — Akses Aplikasi

| Service | URL | Keterangan |
|---------|-----|------------|
| **Aplikasi Web Utama** | http://localhost:8000 | Landing page publik |
| **Login Internal** | http://localhost:8000/login | Halaman masuk staf |
| **AI Service (API Docs)** | http://localhost:8001/docs | Swagger UI FastAPI |
| **WA Gateway** | http://localhost:8002 | Health check WA service |
| **Frontend Dev (HMR)** | http://localhost:5173 | Vite dev server (otomatis diproxy) |

---

## 6. Akun Demo & Default Credentials

> [!IMPORTANT]
> Akun demo dibuat oleh `UserRoleSeeder`. Jalankan `php artisan db:seed` terlebih dahulu. Password berlaku untuk semua akun demo di lingkungan non-production.

| Nama | Email | Password | Role |
|------|-------|----------|------|
| Super Administrator Demo | `admin@razen.com` | `password123` | 🛡️ Super Admin |
| Manajer Pemasaran Demo | `pemasaran@razen.com` | `password123` | 📣 Manajer Pemasaran |
| Staf Riset & Data Demo | `riset@razen.com` | `password123` | 🔍 Staf Riset & Data |
| Staf CS & Sales Demo | `cs@razen.com` | `password123` | 💬 Staf CS / Sales |
| Desainer Konten Demo | `desainer@razen.com` | `password123` | 🎨 Desainer / Konten |

> [!CAUTION]
> Seeder **diblokir otomatis** di lingkungan `production`. Jangan pernah menjalankan `db:seed` di server produksi. Gunakan perintah `php artisan make:super-admin` untuk membuat Super Admin di production.

---

## 7. Daftar Endpoint & Halaman Utama

### 🌐 Halaman Publik (Laravel)

| Method | URL | Fungsi |
|--------|-----|--------|
| `GET` | `/` | Landing page utama |
| `GET` | `/produk` | Katalog semua produk |
| `GET` | `/produk/{slug}` | Detail halaman produk |
| `POST` | `/produk/{slug}/pesan` | Submit pesanan / checkout |
| `POST` | `/produk/{slug}/jadwalkan` | Booking jadwal konsultasi |
| `GET` | `/jadwal/{tiket}` | Lihat detail jadwal konsultasi |
| `GET` | `/pesanan/{nomor}/bayar` | Halaman pembayaran pesanan |
| `GET` | `/pesanan/selesai` | Konfirmasi pembayaran berhasil |
| `GET` | `/p/{token}` | Lihat proposal publik |
| `POST` | `/p/{token}/accept` | Setujui proposal |
| `GET` | `/u/{code}` | Halaman undangan komunitas |
| `POST` | `/u/{code}` | Daftar via undangan |
| `GET` | `/kampanye-publik/{slug}` | Halaman kampanye publik |
| `GET` | `/unsubscribe/{lead}/{token}` | Halaman berhenti berlangganan |
| `GET` | `/login` | Halaman login staf |
| `GET` | `/hubungi-kami` | Halaman kontak |

### 🔗 Webhook Eksternal (Laravel)

| Method | URL | Fungsi |
|--------|-----|--------|
| `POST` | `/api/webhook/whatsapp` | Menerima event dari WA Gateway |
| `POST` | `/api/payment/duitku/callback` | Callback notifikasi pembayaran |
| `GET/POST` | `/api/webhook/lead-ads/meta` | Webhook prospek Meta (FB/IG) |
| `POST` | `/api/webhook/lead-ads/google` | Webhook prospek Google Ads |
| `POST` | `/api/webhook/lead-ads/tiktok` | Webhook prospek TikTok Ads |

### 🤖 AI Service Endpoints (Python FastAPI — Port 8001)

| Method | Endpoint | Fungsi |
|--------|----------|--------|
| `GET` | `/health` | Health check service AI |
| `POST` | `/api/v1/ai/research/analyze` | Riset mendalam prospek dengan AI |
| `POST` | `/api/v1/ai/knowledge/upsert` | Upload dokumen ke vector store (Qdrant) |
| `POST` | `/api/v1/ai/chat/query` | Chatbot percakapan RAG + kualifikasi lead |
| `POST` | `/api/v1/ai/proposal/generate` | Generate draft proposal penjualan |
| `POST` | `/api/v1/ai/compliance/audit` | Audit kepatuhan konten pemasaran |
| `POST` | `/api/v1/ai/analytics/quality` | Analisis kualitas percakapan CS |
| `POST` | `/api/v1/ai/budget/optimize` | Optimasi anggaran iklan |
| `POST` | `/api/v1/ai/lead/scan-card` | OCR kartu nama bisnis |
| `POST` | `/api/v1/ai/segment/suggest` | Saran segmen otomatis untuk produk |
| `POST` | `/api/v1/ai/broadcast/copy` | Generate copy untuk broadcast WA |
| `POST` | `/api/v1/ai/landing/draft` | Generate draft landing page |

> [!TIP]
> Dokumentasi lengkap AI endpoint tersedia di **Swagger UI**: http://localhost:8001/docs

### 📱 WhatsApp Gateway Endpoints (TypeScript — Port 8002)

> Semua endpoint (kecuali `/` dan `/scan`) membutuhkan header `apikey`.

| Method | Endpoint | Fungsi |
|--------|----------|--------|
| `GET` | `/` | Health check & info service |
| `POST` | `/instance/create` | Buat instance WA baru |
| `GET` | `/instance/connect/:instance` | Dapatkan QR Code untuk scan |
| `POST` | `/instance/pairing-code/:instance` | Hubungkan via pairing code (tanpa QR) |
| `GET` | `/instance/connectionState/:instance` | Cek status koneksi |
| `GET` | `/instance/fetchInstances` | Daftar semua instance aktif |
| `DELETE` | `/instance/logout/:instance` | Logout instance WA |
| `POST` | `/message/sendText/:instance` | Kirim pesan teks |
| `POST` | `/message/sendMedia/:instance` | Kirim pesan dengan media |
| `POST` | `/chat/whatsappNumbers/:instance` | Validasi nomor WA |
| `POST` | `/webhook/set/:instance` | Set URL webhook per instance |

---

## 8. Panduan Troubleshooting

### ❌ Port sudah terpakai / konflik saat `make dev`

```bash
# Hentikan semua proses yang memakai port 8000, 8001, 8002, dan 5173
make stop

# Atau manual:
fuser -k 8000/tcp 8001/tcp 8002/tcp 5173/tcp
```

---

### ❌ Error `php artisan migrate` — Koneksi database gagal

1. Pastikan MySQL berjalan: `sudo systemctl status mysql`
2. Periksa `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `fullstack/.env`
3. Pastikan database sudah dibuat:
   ```bash
   mysql -u root -p -e "CREATE DATABASE spot_razen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```
4. Jika ingin dev cepat tanpa MySQL, ubah ke SQLite di `fullstack/.env`:
   ```bash
   DB_CONNECTION=sqlite
   # Hapus atau komentari baris DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
   touch database/database.sqlite
   ```

---

### ❌ AI Service tidak merespons / Error `Connection refused` di port 8001

1. Pastikan virtual environment Python aktif dan service sudah jalan:
   ```bash
   cd api && source .venv/bin/activate && python main.py
   ```
2. Periksa `AI_SERVICE_SECRET_KEY` di **kedua** file `.env` (harus **identik**):
   - `fullstack/.env` → `AI_SERVICE_SECRET_KEY`
   - `api/.env` → `AI_SERVICE_SECRET_KEY`
3. Pastikan minimal satu LLM API key sudah diisi di `api/.env` (misalnya `GEMINI_API_KEY`), karena AI service tidak akan berfungsi tanpa akses ke provider LLM.

---

### ❌ WhatsApp Gateway tidak connect / QR tidak muncul

1. Pastikan WA service berjalan di port 8002:
   ```bash
   cd wa-service && npm run dev
   ```
2. Buka browser ke http://localhost:8002/scan untuk lihat QR Code
3. Periksa `WA_SERVICE_API_KEY` di `wa-service/.env` **sama persis** dengan `WA_SERVICE_API_KEY` di `fullstack/.env`
4. Jika sesi corrupt, hapus folder sesi dan reconnect:
   ```bash
   rm -rf wa-service/sessions/razen-cs
   ```

---

### ❌ Halaman Blade tidak ada perubahan (CSS tidak update)

```bash
# Pastikan Vite dev server berjalan
cd fullstack && npm run dev

# Atau build ulang untuk produksi
cd fullstack && npm run build
```

---

<details>
<summary>📌 Perintah Artisan Berguna Lainnya</summary>

```bash
# Bersihkan cache aplikasi
php artisan cache:clear && php artisan config:clear && php artisan view:clear

# Buat Super Admin baru via CLI (aman untuk production)
php artisan make:super-admin

# Jalankan queue worker (untuk proses broadcast, email, dll.)
php artisan queue:work

# Lihat semua route yang terdaftar
php artisan route:list

# Jalankan test suite
php artisan test
```

</details>

---
