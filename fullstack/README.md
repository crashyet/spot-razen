# SPOT-RAZEN (RazenFlow) - Sistem Pemasaran & Operasional Penjualan Terpadu

> **Platform CRM, Riset Kebutuhan Prospek, dan Pipeline Penjualan Terpadu (Multi-Brand)**  
> Dikembangkan untuk **PT. Razen Smart Service**  
> **Arsitektur**: Monolith Fullstack Laravel (PHP 8.3+, Blade, Eloquent ORM, MySQL, Tailwind CSS)

---

## 📌 1. Apa Itu Sistem Ini?

**SPOT-RAZEN** (di antarmuka dikenal sebagai **RazenFlow**) adalah sistem operasional pemasaran dan penjualan terpadu (*Integrated Marketing & Sales Pipeline CRM*) berbasis multi-brand. Sistem ini dibangun untuk mengelola seluruh siklus hidup calon pelanggan (*lead lifecycle*) dari hulu ke hilir: mulai dari pengumpulan data prospek, pembersihan data duplikat, pelaksanaan riset kebutuhan terstruktur, peninjauan kelayakan, penyusunan proposal penawaran produk/layanan, distribusi tim sales, hingga pelacakan tahapan penjualan (*sales pipeline kanban*) dan evaluasi kepatuhan operasional.

### Masalah yang Diselesaikan:
1. **Fragmentasi Data Prospek**: Mengeliminasi duplikasi data dan ketidakteraturan sumber prospek melalui sistem validasi, deduplikasi (merge/unmerge), dan segmentasi terpusat.
2. **Ketiadaan Standardisasi Riset Kebutuhan**: Menghindari penawaran produk yang asal tebak dengan menyediakan *Template Riset Dinamis* dan kalkulasi *Skor Kecocokan Produk* berbasis pembobotan objektif.
3. **Pemisahan Antara Penawaran & Eksekusi Penjualan**: Menghubungkan pembuatan proposal penawaran (kuotasi/diskon/termin) langsung dengan papan tahapan penjualan (*Kanban Stage per Produk*).
4. **Multi-Brand Governance**: Memungkinkan pengelolaan beberapa unit bisnis/merek dalam satu payung platform dengan menjaga pemisahan hak akses, aset merek (*brand guidelines/assets*), dan template pemasaran yang patuh regulasi.
5. **Akuntabilitas & SLA CS/Sales**: Memantau waktu respons pertama (*first response SLA*) serta efektivitas konversi setiap staf sales.

---

## 🔄 2. Alur Kerja End-to-End Sistem (Workflow)

```mermaid
flowchart TD
    A[Data Prospek Masuk / Import Batch CSV] --> B[Deduplikasi & Validasi Data Prospek]
    B --> C[Pelaksanaan Riset Kebutuhan Prospek]
    C --> D[Kalkulasi Skor Kecocokan & Rekomendasi Produk]
    D --> E{Peninjauan Riset oleh Manajer}
    E -- Ditolak / Revisi --> C
    E -- Disetujui --> F[Penyusunan Proposal Solusi Penawaran]
    F --> G{Peninjauan Proposal oleh Manajer}
    G -- Disetujui & Assign Staf Sales --> H[Presentasi Proposal & Komunikasi Follow-up]
    H --> I[Papan Tahapan Penjualan / Kanban Pipeline]
    I --> J[Hasil Akhir: Menang / Kalah / Selesai]
    J --> K[Laporan Analitik Kinerja & Audit Log]
```

1. **Tahap 1 - Ingestion & Cleansing**: Staf Riset menginput atau mengimpor data prospek (batch CSV/XLSX), memverifikasi persetujuan (*consent*), dan menyelesaikan potensi data ganda (*duplicate merge*).
2. **Tahap 2 - Kualifikasi & Riset Prospek**: Staf Riset mengisi kuesioner kebutuhan prospek menggunakan template riset yang telah dikonfigurasi bobot penilaiannya.
3. **Tahap 3 - Approval Riset**: Manajer Pemasaran meninjau hasil analisis dan rekomendasi produk untuk memastikan prospek layak ditindaklanjuti.
4. **Tahap 4 - Proposal Solusi**: Staf CS/Sales membuat proposal penawaran resmi (rincian item, diskon, varian produk).
5. **Tahap 5 - Approval Proposal & Distribusi**: Manajer Pemasaran menyetujui proposal dan menugaskannya ke staf sales yang kompeten.
6. **Tahap 6 - Penjualan & Pipeline Tracking**: Staf Sales mempresentasikan penawaran, mencatat log komunikasi harian, serta memindahkan posisi prospek pada papan kanban tahapan penjualan (*pipeline stage*).
7. **Tahap 7 - Analisis & Kepatuhan**: Manajer memantau SLA respons staf, sementara Desainer & Super Admin menjaga kepatuhan konten pemasaran dan retensi data.

---

## 🛑 3. Batasan Scope Pengerjaan (Scope Boundary)

Bagian ini penting untuk dicatat: pengembangan pada repositori ini difokuskan pada **Core Fullstack Web Application**:

| DIKERJAKAN (In-Scope) | TIDAK DIKERJAKAN / PIHAK KETIGA (Out-of-Scope) |
|---|---|
| Arsitektur MVC Laravel & Routing | Integrasi AI / OpenAI / Auto-generative LLM prompts |
| Database Migration, Seeder & Relasi Eloquent (38 Models) | Payment Gateway API Eksternal (Duitku / Midtrans API runtime) |
| Antarmuka Blade, UI Components, Modal, Form & Tailwind CSS | WhatsApp Gateway microservice (Baileys Node.js bot) |
| Multi-Role Authorization & RBAC (5 Roles) | Webhook konsumsi pihak ketiga eksternal |
| Logika Bisnis, State Machine & Workflow Internal | Layanan infrastruktur komputasi eksternal |
| Fitur Import CSV/Excel, Validasi & Export Laporan | |

---

## 👥 4. Struktur Role & Modul Internal

Sistem memiliki 5 peran pengguna internal:

### 1. Super Admin (`super_admin`)
- **Manajemen Pengguna**: CRUD akun staf, penugasan role, assign brand, toggle status aktif.
- **Manajemen Multi-Brand**: CRUD entitas merek (identitas, warna aksen, email/nomor kontak resmi).
- **Tipe Produk Dinamis**: Konfigurasi tipe produk beserta atribut/custom field dinamis.
- **Audit Log Aktivitas**: Pencatatan audit komprehensif atas tindakan pengguna.
- **Daftar Pemblokiran Global**: Blacklist kontak bermasalah yang berlaku lintas seluruh brand.
- **Template Riset & Bobot Skor**: Pembuatan struktur pertanyaan riset dan bobot persentase penilaian kecocokan produk.
- **Pusat Kepatuhan & Retensi Data**: Pengaturan kebijakan pembersihan data lama dan eksekusi anonimisasi data.

### 2. Manajer Pemasaran (`manajer_pemasaran`)
- **Dashboard Manajerial**: Visualisasi metrik konversi prospek, pendapatan potensial, dan performa tim.
- **Katalog Produk & Varian/Paket**: Manajemen produk, harga, varian, dan paket bundling.
- **Manajemen Kampanye**: Perencanaan kampanye promosi, target segmentasi, dan status periode aktif.
- **Peninjauan Riset Prospek**: Approval hasil analisis kebutuhan prospek sebelum penawaran dibuat.
- **Peninjauan Proposal Solusi**: Approval dokumen proposal penawaran dan penugasan ke staf sales.
- **Konfigurasi Tahapan Penjualan**: Pengaturan nama tahap, urutan tahap (*reorder*), dan batas pipeline per produk.
- **Laporan Kinerja CS & Sales**: Rekapitulasi waktu respons staf (SLA) dan ekspor laporan berkala.

### 3. Staf Riset dan Data (`staf_riset_data`)
- **Data Perusahaan Klien**: Registrasi dan pemeliharaan profil perusahaan/lembaga prospek.
- **Manajemen Lead / Prospek**: CRUD prospek lengkap dengan identitas publik dan riwayat *consent*.
- **Batch Import Prospek**: Upload massal prospek via file CSV/XLSX dengan validasi error baris demi baris dan unduhan laporan kegagalan.
- **Deteksi & Penggabungan Duplikat**: Antarmuka komparasi data ganda untuk merge data, unmerge, atau ignore.
- **Segmentasi Prospek**: Pengelompokan prospek berbasis filter kriteria serta ekspor target segmen.
- **Riset Kebutuhan Prospek**: Formulir interaktif pengisian kuesioner riset, kalkulasi skor rekomendasi produk, dan pengajuan peninjauan.

### 4. Staf CS / Sales (`staf_cs_sales`)
- **Penyusunan Proposal Solusi**: Pembuatan draf penawaran produk/layanan (item, diskon, opsi bayar) baik per prospek maupun massal (*bulk proposal*).
- **Pelacakan Status Proposal**: Mengawal siklus proposal (Draft -> Diajukan -> Dipresentasikan -> Menang/Kalah).
- **Log Interaksi Komunikasi**: Pencatatan riwayat follow-up dan komunikasi manual dengan prospek.
- **Papan Tahapan Penjualan (Kanban)**: Memindahkan posisi prospek antar-tahap penjualan untuk setiap produk.
- **Pustaka Balasan Cepat (Quick Replies)**: Manajemen pesan template siap kirim untuk efisiensi komunikasi tim CS.
- **Distribusi Prospek**: Penerimaan penugasan prospek otomatis berdasarkan ketersediaan staf.

### 5. Desainer / Konten (`desainer_konten`)
- **Manajemen Aset Merek**: Upload, kategorisasi (logo, guideline, tipografi, banner), dan arsip aset visual.
- **Manajemen Template Pemasaran**: Pembuatan draf template copywriting dan materi promosi.
- **Riwayat Versi Template (Versioning)**: Pelacakan riwayat perubahan template dengan fitur komparasi dan *restore version*.
- **Peninjauan Kepatuhan Konten**: Pengecekan teks promosi terhadap aturan kepatuhan regulasi/klaim merek sebelum dipublikasikan.

---

## 🗄️ 5. Peta Model Database (38 Eloquent Models)

```
app/Models/
├── Pengguna & Keamanan: User, Brand, GlobalBlock, AuditLog, KebijakanRetensi
├── Prospek & Klien: Lead, LeadBusiness, LeadSource, LeadConsent, LeadDuplicate, Segment
├── Riset & Scoring: ProspectResearch, ResearchTemplate, ResearchTemplateQuestion,
│                     ResearchAnswer, ResearchNeed, ResearchProductRecommendation,
│                     ResearchReview, ResearchScoringWeight, ResearchSource
├── Produk & Penjualan: Product, ProductType, ProductTypeField, ProductVariant,
│                       ProductPipelineStage, ProductPipelineItem, Campaign, Order, Payment
├── Proposal & CS: SolutionProposal, SolutionProposalItem, SolutionProposalReview,
│                   ProspectInteraction, BalasanCepat
└── Aset & Template: BrandAsset, MarketingTemplate, MarketingTemplateVersion,
                     ContentComplianceReview
```

---

## 🛠️ 6. Kebutuhan Keahlian Teknis (All Required Skills)

Untuk melanjutkan dan mengembangkan sistem ini, keahlian teknis berikut adalah kompetensi inti yang digunakan:

1. **Laravel 11/12 Core Mastery**:
   - Routing arsitektur modular (`routes/web/*.php`).
   - Form Request Validation & Custom Validation Rules (misal validasi batch data).
   - Middleware & Policy-based Authorization (RBAC 5 roles).
   - Database Transactions (`DB::transaction`) untuk menjaga konsistensi state machine multi-tabel (terutama pada modul merge duplicate, submit riset, dan approval proposal).
2. **Eloquent ORM & Relational Modeling**:
   - Relasi kompleks: `hasMany`, `belongsTo`, `belongsToMany`, polymorphic relations, nested eager loading (`with(...)`) untuk mencegah masalah *N+1 queries*.
   - Mutators, Accessors, Model Scopes, dan Enums PHP 8.3 native.
3. **Blade UI & Frontend Components**:
   - Blade Components (`<x-...>`), component slots, reusable form inputs, sticky filter bar, tab navigasi, dan modal dialogs.
   - Tailwind CSS utility styling yang konsisten dengan palet warna brand (`#1D2F8C` primary navy, slate borders, emerald/amber badge states).
   - Vanilla JavaScript murni untuk dynamic forms (repeater field, stage move, copy-to-clipboard, filter auto-submit).
4. **Data Processing & Batch Operations**:
   - File parsing & chunk processing untuk impor data massal CSV/Excel tanpa membebani memory limit.
   - Dynamic query builders untuk fitur filter multidimensi dan ekspor data laporan.
5. **State Machine & Pipeline Architecture**:
   - Pemahaman transisi status berantai (Draft -> Submitted -> Reviewed -> Active/Rejected).
   - Logika sinkronisasi data antar modul (misal: Proposal menang otomatis memperbarui posisi prospek di pipeline penjualan).

---

## 📋 7. Panduan Prompt untuk Melanjutkan Percakapan di ChatGPT

Salin teks di bawah ini ke ChatGPT saat memulai sesi baru:

```text
Halo GPT, saya sedang mengembangkan aplikasi web fullstack bernama SPOT-RAZEN (RazenFlow) milik PT. Razen Smart Service.

Batasan penting tentang peran saya:
- Saya HANYA mengerjakan bagian Core Fullstack Laravel (Controller, Blade Views, Model Eloquent, Migration, Form Request, Middleware, Routing, dan Bisnis Logika Internal).
- Saya TIDAK mengerjakan modul AI, Payment Gateway Duitku, WhatsApp Baileys service, maupun integrasi API eksternal pihak ketiga.

Ringkasan Arsitektur Sistem:
1. Framework: PHP 8.3 / Laravel 11/12, Blade + Tailwind CSS, MySQL.
2. Terdapat 5 Role RBAC:
   - Super Admin: Pengguna, Multi-Brand, Tipe Produk Dinamis, Audit Log, Blocklist, Template Riset, Retensi Data.
   - Manajer Pemasaran: Dashboard Analitik, Master Produk & Varian, Kampanye, Approval Riset, Approval Proposal, Pengaturan Tahapan Pipeline, Laporan Kinerja CS & SLA.
   - Staf Riset dan Data: Data Perusahaan Klien, Lead CRUD, Batch Import CSV/XLSX, Deduplikasi Data (Merge/Unmerge), Segmentasi, Pelaksanaan Riset & Scoring Kebutuhan Prospek.
   - Staf CS / Sales: Pembuatan Proposal Solusi (Single/Massal), Presentasi & Status Hasil Proposal, Log Interaksi Komunikasi, Papan Kanban Tahapan Penjualan, Pustaka Balasan Cepat.
   - Desainer / Konten: Manajemen Aset Merek, Template Pemasaran, Versi Template (Versioning & Restore), Peninjauan Kepatuhan Konten.
3. Alur Kerja Inti:
   Lead -> Deduplikasi -> Riset Kebutuhan -> Review Manajer -> Pembuatan Proposal -> Review & Assign Sales -> Pipeline Penjualan -> Closing & Analitik.

Tolong bantu saya melanjutkan pengerjaan proyek ini dengan selalu mematuhi batasan di atas dan berfokus murni pada solusi Fullstack Laravel/Blade/Eloquent.
```
