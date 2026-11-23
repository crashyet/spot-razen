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

**[Hub Dokumentasi](docs/README.md) · [Mulai Cepat](#instalasi--quick-start-5-menit) · [Mengapa SPOT?](#mengapa-spot-solusi-vs-cara-lama) · [Arsitektur](#arsitektur-sistem--topologi-monorepo) · [Fitur Utama](#fitur-unggulan) · [FAQ](#pertanyaan-sering-diajukan-faq)**

</div>

---

## Daftar Isi
1. [Mengapa SPOT? (Solusi vs Cara Lama)](#mengapa-spot-solusi-vs-cara-lama)
2. [Sekilas Platform](#sekilas-platform)
3. [Arsitektur Sistem & Topologi Monorepo](#arsitektur-sistem--topologi-monorepo)
4. [Fitur Unggulan](#fitur-unggulan)
   - [A. Inbound Marketing & Server-Side Tracking](#1-inbound-marketing--server-side-attribution)
   - [B. Outbound AI Lead Hunter & Proposal Engine](#2-outbound-ai-lead-hunter--proposal-engine)
   - [C. Omnichannel CS & Hybrid RAG Chatbot](#3-omnichannel-cs--hybrid-rag-chatbot)
   - [D. Dynamic Product Catalog (Zero-Migration)](#4-dynamic-product-catalog-zero-migration)
   - [E. Kepatuhan Privasi Data (UU PDP No. 27/2022)](#5-kepatuhan-privasi-data-uu-pdp-no-272022)
5. [Perbandingan: SPOT vs Ekosistem Konvensional](#perbandingan-spot-vs-ekosistem-konvensional)
6. [Instalasi & Quick Start (5 Menit)](#instalasi--quick-start-5-menit)
7. [Kredensial Akun Demo & Matriks Port](#kredensial-akun-demo--matriks-port)
8. [Struktur Kode & Pembagian Tanggung Jawab](#struktur-kode-monorepo)
9. [Dokumentasi Lengkap (Folder docs/)](#indeks-dokumentasi-lengkap-docs)
10. [Panduan Mengatasi Masalah (Troubleshooting)](#panduan-mengatasi-masalah-troubleshooting)
11. [Pertanyaan Sering Diajukan (FAQ)](#pertanyaan-sering-diajukan-faq)
12. [Tata Kelola & Kontribusi](#tata-kelola-repositori--kontribusi)
13. [Lisensi](#lisensi--hak-cipta)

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

## Sekilas Platform

**SPOT (Sistem Pemasaran Otomatis Terpadu)** adalah enterprise-grade marketing automation platform yang dirancang khusus untuk memfasilitasi bisnis multi-brand. Sistem ini menggabungkan:
1. **Core Backend & UI Portal (`fullstack/`)** bertenaga Laravel 13, Tailwind CSS v4, dan Vite 6.
2. **AI Intelligence Microservice (`api/`)** berbasis FastAPI Python dengan integrasi LLM (Gemini, OpenAI, Claude) dan Qdrant Vector Search.
3. **WhatsApp Multi-Device Gateway (`wa-service/`)** berbasis Node.js TypeScript dan Baileys socket engine.

Dengan SPOT, satu organisasi dapat mengelola puluhan brand, kampanye iklan, dan lini produk secara terisolasi namun terpusat dalam satu dasbor eksekutif.

### Tiga Pilar Desain Utama:
- **Multi-Brand Data Isolation** — Setiap brand memiliki isolasi data penuh pada level query dan middleware, memungkinkan satu instance melayani beberapa brand secara aman.
- **Dynamic Product Engine** — Skema produk sepenuhnya dinamis berbasis `ProductType` + `ProductTypeField`, tanpa perlu migrasi database untuk menambah tipe produk baru.
- **Kepatuhan Privasi UU PDP No. 27/2022** — Mekanisme pencatatan consent, hak hapus/anonimisasi data, kebijakan retensi, dan immutable Audit Log tertanam di lapisan domain.

---

## Arsitektur Sistem & Topologi Monorepo

Sistem dibangun menggunakan paradigma **Distributed Monorepo** dengan pemisahan beban komputasi yang jelas:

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
- **Enkripsi Data Sensitif:** Nomor WhatsApp dan email pengguna terenkripsi pada level database.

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

## Instalasi & Quick Start (5 Menit)

### Prasyarat Sistem
- **PHP** `>= 8.3` dengan Composer `>= 2.7`
- **Node.js** `>= 22.x` & **npm** `>= 10.x`
- **Python** `>= 3.11` dengan modul `venv`
- **SQLite3** atau **MySQL** `>= 8.0`
- **Git** `>= 2.30`

---

### Alur Instalasi Menggunakan Makefile (Rekomendasi)

```bash
# 1. Kloning repositori proyek
git clone https://github.com/crashyet/spot-razen.git
cd spot-razen

# 2. Siapkan file konfigurasi lingkungan (.env)
cp fullstack/.env.example fullstack/.env
cp api/.env.example api/.env
cp wa-service/.env.example wa-service/.env

# 3. Pasang semua dependensi secara otomatis (Composer, npm, Python venv)
make install

# 4. Buat kunci enkripsi aplikasi Laravel
cd fullstack && php artisan key:generate && cd ..

# 5. Jalankan migrasi tabel basis data
make migrate

# 6. Masukkan data seeder pengujian awal (Role, Akun Demo, Katalog Contoh)
make seed

# 7. Jalankan seluruh layanan sekaligus dalam satu perintah
make dev-all
```

---

## Kredensial Akun Demo & Matriks Port

Setelah `make dev-all` aktif, seluruh layanan dapat diakses melalui browser:

| Layanan | Alamat URL | Keterangan |
|:---|:---|:---|
| **Portal Web & Dasbor Utama** | [`http://localhost:8000`](http://localhost:8000) | Antarmuka pengguna, staf, dan admin |
| **Dokumentasi REST API AI** | [`http://localhost:8001/docs`](http://localhost:8001/docs) | Swagger UI interaktif microservice FastAPI |
| **WhatsApp Gateway Service** | [`http://localhost:8002`](http://localhost:8002) | Endpoint koneksi Baileys WhatsApp socket |
| **Vite Dev Server** | [`http://localhost:5173`](http://localhost:5173) | Hot Module Replacement (HMR) styling |

### Akun Uji Coba Bawaan:
> [!NOTE]
> Akun di bawah ini otomatis dibuat saat menjalankan `make seed` melalui `UserRoleSeeder`.

| Peran Pengguna | Email Default | Akses Menu Utama |
|:---|:---|:---|
| **Super Admin** | `superadmin@razen.co.id` | Pengaturan sistem, audit log, manajemen brand & user |
| **Manajer Pemasaran** | `manajer@razen.co.id` | Dasbor ROAS, konfigurasi kampanye iklan, rule engine |
| **Staf CS & Sales** | `cs@razen.co.id` | Omnichannel inbox, kualifikasi prospek, kanban CRM |
| **Staf Riset & Data** | `riset@razen.co.id` | Lead discovery Serper/Places, verifikasi data riset AI |
| **Desainer Konten** | `desainer@razen.co.id` | Katalog produk dinamis, template proposal, aset visual |

---

## Struktur Kode Monorepo

```text
spot-razen/
├── fullstack/                  # CORE SERVICE: Laravel 13 (PHP 8.3+) + Vite (lihat fullstack/README.md)
│   ├── app/Http/Controllers/   # Controller terpisah per peran (SuperAdmin, MP, CS, dll.)
│   ├── app/Models/             # 50+ Model Eloquent (Brand, Lead, Product, dll.)
│   ├── app/Services/           # Service Layer (Duitku, AI, Broadcast, Compliance)
│   ├── database/migrations/    # 72+ file migrasi skema terpadu
│   └── resources/views/        # Blade UI (Landing, Dashboard, Partials, Emails)
│
├── api/                        # AI SERVICE: FastAPI Python 3.11+ (lihat api/README.md)
│   ├── app/api/v1/             # Endpoint REST API (Research, RAG, Proposal, Compliance)
│   ├── app/services/           # Engine RAG (Qdrant), ICP Scorer, Narrative Synthesizer
│   └── requirements.txt        # Dependensi Python (LiteLLM, Pydantic v2, Qdrant)
│
├── wa-service/                 # WHATSAPP SERVICE: Node.js 22 + TypeScript (lihat wa-service/README.md)
│   ├── src/server.ts           # Server Express + Manajemen Sesi Baileys Multi-Device
│   └── package.json            # Dependensi Baileys & Socket handler
│
├── docs/                       # DOKUMENTASI TEKNIS (10 Bab Lengkap + Reading Path)
│   └── DOCUMENTATION_STYLE_GUIDE.md # Standar Penulisan & Formatting Dokumen Teknis
├── .github/                    # TEMPLATE KOMUNITAS (Issue Bug/Feature & Checklist PR)
├── Makefile                    # Task Runner Perintah Operasional
├── CLAUDE.md                   # Panduan AI Coding Assistant & Orchestrasi
├── CHANGELOG.md                # Riwayat Versi Proyek
├── CONTRIBUTING.md             # Panduan Kontribusi Pengembang
├── SECURITY.md                 # Kebijakan Keamanan & UU PDP
├── CODE_OF_CONDUCT.md          # Pedoman Etika Komunitas
└── LICENSE                     # Lisensi Perangkat Lunak
```

- **[Panduan Lengkap Fullstack (Laravel)](fullstack/README.md)**: Konfigurasi Eloquent, UI Blade, dan antarmuka web.
- **[Panduan AI Microservice (FastAPI)](api/README.md)**: Setup Python, Qdrant, LiteLLM, dan endpoint AI.
- **[Panduan WhatsApp Gateway (Baileys)](wa-service/README.md)**: Setup koneksi nomor WA, webhook, dan anti-ban jitter.
- **[Panduan AI Assistant (CLAUDE.md)](CLAUDE.md)**: Referensi perintah dan instruksi arsitektur untuk agen AI.

---

## Indeks Dokumentasi Lengkap (`docs/`)

Setiap komponen SPOT didokumentasikan secara mendalam pada direktori [`docs/`](docs/):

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

Berikut adalah daftar kendala yang sering ditemui selama pengembangan dan solusinya:

| Gejala Masalah | Penyebab Umum | Langkah Solusi Cepat |
|:---|:---|:---|
| **Port 8000 / 8001 / 8002 bentrok** | Proses service sebelumnya masih berjalan di background | Jalankan `make stop` di root project untuk membersihkan port. |
| **"No application encryption key specified"** | File `fullstack/.env` belum memiliki `APP_KEY` | Jalankan `cd fullstack && php artisan key:generate`. |
| **Gagal migrasi database (`SQLSTATE` error)** | Koneksi MySQL belum aktif atau file `.env` belum sesuai | Pastikan daemon MySQL aktif, atau set `DB_CONNECTION=sqlite` di `fullstack/.env`. |
| **WhatsApp Gateway terputus / QR expired** | Sesi WhatsApp di ponsel terputus atau sesi korup | Hapus sesi lama dengan `rm -rf wa-service/sessions/*` lalu jalankan kembali `make dev-wa`. |
| **Microservice AI Connection Refused (8001)** | Virtual environment Python belum terpasang atau service mati | Jalankan `make dev-api` dan pastikan dependensi terpasang via `make install-api`. |
| **Error `401 Unauthorized` dari AI Service** | `AI_SERVICE_SECRET_KEY` tidak cocok | Samakan nilai `AI_SERVICE_SECRET_KEY` di `fullstack/.env` dan `api/.env`. |
| **Tampilan CSS/JS berantakan pada browser** | Vite Dev Server HMR belum dijalankan | Jalankan `make dev-vite` atau gunakan perintah menyeluruh `make dev-all`. |

---

## Pertanyaan Sering Diajukan (FAQ)

<details>
<summary><strong>Apakah integrasi WhatsApp memerlukan nomor resmi WhatsApp Business API (BSP)?</strong></summary>
<br/>
Tidak wajib. SPOT menggunakan gateway berbasis <strong>Baileys Multi-Device</strong>, sehingga Anda dapat menggunakan nomor WhatsApp standar atau WhatsApp Business biasa dengan memindai kode QR. Hal ini menghilangkan biaya bulanan per-template yang biasanya dikenakan oleh WhatsApp BSP resmi. Sistem juga telah dilengkapi pengatur jeda acak (*jitter*) dan jadwal pemanasan nomor untuk mencegah pemblokiran.
</details>

<details>
<summary><strong>Bagaimana cara kerja jaminan Anti-Halusinasi Harga pada Chatbot?</strong></summary>
<br/>
Sistem menggunakan pendekatan <em>Zero-Price Hallucination</em> bertingkat:
1. <strong>Retriever Filter:</strong> Model LLM hanya diberikan konteks data dari katalog harga produk yang berstatus aktif di database.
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
  <strong>(c) 2024 PT. Razen Smart Service. Hak cipta dilindungi undang-undang.</strong>
  <br/>
  <em>Membangun ekosistem pemasaran otomatis cerdas, terukur, dan aman untuk era digital.</em>
  <br/><br/>
  <a href="#autonomous-end-to-end-marketing--sales-operations-engine">Kembali ke Atas</a>
</div>
