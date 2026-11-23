# 🖥️ SPOT Core Fullstack Service (Laravel + Tailwind + Vite)

Layanan inti (**Core Service**) dari **SPOT (Sistem Pemasaran Otomatis Terpadu) — PT. Razen Smart Service**. Modul ini menyediakan antarmuka web dasbor eksekutif, portal CRM multi-brand, generator landing page dinamis, sistem checkout dengan payment gateway, dan orkestrasi bisnis.

---

## Daftar Isi

- [Ikhtisar & Arsitektur](#ikhtisar--arsitektur)
- [Fitur Utama](#fitur-utama)
- [Prasyarat Sistem](#prasyarat-sistem)
- [Instalasi & Pengaturan Lokal](#instalasi--pengaturan-lokal)
- [Konfigurasi Variabel Lingkungan (.env)](#konfigurasi-variabel-lingkungan-env)
- [Perintah Pengembangan & Operasional](#perintah-pengembangan--operasional)
- [Pengujian (Testing)](#pengujian-testing)
- [Dokumentasi Terkait](#dokumentasi-terkait)

---

## Ikhtisar & Arsitektur

Layanan ini dibangun menggunakan:
- **Framework**: [Laravel 13](https://laravel.com) (PHP 8.3+)
- **Frontend / UI**: Blade Templates, [Tailwind CSS v4](https://tailwindcss.com), [Vite 6](https://vitejs.dev)
- **Basis Data**: MySQL 8.0+ / SQLite (mendukung transaksi ACID dan JSON column types)
- **Queue & Event**: Database / Redis Queue Worker untuk pemrosesan asinkron

Layanan ini mengelola 3 pilar arsitektur utama:
1. **Multi-Brand Isolation**: Middleware `ScopeBrand` dan Global Scopes pada model Eloquent memastikan data setiap brand terpisah secara aman.
2. **Dynamic Product Engine**: Skema produk dinamis tanpa migrasi database melalui relasi `ProductType` dan `ProductTypeField`.
3. **Kepatuhan UU PDP No. 27/2022**: Enkripsi AES-256 untuk data pribadi kontak (PII) serta pencatatan audit log immutable.

---

## Fitur Utama

- **Omnichannel Inbox & Kanban CRM**: Manajemen percakapan pelanggan lintas sesi WhatsApp dan form web dengan stage kualifikasi real-time.
- **Server-Side Conversion API (CAPI)**: Pengiriman sinyal event konversi server-side ke Meta Ads, Google Ads, dan TikTok Ads untuk mengatasi batasan cookie/ad-blocker.
- **Dynamic Landing Page & Checkout**: Pembuat landing page modular terintegrasi dengan Payment Gateway Duitku (Virtual Account, QRIS, E-Wallet).
- **Automation Rule Engine**: Mesin otomasi pemicu aksi (*Trigger-Condition-Action*) untuk auto-tagging, routing CS, dan broadcast follow-up.
- **Executive Analytics & ROAS Dashboard**: Perhitungan metrik akuisisi (CPL, CAC, ROAS) per kampanye iklan dan performa brand.

---

## Prasyarat Sistem

- PHP 8.3 atau lebih baru dengan ekstensi: `pdo`, `mbstring`, `openssl`, `curl`, `json`, `bcmath`, `tokenizer`, `xml`
- Composer 2.7+
- Node.js 20+ / 22+ & npm
- Basis Data MySQL atau SQLite

---

## Instalasi & Pengaturan Lokal

```bash
# 1. Pindah ke direktori fullstack
cd fullstack

# 2. Salin environment file
cp .env.example .env

# 3. Pasang dependensi PHP dan Node
composer install
npm install

# 4. Generate Application Encryption Key
php artisan key:generate

# 5. Jalankan migrasi dan seeder
php artisan migrate
php artisan db:seed

# 6. Jalankan dev server
php artisan serve --port=8000
# Pada terminal terpisah, jalankan Vite HMR:
npm run dev
```

Akses portal web melalui browser di: 👉 **[http://localhost:8000](http://localhost:8000)**

---

## Konfigurasi Variabel Lingkungan (.env)

| Variabel | Deskripsi | Default / Nilai Uji Coba |
|:---|:---|:---|
| `APP_URL` | URL basis aplikasi web | `http://localhost:8000` |
| `DB_CONNECTION` | Driver database (`mysql` atau `sqlite`) | `mysql` |
| `AI_SERVICE_URL` | Endpoint microservice AI FastAPI | `http://localhost:8001` |
| `AI_SERVICE_SECRET_KEY` | Token autentikasi internal ke microservice AI | `razen_ai_secret_random_token_98374827364` |
| `WA_GATEWAY_URL` | Endpoint gateway WhatsApp Baileys | `http://localhost:8002` |
| `WA_GATEWAY_API_KEY` | API Key autentikasi ke WhatsApp Gateway | `429683C4C977415CAAFCCE10F7D57E11` |
| `DUITKU_MERCHANT_CODE` | Kode merchant Duitku Payment Gateway | *Opsional untuk demo* |

---

## Perintah Pengembangan & Operasional

```bash
# Menjalankan queue worker untuk pemrosesan pesan dan webhook
php artisan queue:work

# Menjalankan scheduler otomasi background
php artisan schedule:work

# Membersihkan cache aplikasi
php artisan optimize:clear

# Build aset frontend produksi
npm run build
```

---

## Pengujian (Testing)

```bash
# Jalankan seluruh test suite unit & feature
php artisan test

# Jalankan test spesifik
php artisan test tests/Feature/LeadTest.php
```

---

## Dokumentasi Terkait

- [Arsitektur Sistem & Alur Data](../docs/01-architecture-and-flows.md)
- [Panduan Instalasi & Infrastruktur](../docs/02-installation-and-setup.md)
- [Skema Basis Data & ERD](../docs/03-database-schema.md)
- [Modul Inbound Marketing](../docs/04-modules-inbound.md)
- [Modul Chatbot & Inbox CS](../docs/06-chatbot-and-cs-pipeline.md)
