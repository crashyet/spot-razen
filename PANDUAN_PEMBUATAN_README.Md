Bertindaklah sebagai Principal Developer Advocate dan Staff Software Architect. Tugasmu adalah menganalisis seluruh codebase dalam repository proyek **SPOT — Sistem Pemasaran Otomatis Terpadu** (`fullstack/`, `api/`, `wa-service/`, dan `Makefile`) secara menyeluruh, lalu menyusun paket dokumentasi repositori GitHub standar industri yang rapi, akurat, dan siap dipublikasikan.

**ATURAN WAJIB:**
- Baca struktur direktori, file konfigurasi (`composer.json`, `package.json`, `requirements.txt`/`pyproject.toml`, `.env.example`, `Makefile`, Docker/Nginx), routing, middleware/RBAC, controller/service, skema database, queue worker, dan webhook terlebih dahulu.
- Dokumentasikan hanya fitur, endpoint, dan konfigurasi yang benar-benar ada di kode.
- **Jangan** menuliskan persentase progres sprint, label status pengembangan (`Implemented`/`In Progress`), atau tautan gambar/screenshot yang file-nya belum ada di repository.
- Gunakan hak cipta **PT. Razen Smart Service** (jangan mencantumkan lisensi MIT/open-source publik kecuali file `LICENSE` MIT memang ada di repo).

Buatlah struktur dokumentasi lengkap berikut:

---

### 1. Root `README.md` (Landing Page Repositori — Ringkas & Scannable, Maks. 280 Baris)
Susun `README.md` agar pembaca langsung memahami sistem dalam 30 detik:
1. **Header & Badges (`<div align="center">`)**:
   - Judul `# SPOT — Sistem Pemasaran Otomatis Terpadu` + deskripsi satu kalimat tajam.
   - 5–6 *Shields.io badges* (`flat-square`) yang relevan dengan stack aktual (Laravel, PHP, FastAPI, Python, Node.js, Baileys, Qdrant).
   - Quick links: `Arsitektur` · `Fitur Utama` · `Tech Stack` · `Quick Start` · `Dokumentasi Lengkap`.
2. **Sekilas Proyek & Arsitektur Sistem**:
   - Penjelasan ringkas masalah yang diselesaikan dan arsitektur monorepo terdistribusi 3-service (`fullstack/`, `api/`, `wa-service/`), beserta 3 pilar desainnya (**Multi-Brand Data Isolation**, **Dynamic Product Engine**, dan **Kepatuhan Privasi UU PDP No. 27/2022**).
   - **Satu diagram Mermaid** (`flowchart`) yang bersih menggambarkan alur dari hulu (Jalur Inbound Ads & Jalur Outbound Discovery) menuju pemrosesan (AI Microservice & WhatsApp Gateway) hingga hilir (Omnichannel Inbox CS, Kanban Pipeline, Checkout Payment Gateway, dan Dashboard ROAS).
3. **Fitur Utama**:
   - Ringkasan kapabilitas dalam 4 kelompok padat:
     - **Core Multi-Brand & Dynamic Product Engine**
     - **Jalur Iklan Berbayar (Inbound & Server-Side CAPI)**
     - **Jalur Jemput Bola (Outbound Discovery, AI Research, Proposal PDF & Broadcast)**
     - **Omnichannel CS, Hybrid RAG Chatbot & Executive Analytics**
4. **Tech Stack & Struktur Monorepo**:
   - Tree view folder utama beserta tabel spesifikasi port, bahasa/framework, dan tanggung jawab tiap service.
5. **Prasyarat & Quick Start**:
   - Daftar prasyarat sistem dan langkah copy-paste berurutan (`git clone`, copy `.env.example`, `make install`, `make migrate`, `make seed`, `make dev-all`), URL akses lokal, serta tabel akun demo bawaan.
6. **Ringkasan Variabel Lingkungan (`.env`)**:
   - Tabel variabel `.env` inti dari ketiga service (disertai tautan ke rincian lengkap di `docs/02-installation-and-setup.md`).
7. **Dokumentasi Teknis (`docs/`) & Tata Kelola**:
   - Tabel navigasi ke seluruh berkas di folder `docs/`.
   - Tautan ke `CONTRIBUTING.md`, `SECURITY.md`, `CODE_OF_CONDUCT.md`, dan `CHANGELOG.md`.

---

### BAGIAN 2: Dokumentasi Teknis Mendalam di Folder `docs/`
Buat file-file Markdown berikut di dalam `docs/`. Setiap file wajib diawali breadcrumb navigasi `[← Kembali ke README](../README.md) | [Daftar Isi](./README.md)` dan memanfaatkan GitHub Markdown alerts (`> [!NOTE]`, `> [!TIP]`, `> [!WARNING]`, `> [!CAUTION]`):

1. **`docs/README.md` (Documentation Hub / Index)**
   - Halaman indeks dokumentasi dengan pembagian jalur baca (*Learning Paths*): untuk **Developer / Kontributor**, **DevOps / SysAdmin**, dan **Tim Operasional / QA**.

2. **`docs/01-architecture-and-flows.md` (Arsitektur Sistem & Alur Data)**
   - Desain arsitektur Multi-Brand (isolasi tenant/brand) dan Dynamic Product Schema.
   - Diagram **Mermaid** (Sequence & Flowchart) untuk:
     - Alur Inbound (Meta/Google/TikTok Ads → UTM/ClickID → Landing Page → Chatbot/Checkout → Server-Side CAPI).
     - Alur Outbound (Lead Discovery → Deduplikasi & Consent Check → AI Research → Generator Proposal PDF → Multi-Channel Broadcast).
     - Alur Chatbot AI RAG & Human Handover ke CS.
   - Arsitektur Queue Worker, Scheduler, dan Retry Mechanism.

3. **`docs/02-installation-and-setup.md` (Instalasi, Konfigurasi `.env`, & Infrastruktur)**
   - Prasyarat sistem dan panduan instalasi lokal (Native maupun Docker jika ada).
   - Tabel referensi lengkap **seluruh variabel `.env`** (nama variabel, deskripsi, contoh nilai, status wajib/opsional).
   - Panduan konfigurasi integrasi eksternal (WhatsApp Cloud API/BSP, Meta/Google/TikTok Ads OAuth & Pixel, SMTP + SPF/DKIM/DMARC, Payment Gateway, LLM Provider, Google Places API).

4. **`docs/03-database-schema.md` (Skema Database & Model Data)**
   - Diagram **Mermaid `erDiagram`** lengkap untuk seluruh entitas (`Brand`, `Product`, `ProductVariant`, `Campaign`, `Lead`, `Consent`, `Segment`, `Research`, `Proposal`, `Conversation`, `Order`, `Payment`, `AdSpend`, `User/Role`, `AuditLog`).
   - Penjelasan detail tabel, relasi, index, dan cara sistem menangani field dinamis per tipe produk.

5. **`docs/04-modules-inbound.md` (Modul Jalur Iklan / Inbound)**
   - Bedah kode dan referensi file untuk: Master Produk & Aturan Klaim (`MP`), Landing Page Builder & Checkout (`LP`), Integrasi Ads & Server-Side CAPI (`AD`), serta Pesanan & Payment Gateway Webhook (`OP`).

6. **`docs/05-modules-outbound.md` (Modul Jalur Jemput Bola / Outbound)**
   - Bedah kode dan referensi file untuk: Penemuan Lead & Deduplikasi (`LD`), Segmentasi & Validasi (`SG`), AI Research Berbukti vs Asumsi (`RS`), Generator Proposal PDF & Kalkulasi RAB (`PR`), serta Broadcast WA/Email dengan Rate Limiting & Warming (`BC`).

7. **`docs/06-chatbot-and-cs-pipeline.md` (Chatbot AI, Inbox CS, & Analitik)**
   - Bedah kode dan referensi file untuk: RAG Chatbot & Guardrail Anti-Halusinasi (`CB`), Omnichannel Inbox, Auto Lead Scoring, & Kanban Pipeline (`CS`), serta Dashboard CPL/CAC/ROAS (`DB`).

8. **`docs/07-api-and-webhooks.md` (Referensi REST API & Webhook)**
   - Autentikasi, rate limiting, daftar endpoint internal/eksternal, serta spesifikasi **Incoming & Outgoing Webhooks** (WhatsApp, Payment Gateway, Lead Ads, Tracking Proposal) lengkap dengan contoh JSON payload dan verifikasi signature.

9. **`docs/08-security-compliance-and-ops.md` (Keamanan, Kepatuhan UU PDP, & Operasional)**
   - Implementasi RBAC 6 peran dan isolasi data multi-brand.
   - Mekanisme kepatuhan **UU No. 27 Tahun 2022 (UU PDP)**: pencatatan bukti *consent*, hak hapus/anonimisasi data, kebijakan retensi, dan immutable Audit Log.
   - Prosedur backup, disaster recovery, monitoring, dan deployment production.

10. **`docs/09-workflow-and-risk-mitigation.md` (Workflow Engine & Mitigasi Risiko Teknis)**
    - Cara kerja mesin otomasi visual (*Trigger → Condition → Action*).
    - Implementasi teknis mitigasi risiko sistem (anti-halusinasi harga/diskon, perlindungan reputasi nomor WA & domain email, serta abstraksi connector pihak ketiga).

11. **`docs/10-user-guide-and-traceability.md` (Panduan Peran & SRS Traceability Matrix)**
    - Ringkasan alur kerja (SOP) untuk ke-6 aktor pengguna sistem.
    - Tabel **Traceability Matrix** yang memetakan kode kebutuhan (`MP-01` s/d `AK-10`) ke file implementasi aktual di codebase.
---

### 3. Berkas Tata Kelola & Template GitHub (Root & `.github/`)
1. **`CONTRIBUTING.md`**: Alur branching Git Flow, standar pesan commit (*Conventional Commits*), perintah linting & automated testing sebelum PR, dan checklist pengajuan PR.
2. **`SECURITY.md`**: Tabel versi yang didukung, kebijakan *responsible disclosure* (pelaporan privat kerentanan keamanan & data pribadi), serta SLA waktu respons tim.
3. **`CODE_OF_CONDUCT.md`**: Standar etika kolaborasi dan perilaku profesional kontributor.
4. **`CHANGELOG.md`**: Catatan versi rilis fitur dalam format *Keep a Changelog*.
5. **`.github/PULL_REQUEST_TEMPLATE.md`** & **`.github/ISSUE_TEMPLATE/`** (`bug_report.yml` dan `feature_request.yml`).

---

### ATURAN PENULISAN:
- Gunakan bahasa Indonesia yang teknis, lugas, dan profesional (istilah engineering standar tetap dalam bahasa Inggris).
- Kerjakan secara menyeluruh tanpa memotong isi file menggunakan placeholder seperti `// tulis sisanya di sini`.