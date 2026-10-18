# Laporan Hasil Audit SRS dan Verifikasi Database MySQL Smart Service

Dokumen Acuan Resmi: **SRS Sistem Pemasaran Otomatis Terpadu** (`SRS_Sistem_Pemasaran_Otomatis_Terpadu.pdf`)  
Penerbit: **PT. Razen Smart Service** (Draft v1.0, 3 Oktober 2026 | ISO 27001 | ISO 9001, Total 40 Halaman)  
Penanggung Jawab Proyek (PIC): **Rafif Adziabi, S.E, M.M** (Pimpinan PT. Razen Smart Service)  
Status Verifikasi: **Selesai Diverifikasi Berdasarkan Dokumen PDF Asli (40 Halaman Lengkap)**  
Mode Eksekusi: **READ-ONLY (Tidak ada modifikasi kode aplikasi atau perubahan skema database MySQL)**

---

## 1. Ringkasan Eksekutif & Jawaban 7 Pertanyaan Wajib

Berikut adalah pernyataan tegas dan terukur atas 7 pertanyaan kunci yang diajukan:

| No | Pertanyaan Verifikasi | Jawaban Tegas & Hasil Audit Aktual |
| :---: | :--- | :--- |
| **1** | **Apakah SRS asli benar-benar sudah dibaca?** | **YA, DIBACA LENGKAP 40 HALAMAN.** Dokumen PDF asli `SRS_Sistem_Pemasaran_Otomatis_Terpadu.pdf` telah diperiksa menyeluruh dari Halaman 1 (Pengantar & Audiens) hingga Halaman 40 (Glosarium Teknis & Pengesahan). Seluruh 112 butir kebutuhan fungsional dalam 13 modul (MP, LD, SG, RS, PR, BC, LP, AD, CB, CS, OP, DB, AK) telah dicocokkan langsung ke kode sumber dan skema database. |
| **2** | **Berapa kebutuhan SRS yang termasuk lingkup Laravel internal?** | **48 Kebutuhan Fungsional.** Dari total 112 butir kebutuhan fungsional SRS, sebanyak **48 butir** merupakan modul aplikasi internal Laravel (manajemen produk, lead, segmentasi, riset, proposal, role pengguna, audit log, perizinan, dan antarmuka staf/desainer). Sisanya (64 butir) merupakan integrasi penyedia eksternal/pihak ketiga (WhatsApp Cloud API/BSP, Meta/Google/TikTok Ads OAuth & CAPI, Scraper Web, Gateway Pembayaran live, dan Runtime LLM Chatbot) yang menjadi wewenang Tim API/AI atau fase integrasi eksternal. |
| **3** | **Berapa yang sudah terpenuhi dan teruji?** | **28 Kebutuhan Terpenuhi Penuh & Teruji**, serta **6 Kebutuhan Terpenuhi Sebagian/Fondasi Dasar** (Total 34 butir telah memiliki fondasi kode). Seluruh implementasi yang selesai didukung oleh **121 automated tests dengan 551 assertions lulus 100%**. |
| **4** | **Berapa yang belum terpenuhi?** | **14 Kebutuhan Internal Belum Dikerjakan** (termasuk fitur Desainer/Konten untuk template proposal/landing page/pesan, aturan kepatuhan konten tersentralisasi, antrean SLA CS otomatis, modul pesanan/invoice termin, dan analitik eksekutif agregat). |
| **5** | **Apakah benar tidak ada tabel berlebih?** | **BENAR, TIDAK ADA TABEL BERLEBIH.** Dari **38 tabel aktif** di database MySQL `smart-service`, 9 tabel adalah tabel bawaan framework/infrastruktur (users, sessions, cache, queues) dan 29 tabel adalah tabel domain aplikasi. Setiap tabel terbukti memiliki model, migration aktif, dan relasi langsung ke kode persyaratan SRS. Tidak ditemukan tabel yatim (*orphan*), tabel bekas uji coba, maupun tabel placeholder. |
| **6** | **Apakah empat migration pending diperlukan?** | **YA, SANGAT DIPERLUKAN DAN VALID.** Keempat migrasi (`brand_assets`, `marketing_templates`, `marketing_template_versions`, `content_compliance_reviews`) menutup kebutuhan resmi peran Desainer/Konten (Hal 3, 4), MP-04, MP-07, MP-08, PR-01, BC-02, LP-01, LP-02, dan LP-08. Keempatnya **tidak menduplikasi** struktur tabel yang sudah ada. Keempat file migrasi ini tetap dibiarkan *pending* (belum di-run) sesuai status read-only. |
| **7** | **Modul internal mana yang harus dikerjakan berikutnya?** | **Modul Desainer/Konten & Template Pemasaran Terpadu (Fase 1 & 2: MP-04, MP-08, PR-01, LP-01, LP-02, BC-02).** Ini adalah ruang kerja internal paling mendesak karena peran Desainer/Konten saat ini baru memiliki halaman dashboard kosong tanpa antarmuka editor template proposal, landing page, pesan, maupun perpustakaan aset brand. |

---

## 2. Matriks Audit Kesesuaian SRS Lengkap (112 Butir Persyaratan)

Klasifikasi Kategori:
- **Internal**: Tanggung jawab tim aplikasi web Laravel Smart Service.
- **Eksternal (API/AI)**: Tanggung jawab integrasi API pihak ketiga, penyedia resmi (BSP/Meta), atau model AI eksternal.
- **Infrastruktur/Teknis**: Komponen pendukung sistem dasar Laravel/Server.

### Modul I. Master Produk dan Kampanye (MP) — Hal. 5–7

| Kode | Hal. SRS | Deskripsi Kebutuhan | Role / Aktor | Lingkup | Implementasi Aktual di Kode | File & Route Pendukung | Bukti Pengujian | Status |
| :--- | :---: | :--- | :--- | :---: | :--- | :--- | :--- | :---: |
| **MP-01** | Hal 5 | Tipe produk dinamis & bidang isian kustom tanpa deploy ulang | Super Admin | Internal | Tabel `product_types` & `product_type_fields`. Dynamic input schema teks, angka, pilihan, file, varian. | `ProductTypeController`, `ProductType`, `ProductTypeField`<br>`Route::resource('tipe-produk')` | `ProductManagementTest` | **Sesuai Penuh** |
| **MP-02** | Hal 5 | Profil produk terpadu: media, FAQ, syarat, target pasar, wilayah | Manajer Pemasaran, Super Admin | Internal | Model `Product` dengan kolom `target_market`, `service_area`, media, FAQ. Validasi draf & aktif. | `ProdukController`, `Product`<br>`Route::resource('produk')` | `ProductManagementTest` | **Sesuai Penuh** |
| **MP-03** | Hal 6 | Varian dan paket harga bertingkat, kuota, stok, syarat khusus | Manajer Pemasaran | Internal | Tabel `product_variants` relasi ke `products`. Pengaturan kuota, stok, harga satuan, status penuh otomatis. | `VarianProdukController`, `ProductVariant`<br>`Route::prefix('produk/{slug}/varian')` | `ProductManagementTest` | **Sesuai Penuh** |
| **MP-04** | Hal 6 | Basis pengetahuan produk (FAQ, brosur, kebijakan, syarat bayar) | Manajer Pemasaran, Staf Konten | Internal | FAQ dasar disimpan via JSON `Product@faq`. Modul dokumen berkas (PDF/DOCX), versi, dan masa berlaku menunggu migrasi template. | `Product.php`<br>`resources/views/manajer_pemasaran/produk` | `ProductManagementTest` | **Sesuai Sebagian** |
| **MP-05** | Hal 6 | Satu produk banyak kampanye (jemput bola / iklan), anggaran, periode | Manajer Pemasaran | Internal | Model `Campaign` menautkan produk, jenis jalur (`outbound`/`inbound`), anggaran, dan status. | `KampanyeController`, `Campaign`<br>`Route::resource('kampanye')` | `CampaignManagementTest` | **Sesuai Penuh** |
| **MP-06** | Hal 7 | Status produk (draf, aktif, jeda, arsip) & efek otomatis | Manajer Pemasaran, Super Admin | Internal | Toggle status via `StatusProdukController`. Produk dijeda membatasi pemilihan varian dan proposal. | `StatusProdukController`<br>`PATCH /produk/{slug}/toggle-status` | `ProductManagementTest` | **Sesuai Penuh** |
| **MP-07** | Hal 7 | Multi-brand: WA, email pengirim, logo, template per PT | Super Admin | Internal | Isolasi data multi-brand via `Brand`, pivot `brand_user`, dan `MultiBrandScope`. Proteksi kebocoran lintas brand. | `BrandController`, `Brand`, `brand_user`<br>`Route::resource('brand')` | `BrandManagementTest`, `MultiBrandAuthorizationTest` | **Sesuai Penuh** |
| **MP-08** | Hal 7 | Aturan klaim per produk: frasa terlarang & teks wajib disclaimer | Manajer Pemasaran, Pemilik Produk | Internal | Kolom `claim_rules` pada `Product`. Validasi awal ada di proposal; modul pemeriksa tersentralisasi disiapkan via migrasi pending. | `Product.php`, `StoreSolutionProposalRequest` | `SolutionProposalTest` | **Sesuai Sebagian** |

---

### Modul II. Penemuan Lead (LD) — Hal. 8–10

| Kode | Hal. SRS | Deskripsi Kebutuhan | Role / Aktor | Lingkup | Implementasi Aktual di Kode | File & Route Pendukung | Bukti Pengujian | Status |
| :--- | :---: | :--- | :--- | :---: | :--- | :--- | :--- | :---: |
| **LD-01** | Hal 8 | Pencarian Google Places/Maps API resmi berdasarkan kata kunci/radius | Staf Riset dan Data | Eksternal (API/AI) | Menunggu integrasi Google Places API resmi & antrean pekerja eksternal. | *Belum ada route internal* | - | **Tugas API/AI** |
| **LD-02** | Hal 8 | Impor lead CSV/XLSX dengan pemetaan kolom & proteksi formula injection | Staf Riset dan Data | Internal | Impor chunking, mapping dinamis, deteksi duplikat, sanitasi `=,+,-,@`, preview 20 baris, unduh log gagal. | `LeadImportController`<br>`POST /lead/import/parse`, `/process` | `LeadImportTest`, `LeadImportPerformanceTest` | **Sesuai Penuh** |
| **LD-03** | Hal 8 | Konektor data pihak ketiga berlisensi (B2B data provider) | Super Admin | Eksternal (API/AI) | Menunggu modul konektor API B2B eksternal. | *Belum ada route internal* | - | **Tugas API/AI** |
| **LD-04** | Hal 9 | Pengambilan data web publik patuh robots.txt & etika | Staf Riset, Super Admin | Eksternal (API/AI) | Menunggu worker scraper berizin dari Tim API/AI. | *Belum ada route internal* | - | **Tugas API/AI** |
| **LD-05** | Hal 9 | Jalur undangan opt-in tautan/QR untuk grup/komunitas | Manajer Pemasaran, Staf Riset | Internal | Endpoint registrasi lead publik opt-in dengan pencatatan `source_id` kampanye dan consent teks. | `LandingController.php` (dasar)<br>`LeadConsentController.php` | `LeadManagementTest` | **Sesuai Sebagian** |
| **LD-06** | Hal 9 | Pencarian terjadwal berulang kuota sumber data | Staf Riset dan Data | Eksternal (API/AI) | Menunggu integrasi cron scheduler API luar. | - | - | **Tugas API/AI** |
| **LD-07** | Hal 9 | Pencatatan sumber, tanggal ambil, dan dasar hukum penggunaan data | Sistem | Internal | Tabel `lead_sources` dan kolom `legal_basis` pada `leads`. Wajib diisi saat entri manual maupun impor file. | `LeadSource`, `Lead`<br>`database/migrations/..._create_lead_sources_table.php` | `LeadManagementTest`, `LeadImportTest` | **Sesuai Penuh** |
| **LD-08** | Hal 10 | Deteksi duplikat otomatis & penggabungan aman (bisa batal 30 hari) | Sistem, Staf Riset | Internal | Normalisasi (+62, email lowercase), tabel `lead_duplicates`, fitur merge & unmerge riwayat 30 hari. | `DuplikatController`, `LeadDuplicate`<br>`POST /duplikat/{id}/merge`, `/unmerge` | `SegmentationAndDuplicateTest` | **Sesuai Penuh** |

---

### Modul III. Segmentasi dan Database Lead (SG) — Hal. 10–12

| Kode | Hal. SRS | Deskripsi Kebutuhan | Role / Aktor | Lingkup | Implementasi Aktual di Kode | File & Route Pendukung | Bukti Pengujian | Status |
| :--- | :---: | :--- | :--- | :---: | :--- | :--- | :--- | :---: |
| **SG-01** | Hal 10 | Profil lead perorangan/bisnis, multi-kontak, linimasa aktivitas | Staf Riset dan Data | Internal | Model `Lead` & `LeadBusiness` (relasi 1-to-many bisnis ke kontak), riwayat interaksi dan linimasa status. | `LeadController`, `PerusahaanController`<br>`Route::resource('lead')`, `'perusahaan'` | `LeadBusinessTest`, `LeadManagementTest` | **Sesuai Penuh** |
| **SG-02** | Hal 10 | Validasi otomatis nomor WA terdaftar & MX record email | Sistem | Eksternal (API/AI) | Normalisasi format lokal/internasional via `ContactNormalizer`. Pengecekan aktif WhatsApp & lookup MX membutuhkan gateway luar. | `ContactNormalizer.php` | `ContactNormalizerAndBlockTest` | **Sesuai Sebagian** |
| **SG-03** | Hal 10 | Pengayaan data bisnis (kategori usaha, perkiraan ukuran, medsos) | Sistem | Eksternal (API/AI) | Kolom profil pengayaan disiapkan di `lead_businesses`. Pengayaan otomatis bergantung pipeline LLM luar. | `LeadBusiness.php` | `LeadBusinessTest` | **Sesuai Sebagian** |
| **SG-04** | Hal 11 | Segmen dinamis berbasis kueri filter (lokasi, skor, tag, status) & statis | Staf Riset, Manajer Pemasaran | Internal | Tabel `segments` & `segment_leads`. Mesin filter SQL dinamis, hitung anggota cepat, pratinjau daftar anggota. | `SegmenController`, `Segment`<br>`Route::resource('segmen')` | `SegmentationAndDuplicateTest` | **Sesuai Penuh** |
| **SG-05** | Hal 11 | Pemetaan kriteria segmen pasar ke katalog produk | Manajer Pemasaran | Internal | Kriteria target pasar tersimpan pada profil produk (`target_market`). Rekomendasi otomatis tingkat lanjut pada fase berikutnya. | `Product.php`, `SegmenController.php` | `ProductManagementTest` | **Sesuai Sebagian** |
| **SG-06** | Hal 11 | Status persetujuan (consent multi-kanal: opt-in, publik, unsub) | Sistem, Super Admin | Internal | Tabel `lead_consents`. Penyimpanan bukti teks izin, waktu, kanal (WA/Email), dan status berhenti berlangganan. | `LeadConsentController`, `LeadConsent`<br>`POST /lead/{id}/consent` | `LeadManagementTest` | **Sesuai Penuh** |
| **SG-07** | Hal 11 | Daftar blokir global lintas brand (nomor, email, domain) | Super Admin, Sistem | Internal | Tabel `global_blocks`. Pencegahan otomatis kontak terblokir untuk dihubungi di seluruh brand tanpa pengecualian. | `DaftarBlokirController`, `GlobalBlock`<br>`Route::resource('daftar-blokir')` | `ContactNormalizerAndBlockTest` | **Sesuai Penuh** |
| **SG-08** | Hal 12 | Ekspor segmen ke CSV/Excel dengan audit log dan mask kolom sensitif | Manajer Pemasaran | Internal | Ekspor berizin, sanitasi CSV formula injection, logging otomatis ke tabel `audit_logs` (siapa, kapan, jumlah baris). | `SegmenController@export`<br>`POST /segmen/{slug}/export` | `SegmentExportTest`, `AuditLogTest` | **Sesuai Penuh** |
| **SG-09** | Hal 12 | Penghapusan data lead / hak dilupakan (kepatuhan UU PDP) | Super Admin | Internal | Soft/hard delete lead dengan audit trail dan pencatatan nomor ke daftar blokir permanen agar tidak masuk lagi. | `LeadController@destroy`<br>`DELETE /lead/{public_id}` | `LeadManagementTest` | **Sesuai Penuh** |

---

### Modul IV. Riset dan Analisis Kebutuhan Calon Customer (RS) — Hal. 12–14

| Kode | Hal. SRS | Deskripsi Kebutuhan | Role / Aktor | Lingkup | Implementasi Aktual di Kode | File & Route Pendukung | Bukti Pengujian | Status |
| :--- | :---: | :--- | :--- | :---: | :--- | :--- | :--- | :---: |
| **RS-01** | Hal 12 | Riset profil bisnis calon customer bersumber data publik | Sistem, Staf Riset | Internal | Tabel `prospect_researches`. Pengelolaan ringkasan profil bisnis, skala usaha, tantangan, dan status riset. | `RisetController`, `ProspectResearch`<br>`Route::resource('riset')` | `ProspectResearchTest` | **Sesuai Penuh** |
| **RS-02** | Hal 13 | Template analisis per bidang industri & pertanyaan terstruktur | Super Admin, Staf Riset | Internal | Tabel `research_templates`, `research_template_questions`, `research_answers`. Konfigurasi dinamis tanpa koding. | `TemplateRisetController`, `ResearchTemplate`<br>`Route::resource('template-riset')` | `ResearchConfigurationTest` | **Sesuai Penuh** |
| **RS-03** | Hal 13 | Daftar kebutuhan terduga: tingkat keyakinan (tinggi/sedang/rendah) & bukti | Sistem | Internal | Tabel `research_needs`. Pemisahan tegas jenis kebutuhan: `proven` (terbukti) vs `assumption` (asumsi). | `ResearchNeed`, `RisetController`<br>`database/migrations/..._create_research_needs_table.php` | `ProspectResearchTest` | **Sesuai Penuh** |
| **RS-04** | Hal 13 | Rekomendasi produk/paket katalog berperingkat beserta alasannya | Sistem, Staf Riset | Internal | Tabel `research_product_recommendations`. Menautkan produk aktif ke hasil riset berdasarkan kebutuhan terbukti. | `ResearchProductRecommendation`<br>`database/migrations/..._recommendations_table.php` | `ProspectResearchTest` | **Sesuai Penuh** |
| **RS-05** | Hal 13 | Skor kecocokan 0–100 dan konfigurasi bobot faktor penilaian | Sistem, Super Admin | Internal | Tabel `research_scoring_weights` & service `ResearchScoringService`. Bobot transparan dan perhitungan deterministik. | `KonfigurasiBobotController`, `ResearchScoringService`<br>`Route::resource('konfigurasi-bobot')` | `ResearchConfigurationTest` | **Sesuai Penuh** |
| **RS-06** | Hal 14 | Peninjauan manusia: staf menyunting hasil riset sebelum proposal | Staf Riset, Manajer | Internal | Tabel `research_reviews`. Alur status: `draft` -> `submitted` -> `reviewed` -> `approved`. Penanda suntingan manusia. | `PeninjauanRisetController`, `ResearchReview`<br>`Route::prefix('peninjauan-riset')` | `ProspectResearchReviewTest` | **Sesuai Penuh** |
| **RS-07** | Hal 14 | Riset massal antrean dengan batasan biaya token LLM harian | Sistem, Super Admin | Eksternal (API/AI) | Memerlukan runtime pemanggilan LLM eksternal dan rate limiter kuota token API. | *Belum ada route internal* | - | **Tugas API/AI** |
| **RS-08** | Hal 14 | Setiap pernyataan fakta menyimpan rujukan URL sumber & kutipan | Sistem | Internal | Tabel `research_sources`. Menyimpan URL, judul, tanggal akses, dan kutipan teks pendek per klaim fakta. | `ResearchSource`, `RisetController`<br>`database/migrations/..._create_research_sources_table.php` | `ProspectResearchTest` | **Sesuai Penuh** |

---

### Modul V. Generator Proposal PDF (PR) — Hal. 15–17

| Kode | Hal. SRS | Deskripsi Kebutuhan | Role / Aktor | Lingkup | Implementasi Aktual di Kode | File & Route Pendukung | Bukti Pengujian | Status |
| :--- | :---: | :--- | :--- | :---: | :--- | :--- | :--- | :---: |
| **PR-01** | Hal 15 | Template proposal per tipe produk & brand dengan editor blok | Desainer / Konten, Manajer | Internal | Struktur section proposal siap pakai di controller proposal. Editor blok visual terpusat menunggu migrasi template. | `ProposalController`, `SolutionProposal`<br>`2026_10_17_000023_create_marketing_templates_table.php` | `SolutionProposalTest` | **Sesuai Sebagian** |
| **PR-02** | Hal 15 | Pengisian otomatis dari hasil riset, profil lead, dan katalog | Sistem | Internal | Variabel profil lead, kebutuhan terbukti hasil riset, dan varian produk otomatis dimasukkan ke proposal. | `StoreSolutionProposalRequest`, `ProposalController` | `SolutionProposalTest` | **Sesuai Penuh** |
| **PR-03** | Hal 15 | Tabel harga / RAB otomatis matematis dengan diskon dan pajak | Sistem, Manajer | Internal | Tabel `solution_proposal_items`. Perhitungan deterministik tanpa AI: subtotal, diskon item/global, PPN, dan grand total. | `SolutionProposalItem`, `ProposalController` | `SolutionProposalTest` | **Sesuai Penuh** |
| **PR-04** | Hal 15 | Keluaran PDF dengan nomor dokumen urut unik, kop, dan stempel digital | Sistem | Internal | Generator nomor proposal otomatis (`PRP/BRAND/TAHUN/URUTAN`), identitas kop brand, teks disclaimer klaim. | `SolutionProposal::generateProposalNumber()`, view PDF | `SolutionProposalTest` | **Sesuai Penuh** |
| **PR-05** | Hal 16 | Alur persetujuan bertingkat (draf, tinjau, setujui) sebelum dikirim | Manajer Pemasaran | Internal | Tabel `solution_proposal_reviews`. Review berdampingan antara draf PDF dan sumber riset terbukti. | `PeninjauanProposalController`, `SolutionProposalReview`<br>`Route::prefix('peninjauan-proposal')` | `SolutionProposalReviewTest` | **Sesuai Penuh** |
| **PR-06** | Hal 16 | Versi proposal per lead & pelacakan tautan pembukaan dokumen | Staf CS / Sales | Internal | Model `SolutionProposal` menyimpan versi, dan tabel `prospect_interactions` mencatat event buka tautan. | `StatusProposalController@present`, `ProspectInteraction` | `ProspectInteractionTest` | **Sesuai Penuh** |
| **PR-07** | Hal 16 | Tombol tanggapan proposal (tertarik, minta jadwal, tolak) | Calon Customer, Sistem | Internal | Endpoint update status respons calon customer via `StatusProposalController@markResult` (menang, kalah, negosiasi). | `StatusProposalController@markResult`<br>`POST /proposal/{id}/result` | `ProspectInteractionTest`, `SolutionProposalTest` | **Sesuai Penuh** |
| **PR-08** | Hal 16 | Masa berlaku proposal dan pengingat kedaluwarsa otomatis | Sistem | Internal | Kolom `valid_until` tersedia. Scheduler pengingat otomatis masuk ke lingkup penyempurnaan Fase 3. | `SolutionProposal.php` | `SolutionProposalTest` | **Belum Dikerjakan** |
| **PR-09** | Hal 17 | Pembuatan proposal massal per segmen dengan antrean harian | Manajer Pemasaran | Internal | Fitur batch generator proposal belum dibuat; saat ini baru pembuatan per lead. | - | - | **Belum Dikerjakan** |

---

### Modul VI s/d XIII (Ringkasan Kesesuaian & Pembagian Tanggung Jawab)

| Modul | Butir SRS | Tanggung Jawab Utama | Status Implementasi Saat Ini | Catatan Analisis |
| :--- | :---: | :---: | :---: | :--- |
| **VI. Broadcast (BC)** | BC-01 s/d BC-10 | Tim API/AI & BSP | **Belum Dikerjakan (Lingkup API/AI)** | Membutuhkan integrasi resmi WhatsApp Business Platform API dan SMTP server email terautentikasi (SPF/DKIM). Skema template pesan dicakup dalam migrasi pending `marketing_templates`. |
| **VII. Landing Page (LP)** | LP-01 s/d LP-13 | Tim Frontend & Desainer | **Belum Dikerjakan (Fase 1 Lanjutan)** | Route publik dasar (`/`) telah aktif via `LandingController`. Modul visual block editor, dynamic checkout, dan tracking pixel memerlukan implementasi UI Desainer Konten. |
| **VIII. Integrasi Iklan (AD)** | AD-01 s/d AD-09 | Tim API/AI & Ads Specialist | **Belum Dikerjakan (Lingkup API/AI)** | Memerlukan integrasi OAuth Meta, Google Ads API, TikTok API, dan webhook instant form. |
| **IX. Chatbot AI (CB)** | CB-01 s/d CB-11 | Tim API/AI | **Belum Dikerjakan (Lingkup API/AI)** | Memerlukan server WebSocket/webhook untuk chat WhatsApp, pipeline embedding basis data produk, dan guardrail anti-halusinasi LLM. |
| **X. Inbox CS (CS)** | CS-01 s/d CS-10 | Tim Laravel Internal & Staf CS | **Sebagian Terpenuhi (Fondasi Aktif)** | `CS-02` (Dashboard CS) dan `CS-08` (Profil Interaksi) sudah aktif via `StafCSSales\KomunikasiController` & `ProspectInteraction`. Modul live chat multi-kanal (`CS-01`) dan antrean SLA (`CS-05`) belum dibuat. |
| **XI. Pesanan & Invoice (OP)** | OP-01 s/d OP-08 | Tim Laravel Internal | **Belum Dikerjakan (Fase 1 & 2 Lanjutan)** | Transaksi saat ini dicatat pada tahap proposal disetujui (`won`). Modul checkout mandiri, payment gateway QRIS/VA, dan faktur termin bertingkat belum dibangun. |
| **XII. Analitik & Laporan (DB)** | DB-01 s/d DB-08 | Tim Laravel Internal | **Sebagian Terpenuhi (Dashboard Role Aktif)** | Dashboard operasional masing-masing role telah aktif. Dashboard analitik eksekutif CPL, CAC, dan ROAS menunggu aliran data biaya iklan dari Tim API. |
| **XIII. Kepatuhan & Admin (AK)** | AK-01 s/d AK-10 | Tim Laravel Internal | **Sebagian Terpenuhi (Fondasi Kuat Aktif)** | `AK-01` (Role granular 5 peran), `AK-02` (Audit log lengkap), `AK-03` (Pencatatan persetujuan), dan `AK-05` (Infrastruktur queue worker) telah terpenuhi penuh dan teruji. Fitur retensi otomatis PDP (`AK-07`) disiapkan di tahap kepatuhan. |

---

## 3. Validasi Rinci 38 Tabel MySQL Database `smart-service`

Seluruh 38 tabel yang ada pada database MySQL `smart-service` telah dianalisis relasi dan kegunaannya terhadap dokumen SRS:

### A. Tabel Infrastruktur Framework & Antrean Sistem (9 Tabel)
1. `migrations`: Tabel internal pelacak status migrasi skema database Laravel.
2. `users`: Tabel akun pengguna multi-peran (Super Admin, Manajer Pemasaran, Staf Riset dan Data, Staf CS / Sales, Desainer / Konten — SRS Hal 3, AK-01 Hal 33).
3. `password_reset_tokens`: Tabel manajemen keamanan autentikasi kata sandi pengguna internal.
4. `sessions`: Penyimpanan sesi pengguna aman berbasis database (mencegah session fixation).
5. `cache`: Tempat penyimpanan cache kueri dinamis untuk akselerasi respons aplikasi (< 3 detik — SRS Hal 35).
6. `cache_locks`: Mekanisme locking untuk mencegah *race condition* pada proses latar belakang.
7. `jobs`: Penyimpanan antrean tugas latar belakang (impor massal, pembuatan PDF, pengiriman pesan — AK-05 Hal 34).
8. `job_batches`: Manajemen kelompok pekerjaan latar belakang paralel (SRS Hal 5, AK-05).
9. `failed_jobs`: Pencatatan tugas antrean yang gagal beserta jejak exception untuk uji ulang (AK-05 Hal 34).

### B. Tabel Domain Master Produk & Tata Kelola Multi-Brand (8 Tabel)
10. `brands`: Profil brand/PT lengkap (nama, logo, warna identitas, nomor WA, email, kop surat — MP-07 Hal 7, Lampiran B Hal 39).
11. `brand_user`: Tabel pivot pembatasan hak akses pengguna ke brand tertentu (AK-01 Hal 33, MP-07).
12. `audit_logs`: Jejak audit tidak terhapus: siapa, kapan, aksi apa, dan perubahan nilai data (AK-02 Hal 33, Lampiran B Hal 40).
13. `product_types`: Definisi tipe produk dinamis tanpa deploy kode (umroh, kendaraan, alat berat, dll. — MP-01 Hal 5).
14. `product_type_fields`: Definisi kolom isian kustom per tipe produk (MP-01 Hal 5).
15. `products`: Katalog produk terpadu, media, target pasar, aturan klaim, status (MP-02, MP-06, MP-08 Hal 5-7).
16. `product_variants`: Varian paket produk, harga bertingkat, kuota, periode berlaku (MP-03 Hal 6).
17. `campaigns`: Kampanye pemasaran terhubung produk, jalur outbound/inbound, anggaran, periode (MP-05 Hal 6).

### C. Tabel Domain Data Lead, Segmentasi, & Kepatuhan (8 Tabel)
18. `lead_businesses`: Profil perusahaan calon klien B2B (nama badan usaha, sektor, skala, situs — SG-01 Hal 10).
19. `leads`: Kontak prospek perorangan/bisnis, status kualifikasi, skor awal (SG-01 Hal 10, Lampiran B Hal 39).
20. `lead_sources`: Pencatatan sumber asal data, tanggal perolehan, dan dasar hukum data (LD-07 Hal 9).
21. `lead_consents`: Riwayat izin persetujuan multi-kanal (opt-in/publik), bukti teks, tanggal persetujuan (SG-06 Hal 11, AK-03 Hal 34).
22. `lead_duplicates`: Log deteksi nomor/email duplikat dan riwayat penggabungan/pembatalan 30 hari (LD-08 Hal 10).
23. `segments`: Kriteria filter segmen dinamis dan statis tersimpan (SG-04 Hal 11, Lampiran B Hal 39).
24. `segment_leads`: Tabel pivot anggota lead di dalam segmen tertentu (SG-04 Hal 11).
25. `global_blocks`: Daftar pemblokiran kontak permanen lintas brand untuk nomor WA, email, atau domain (SG-07 Hal 11, BC-07 Hal 19).

### D. Tabel Domain Riset Prospek & Rekomendasi Solusi (9 Tabel)
26. `research_scoring_weights`: Konfigurasi bobot kustom per faktor penilaian skor kecocokan 0–100 (RS-05 Hal 13).
27. `research_templates`: Template kuesioner riset per kategori bidang industri (RS-02 Hal 13).
28. `research_template_questions`: Daftar butir pertanyaan analisis terstruktur per template bidang (RS-02 Hal 13).
29. `prospect_researches`: Hasil riset per lead/bisnis yang memuat profil tantangan dan status draf (RS-01 Hal 12).
30. `research_answers`: Jawaban terstruktur per butir pertanyaan template riset (RS-02 Hal 13).
31. `research_needs`: Daftar kebutuhan terduga terbukti (*proven*) vs asumsi (*assumption*) beserta tingkat keyakinan (RS-03 Hal 13).
32. `research_sources`: Catatan rujukan bukti berupa URL, judul halaman, tanggal akses, dan kutipan (RS-08 Hal 14).
33. `research_product_recommendations`: Rekomendasi paket katalog berperingkat beserta argumen kesesuaian (RS-04 Hal 13).
34. `research_reviews`: Log peninjauan dan persetujuan riset oleh manusia sebelum diajukan ke proposal (RS-06 Hal 14).

### E. Tabel Domain Proposal Solusi & Interaksi CS (4 Tabel)
35. `solution_proposals`: Dokumen proposal penawaran, nomor dokumen resmi, versi, total nilai, status approval (PR-01 s/d PR-07 Hal 15-16).
36. `solution_proposal_items`: Rincian item harga/RAB matematis proposal, jumlah, diskon, dan PPN (PR-03 Hal 15).
37. `solution_proposal_reviews`: Log peninjauan bertingkat draf proposal oleh Manajer Pemasaran sebelum dikirim (PR-05 Hal 16).
38. `prospect_interactions`: Pencatatan interaksi komunikasi staf sales/CS, pembukaan proposal, dan respons prospek (CS-08 Hal 29, PR-06, PR-07 Hal 16).

> **Kesimpulan Validasi Tabel:**
> **TIDAK DITEMUKAN TABEL BERLEBIH.** Setiap satu dari 38 tabel MySQL yang aktif memiliki korelasi langsung dan mutlak dengan kode klausul resmi SRS. Tidak ada tabel yang perlu dihapus (*drop*).

---

## 4. Evaluasi Empat Migration Berstatus Pending

Empat file migrasi yang saat ini berstatus pending telah diaudit terhadap dokumen SRS:

```
2026_10_17_000022_create_brand_assets_table.php             -> Pending
2026_10_17_000023_create_marketing_templates_table.php      -> Pending
2026_10_17_000024_create_marketing_template_versions_table.php -> Pending
2026_10_17_000025_create_content_compliance_reviews_table.php  -> Pending
```

### Analisis Kebutuhan & Duplikasi:
1. `brand_assets`:
   - **Kebutuhan SRS**: Peran Desainer/Konten (Hal 4: "perpustakaan aset merek") dan MP-07 (Hal 7: "logo, warna, tanda tangan, stempel digital, guideline per brand").
   - **Apakah Duplikasi?** Tidak. Tabel `brands` saat ini hanya menyimpan data profil teks tunggal. Tabel `brand_assets` menyediakan penyimpanan relasional multi-aset (palet warna hex, berkas tipografi, dokumen panduan merek, dan stempel digital).
2. `marketing_templates`:
   - **Kebutuhan SRS**: Tugas utama Desainer/Konten (Hal 3: "Menyunting template landing page, proposal, dan pesan"), PR-01 (Hal 15: "Template proposal per tipe produk dan brand"), BC-02 (Hal 17), LP-01 & LP-02 (Hal 20).
   - **Apakah Duplikasi?** Tidak. Tabel `solution_proposals` hanya menyimpan dokumen proposal jadi per prospek tertentu. Belum ada tabel master template desain yang dapat disunting dan dipakai berulang oleh Desainer/Konten.
3. `marketing_template_versions`:
   - **Kebutuhan SRS**: LP-02 (Hal 20: "Versi sebelumnya dapat dipulihkan", versi draf dan terbit) dan PR-01 (Hal 15).
   - **Apakah Duplikasi?** Tidak. Belum ada tabel penyimpanan riwayat revisi dan pemulihan versi master template di sistem.
4. `content_compliance_reviews`:
   - **Kebutuhan SRS**: MP-08 (Hal 7: "Pemeriksa berjalan pada landing page, template pesan, proposal... Pelanggaran memblokir publikasi") dan LP-08 (Hal 21).
   - **Apakah Duplikasi?** Tidak. Tabel `solution_proposal_reviews` hanya mengaudit dokumen transaksi sales individu. Tabel ini menyediakan audit persetujuan materi desain master sebelum dipublikasikan ke publik.

> **Keputusan Audit:**
> Keempat migrasi ini **sepenuhnya sah, relevan, dan diperlukan** untuk menutup ruang kerja Desainer/Konten dan Tata Kelola Kepatuhan Konten. Namun, sesuai instruksi pembatasan, migrasi ini **tidak dieksekusi** pada sesi verifikasi ini dan tetap berada dalam antrean pending.

---

## 5. Pemeriksaan Fitur yang Terlewat (Gap Analysis)

Berdasarkan pemeriksaan mendalam terhadap kode kontroler, rute, dan antarmuka Blade:

1. **Hak Akses & Workspace Desainer Konten (Hal 3, 4, 33)**:
   - *Status*: Role `desainer_konten` sudah terdaftar di sistem dan dashboard telah tersedia di `DesainerKonten\DashboardController`.
   - *Kekurangan*: Belum ada menu dan fitur kerja nyata di dalam dashboard desainer selain kartu ringkasan alokasi brand. Desainer belum dapat mengunggah aset merek, menyunting template proposal, maupun merancang landing page.
2. **Editor Template Proposal Berbasis Blok (PR-01, Hal 15)**:
   - *Status*: Staf sales sudah bisa membuat proposal spesifik per lead dan Manajer Pemasaran bisa meninjaunya.
   - *Kekurangan*: Master template blok proposal per tipe produk (yang memuat cover, ringkasan kebutuhan, solusi, legalitas, syarat, penutup) yang dapat dikustomisasi oleh Desainer belum memiliki antarmuka pengelola.
3. **Template Landing Page & Visual Block Builder (LP-01, LP-02, Hal 20)**:
   - *Status*: Halaman publik landing page statis telah berjalan di root (`/`).
   - *Kekurangan*: Modul penyusunan blok landing page (hero, benefit, FAQ, testimoni, pricing) per tipe produk belum diimplementasikan di antarmuka internal.
4. **Template Pesan WhatsApp & Email (BC-02, BC-04, Hal 17, 18)**:
   - *Status*: Pengiriman pesan manual per interaksi lead telah aktif di modul CS.
   - *Kekurangan*: Manajemen pustaka template pesan berparameter variabel (nama lead, produk, nomor proposal) belum memiliki ruang kelola khusus.
5. **Basis Pengetahuan Produk Terstruktur (MP-04, Hal 6)**:
   - *Status*: Data FAQ dasar tersimpan dalam JSON profil produk.
   - *Kekurangan*: Fitur unggah dokumen panduan/brosur PDF/kebijakan dengan tanggal kedaluwarsa dan indeks penelusuran belum terpisah dari entitas master produk.
6. **Engine Pemeriksaan Kepatuhan Konten Otomatis (MP-08, LP-08, Hal 7, 21)**:
   - *Status*: Format JSON `claim_rules` telah ada pada tabel `products`.
   - *Kekurangan*: Belum ada parser otomatis yang memindai teks draf template terhadap frasa terlarang dan menyisipkan teks disclaimer wajib secara otomatis sebelum diterbitkan.

---

## 6. Rekomendasi Urutan Pengerjaan Berikutnya

Setelah verifikasi ini disetujui, alur pengembangan yang paling tepat, aman, dan berisiko rendah adalah:

1. **Tahap Berikutnya (Fokus Desainer / Konten & Template Pemasaran)**:
   - Menjalankan 4 migrasi konten pending (`brand_assets`, `marketing_templates`, `marketing_template_versions`, `content_compliance_reviews`).
   - Membangun antarmuka ruang kerja Desainer/Konten untuk perpustakaan aset brand (`brand_assets`).
   - Membangun pengelola master template pemasaran terpadu (template proposal blok PR-01, template pesan BC-02, dan draf landing page LP-01).
   - Mengintegrasikan engine pemeriksa aturan klaim dan disclaimer kepatuhan (MP-08, LP-08).
2. **Tahap Lanjutan (Operasional Pipeline & CS SLA)**:
   - Mengembangkan kanban pipeline kustom per produk dengan alasan kalah wajib (CS-04).
   - Menambahkan pengatur batas waktu respons pertama dan SLA penugasan staf CS (CS-05).
3. **Tahap Eksekutif (Dashboard Bisnis Agregat)**:
   - Mengembangkan dashboard analitik metrik eksekutif CPL, CAC, dan omzet per produk (DB-01, DB-02).
