# 📋 Catatan Perubahan (Changelog)

Semua perubahan penting pada proyek **SPOT (Sistem Pemasaran Otomatis Terpadu)** akan dicatat dalam berkas ini.

Format penulisan berpedoman pada prinsip [Keep a Changelog](https://keepachangelog.com/id/1.0.0/), dan versi proyek mengikuti [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [Unreleased]

### Ditambahkan (Added)
- **Autentikasi & Keamanan Akun**:
  - Alur lupa kata sandi (*Forgot Password*) dan reset kata sandi (*Reset Password*) beserta notifikasi email (`ForgotPasswordController`, `ResetPasswordController`, `ResetPasswordNotification`) dan pengujian fitur (`PasswordResetTest`).
  - Perintah Artisan `2fa:reset` untuk mereset konfigurasi 2FA akun admin secara aman.
- **Lokalisasi Multi-Bahasa (ID / EN)**:
  - Komponen *Language Switcher* dan berkas terjemahan Bahasa Indonesia serta Bahasa Inggris untuk landing page, autentikasi, produk, dashboard, modul, formulir, lead, dan paginasi.
- **Redesign Website & UI Dashboard RazenFlow**:
  - Desain ulang halaman utama landing page, katalog produk, halaman detail produk, bagian CTA, mitra/ekosistem, sertifikasi, animasi *scroll reveal*, serta visualisasi *connected flow node*.
  - Dropdown notifikasi pada header dashboard serta modularisasi tampilan (*Blade partials*) untuk manajemen produk, pencarian & impor lead, permintaan penghapusan data, aturan otomasi, dan webhook keluar.
- **Lead Discovery Produksi**:
  - Provider pencarian prospek berbasis **Serper Places API** (`SerperPlacesProvider`) serta fallback data nyata **OpenStreetMap (OSM)** pada `GooglePlacesProvider`.
- **Integrasi Qdrant (`api/`)**:
  - Integrasi penuh Qdrant (*remote cluster* dan *local embedded*) untuk penyimpanan, pencarian, dan *scroll* dokumen vektor, pelaporan status `vector_db` pada endpoint `/health`, serta pengujian unit (`test_qdrant.py`).
- **Skrip Verifikasi UI**:
  - Penambahan skrip verifikasi otomatis (`fullstack/scripts/verify_*.mjs`) untuk tata letak landing page, katalog, detail produk, footer, alur login/reset password, dan widget chatbot.

### Diubah (Changed)
- **AI Microservice (`api/`)**:
  - Penghapusan seluruh *mock fallback* LLM pada layanan chat, riset, proposal, broadcast, OCR, segmentasi, dan landing builder agar seluruh respons menggunakan model LLM aktual, disertai pembaruan model default (`gemini/gemini-flash-lite-latest`) dan rantai fallback.
- **Dashboard & Manajemen Data (`fullstack/`)**:
  - Penyempurnaan UI/UX halaman login, detail brand, detail pengguna, varian produk, impor lead, serta tampilan filter dan modal lintas peran dashboard.
- **Konfigurasi Pengembangan & Dokumentasi**:
  - Pembaruan `Makefile` untuk dokumentasi port proxy Nginx (`:8990`, `:8991`, `:8992`) dan cakupan penghentian port pada perintah `make stop`.
  - Pengayaan `README.md` dengan diagram alur (*sequence diagram*), panduan Makefile, ringkasan variabel lingkungan, dan panduan *troubleshooting*.
  - Pembaruan tahun hak cipta pada berkas `LICENSE` menjadi `2026`.

### Diperbaiki (Fixed)
- **Stabilitas WhatsApp Gateway (`wa-service/` & Webhook)**:
  - Dukungan pemetaan JID berformat `@lid` (*LID JID mapping*) ke nomor telepon asli dan penerusan `target_jid` pada balasan pesan.
  - Deduplikasi koneksi sesi dan mekanisme *graceful shutdown* pada `wa-service`.
- **Hardening Proxy, Pembayaran & Email (`fullstack/`)**:
  - Konfigurasi *trusted proxies* dan pemaksaan skema HTTPS di balik reverse proxy.
  - Perbaikan penanganan galat pada integrasi payment gateway Duitku, validasi metrik LCP pada `LandingPageSpeedService`, serta perbaikan rendering template email pemasaran dan laporan terjadwal.
- **Interaksi Landing Page**:
  - Perbaikan animasi *scroll reveal* agar hanya diputar ulang saat menggulir ke bawah (*downward scroll*).

### Dihapus (Removed)
- Menghapus `MockB2BDirectoryProvider` yang telah digantikan oleh provider Serper Places dan fallback OSM.
- Membersihkan berkas aset gambar, CSS, JS, dan view Blade duplikat/tidak terpakai dari versi landing page dan login sebelumnya.
- Menghapus berkas sementara `PANDUAN_PEMBUATAN_README.Md`.

---

## [1.0.0] - 2024-11-20

### Ditambahkan (Added)
- **Arsitektur Monorepo**: Integrasi tiga service utama (`fullstack/` Laravel 13, `api/` FastAPI Python, dan `wa-service/` Node.js Baileys).
- **Core Multi-Brand & Dynamic Product**:
  - Isolasi data multi-brand dengan middleware scoping data.
  - Skema produk dinamis (`ProductType` dan `ProductTypeField`) tanpa migrasi database.
  - Role-Based Access Control (RBAC) 6 peran pengguna.
- **Jalur Inbound & Periklanan**:
  - Webhook handler untuk Meta Ads, Google Ads, dan TikTok Ads instant lead form.
  - Integrasi payment gateway Duitku (Virtual Account, QRIS, E-Wallet).
  - Server-Side Conversions API (CAPI) untuk Meta dan Google Ads.
- **Jalur Outbound & AI Microservice**:
  - Lead discovery otomatis via Serper API dan Google Places API.
  - AI Research Engine (FastAPI) untuk analisis ICP dan ekstraksi data prospek.
  - Generator Proposal PDF otomatis dengan kalkulasi RAB dinamis.
  - Broadcast multi-channel (WhatsApp & Email) berkecepatan teratur (*rate-limited*).
- **Omnichannel CS & Hybrid RAG**:
  - WhatsApp Gateway Baileys multi-device dengan hot-reload sesi.
  - Hybrid RAG Chatbot (Qdrant vector retrieval + BM25 keyword matching).
  - Guardrail anti-halusinasi harga dan smart handover ke CS manusia.
  - Dashboard analitik eksekutif (ROAS, CAC, CPL, performa agen CS).
- **Kepatuhan Regulasi**:
  - Modul kepatuhan UU PDP No. 27/2022 (pencatatan persetujuan/consent, hak hapus, hak ekspor, audit log).
