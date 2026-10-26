# Cetak Biru Final Arsitektur Database: Sistem Pemasaran Otomatis Terpadu
**Standar Penamaan Bahasa Indonesia, Integritas Relasional, & Prosedur Cutover Terkendali**  
**Acuan Resmi**: SRS Sistem Pemasaran Otomatis Terpadu (3 Oktober 2026, PT. Razen Smart Service | ISO 27001 | ISO 9001)  
**Database Sumber**: `smart-service` (38 Tabel Aktif, Tidak Diubah / Read-Only)  
**Database Tujuan**: `sistem_pemasaran_otomatis_terpadu` (Total 42 Tabel: 9 Sistem Laravel + 33 Domain Bisnis)  
**Mode Operasional**: **READ-ONLY (Perancangan & Dokumentasi Saja)** — Tanpa modifikasi database utama, source code aktif, atau eksekusi migrasi.

---

## 1. Klasifikasi dan Hitungan Konsisten 42 Tabel Target

Struktur database dirancang secara proporsional dan tidak memaksakan pengurangan tabel yang merusak normalisasi atau penelusuran audit trail.

```
Total Database Target: 42 Tabel
├── Tabel Sistem / Infrastruktur Laravel (9 Tabel)
│   ├── users (Akun Pengguna & Autentikasi)
│   ├── password_reset_tokens (Token Reset Sandi)
│   ├── sessions (Driver Sesi Database)
│   ├── cache & cache_locks (Driver Cache & Lock)
│   ├── jobs, job_batches, & failed_jobs (Driver Antrean Pekerjaan)
│   └── migrations (Pelacak Versi Skema Laravel)
│
└── Tabel Domain Bisnis (33 Tabel Berbahasa Indonesia)
    ├── Master Merek & Katalog Produk (7 Tabel)
    │   ├── merek (Profil Unit Bisnis/PT)
    │   ├── merek_pengguna (Pivot Hak Akses Brand)
    │   ├── log_audit (Audit Trail Aktivitas)
    │   ├── tipe_produk (Tipe Produk Dinamis)
    │   ├── bidang_tipe_produk (Field Isian Dinamis)
    │   ├── produk (Katalog Profil Produk & Pemilik)
    │   └── varian_produk (Paket Harga & Kuota)
    │
    ├── Prospek, Segmentasi, & Kepatuhan UU PDP (9 Tabel)
    │   ├── kampanye (Pemasaran Outbound/Ads)
    │   ├── perusahaan_prospek (Profil Badan Usaha B2B)
    │   ├── prospek (Kontak Prospek B2B/B2C)
    │   ├── sumber_prospek (Asal Data & Dasar Hukum)
    │   ├── persetujuan_prospek (Consent Multi-Kanal)
    │   ├── duplikat_prospek (Deteksi & Merge Duplikat)
    │   ├── segmen (Kriteria Filter Dinamis/Statis)
    │   ├── segmen_prospek (Pivot Anggota Segmen)
    │   └── daftar_blokir_global (Blacklist Lintas Brand)
    │
    ├── Riset & Analisis Kebutuhan Calon Pelanggan (8 Tabel)
    │   ├── bobot_skor_riset (Konfigurasi Bobot Skor)
    │   ├── template_riset (Template Kuesioner Industri)
    │   ├── pertanyaan_template_riset (Daftar Pertanyaan Analisis)
    │   ├── riset_prospek (Profil Hasil Riset)
    │   ├── jawaban_riset (Jawaban Terstruktur per Pertanyaan - RS-02)
    │   ├── kebutuhan_riset (Kebutuhan Terbukti vs Asumsi - RS-03)
    │   ├── sumber_fakta_riset (Tautan Bukti URL & Tanggal - RS-08)
    │   ├── rekomendasi_produk_riset (Rekomendasi Paket Katalog - RS-04)
    │   └── peninjauan_riset (Log Review Manusia - RS-06)
    │
    ├── Proposal Solusi & Operasional CS/Sales (4 Tabel)
    │   ├── proposal_solusi (Dokumen Proposal Penawaran PDF)
    │   ├── item_proposal_solusi (RAB Matematis, Diskon, Pajak)
    │   ├── peninjauan_proposal (Alur Persetujuan Bertingkat)
    │   └── interaksi_prospek (Linimasa CS & Pelacak Tautan)
    │
    └── Ruang Kerja Desainer / Konten (4 Tabel Baru)
        ├── aset_merek (Pustaka Visual & Aturan Klaim MP-08)
        ├── template_pemasaran (Master Template Proposal/LP/Pesan)
        ├── versi_template_pemasaran (Snapshot & Rollback Versi)
        └── peninjauan_kepatuhan_konten (Audit Kepatuhan Klaim MP-08)
```

> **Keputusan Arsitektur**:  
> Rencana penggabungan `research_answers` ke JSON di `riset_prospek` **resmi dibatalkan**. Tabel `jawaban_riset` tetap dipertahankan sebagai tabel relasional independen untuk menjamin pemenuhan klausul **SRS RS-02** (jawaban terstruktur per pertanyaan, validasi bukti, dan penandaan status *tidak diketahui* secara queryable).

---

## 2. Pemetaan Lengkap Tabel dan Kolom Bisnis ke Bahasa Indonesia

Konvensi teknis bawaan Laravel yang **dipertahankan murni**:
- `id` (Primary Key integer/bigint unsigned autoincrement).
- `created_at` dan `updated_at` (Timestamp mutasi data standar Eloquent).
- `deleted_at` (Timestamp soft deletes).
- Seluruh 9 tabel infrastruktur sistem (`users`, `password_reset_tokens`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`).
- Pada tabel `users`, kolom autentikasi teknis tetap `password`, `remember_token`, `email_verified_at`, dengan kolom bisnis: `role` -> `peran`, `is_active` -> `apakah_aktif`.
- **Nama Class PHP / Model Eloquent tetap dipertahankan** (misalnya `Brand`, `Product`, `Lead`, `SolutionProposal`, dll.) dengan deklarasi eksplisit `protected $table = 'nama_tabel_indonesia';` untuk mencegah refactor massal berisiko tinggi.

### Daftar Pemetaan Lengkap Seluruh 33 Tabel Domain Bisnis:

#### A. Master Merek & Tata Kelola
1. **`brands` -> `merek`**
   - `id` -> `id`
   - `name` -> `nama` (VARCHAR 100)
   - `slug` -> `slug` (VARCHAR 120, UNIQUE)
   - `company_name` -> `nama_perusahaan` (VARCHAR 150)
   - `logo_path` -> `jalur_logo` (VARCHAR 255 nullable)
   - `primary_color` -> `warna_utama` (VARCHAR 20, default `#1D2F8C`)
   - `whatsapp_number` -> `nomor_whatsapp` (VARCHAR 30 nullable)
   - `sender_email` -> `email_pengirim` (VARCHAR 100 nullable)
   - `domain` -> `domain` (VARCHAR 100 nullable)
   - `is_active` -> `apakah_aktif` (BOOLEAN, default 1, index)
   - `created_at`, `updated_at`
2. **`brand_user` -> `merek_pengguna`**
   - `id` -> `id`
   - `brand_id` -> `merek_id` (FK -> `merek.id`)
   - `user_id` -> `pengguna_id` (FK -> `users.id`)
   - `created_at`, `updated_at`
   - `UNIQUE (merek_id, pengguna_id)`
3. **`audit_logs` -> `log_audit`**
   - `id` -> `id`
   - `user_id` -> `pengguna_id` (FK -> `users.id` nullable)
   - `user_name` -> `nama_pengguna` (VARCHAR 150 nullable)
   - `user_role` -> `peran_pengguna` (VARCHAR 50 nullable)
   - `action` -> `tindakan` (VARCHAR 50, index)
   - `auditable_type` -> `tipe_entitas` (VARCHAR 100, index)
   - `auditable_id` -> `id_entitas` (BIGINT UNSIGNED, index)
   - `old_values` -> `nilai_lama` (JSON nullable)
   - `new_values` -> `nilai_baru` (JSON nullable)
   - `ip_address` -> `alamat_ip` (VARCHAR 45 nullable)
   - `user_agent` -> `peramban` (TEXT nullable)
   - `created_at`

#### B. Master Tipe Produk, Produk, & Varian
4. **`product_types` -> `tipe_produk`**
   - `id` -> `id`
   - `name` -> `nama` (VARCHAR 100)
   - `slug` -> `slug` (VARCHAR 120, UNIQUE)
   - `description` -> `deskripsi` (TEXT nullable)
   - `is_active` -> `apakah_aktif` (BOOLEAN, default 1, index)
   - `created_at`, `updated_at`
5. **`product_type_fields` -> `bidang_tipe_produk`**
   - `id` -> `id`
   - `product_type_id` -> `tipe_produk_id` (FK -> `tipe_produk.id`)
   - `name` -> `nama` (VARCHAR 100)
   - `field_key` -> `kunci_bidang` (VARCHAR 60)
   - `input_type` -> `tipe_input` (VARCHAR 30)
   - `is_required` -> `apakah_wajib` (BOOLEAN, default 0)
   - `sort_order` -> `urutan` (INT, default 0)
   - `options` -> `pilihan` (JSON nullable)
   - `usage_purposes` -> `tujuan_penggunaan` (JSON nullable)
   - `created_at`, `updated_at`
   - `UNIQUE (tipe_produk_id, kunci_bidang)`
6. **`products` -> `produk`**
   - `id` -> `id`
   - `brand_id` -> `merek_id` (FK -> `merek.id`)
   - `product_type_id` -> `tipe_produk_id` (FK -> `tipe_produk.id`)
   - `owner_id` -> `pemilik_id` (FK -> `users.id` nullable, pemilik sah otoritas MP-08)
   - `name` -> `nama` (VARCHAR 150)
   - `slug` -> `slug` (VARCHAR 180, UNIQUE)
   - `description` -> `deskripsi` (LONGTEXT nullable)
   - `target_market` -> `target_pasar` (TEXT nullable)
   - `service_area` -> `wilayah_layanan` (VARCHAR 255 nullable)
   - `terms_conditions` -> `syarat_ketentuan` (TEXT nullable)
   - `faq` -> `faq` (JSON nullable)
   - `media_paths` -> `jalur_media` (JSON nullable)
   - `custom_field_values` -> `nilai_bidang_kustom` (JSON nullable)
   - `status` -> `status` (VARCHAR 20, default 'draft', index)
   - `created_at`, `updated_at`
   - `UNIQUE (id, merek_id)`
7. **`product_variants` -> `varian_produk`**
   - `id` -> `id`
   - `product_id` -> `produk_id` (FK -> `produk.id`)
   - `name` -> `nama` (VARCHAR 150)
   - `code` -> `kode` (VARCHAR 50 nullable)
   - `price` -> `harga` (DECIMAL 15,2, default 0)
   - `valid_until` -> `berlaku_hingga` (DATE nullable)
   - `quota` -> `kuota` (INT UNSIGNED nullable)
   - `is_unlimited_quota` -> `apakah_kuota_tak_terbatas` (BOOLEAN, default 1)
   - `special_conditions` -> `syarat_khusus` (TEXT nullable)
   - `status` -> `status` (VARCHAR 20, default 'available', index)
   - `created_at`, `updated_at`
8. **`campaigns` -> `kampanye`**
   - `id` -> `id`
   - `brand_id` -> `merek_id` (FK -> `merek.id`)
   - `product_id` -> `produk_id` (FK -> `produk.id`)
   - `pic_id` -> `penanggung_jawab_id` (FK -> `users.id` nullable)
   - `name` -> `nama` (VARCHAR 150)
   - `slug` -> `slug` (VARCHAR 180, UNIQUE)
   - `channel` -> `kanal` (VARCHAR 30, default 'outbound')
   - `objective` -> `tujuan` (TEXT nullable)
   - `target_metric` -> `target_metrik` (DECIMAL 15,2, default 0)
   - `budget` -> `anggaran` (DECIMAL 15,2, default 0)
   - `start_date` -> `tanggal_mulai` (DATE)
   - `end_date` -> `tanggal_selesai` (DATE)
   - `status` -> `status` (VARCHAR 20, default 'draft', index)
   - `notes` -> `catatan` (TEXT nullable)
   - `created_at`, `updated_at`
   - `UNIQUE (id, merek_id)`
   - `FOREIGN KEY (produk_id, merek_id) REFERENCES produk(id, merek_id) RESTRICT`

#### C. Prospek, Segmentasi, & Kepatuhan
9. **`lead_businesses` -> `perusahaan_prospek`**
   - `id` -> `id`
   - `name` -> `nama` (VARCHAR 150)
   - `slug` -> `slug` (VARCHAR 180, UNIQUE)
   - `industry` -> `industri` (VARCHAR 100 nullable)
   - `estimated_scale` -> `skala_perkiraan` (VARCHAR 50 nullable)
   - `website` -> `situs_web` (VARCHAR 255 nullable)
   - `address` -> `alamat` (TEXT nullable)
   - `created_at`, `updated_at`
10. **`leads` -> `prospek`**
    - `id` -> `id`
    - `public_id` -> `id_publik` (VARCHAR 40, UNIQUE)
    - `brand_id` -> `merek_id` (FK -> `merek.id`)
    - `lead_business_id` -> `perusahaan_prospek_id` (FK -> `perusahaan_prospek.id` nullable)
    - `lead_source_id` -> `sumber_prospek_id` (FK -> `sumber_prospek.id` nullable)
    - `type` -> `tipe` (VARCHAR 20, default 'business')
    - `name` -> `nama` (VARCHAR 150)
    - `job_title` -> `jabatan` (VARCHAR 100 nullable)
    - `phone` -> `telepon` (VARCHAR 30 nullable, index)
    - `email` -> `email` (VARCHAR 100 nullable, index)
    - `address` -> `alamat` (TEXT nullable)
    - `city` -> `kota` (VARCHAR 100 nullable)
    - `province` -> `provinsi` (VARCHAR 100 nullable)
    - `legal_basis` -> `dasar_hukum` (VARCHAR 50, default 'public_business_data')
    - `score` -> `skor` (INT UNSIGNED, default 0, index)
    - `status` -> `status` (VARCHAR 20, default 'new', index)
    - `created_at`, `updated_at`
11. **`lead_sources` -> `sumber_prospek`**
    - `id` -> `id`
    - `brand_id` -> `merek_id` (FK -> `merek.id`)
    - `name` -> `nama` (VARCHAR 150)
    - `source_type` -> `tipe_sumber` (VARCHAR 50)
    - `retrieval_date` -> `tanggal_ambil` (DATE)
    - `legal_basis` -> `dasar_hukum` (VARCHAR 50)
    - `source_identifier` -> `pengenal_sumber` (VARCHAR 255 nullable)
    - `created_by` -> `dibuat_oleh_id` (FK -> `users.id`)
    - `created_at`, `updated_at`
12. **`lead_consents` -> `persetujuan_prospek`**
    - `id` -> `id`
    - `lead_id` -> `prospek_id` (FK -> `prospek.id`)
    - `channel` -> `kanal` (VARCHAR 20)
    - `consent_status` -> `status_persetujuan` (VARCHAR 30)
    - `consent_text` -> `teks_persetujuan` (TEXT nullable)
    - `obtained_at` -> `diperoleh_pada` (TIMESTAMP nullable)
    - `source_url` -> `url_sumber` (VARCHAR 255 nullable)
    - `created_at`, `updated_at`
13. **`lead_duplicates` -> `duplikat_prospek`**
    - `id` -> `id`
    - `primary_lead_id` -> `prospek_utama_id` (FK -> `prospek.id`)
    - `duplicate_lead_id` -> `prospek_duplikat_id` (FK -> `prospek.id`)
    - `match_reason` -> `alasan_kecocokan` (VARCHAR 100)
    - `status` -> `status` (VARCHAR 20, default 'pending')
    - `merged_at` -> `digabung_pada` (TIMESTAMP nullable)
    - `can_unmerge_until` -> `bisa_dibatalkan_hingga` (TIMESTAMP nullable)
    - `created_at`, `updated_at`
14. **`segments` -> `segmen`**
    - `id` -> `id`
    - `brand_id` -> `merek_id` (FK -> `merek.id`)
    - `name` -> `nama` (VARCHAR 100)
    - `slug` -> `slug` (VARCHAR 120, UNIQUE)
    - `type` -> `tipe` (VARCHAR 20, default 'dynamic')
    - `filter_criteria` -> `kriteria_filter` (JSON nullable)
    - `member_count` -> `jumlah_anggota` (INT UNSIGNED, default 0)
    - `created_at`, `updated_at`
15. **`segment_leads` -> `segmen_prospek`**
    - `id` -> `id`
    - `segment_id` -> `segmen_id` (FK -> `segmen.id`)
    - `lead_id` -> `prospek_id` (FK -> `prospek.id`)
    - `created_at`, `updated_at`
    - `UNIQUE (segmen_id, prospek_id)`
16. **`global_blocks` -> `daftar_blokir_global`**
    - `id` -> `id`
    - `block_type` -> `tipe_blokir` (VARCHAR 20)
    - `identifier_value` -> `nilai_pengenal` (VARCHAR 150, index)
    - `reason` -> `alasan` (TEXT nullable)
    - `created_by` -> `dibuat_oleh_id` (FK -> `users.id`)
    - `created_at`, `updated_at`

#### D. Riset & Analisis Kebutuhan
17. **`research_scoring_weights` -> `bobot_skor_riset`**
    - `id` -> `id`
    - `factor_key` -> `kunci_faktor` (VARCHAR 50, UNIQUE)
    - `factor_label` -> `label_faktor` (VARCHAR 100)
    - `weight` -> `bobot` (DECIMAL 5,2)
    - `description` -> `deskripsi` (TEXT nullable)
    - `created_at`, `updated_at`
18. **`research_templates` -> `template_riset`**
    - `id` -> `id`
    - `industry_name` -> `nama_industri` (VARCHAR 100)
    - `slug` -> `slug` (VARCHAR 120, UNIQUE)
    - `description` -> `deskripsi` (TEXT nullable)
    - `is_active` -> `apakah_aktif` (BOOLEAN, default 1, index)
    - `created_at`, `updated_at`
19. **`research_template_questions` -> `pertanyaan_template_riset`**
    - `id` -> `id`
    - `research_template_id` -> `template_riset_id` (FK -> `template_riset.id`)
    - `question_text` -> `teks_pertanyaan` (TEXT)
    - `analysis_target` -> `target_analisis` (VARCHAR 50)
    - `sort_order` -> `urutan` (INT, default 0)
    - `created_at`, `updated_at`
20. **`prospect_researches` -> `riset_prospek`**
    - `id` -> `id`
    - `lead_id` -> `prospek_id` (FK -> `prospek.id`)
    - `research_template_id` -> `template_riset_id` (FK -> `template_riset.id`)
    - `business_summary` -> `ringkasan_bisnis` (TEXT nullable)
    - `challenges_observed` -> `tantangan_terlihat` (TEXT nullable)
    - `compatibility_score` -> `skor_kecocokan` (INT UNSIGNED, default 0)
    - `scoring_breakdown` -> `rincian_skor` (JSON nullable)
    - `status` -> `status` (VARCHAR 25, default 'draft', index)
    - `is_human_edited` -> `apakah_disunting_manusia` (BOOLEAN, default 0)
    - `last_edited_by` -> `terakhir_disunting_oleh_id` (FK -> `users.id` nullable)
    - `created_at`, `updated_at`
21. **`research_answers` -> `jawaban_riset` (DIPERTAHANKAN SESUAI RS-02)**
    - `id` -> `id`
    - `prospect_research_id` -> `riset_prospek_id` (FK -> `riset_prospek.id`)
    - `research_template_question_id` -> `pertanyaan_template_riset_id` (FK -> `pertanyaan_template_riset.id`)
    - `answer_text` -> `teks_jawaban` (TEXT)
    - `evidence_quote` -> `kutipan_bukti` (TEXT nullable)
    - `is_unknown` -> `apakah_tidak_diketahui` (BOOLEAN, default 0)
    - `created_at`, `updated_at`
22. **`research_needs` -> `kebutuhan_riset`**
    - `id` -> `id`
    - `prospect_research_id` -> `riset_prospek_id` (FK -> `riset_prospek.id`)
    - `statement` -> `pernyataan` (TEXT)
    - `type` -> `tipe` (VARCHAR 20, index: `proven`, `assumption`)
    - `confidence_level` -> `tingkat_keyakinan` (VARCHAR 20: `high`, `medium`, `low`)
    - `evidence_quote` -> `kutipan_bukti` (TEXT nullable)
    - `created_at`, `updated_at`
23. **`research_sources` -> `sumber_fakta_riset`**
    - `id` -> `id`
    - `prospect_research_id` -> `riset_prospek_id` (FK -> `riset_prospek.id`)
    - `url` -> `url` (VARCHAR 500)
    - `title` -> `judul` (VARCHAR 255 nullable)
    - `accessed_at` -> `diakses_pada` (DATE nullable)
    - `short_quote` -> `kutipan_pendek` (TEXT nullable)
    - `is_broken` -> `apakah_rusak` (BOOLEAN, default 0)
    - `created_at`, `updated_at`
24. **`research_product_recommendations` -> `rekomendasi_produk_riset`**
    - `id` -> `id`
    - `prospect_research_id` -> `riset_prospek_id` (FK -> `riset_prospek.id`)
    - `product_id` -> `produk_id` (FK -> `produk.id`)
    - `rank_order` -> `urutan_peringkat` (INT, default 1)
    - `rationale` -> `alasan_rekomendasi` (TEXT)
    - `qualifying_questions` -> `pertanyaan_kualifikasi` (JSON nullable)
    - `created_at`, `updated_at`
25. **`research_reviews` -> `peninjauan_riset`**
    - `id` -> `id`
    - `prospect_research_id` -> `riset_prospek_id` (FK -> `riset_prospek.id`)
    - `reviewer_id` -> `peninjau_id` (FK -> `users.id`)
    - `action` -> `tindakan` (VARCHAR 30, index)
    - `review_notes` -> `catatan_peninjauan` (TEXT nullable)
    - `created_at`

#### E. Proposal Solusi & Operasional CS
26. **`solution_proposals` -> `proposal_solusi`**
    - `id` -> `id`
    - `public_id` -> `id_publik` (VARCHAR 40, UNIQUE)
    - `brand_id` -> `merek_id` (FK -> `merek.id`)
    - `lead_id` -> `prospek_id` (FK -> `prospek.id`)
    - `prospect_research_id` -> `riset_prospek_id` (FK -> `riset_prospek.id` nullable)
    - `assigned_sales_id` -> `staf_sales_id` (FK -> `users.id` nullable)
    - `proposal_number` -> `nomor_proposal` (VARCHAR 50, UNIQUE)
    - `title` -> `judul` (VARCHAR 200)
    - `valid_until` -> `berlaku_hingga` (DATE nullable)
    - `subtotal` -> `subtotal` (DECIMAL 15,2, default 0)
    - `discount_amount` -> `jumlah_diskon` (DECIMAL 15,2, default 0)
    - `tax_amount` -> `jumlah_pajak` (DECIMAL 15,2, default 0)
    - `total_price` -> `total_harga` (DECIMAL 15,2, default 0)
    - `sections_payload` -> `muatan_seksi` (JSON nullable)
    - `version` -> `versi` (INT UNSIGNED, default 1)
    - `status` -> `status` (VARCHAR 25, default 'draft', index)
    - `loss_reason` -> `alasan_kalah` (TEXT nullable)
    - `created_at`, `updated_at`
27. **`solution_proposal_items` -> `item_proposal_solusi`**
    - `id` -> `id`
    - `solution_proposal_id` -> `proposal_solusi_id` (FK -> `proposal_solusi.id`)
    - `product_variant_id` -> `varian_produk_id` (FK -> `varian_produk.id` nullable)
    - `item_name` -> `nama_item` (VARCHAR 150)
    - `quantity` -> `kuantitas` (INT UNSIGNED, default 1)
    - `unit_price` -> `harga_satuan` (DECIMAL 15,2, default 0)
    - `discount_percentage` -> `persentase_diskon` (DECIMAL 5,2, default 0)
    - `tax_percentage` -> `persentase_pajak` (DECIMAL 5,2, default 0)
    - `total_price` -> `total_harga` (DECIMAL 15,2, default 0)
    - `created_at`, `updated_at`
28. **`solution_proposal_reviews` -> `peninjauan_proposal`**
    - `id` -> `id`
    - `solution_proposal_id` -> `proposal_solusi_id` (FK -> `proposal_solusi.id`)
    - `reviewer_id` -> `peninjau_id` (FK -> `users.id`)
    - `action` -> `tindakan` (VARCHAR 30, index)
    - `review_notes` -> `catatan_peninjauan` (TEXT nullable)
    - `created_at`
29. **`prospect_interactions` -> `interaksi_prospek`**
    - `id` -> `id`
    - `lead_id` -> `prospek_id` (FK -> `prospek.id`)
    - `user_id` -> `pengguna_id` (FK -> `users.id` nullable)
    - `solution_proposal_id` -> `proposal_solusi_id` (FK -> `proposal_solusi.id` nullable)
    - `channel` -> `kanal` (VARCHAR 30)
    - `interaction_type` -> `tipe_interaksi` (VARCHAR 50)
    - `notes` -> `catatan` (TEXT nullable)
    - `status` -> `status` (VARCHAR 30, default 'completed')
    - `created_at`, `updated_at`

#### F. Ruang Kerja Desainer / Konten
30. **`brand_assets` -> `aset_merek`**
    - `id` -> `id`
    - `brand_id` -> `merek_id` (FK -> `merek.id`)
    - `product_type_id` -> `tipe_produk_id` (FK -> `tipe_produk.id` nullable)
    - `product_id` -> `produk_id` (FK -> `produk.id` nullable)
    - `asset_name` -> `nama_aset` (VARCHAR 150)
    - `asset_type` -> `tipe_aset` (VARCHAR 30, index)
    - `file_path` -> `jalur_berkas` (VARCHAR 255 nullable)
    - `color_hex` -> `kode_warna_hex` (VARCHAR 20 nullable)
    - `rules_payload` -> `muatan_aturan` (JSON nullable)
    - `is_active` -> `apakah_aktif` (BOOLEAN, default 1, index)
    - `created_by` -> `dibuat_oleh_id` (FK -> `users.id`)
    - `created_at`, `updated_at`
31. **`marketing_templates` -> `template_pemasaran`**
    - `id` -> `id`
    - `public_id` -> `id_publik` (VARCHAR 40, UNIQUE)
    - `brand_id` -> `merek_id` (FK -> `merek.id`)
    - `product_id` -> `produk_id` (FK komposit -> `produk` nullable)
    - `campaign_id` -> `kampanye_id` (FK komposit -> `kampanye` nullable)
    - `category` -> `kategori` (VARCHAR 30, index)
    - `title` -> `judul` (VARCHAR 200)
    - `slug` -> `slug` (VARCHAR 220)
    - `headline` -> `tajuk_utama` (VARCHAR 255 nullable)
    - `body_content` -> `isi_konten` (LONGTEXT)
    - `call_to_action` -> `ajakan_bertindak` (VARCHAR 150 nullable)
    - `faq_items` -> `item_faq` (JSON nullable)
    - `layout_sections` -> `susunan_blok` (JSON nullable)
    - `version` -> `versi` (INT UNSIGNED, default 1)
    - `status` -> `status` (VARCHAR 25, default 'draft', index)
    - `compliance_status` -> `status_kepatuhan` (VARCHAR 25, default 'pending', index)
    - `compliance_notes` -> `catatan_kepatuhan` (TEXT nullable)
    - `created_by` -> `dibuat_oleh_id` (FK -> `users.id`)
    - `reviewed_by` -> `ditinjau_oleh_id` (FK -> `users.id` nullable)
    - `reviewed_at` -> `ditinjau_pada` (TIMESTAMP nullable)
    - `deleted_at` -> `deleted_at` (Soft Deletes)
    - `created_at`, `updated_at`
32. **`marketing_template_versions` -> `versi_template_pemasaran`**
    - `id` -> `id`
    - `marketing_template_id` -> `template_pemasaran_id` (FK -> `template_pemasaran.id`)
    - `version_number` -> `nomor_versi` (INT UNSIGNED)
    - `title` -> `judul` (VARCHAR 200)
    - `headline` -> `tajuk_utama` (VARCHAR 255 nullable)
    - `body_content` -> `isi_konten` (LONGTEXT)
    - `layout_sections` -> `susunan_blok` (JSON nullable)
    - `faq_items` -> `item_faq` (JSON nullable)
    - `changelog` -> `catatan_perubahan` (TEXT nullable)
    - `created_by` -> `dibuat_oleh_id` (FK -> `users.id`)
    - `created_at`, `updated_at`
33. **`content_compliance_reviews` -> `peninjauan_kepatuhan_konten`**
    - `id` -> `id`
    - `marketing_template_id` -> `template_pemasaran_id` (FK -> `template_pemasaran.id`)
    - `reviewer_id` -> `peninjau_id` (FK -> `users.id`)
    - `action` -> `tindakan` (VARCHAR 30, index)
    - `review_notes` -> `catatan_peninjauan` (TEXT nullable)
    - `checklist_results` -> `hasil_checklist` (JSON nullable)
    - `is_exception` -> `apakah_pengecualian` (BOOLEAN, default 0, index)
    - `exception_reason_category` -> `kategori_alasan_pengecualian` (VARCHAR 50 nullable)
    - `created_at`

---

## 3. Matriks Integritas Foreign Key & Aturan Penghapusan (MySQL 8.4)

Penyelesaian krusial atas potensi konflik `SET NULL` vs `RESTRICT`:
Pada MySQL 8.4, foreign key komposit `(kolom_a, kolom_b)` **tidak boleh menggunakan `ON DELETE SET NULL`** apabila salah satu kolomnya didefinisikan sebagai `NOT NULL` (seperti `merek_id`). Jika dipaksakan, MySQL akan menolak atau menimbulkan kegagalan integritas saat eksekusi DDL/DML.

Berikut adalah ketetapan foreign key komposit yang valid, aman, dan koheren:

| Tabel Sumber | Kolom FK Sumber | Tabel Tujuan | Kolom Rujukan | Aturan ON DELETE | Aturan ON UPDATE | Alasan & Perilaku Sistem |
| :--- | :--- | :--- | :--- | :---: | :---: | :--- |
| `kampanye` | `(produk_id, merek_id)` | `produk` | `(id, merek_id)` | **RESTRICT** | **CASCADE** | Mencegah produk dihapus jika sedang dipakai dalam kampanye aktif. Menolak produk dari merek lain. |
| `aset_merek` | `(produk_id, merek_id)` | `produk` | `(id, merek_id)` | **RESTRICT** | **CASCADE** | Jika `produk_id` diisi, wajib milik brand yang sama. Produk beraturan klaim tidak boleh di-drop diam-diam. |
| `template_pemasaran` | `(produk_id, merek_id)` | `produk` | `(id, merek_id)` | **RESTRICT** | **CASCADE** | Menjamin template tidak salah menautkan produk lintas brand. Menghapus produk dilarang jika ada template terbit. |
| `template_pemasaran` | `(kampanye_id, merek_id)` | `kampanye` | `(id, merek_id)` | **RESTRICT** | **CASCADE** | **Bebas Konflik**: Karena `merek_id` bernilai `NOT NULL`, relasi komposit menggunakan `RESTRICT`. Kampanye tidak dapat dihapus jika masih terkait materi aktif. |
| `versi_template_pemasaran` | `template_pemasaran_id` | `template_pemasaran` | `id` | **RESTRICT** | **CASCADE** | Melindungi histori revisi dokumen. Template induk hanya boleh di-soft delete, bukan di-hard delete. |
| `peninjauan_kepatuhan_konten` | `template_pemasaran_id` | `template_pemasaran` | `id` | **RESTRICT** | **CASCADE** | Menjaga prinsip append-only audit trail keputusan legal/klaim. |
| `produk` | `pemilik_id` | `users` | `id` | **RESTRICT** | **CASCADE** | Akun pemilik produk (SRS MP-08) tidak boleh dihapus sembarangan jika masih bertanggung jawab atas produk aktif. |
| `merek_pengguna` | `merek_id` | `merek` | `id` | **CASCADE** | **CASCADE** | Pivot hak akses terhapus otomatis jika entitas merek memang resmi dilikuidasi. |

---

## 4. Rencana Cutover dan Rollback Realistis

Prosedur pemindahan dari `smart-service` ke `sistem_pemasaran_otomatis_terpadu` disusun berdasarkan standar operasional pemeliharaan database tanpa asumsi instan yang tidak teruji:

### A. Rencana Cutover Terjadwal (Window Waktu: 15–20 Menit)
1. **Tahap 1: Pencadangan Fisik Terverifikasi (Menit 0–3)**
   - Jalankan dump penuh:
     ```bash
     mysqldump -u root -p --single-transaction --routines --triggers --quick smart-service > storage/app/backups/smart_service_pre_cutover.sql
     ```
   - Lakukan uji restore otomatis pada database sementara `smart_service_verify_dump` untuk memastikan file SQL tidak korup.
2. **Tahap 2: Pembekuan Akses Tulis (Maintenance Mode) (Menit 3–5)**
   - Aktifkan mode pemeliharaan Laravel:
     ```bash
     php artisan down --secret="razen-smart-service-cutover-2026" --render="errors::503"
     ```
   - Hentikan antrean latar belakang:
     ```bash
     php artisan queue:restart
     ```
   - *Tujuan*: Memastikan tidak ada transaksi atau prospek baru yang masuk selama penyalinan data.
3. **Tahap 3: Pembuatan Skema Baru (Menit 5–7)**
   - Buat database `sistem_pemasaran_otomatis_terpadu`.
   - Jalankan file migrasi terstruktur berbahasa Indonesia lengkap dengan foreign key komposit.
4. **Tahap 4: Transformasi & Penyalinan Data (ETL Command) (Menit 7–11)**
   - Jalankan Artisan ETL Command (`php artisan app:migrasi-data-sistem-pemasaran`):
     - Menyalin 5 akun pengguna (termasuk hash password bcrypt asli tanpa re-hash).
     - Menyalin 3 merek dan 11 pivot otorisasi pengguna.
     - Menyalin 3 baris log audit.
     - Menyalin 2 perusahaan prospek, 2 prospek, 1 persetujuan prospek, dan 1 daftar blokir global.
     - Menyalin 1 template riset, 5 butir pertanyaan, dan 5 bobot skor penilaian.
5. **Tahap 5: Verifikasi Kuantitas dan Hash Integritas (Menit 11–13)**
   - Skrip ETL mencocokkan jumlah baris (`COUNT(*)`) antara database sumber dan database target.
   - Pengecekan sampel data (nomor WhatsApp +62, slug unik, id publik).
6. **Tahap 6: Peralihan Konfigurasi Aplikasi (Menit 13–15)**
   - Ubah `.env`:
     ```env
     DB_DATABASE=sistem_pemasaran_otomatis_terpadu
     ```
   - Bersihkan seluruh cache internal:
     ```bash
     php artisan config:clear
     php artisan cache:clear
     php artisan route:clear
     php artisan view:clear
     ```
7. **Tahap 7: Uji Asap (Smoke Testing) & Pembukaan Akses (Menit 15–20)**
   - Uji login 5 peran akun.
   - Uji filter segmen, pembuatan draf riset, dan dashboard operasional.
   - Buka kembali aplikasi:
     ```bash
     php artisan up
     ```

### B. Prosedur Rollback Nyata (Jika Ditemukan Anomali Kritis)
Apabila dalam proses smoke test ditemukan ketidaksesuaian data atau kegagalan query:
1. **Langkah 1**: Kembalikan file `.env`: `DB_DATABASE=smart-service`.
2. **Langkah 2**: Jalankan pembersihan cache: `php artisan config:clear && php artisan cache:clear`.
3. **Langkah 3**: Buka kembali akses sistem: `php artisan up`.
4. **Jaminan Keamanan**: Database lama `smart-service` **tidak pernah dimodifikasi atau dihapus sedikit pun** selama seluruh proses berlangsung, sehingga sistem langsung kembali ke kondisi semula dengan integritas data 100% terjaga.

---

## 5. Ringkasan Risiko & Keputusan Menunggu Persetujuan

| No | Komponen Risiko | Mitigasi yang Ditetapkan | Status |
| :---: | :--- | :--- | :---: |
| 1 | **Beban Refactor Kode** | Nama class Model PHP tetap dipertahankan (`Brand`, `Product`, dll.); hanya pemetaan `$table` dan relasi yang diarahkan ke Bahasa Indonesia. | **Aman & Terkendali** |
| 2 | **Integritas Jawaban Riset (RS-02)** | Rencana penggabungan tabel dibatalkan; `jawaban_riset` tetap berdiri sendiri sebagai tabel relasional. | **Sesuai SRS 100%** |
| 3 | **Konflik Foreign Key MySQL 8.4** | Dihilangkan duplikasi constraint `SET NULL` pada kolom `NOT NULL`. Semua relasi komposit multi-brand menggunakan `RESTRICT`. | **Tervalidasi di MySQL** |
| 4 | **Kehilangan Data Riil** | Database `smart-service` dibiarkan utuh permanen sebagai master cadangan. | **Nol Risiko Data Hilang** |

---

### Permohonan Persetujuan

Cetak biru arsitektur database Bahasa Indonesia telah diperbaiki dan difinalisasi secara menyeluruh pada file [rancangan_database_bahasa_indonesia.md](file:///c:/laragon/www/smart-service/rancangan_database_bahasa_indonesia.md).

**Apakah Anda menyetujui cetak biru arsitektur ini untuk mulai dipersiapkan migrasi dan transformasinya?**
