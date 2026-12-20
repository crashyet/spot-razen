<div align="center">

```
  ███████╗██████╗  ██████╗ ████████╗
  ██╔════╝██╔══██╗██╔═══██╗╚══██╔══╝
  ███████╗██████╔╝██║   ██║   ██║   
  ╚════██║██╔═══╝ ██║   ██║   ██║   
  ███████║██║     ╚██████╔╝   ██║   
  ╚══════╝╚═╝      ╚═════╝    ╚═╝   
  Sistem Pemasaran Otomatis Terpadu
```

### Autonomous End-to-End Marketing & Sales Operations Engine

*Dari Lead Generation (Iklan Berbayar & Discovery Organik), Kualifikasi Berbasis AI, Pembuatan Proposal Dinamis, hingga Closing via WhatsApp Multi-Device — Seluruhnya dalam Satu Platform Monorepo Terdistribusi.*

---

[![Release](https://img.shields.io/badge/Release-v1.0.0-3b82f6?style=for-the-badge&logo=github&logoColor=white)](CHANGELOG.md)
[![License](https://img.shields.io/badge/License-Proprietary-ef4444?style=for-the-badge&logo=open-source-initiative&logoColor=white)](LICENSE)
[![Security Policy](https://img.shields.io/badge/Security-UU_PDP_Compliant-10b981?style=for-the-badge&logo=shield&logoColor=white)](SECURITY.md)
[![PRs Welcome](https://img.shields.io/badge/PRs-Welcome-f59e0b?style=for-the-badge&logo=git&logoColor=white)](CONTRIBUTING.md)

<br/>

[![Laravel 13](https://img.shields.io/badge/Laravel_13-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3+](https://img.shields.io/badge/PHP_8.3+-777BB4?style=flat-square&logo=php&logoColor=white)](https://php.net)
[![FastAPI](https://img.shields.io/badge/FastAPI_0.110+-009688?style=flat-square&logo=fastapi&logoColor=white)](https://fastapi.tiangolo.com)
[![Python 3.11+](https://img.shields.io/badge/Python_3.11+-3776AB?style=flat-square&logo=python&logoColor=white)](https://python.org)
[![Node.js 22](https://img.shields.io/badge/Node.js_22-339933?style=flat-square&logo=node.js&logoColor=white)](https://nodejs.org)
[![Baileys WhatsApp](https://img.shields.io/badge/Baileys_WA-25D366?style=flat-square&logo=whatsapp&logoColor=white)](https://github.com/WhiskeySockets/Baileys)
[![Tailwind CSS v4](https://img.shields.io/badge/Tailwind_CSS_v4-38B2AC?style=flat-square&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Qdrant Vector DB](https://img.shields.io/badge/Qdrant_Vector_DB-DC2626?style=flat-square&logo=database&logoColor=white)](https://qdrant.tech)

<br/>

**[Hub Dokumentasi](docs/README.md) · [Instalasi Lokal](#prasyarat-sistem--panduan-instalasi-lokal-dari-awal) · [Deploy Produksi](#panduan-deployment-produksi-end-to-end) · [Perintah Makefile](#kamus-perintah-task-runner-makefile-reference) · [Arsitektur](#arsitektur-sistem--topologi-monorepo) · [Fitur Utama](#fitur-unggulan) · [FAQ](#pertanyaan-sering-diajukan-faq)**

</div>

---

## Daftar Isi

1. [Mengapa SPOT? (Solusi vs Cara Lama)](#mengapa-spot-solusi-vs-cara-lama)
2. [Sekilas Platform & Tiga Pilar Desain](#sekilas-platform--tiga-pilar-desain)
3. [Arsitektur Sistem & Topologi Monorepo](#arsitektur-sistem--topologi-monorepo)
4. [Alur Operasional End-to-End (Sequence Diagram)](#alur-operasional-end-to-end-sequence-diagram)
5. [Fitur Unggulan](#fitur-unggulan)
   - [A. Inbound Marketing & Server-Side Tracking](#1-inbound-marketing--server-side-attribution)
   - [B. Outbound AI Lead Hunter & Proposal Engine](#2-outbound-ai-lead-hunter--proposal-engine)
   - [C. Omnichannel CS & Hybrid RAG Chatbot](#3-omnichannel-cs--hybrid-rag-chatbot)
   - [D. Dynamic Product Catalog (Zero-Migration)](#4-dynamic-product-catalog-zero-migration)
   - [E. Kepatuhan Privasi Data (UU PDP No. 27/2022)](#5-kepatuhan-privasi-data-uu-pdp-no-272022)
6. [Perbandingan: SPOT vs Ekosistem Konvensional](#perbandingan-spot-vs-ekosistem-konvensional)
7. [Matriks Port & URL Akses Layanan Lokal](#matriks-port--url-akses-layanan-lokal)
8. [Prasyarat Sistem & Panduan Instalasi Lokal (Dari Awal)](#prasyarat-sistem--panduan-instalasi-lokal-dari-awal)
9. [Panduan Deployment Produksi (End-to-End)](#panduan-deployment-produksi-end-to-end)
10. [Kamus Perintah Task Runner (Makefile Reference)](#kamus-perintah-task-runner-makefile-reference)
11. [Ringkasan Variabel Lingkungan Inti (.env)](#ringkasan-variabel-lingkungan-inti-env)
12. [Kredensial Akun Pengujian & Matriks Hak Akses RBAC](#kredensial-akun-pengujian--matriks-hak-akses-rbac)
13. [Struktur Kode Monorepo & Tanggung Jawab Modul](#struktur-kode-monorepo--tanggung-jawab-modul)
14. [Indeks Dokumentasi Lengkap (Folder docs/)](#indeks-dokumentasi-lengkap-folder-docs)
15. [Panduan Mengatasi Masalah (Troubleshooting)](#panduan-mengatasi-masalah-troubleshooting)
16. [Pertanyaan Sering Diajukan (FAQ)](#pertanyaan-sering-diajukan-faq)
17. [Tata Kelola Repositori & Kontribusi](#tata-kelola-repositori--kontribusi)
18. [Lisensi & Hak Cipta](#lisensi--hak-cipta)

---

## Mengapa SPOT? (Solusi vs Cara Lama)

Mengelola operasional pemasaran multi-brand saat ini umumnya melibatkan tumpukan software pihak ketiga yang terfragmentasi: biaya langganan bulanan tinggi, data prospek tercecer di berbagai aplikasi, dan jeda respon CS lambat yang mengakibatkan hilangnya potensi penjualan.

| Aspek Operasional | Pendekatan Konvensional (Cara Lama) | Pendekatan Terpadu SPOT |
|:---|:---|:---|
| **Penanganan Iklan** | Webhook manual, CAPI sering error, atribusi kabur karena ad-blocker browser. | **Server-Side CAPI Terintegrasi:** Event terverifikasi langsung dari server ke Meta & Google. |
| **Kualifikasi Prospek** | Staf membaca form satu per satu; follow-up memakan waktu berjam-jam. | **AI Research & ICP Scorer:** Prospek diriset otomatis dalam detik dan diberi skor 0–100. |
| **Penyusunan Proposal** | Desain manual di Canva/Word, hitung RAB manual, rentan salah harga. | **Automated Dynamic Proposal:** Proposal PDF + kalkulasi RAB ter-generate dalam hitungan detik. |
| **Pelayanan CS & Chatbot**| Chatbot kaku berbasis kata kunci yang sering salah info dan halusinasi harga. | **Hybrid RAG + Guardrail:** Pencarian vektor + BM25 dengan garansi *Zero-Price Hallucination*. |
| **Biaya Software** | Langganan 5–8 SaaS terpisah (CRM, WA gateway, Landing builder, Scraping, AI). | **Satu Monorepo Terpadu:** Seluruh infrastruktur berjalan di server sendiri tanpa biaya per kursi. |
| **Kepatuhan Privasi** | Data nomor HP disimpan tanpa enkripsi dan tanpa catatan persetujuan izin. | **UU PDP Ready:** Enkripsi PII at-rest, consent log, dan audit trail immutable. |

---

## Sekilas Platform & Tiga Pilar Desain

**SPOT (Sistem Pemasaran Otomatis Terpadu)** adalah enterprise-grade marketing automation platform yang dirancang khusus untuk memfasilitasi bisnis multi-brand. Sistem ini menggabungkan:

1. **Core Backend & UI Portal (`fullstack/`)** bertenaga Laravel 13, Tailwind CSS v4, dan Vite 6.
2. **AI Intelligence Microservice (`api/`)** berbasis FastAPI Python dengan integrasi LLM (Gemini, OpenAI, Claude) dan Qdrant Vector Search.
3. **WhatsApp Multi-Device Gateway (`wa-service/`)** berbasis Node.js TypeScript dan Baileys socket engine.

Dengan SPOT, satu organisasi dapat mengelola puluhan brand, kampanye iklan, dan lini produk secara terisolasi namun terpusat dalam satu dasbor eksekutif.

### Tiga Pilar Desain Utama:
- **Multi-Brand Data Isolation** — Setiap brand memiliki isolasi data penuh pada level query dan middleware (`ScopeBrand`), memungkinkan satu instance melayani beberapa brand secara aman.
- **Dynamic Product Engine** — Skema produk sepenuhnya dinamis berbasis `ProductType` + `ProductTypeField`, tanpa perlu migrasi database untuk menambah tipe produk atau atribut baru.
- **Kepatuhan Privasi UU PDP No. 27/2022** — Mekanisme pencatatan consent, hak hapus/anonimisasi data, enkripsi PII AES-256, dan immutable Audit Log tertanam langsung di lapisan domain.

---

## Arsitektur Sistem & Topologi Monorepo

Sistem dibangun menggunakan paradigma **Distributed Monorepo** dengan pemisahan beban komputasi yang terstruktur:

```mermaid
flowchart TD
    subgraph INBOUND["Jalur Inbound (Paid Ads & Direct)"]
        ADS["Digital Ads\n(Meta / Google / TikTok)"] -->|UTM & ClickID| LP["Landing Page Builder\n(Laravel :8000)"]
        ADS -->|Instant Lead Form Webhook| WH["Lead Ads Webhook Handler\n(Laravel :8000)"]
        LP -->|Order & Checkout| PG["Duitku Payment Gateway\n(VA / QRIS / E-Wallet)"]
        PG -->|Callback Webhook| WH_PAY["Payment Callback\n(Laravel :8000)"]
    end

    subgraph OUTBOUND["Jalur Outbound (AI Hunter & Proposal)"]
        DISC["Serper.dev & Google Places API"] -->|Deduplikasi & Validasi| SEG["Segmentasi Prospek"]
        SEG -->|Queue Job| AI_RES["AI Research Engine\n(FastAPI :8001)"]
        AI_RES -->|Verified Facts vs Assumptions| PROP["Generator Proposal PDF\n+ Kalkulator RAB"]
        PROP -->|Rate-Limited Broadcast| WA_OUT["WhatsApp Broadcast\n(:8002) & Email"]
    end

    subgraph BRAIN["Pemrosesan Cerdas Terpusat"]
        WH --> QUEUE["Database Queue Worker"]
        WH_PAY --> QUEUE
        QUEUE --> RULE["Automation Rule Engine\n(Trigger -> Action)"]
        RULE --> RAG["Hybrid Vector RAG\n(Qdrant + BM25 Fusion)"]
        RAG --> BOT["Chatbot CS AI\n(Anti-Halusinasi Harga)"]
    end

    subgraph CRM_ANALYTICS["Konversi, CS & Analitik"]
        BOT -->|Smart Handover| CS["Omnichannel CS Inbox\n(Live Agent Dashboard)"]
        CS --> KANBAN["Kanban CRM Pipeline\n(Lead Stage Tracker)"]
        KANBAN --> DASH["Dashboard Eksekutif\n(ROAS / CAC / CPL / CS Metric)"]
        WH_PAY -->|Server-Side| CAPI["Meta CAPI & Google Offline Conversion"]
    end
```

---

## Alur Operasional End-to-End (Sequence Diagram)

Berikut adalah urutan transaksi data sejak prospek pertama kali berinteraksi hingga closing dan pelaporan atribusi:

```mermaid
sequenceDiagram
    autonumber
    actor User as Prospek / Klien
    participant LP as Landing Page (:8000)
    participant Core as Core Laravel (:8000)
    participant AI as AI Microservice (:8001)
    participant WA as WA Gateway (:8002)
    participant CS as Staf CS / Sales
    participant Pay as Duitku Payment GW
    participant Meta as Meta CAPI / Google

    User->>LP: Klik Iklan (Membawa fbclid/utm)
    LP->>Core: Submit Form / Consent Tersimpan
    Core->>AI: Analisis Profil & ICP Scoring
    AI-->>Core: Skor Kelayakan & Fakta Terverifikasi
    
    alt Interaksi via WhatsApp
        User->>WA: Pesan WhatsApp Masuk
        WA->>Core: Forward Webhook Pesan Masuk
        Core->>AI: Query Hybrid RAG (Harga Terkunci)
        AI-->>Core: Respon Kualifikasi + Cek Handover
        Core->>WA: Kirim Respon (dengan typing jitter)
        WA-->>User: Jawaban Akurat Tanpa Halusinasi
    end

    opt Penanganan Khusus / Nego
        AI-->>Core: Pemicu Smart Handover Aktif
        Core->>CS: Notifikasi di Omnichannel Inbox
        CS->>User: Komunikasi Personal Langsung
    end

    Core->>AI: Generate Proposal PDF & Rincian Biaya
    AI-->>Core: Blok Solusi Kustom Terbentuk
    Core->>User: Tautan Proposal PDF Berbatas Waktu
    User->>Pay: Pembayaran Invoice (QRIS / VA)
    Pay->>Core: Webhook Callback Transaksi Sukses
    Core->>Meta: Kirim Server-Side Event Konversi (Purchase)
    Core->>CS: Update Status Closing di Kanban Pipeline
```

---

## Fitur Unggulan

### 1. Inbound Marketing & Server-Side Attribution
- **Webhook Instant Leads Multi-Platform:** Menangkap prospek dari formulir iklan Meta Ads, Google Ads, dan TikTok Ads dalam waktu kurang dari 500 milidetik.
- **Landing Page Tracking:** Menangkap parameter `utm_source`, `utm_medium`, `utm_campaign`, dan Click ID unik (`fbclid`, `gclid`, `ttclid`).
- **Server-Side Conversions API (CAPI):** Pengiriman event konversi (`Purchase`, `Lead`) langsung dari server ke endpoint Graph API Meta untuk menghindari pemblokiran pelacakan oleh browser atau ad-blocker.
- **Gerbang Pembayaran Terpadu:** Integrasi dengan Duitku Payment Gateway yang mendukung Virtual Account, QRIS, dan e-wallet dengan verifikasi checksum SHA-256 otomatis.

### 2. Outbound AI Lead Hunter & Proposal Engine
- **Mesin Pencari Prospek Organik:** Pencarian usaha lokal via Serper API dan Google Places berdasarkan kategori dan lokasi geografis.
- **Deduplikasi Cerdas:** Validasi otomatis nomor telepon prospek terhadap database aktif dan suppression list.
- **AI Research & ICP Scorer:** Ekstraksi data profil prospek untuk memisahkan secara ketat *Verified Facts* vs *Assumptions*, serta menghasilkan skor kelayakan ICP (0–100).
- **Proposal PDF Instan:** Merangkai narasi solusi bisnis yang disesuaikan secara otomatis dengan rincian Rencana Anggaran Biaya (RAB) dinamis dan tautan berbatas waktu.
- **Broadcast Ramah WhatsApp:** Pengatur kecepatan kirim adaptif (15–45 detik jeda per pesan) dan sistem pemanasan nomor (*warming schedule*) untuk meminimalkan risiko blokir nomor.

### 3. Omnichannel CS & Hybrid RAG Chatbot
- **Hybrid RAG Knowledge Base:** Menggabungkan Dense Vector Search (Qdrant) dan Sparse Keyword Search (BM25) menggunakan Reciprocal Rank Fusion (RRF).
- **Zero-Price Hallucination Guardrail:** Chatbot secara sistematis dilarang menyebutkan angka atau diskon harga yang tidak tercantum dalam katalog resmi produk aktif.
- **Smart Handover ke Agen Manusia:** Pengalihan instan ke staf CS jika terdeteksi indikasi komplain, negosiasi harga khusus, atau permintaan eksplisit dari pengguna.
- **Omnichannel Inbox Terpusat:** Dasbor obrolan multi-channel dengan fitur catatan internal tim (*internal notes*) dan penanda status prospek.
- **AI Quality Assurance:** Penilaian otomatis percakapan CS berdasarkan parameter keramahan, kecepatan, dan akurasi informasi.

### 4. Dynamic Product Catalog (Zero-Migration)
- **Skema EAV Teroptimasi:** Menambah jenis produk baru (misal: jasa web, paket haji/umroh, konsultasi, produk fisik) dan kolom spesifikasi kustom langsung melalui UI admin tanpa perlu membuat file migrasi database.
- **Multi-Brand Tenant Isolation:** Data produk, lead, dan aset brand terisolasi di tingkat query database melalui middleware scoping otomatis.

### 5. Kepatuhan Privasi Data (UU PDP No. 27/2022)
- **Pencatatan Persetujuan (Consent Registry):** Merekam bukti persetujuan eksplisit, waktu persetujuan, dan versi klausul kebijakan privasi.
- **Hak Subjek Data:** Fasilitas satu-klik untuk ekspor seluruh data (*Data Portability*) dan hak penghapusan/anonimisasi (*Right to Erasure*).
- **Immutable Audit Trail:** Log aktivitas terstruktur dan terlindungi dari manipulasi untuk keperluan audit keamanan berkala.
- **Enkripsi Data Sensitif:** Nomor WhatsApp dan email pengguna terenkripsi menggunakan AES-256 pada level database.

---

## Perbandingan: SPOT vs Ekosistem Konvensional

```text
┌────────────────────────┬───────────────────────────────┬───────────────────────────────┐
│ Fitur / Kapabilitas    │ Software Terpisah (SaaS Stack)│ SPOT Monorepo Platform        │
├────────────────────────┼───────────────────────────────┼───────────────────────────────┤
│ Biaya Lisensi Bulanan  │ $300 - $1.200 / bulan         │ $0 (Self-hosted Open Source)  │
│ Integrasi Data         │ Zapier / Make (Sering putus)  │ Native Internal Event Queue   │
│ Keamanan WhatsApp      │ Rawan Banned (Spam Bot Biasa) │ Smart Rate-Limiter & Jitter   │
│ Chatbot Accuracy       │ Sering halusinasi harga       │ Hybrid RAG + Harga Terkunci   │
│ Pembuatan Proposal     │ Manual (1 - 2 jam per prospek)│ Otomatis (< 5 detik per lead) │
│ Kepatuhan UU PDP       │ Tidak terstandarisasi         │ Modul Kepatuhan Bawaan        │
└────────────────────────┴───────────────────────────────┴───────────────────────────────┘
```

---

## Matriks Port & URL Akses Layanan Lokal

Setelah seluruh layanan diaktifkan, komponen-komponen SPOT dapat diakses melalui browser pada port berikut:

| Layanan / Modul | Port | URL Akses | Keterangan & Tujuan |
|:---|:---:|:---|:---|
| **Portal Web & Dasbor Utama** | `8000` | [`http://localhost:8000`](http://localhost:8000) | Antarmuka pengguna, staf CS, manajer, dan superadmin |
| **Dokumentasi REST API AI** | `8001` | [`http://localhost:8001/docs`](http://localhost:8001/docs) | Swagger UI interaktif microservice FastAPI Python |
| **WhatsApp Gateway Service** | `8002` | [`http://localhost:8002`](http://localhost:8002) | Endpoint socket Baileys & pairing code/QR scanner |
| **Vite Dev Server (HMR)** | `5173` | [`http://localhost:5173`](http://localhost:5173) | Server kompilasi aset frontend Tailwind CSS v4 |
| **Nginx Web Server (Opsional)**| `8990` | [`http://localhost:8990`](http://localhost:8990) | Reverse proxy produksi lokal / tunnel publik |

---

## Prasyarat Sistem & Panduan Instalasi Lokal (Dari Awal)

### Prasyarat Sistem
- **PHP** `>= 8.3` dengan ekstensi: `pdo_mysql` (atau `pdo_sqlite`), `mbstring`, `xml`, `curl`, `zip`, `gd`, `bcmath`, `intl`, `openssl`, `fileinfo`
- **Composer** `>= 2.7`
- **Node.js** `>= 22.x` & **npm** `>= 10.x`
- **Python** `>= 3.11` dengan modul `venv` & `pip`
- **Basis Data**: **MySQL** `>= 8.0` (direkomendasikan, lengkap dengan utilitas `mysqldump` untuk fitur Pencadangan Data `AK-06`) atau **SQLite3** untuk pengujian cepat
- **Git** `>= 2.30`
- **Google Chrome / Chromium** *(opsional, direkomendasikan untuk pengukuran LCP headless browser nyata pada fitur Uji Kecepatan Landing Page `LP-10`; jika tidak terpasang, sistem otomatis menggunakan fallback simulasi Mobile 4G)*

---

### Langkah Instalasi Lokal dari Awal

#### 1. Kloning Repositori & Siapkan File `.env`
```bash
git clone https://github.com/crashyet/spot-razen.git
cd spot-razen

# Salin contoh konfigurasi lingkungan untuk ketiga service
cp fullstack/.env.example fullstack/.env
cp api/.env.example api/.env
cp wa-service/.env.example wa-service/.env
```

#### 2. Sesuaikan Konfigurasi `.env` Minimal
Buka masing-masing file `.env` dan pastikan nilai inti berikut sinkron:
- **`fullstack/.env`**:
  - Atur koneksi database (`DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=spot-razen`, `DB_USERNAME`, `DB_PASSWORD`) — atau biarkan `DB_CONNECTION=sqlite` jika ingin cepat tanpa MySQL.
  - Set `AI_SERVICE_URL=http://localhost:8001` dan `AI_SERVICE_SECRET_KEY` (harus sama dengan di `api/.env`).
  - Set `WA_SERVICE_URL=http://localhost:8002`, `WA_SERVICE_INSTANCE=razen-cs`, dan `WA_SERVICE_API_KEY` (harus sama dengan `AUTHENTICATION_API_KEY` di `wa-service/.env`).
- **`api/.env`**:
  - Isi `GEMINI_API_KEY` (atau `OPENAI_API_KEY` sesuai model di `DEFAULT_FAST_MODEL` / `DEFAULT_REASONING_MODEL`).
  - Samakan `AI_SERVICE_SECRET_KEY` dengan `fullstack/.env`.
  - Biarkan `QDRANT_URL=""` untuk langsung memakai Qdrant lokal persisten di `api/data/qdrant_storage` (bila `QDRANT_URL` diisi namun cluster remote sedang tidak aktif, sistem kini otomatis *fallback* ke Qdrant lokal persisten).
- **`wa-service/.env`**:
  - Samakan `AUTHENTICATION_API_KEY` dengan `WA_SERVICE_API_KEY` di `fullstack/.env`.
  - Pastikan `WEBHOOK_GLOBAL_URL="http://localhost:8000/api/webhook/whatsapp"`.

#### 3. Pasang Dependensi, Generate Key, Storage Link & Migrasi
```bash
# Pasang seluruh dependensi (Composer, npm fullstack, Python venv api, npm wa-service)
make install

# Generate kunci enkripsi Laravel & buat symlink public storage
cd fullstack
php artisan key:generate
php artisan storage:link
npm run build
cd ..

# Jalankan migrasi database & seeder akun/data demo (khusus APP_ENV=local/staging)
make migrate
make seed
```

#### 4. Jalankan Seluruh Layanan Lokal
```bash
# Terminal 1: Jalankan Laravel (:8000), Vite (:5173), FastAPI AI (:8001), dan WA Gateway (:8002)
make dev-all

# Terminal 2: Jalankan Queue Worker agar impor besar, broadcast terjadwal, & job async berjalan
make dev-queue
```

Buka peramban Anda di **[`http://localhost:8000`](http://localhost:8000)** (dan verifikasi health AI service di **[`http://localhost:8001/health`](http://localhost:8001/health)** atau `/docs`).

> [!NOTE]
> Jika ingin menautkan WhatsApp lokal, jalankan `wa-service`, cek endpoint QR/pairing pada `http://localhost:8002`, lalu pindai kode QR menggunakan aplikasi WhatsApp di ponsel Anda.

---

## Panduan Deployment Produksi (End-to-End)

Panduan berikut menjelaskan langkah deploy penuh **SPOT / RazenFlow** pada server Linux (Ubuntu 22.04/24.04 atau Debian 12) dari nol hingga siap menerima trafik produksi.

### Langkah 1 — Persiapan Paket Server & Database MySQL
```bash
sudo apt update && sudo apt upgrade -y

# Pasang Nginx, MySQL, Supervisor, Git, Unzip, Python venv, dan PHP 8.3+ beserta ekstensi
sudo apt install -y nginx mysql-server supervisor git curl unzip \
  python3 python3-venv python3-pip \
  php8.3-fpm php8.3-cli php8.3-mysql php8.3-sqlite3 php8.3-mbstring \
  php8.3-xml php8.3-curl php8.3-zip php8.3-gd php8.3-bcmath php8.3-intl

# (Opsional, direkomendasikan untuk LP-10 Uji Kecepatan LCP Chrome nyata)
sudo apt install -y chromium-browser || sudo apt install -y chromium
```

Pasang **Composer** dan **Node.js 22 LTS** (jika belum terpasang), lalu buat database & user MySQL khusus produksi:
```sql
CREATE DATABASE spot_razen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'spot_user'@'127.0.0.1' IDENTIFIED BY 'GANTI_PASSWORD_KUAT_ANDA';
GRANT ALL PRIVILEGES ON spot_razen.* TO 'spot_user'@'127.0.0.1';
FLUSH PRIVILEGES;
```

### Langkah 2 — Kloning Kode, Install Dependensi & Build Aset Produksi
```bash
sudo mkdir -p /var/www/spot-razen
sudo chown -R $USER:www-data /var/www/spot-razen

git clone https://github.com/crashyet/spot-razen.git /var/www/spot-razen
cd /var/www/spot-razen

# 1. Core Laravel + Build Aset Frontend Produksi
cd /var/www/spot-razen/fullstack
composer install --no-dev --optimize-autoloader
npm ci
npm run build

# 2. AI Microservice (Python FastAPI)
cd /var/www/spot-razen/api
python3 -m venv .venv
.venv/bin/pip install --upgrade pip
.venv/bin/pip install -r requirements.txt

# 3. WhatsApp Gateway (Node.js Baileys)
cd /var/www/spot-razen/wa-service
npm ci
```

### Langkah 3 — Konfigurasi `.env` Produksi (Ketiga Service)
Salin `.env.example` di ketiga folder menjadi `.env` dan isi nilai produksi berikut:

1. **`/var/www/spot-razen/fullstack/.env`**:
   ```env
   APP_NAME="RazenFlow"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://domain-anda.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spot_razen
   DB_USERNAME=spot_user
   DB_PASSWORD=GANTI_PASSWORD_KUAT_ANDA

   SESSION_DRIVER=database
   SESSION_SECURE_COOKIE=true
   QUEUE_CONNECTION=database
   CACHE_STORE=database

   # Mail SMTP (misal Resend / Postmark / SES)
   MAIL_MAILER=smtp
   MAIL_HOST=smtp.resend.com
   MAIL_PORT=465
   MAIL_ENCRYPTION=ssl
   MAIL_USERNAME=resend
   MAIL_PASSWORD=ISI_API_KEY_SMTP
   MAIL_FROM_ADDRESS=noreply@domain-anda.com
   MAIL_FROM_NAME="RazenFlow"

   # Integrasi Internal AI & WhatsApp
   AI_SERVICE_URL=http://127.0.0.1:8001
   AI_SERVICE_SECRET_KEY=GANTI_TOKEN_ACAK_PANJANG_MIN_32_KARAKTER
   WA_SERVICE_URL=http://127.0.0.1:8002
   WA_SERVICE_API_KEY=GANTI_API_KEY_WA_ACAK_PANJANG
   WA_SERVICE_INSTANCE=razen-cs
   WHATSAPP_BOT_NUMBER=628xxxxxxxxxx

   # Duitku Payment Gateway
   DUITKU_MERCHANT=ISI_MERCHANT_CODE
   DUITKU_API=ISI_DUITKU_API_KEY
   DUITKU_CALLBACK=https://domain-anda.com/api/payment/duitku/callback

   # Lead Discovery & Google Ads (opsional, juga dapat diatur per akun di UI Integrasi Iklan)
   LEAD_DISCOVERY_PROVIDER=serper
   SERPER_API_KEY=ISI_SERPER_API_KEY
   ```

2. **`/var/www/spot-razen/api/.env`**:
   ```env
   APP_ENV=production
   HOST=127.0.0.1
   PORT=8001
   DEBUG=False
   AI_SERVICE_SECRET_KEY=HARUS_SAMA_DENGAN_LARAVEL

   DEFAULT_FAST_MODEL="gemini/gemini-2.5-flash-lite"
   DEFAULT_REASONING_MODEL="gemini/gemini-2.5-flash-lite"
   GEMINI_API_KEY=ISI_GEMINI_API_KEY

   # Kosongkan QDRANT_URL untuk memakai Qdrant embedded lokal persisten,
   # atau isi URL + API Key Qdrant Cloud / Qdrant Server mandiri
   QDRANT_URL=""
   QDRANT_API_KEY=""
   QDRANT_LOCAL_PATH="./data/qdrant_storage"
   QDRANT_COLLECTION="razen_production_knowledge_hash128"
   ```

3. **`/var/www/spot-razen/wa-service/.env`**:
   ```env
   SERVER_NAME="razen-wa-gateway"
   SERVER_PORT=8002
   SERVER_URL="http://127.0.0.1:8002"
   AUTHENTICATION_API_KEY=HARUS_SAMA_DENGAN_WA_SERVICE_API_KEY_LARAVEL
   WEBHOOK_GLOBAL_URL="https://domain-anda.com/api/webhook/whatsapp"
   SESSIONS_DIR="./sessions"
   LOG_LEVEL="info"
   ```

### Langkah 4 — Key, Migrasi, Izin Folder, Cache & Akun Super Admin Awal
```bash
cd /var/www/spot-razen/fullstack

# Generate APP_KEY, link storage, dan jalankan seluruh migrasi produksi
php artisan key:generate --force
php artisan storage:link
php artisan migrate --force

# Optimasi cache konfigurasi, rute, dan view Blade
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Atur izin direktori writable untuk web server
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

> [!IMPORTANT]
> Demi keamanan (`S04`), `DatabaseSeeder` dan `UserRoleSeeder` **sengaja memblokir pembuatan akun demo** ketika `APP_ENV=production`. Buat akun **Super Admin produksi** pertama secara langsung via Artisan Tinker berikut:
> ```bash
> php artisan tinker --execute='
> App\Models\User::create([
>     "name" => "Super Admin",
>     "email" => "admin@domain-anda.com",
>     "password" => Illuminate\Support\Facades\Hash::make("GantiPasswordKuat123!"),
>     "role" => "super_admin",
>     "is_active" => true,
>     "email_verified_at" => now(),
> ]);
> '
> ```
> Saat login pertama ke `/login`, Super Admin akan otomatis diminta memindai QR **Google Authenticator (2FA wajib `S17`)** dan menyimpan kode pemulihan.

### Langkah 5 — Konfigurasi Nginx + HTTPS (TLS / Certbot atau Cloudflare Tunnel)
Buat konfigurasi virtual host di `/etc/nginx/sites-available/spot-razen`:
```nginx
server {
    listen 80;
    server_name domain-anda.com;
    root /var/www/spot-razen/fullstack/public;

    index index.php index.html;
    client_max_body_size 32M;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_read_timeout 120;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Aktifkan konfigurasi Nginx dan pasang sertifikat HTTPS:
```bash
sudo ln -s /etc/nginx/sites-available/spot-razen /etc/nginx/sites-enabled/
sudo nginx -t && sudo systemctl reload nginx

# Pasang SSL gratis Let's Encrypt (atau gunakan Cloudflare Tunnel jika server di belakang NAT)
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d domain-anda.com
```

### Langkah 6 — Jalankan Service Background Permanen via Supervisor
Buat file `/etc/supervisor/conf.d/spot-razen.conf` agar **Queue Worker**, **AI FastAPI**, dan **WhatsApp Gateway** otomatis hidup kembali bila server reboot:

```ini
[program:spot-queue-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/spot-razen/fullstack/artisan queue:work database --sleep=2 --tries=3 --max-time=3600
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/var/www/spot-razen/fullstack/storage/logs/worker.log

[program:spot-ai-api]
directory=/var/www/spot-razen/api
; Gunakan --workers 1 jika memakai Qdrant lokal embedded (mengunci folder storage);
; naikkan ke --workers 2+ bila memakai Qdrant Server / Qdrant Cloud
command=/var/www/spot-razen/api/.venv/bin/uvicorn app.main:app --host 127.0.0.1 --port 8001 --workers 1
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/www/spot-razen/api/uvicorn.log

[program:spot-wa-gateway]
directory=/var/www/spot-razen/wa-service
command=/usr/bin/npm run start
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/www/spot-razen/wa-service/wa-gateway.log
```

Aktifkan Supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl status
```

### Langkah 7 — Pasang Cron Laravel Scheduler (Wajib untuk Backup 30 Hari, Ads Sync & Broadcast)
Tambahkan satu baris cron untuk user `www-data` (`sudo crontab -u www-data -e`):
```cron
* * * * * cd /var/www/spot-razen/fullstack && php artisan schedule:run >> /dev/null 2>&1
```
Scheduler ini menjalankan secara otomatis:
- Pencadangan basis data harian pukul `03:00 WIB` dengan retensi **30 hari** (`AK-06`),
- Penarikan biaya iklan harian (`ads:sync-costs`),
- Pengiriman kampanye broadcast terjadwal (`BC-03`), drip sequence, dan pengingat pembayaran.

### Langkah 8 — Konfigurasi Webhook Eksternal & Pairing WhatsApp
Daftarkan URL publik berikut pada masing-masing platform eksternal:
- **Duitku Callback URL:** `https://domain-anda.com/api/payment/duitku/callback`
- **WhatsApp Incoming Webhook (`wa-service/.env`):** `https://domain-anda.com/api/webhook/whatsapp`
- **Lead Ads Webhooks (`AD-04`):**
  - Meta Ads: `https://domain-anda.com/api/webhook/lead-ads/meta`
  - Google Ads: `https://domain-anda.com/api/webhook/lead-ads/google`
  - TikTok Ads: `https://domain-anda.com/api/webhook/lead-ads/tiktok`
- **Koneksi Iklan (`AD-01`):** Login sebagai Manajer Pemasaran → menu **Integrasi Iklan** untuk mengisi kredensial **Google Ads**, **Meta Ads (CAPI)**, dan **TikTok Events API** per brand.
- **Pairing WhatsApp:** Pastikan proses `spot-wa-gateway` berstatus `RUNNING`, lalu pindai QR code sesi `razen-cs` melalui endpoint gateway WA.

### Langkah 9 — Checklist Verifikasi Go-Live & Prosedur Update Kode
**Verifikasi cepat setelah deploy:**
1. Cek health AI Microservice: `curl -s http://127.0.0.1:8001/health` → pastikan `"status": "HEALTHY"` dan `"connected": true`.
2. Cek Supervisor: `sudo supervisorctl status` → pastikan `spot-queue-worker`, `spot-ai-api`, dan `spot-wa-gateway` semuanya `RUNNING`.
3. Buka `https://domain-anda.com/login` → login Super Admin, selesaikan pendaftaran 2FA, buat Brand pertama, Tipe Produk, dan akun staf internal.
4. Uji coba **Buat Cadangan Sekarang** di *Super Admin → Pencadangan Data* untuk memastikan `mysqldump` tersedia dan berhasil membuat arsip `.sql.gz`.

**Urutan aman saat melakukan update / redeploy kode baru:**
```bash
cd /var/www/spot-razen
git pull origin main

cd fullstack
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
php artisan queue:restart

cd ../api && .venv/bin/pip install -r requirements.txt
cd ../wa-service && npm ci
sudo supervisorctl restart spot-ai-api spot-wa-gateway spot-queue-worker:*
```

---

## Kamus Perintah Task Runner (Makefile Reference)

Seluruh proses operasional pengembangan diotomasi melalui `Makefile` di root direktori:

| Perintah Makefile | Deskripsi Tugas | Port / Lingkup |
|:---|:---|:---:|
| `make install` | Memasang dependensi ketiga service (`fullstack`, `api`, `wa-service`) | Semua |
| `make dev-all` | Menjalankan seluruh service serentak (Laravel, Vite, AI API, WA Gateway) | 8000, 5173, 8001, 8002 |
| `make dev` | Menjalankan service background AI Microservice & WA Gateway | 8001, 8002 |
| `make dev-fullstack` | Menjalankan server Laravel secara mandiri (`php artisan serve`) | 8000 |
| `make dev-vite` | Menjalankan Vite Dev Server untuk Hot Module Replacement UI | 5173 |
| `make dev-api` | Menjalankan microservice AI FastAPI dengan hot-reload | 8001 |
| `make dev-wa` | Menjalankan WhatsApp Multi-Device Gateway Baileys | 8002 |
| `make dev-queue` | Menjalankan Laravel Queue Worker (`php artisan queue:work`) | Fullstack Queue |
| `make migrate` | Menjalankan migrasi skema tabel basis data Laravel | Fullstack DB |
| `make seed` | Memasukkan data seeder pengujian (User, Role, Produk) | Fullstack DB |
| `make test` | Menjalankan seluruh pengujian unit & integrasi (Laravel + Python) | Fullstack + API |
| `make test-fullstack` | Menjalankan automated test suite Laravel via PHPUnit/Pest | Fullstack |
| `make test-api` | Menjalankan automated test suite Python via pytest | API |
| `make stop` | Mematikan seluruh proses yang aktif pada port 8000, 8001, 8002, dan 5173 | Semua |
| `make tunnel` | Menjalankan Cloudflare Tunnel cepat untuk akses publik | 8990 |

---

## Ringkasan Variabel Lingkungan Inti (.env)

Berikut adalah parameter konfigurasi inti yang menghubungkan ketiga microservice SPOT:

| Layanan | Nama Variabel | Nilai Default / Contoh | Keterangan Penting |
|:---|:---|:---|:---|
| **Core Laravel** | `APP_URL` | `http://localhost:8000` | URL dasar portal web |
| **Core Laravel** | `DB_CONNECTION` | `sqlite` atau `mysql` | Driver penyimpanan database |
| **Core Laravel** | `AI_SERVICE_URL` | `http://localhost:8001` | Endpoint microservice AI FastAPI |
| **Core Laravel** | `AI_SERVICE_SECRET_KEY` | `razen_ai_secret_random_token_98374827364` | Token otentikasi internal (harus sama dengan di `api/.env`) |
| **Core Laravel** | `WA_SERVICE_URL` | `http://localhost:8002` | Endpoint WhatsApp Gateway Baileys |
| **Core Laravel** | `WA_SERVICE_API_KEY` | `429683C4C977415CAAFCCE10F7D57E11` | API Key pengiriman pesan WA (samakan dengan `AUTHENTICATION_API_KEY`) |
| **Core Laravel** | `DUITKU_CALLBACK` | `https://domain-anda.com/api/payment/duitku/callback` | URL callback webhook pembayaran Duitku |
| **Core Laravel** | `LEAD_DISCOVERY_PROVIDER` | `serper` | Provider pencarian prospek (`serper` / `google_places`) |
| **AI FastAPI** | `PORT` | `8001` | Port microservice kecerdasan buatan |
| **AI FastAPI** | `AI_SERVICE_SECRET_KEY` | `razen_ai_secret_random_token_98374827364` | Kunci verifikasi otorisasi Bearer Token |
| **AI FastAPI** | `DEFAULT_FAST_MODEL` | `gemini/gemini-2.5-flash-lite` | LLM model untuk percakapan kualifikasi chat |
| **AI FastAPI** | `DEFAULT_REASONING_MODEL` | `gemini/gemini-2.5-flash-lite` | LLM model untuk riset mendalam & proposal |
| **AI FastAPI** | `QDRANT_URL` | `""` (kosong = local embedded) | Penyimpanan vektor di `api/data/qdrant_storage` (otomatis *fallback* ke lokal bila cluster remote tidak dapat dijangkau) |
| **WA Gateway** | `SERVER_PORT` | `8002` | Port listening gateway WhatsApp |
| **WA Gateway** | `WEBHOOK_GLOBAL_URL` | `http://localhost:8000/api/webhook/whatsapp` | Endpoint forwarder pesan masuk ke Laravel |
| **WA Gateway** | `AUTHENTICATION_API_KEY` | `429683C4C977415CAAFCCE10F7D57E11` | Header autentikasi `apikey` |

> [!TIP]
> Rincian lengkap seluruh variabel lingkungan, parameter webhook, dan konfigurasi staging tersedia di [docs/02-installation-and-setup.md](docs/02-installation-and-setup.md).

---

## Kredensial Akun Pengujian & Matriks Hak Akses RBAC

Setelah menjalankan `make seed` pada lingkungan lokal/staging (`APP_ENV=local`), basis data akan memiliki 5 akun pengujian bawaan dengan password default: **`password123`**:

| Peran Pengguna | Email Login Default | Hak Akses Utama & Menu |
|:---|:---|:---|
| **Super Admin** | `admin@razen.com` | Pengaturan sistem, 2FA wajib (`S17`), audit log, pencadangan 30 hari, manajemen brand, tipe produk, aturan otomasi, webhook, & pengguna |
| **Manajer Pemasaran** | `pemasaran@razen.com` | Dasbor ROAS/CAC, kampanye iklan, integrasi iklan & diagnostik, broadcast, peninjauan riset, proposal, & persetujuan kepatuhan konten |
| **Staf CS & Sales** | `cs@razen.com` | Omnichannel inbox, balasan cepat, koreksi bot AI, komunikasi & tindak lanjut, tahapan penjualan, serta penyusunan proposal solusi |
| **Staf Riset & Data** | `riset@razen.com` | Manajemen & impor prospek CSV/XLSX, catatan izin kontak UU PDP, deteksi duplikat, lead discovery, serta riset prospek manual & AI |
| **Desainer Konten** | `desainer@razen.com` | Aset merek, template pemasaran & landing page builder, pemindaian kepatuhan konten, serta uji kecepatan landing page (`LP-10`) |

---

## Struktur Kode Monorepo & Tanggung Jawab Modul

```text
spot-razen/
├── fullstack/                  # CORE SERVICE: Laravel 13 (PHP 8.3+) + Vite (lihat fullstack/README.md)
│   ├── app/Http/Controllers/   # Controller terpisah per peran (SuperAdmin, MP, CS, Riset, Desainer)
│   ├── app/Models/             # 50+ Model Eloquent (Brand, Lead, Product, Campaign, Order, Consent)
│   ├── app/Services/           # Service Layer (DuitkuService, AIService, Broadcast, Compliance)
│   ├── database/migrations/    # 72+ file migrasi skema basis data terpadu
│   └── resources/views/        # Blade UI (Landing Pages, Dashboard Eksekutif, Partials, PDF)
│
├── api/                        # AI SERVICE: FastAPI Python 3.11+ (lihat api/README.md)
│   ├── app/api/v1/             # Endpoint REST API (Research, Knowledge/RAG, Proposal, Compliance)
│   ├── app/services/           # Engine RAG (Qdrant), ICP Scorer, Narrative Synthesizer, LLM Service
│   └── requirements.txt        # Dependensi Python (LiteLLM, Pydantic v2, Qdrant, Uvicorn)
│
├── wa-service/                 # WHATSAPP SERVICE: Node.js 22 + TypeScript (lihat wa-service/README.md)
│   ├── src/server.ts           # Server Express + Manajemen Sesi Baileys Multi-Device
│   └── package.json            # Dependensi Baileys, Express, & Socket handler
│
├── docs/                       # DOKUMENTASI TEKNIS (10 Bab Lengkap + Reading Path)
│   └── DOCUMENTATION_STYLE_GUIDE.md # Standar Penulisan & Formatting Dokumen Teknis
├── .github/                    # TEMPLATE KOMUNITAS (Issue Bug/Feature & Checklist PR)
├── Makefile                    # Task Runner Perintah Operasional
├── CLAUDE.md                   # Panduan AI Coding Assistant & Orchestrasi
├── AGENTS.md                   # Pointer Context AI Agent
├── CHANGELOG.md                # Riwayat Versi Proyek
├── CONTRIBUTING.md             # Panduan Kontribusi Pengembang
├── SECURITY.md                 # Kebijakan Keamanan & UU PDP No. 27/2022
├── CODE_OF_CONDUCT.md          # Pedoman Etika Komunitas
└── LICENSE                     # Lisensi Perangkat Lunak
```

- **[Panduan Lengkap Fullstack (Laravel)](fullstack/README.md)**: Konfigurasi Eloquent, UI Blade, dan antarmuka web.
- **[Panduan AI Microservice (FastAPI)](api/README.md)**: Setup Python, Qdrant, LiteLLM, dan endpoint AI.
- **[Panduan WhatsApp Gateway (Baileys)](wa-service/README.md)**: Setup koneksi nomor WA, webhook, dan anti-ban jitter.
- **[Panduan AI Assistant (CLAUDE.md)](CLAUDE.md)**: Referensi perintah dan instruksi arsitektur untuk agen AI.

---

## Indeks Dokumentasi Lengkap (Folder docs/)

Setiap modul didokumentasikan secara mendalam pada direktori [`docs/`](docs/):

| Bab | Berkas Dokumen | Pembahasan Utama |
|:---:|:---|:---|
| **Hub** | [**Hub Dokumentasi**](docs/README.md) | Jalur baca terarah berdasarkan peran pengguna (*reading path*). |
| **01** | [**Arsitektur & Alur Kerja**](docs/01-architecture-and-flows.md) | Topologi monorepo, aliran data inbound/outbound, event-driven queue. |
| **02** | [**Instalasi & Setup**](docs/02-installation-and-setup.md) | Panduan instalasi lokal, kamus seluruh variabel `.env`, panduan staging. |
| **03** | [**Skema Basis Data**](docs/03-database-schema.md) | ERD sistem, Dynamic Product Schema, dan rancangan audit trail. |
| **04** | [**Modul Pemasaran Inbound**](docs/04-modules-inbound.md) | Webhook Meta/Google/TikTok Ads, Landing Page builder, Duitku, CAPI. |
| **05** | [**Modul Pemasaran Outbound**](docs/05-modules-outbound.md) | Lead discovery Serper/Places, riset AI ICP, proposal PDF, broadcast. |
| **06** | [**Chatbot & Pipeline CS**](docs/06-chatbot-and-cs-pipeline.md) | Hybrid RAG, omnichannel inbox CS, smart handover, analitik mutu. |
| **07** | [**Spesifikasi API & Webhook**](docs/07-api-and-webhooks.md) | Kontrak REST API antar-service dan skema incoming/outgoing webhooks. |
| **08** | [**Keamanan & Kepatuhan**](docs/08-security-compliance-and-ops.md) | Matriks 6 peran RBAC, implementasi teknis UU PDP, strategi cadangan. |
| **09** | [**Alur Otomasi & Risiko**](docs/09-workflow-and-risk-mitigation.md) | Mesin aturan visual (Trigger-Action), mitigasi risiko anti-halusinasi. |
| **10** | [**Panduan Pengguna & SRS**](docs/10-user-guide-and-traceability.md) | SOP operasional per peran dan matriks keterlacakan spesifikasi sistem. |
| **Standard** | [**Style Guide Dokumentasi**](docs/DOCUMENTATION_STYLE_GUIDE.md) | Pedoman penulisan, diagram Mermaid, dan checklist review. |

---

## Panduan Mengatasi Masalah (Troubleshooting)

Berikut adalah matriks kendala umum yang sering dihadapi selama proses pengembangan beserta solusi langkah cepatnya:

| Gejala Masalah | Penyebab Utama | Solusi Perbaikan Cepat |
|:---|:---|:---|
| **Port bentrok (8000, 8001, 8002, 5173)** | Instance service sebelumnya masih berjalan di background | Jalankan `make stop` di root project. Jika masih terkunci, jalankan: `fuser -k 8000/tcp 8001/tcp 8002/tcp 5173/tcp`. |
| **"No application encryption key specified"** | Kunci enkripsi Laravel belum terisi di `fullstack/.env` | Jalankan `cd fullstack && php artisan key:generate`. |
| **Gagal migrasi database (`SQLSTATE` error)** | Database MySQL belum berjalan atau konfigurasi `.env` salah | Jalankan daemon MySQL Anda, atau ubah konfigurasi ke `DB_CONNECTION=sqlite` di `fullstack/.env` untuk pengujian lokal cepat. |
| **WhatsApp Gateway terputus / QR Expired** | Sesi WhatsApp di ponsel terputus atau file sesi korup | Hapus folder sesi lama via `rm -rf wa-service/sessions/*`, lalu restart gateway via `make dev-wa` dan lakukan scan ulang. |
| **Microservice AI Connection Refused (`:8001`)** | Virtual environment Python belum aktif atau service mati | Jalankan `make install-api` untuk memastikan dependensi terpasang, lalu jalankan `make dev-api`. |
| **Error `401 Unauthorized` pada Request AI** | Nilai `AI_SERVICE_SECRET_KEY` tidak sinkron antar-service | Samakan nilai `AI_SERVICE_SECRET_KEY` antara `fullstack/.env` dan `api/.env`. |
| **Tampilan CSS/JS hancur atau berantakan** | Vite development server belum dijalankan | Pastikan `make dev-vite` aktif atau gunakan `make dev-all` agar kompilasi Tailwind v4 otomatis berjalan. |
| **Queue Job tidak berjalan** | Worker antrean belum dijalankan | Jalankan `make dev-queue` (lokal) atau pastikan `spot-queue-worker` aktif di Supervisor (produksi). |
| **Qdrant Cloud `Connection reset by peer`** | Cluster free-tier Qdrant Cloud sedang *suspended* / tidak terjangkau | Layanan AI kini otomatis *fallback* ke Qdrant lokal persisten (`api/data/qdrant_storage`), atau kosongkan `QDRANT_URL` di `api/.env`. |
| **Uji Kecepatan (`LP-10`) lambat di `php artisan serve`** | `php artisan serve` bersifat *single-threaded* saat Chrome memanggil balik localhost | Jalankan aplikasi di balik Nginx + PHP-FPM (produksi) untuk pengukuran Chrome paralel penuh; di lokal fallback Mobile 4G tetap berjalan otomatis. |

---

## Pertanyaan Sering Diajukan (FAQ)

<details>
<summary><strong>Apakah integrasi WhatsApp memerlukan nomor resmi WhatsApp Business API (BSP)?</strong></summary>
<br/>
Tidak wajib. SPOT menggunakan gateway berbasis <strong>Baileys Multi-Device</strong>, sehingga Anda dapat menggunakan nomor WhatsApp standar atau WhatsApp Business biasa dengan memindai kode QR atau 8-digit pairing code. Hal ini menghilangkan biaya bulanan per-template yang biasanya dikenakan oleh WhatsApp BSP resmi. Sistem juga telah dilengkapi pengatur jeda acak (*typing jitter*) dan jadwal pemanasan nomor untuk mencegah pemblokiran.
</details>

<details>
<summary><strong>Bagaimana cara kerja jaminan Anti-Halusinasi Harga pada Chatbot?</strong></summary>
<br/>
Sistem menggunakan pendekatan <em>Zero-Price Hallucination</em> bertingkat:
1. <strong>Retriever Filter:</strong> Model LLM hanya diberikan konteks data dari katalog harga produk yang berstatus aktif di database untuk brand yang bersangkutan.
2. <strong>Prompt Guardrail:</strong> Instruksi sistem tegas yang melarang penyebutan angka jika tidak ada di dokumen rujukan.
3. <strong>Post-Generation Parser:</strong> Respon bot divalidasi oleh lapisan kode sebelum diteruskan ke pengguna. Jika terdeteksi angka di luar data resmi, pesan otomatis diganti dengan tautan konsultasi langsung ke staf sales.
</details>

<details>
<summary><strong>Apakah sistem ini aman menangani beberapa brand sekaligus?</strong></summary>
<br/>
Sangat aman. Isolasi data diterapkan pada tingkat model dan query menggunakan middleware <code>ScopeBrand</code>. Staf yang bertugas pada Brand A tidak akan pernah dapat melihat data prospek, transaksi, atau katalog milik Brand B.
</details>

<details>
<summary><strong>Bagaimana sistem memastikan kepatuhan terhadap UU PDP No. 27/2022?</strong></summary>
<br/>
Setiap kontak yang masuk dicatat status persetujuannya (<em>Consent Log</em>). Tersedia tombol satu-klik untuk ekspor seluruh data riwayat klien (<em>Right to Data Portability</em>) dan penghapusan data secara permanen (<em>Right to Erasure</em>). Selain itu, nomor telepon dan email dienkripsi menggunakan AES-256 pada lapisan penyimpanan basis data.
</details>

<details>
<summary><strong>Bagaimana jika kuota Serper API / Google Places API habis?</strong></summary>
<br/>
Sistem memiliki mekanisme batas harian (<em>Daily Quota Guard</em>). Jika kuota harian tercapai, sistem akan menghentikan penjadwalan pencarian otomatis dan mencatat notifikasi peringatan di dasbor staf riset tanpa mengganggu operasional inbound lainnya.
</details>

---

## Tata Kelola Repositori & Kontribusi

Kami sangat menghargai kontribusi dari komunitas pengembang. Untuk memastikan kolaborasi yang sehat dan teratur:

- Baca panduan lengkap di [CONTRIBUTING.md](CONTRIBUTING.md) sebelum membuat Pull Request.
- Laporkan indikasi bug melalui formulir [Bug Report](.github/ISSUE_TEMPLATE/bug_report.yml).
- Ajukan ide pengembangan fitur baru melalui formulir [Feature Request](.github/ISSUE_TEMPLATE/feature_request.yml).
- Tinjau dan taati [Pedoman Perilaku Komunitas](CODE_OF_CONDUCT.md).
- Informasi penanganan celah keamanan dapat dibaca di [Kebijakan Keamanan](SECURITY.md).

---

## Lisensi & Hak Cipta

Perangkat lunak ini didistribusikan di bawah lisensi internal resmi. Silakan tinjau berkas [LICENSE](LICENSE) untuk informasi hak cipta dan batasan hukum lebih lanjut.

<div align="center">
  <br/>
  <strong>(c) 2025 PT. Razen Smart Service. Hak cipta dilindungi undang-undang.</strong>
  <br/>
  <em>Membangun ekosistem pemasaran otomatis cerdas, terukur, dan aman untuk era digital.</em>
  <br/><br/>
  <a href="#autonomous-end-to-end-marketing--sales-operations-engine">Kembali ke Atas</a>
</div>
