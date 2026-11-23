# 03. Skema Basis Data & Dynamic Product Engine (Database Schema)

Dokumen ini menjelaskan struktur data, relasi antar-entitas, dan arsitektur **Dynamic Product Schema** yang memungkinkan penambahan jenis produk baru tanpa perlu melakukan migrasi tabel database.

---

## 1. Diagram Relasi Entitas Inti (Core ERD)

```mermaid
erDiagram
    BRAND ||--o{ PRODUCT : owns
    BRAND ||--o{ LEAD : isolates
    BRAND ||--o{ USER : assigns

    PRODUCT_TYPE ||--o{ PRODUCT_TYPE_FIELD : defines
    PRODUCT_TYPE ||--o{ PRODUCT : categorizes
    PRODUCT ||--o{ PRODUCT_FIELD_VALUE : has
    PRODUCT_TYPE_FIELD ||--o{ PRODUCT_FIELD_VALUE : validates

    PRODUCT ||--o{ PRODUCT_VARIANT : offers
    LEAD ||--o{ LEAD_ACTIVITY : tracks
    LEAD ||--o{ PROPOSAL : receives
    LEAD ||--o{ TRANSACTION : converts
    TRANSACTION ||--o{ TRANSACTION_ITEM : includes

    USER ||--o{ AUDIT_LOG : generates
```

---

## 2. Dynamic Product Engine (EAV Teroptimasi)

Salah satu keunggulan SPOT adalah arsitektur katalog produk fleksibel yang mendukung berbagai lini usaha (jasa digital, produk fisik, konsultasi, langganan):

### Struktur Tabel Terkait:
1. **`product_types`**:
   - `id`: Primary key.
   - `brand_id`: Foreign key isolasi per brand.
   - `name`: Nama jenis produk (contoh: *Jasa Pembuatan Web*, *Paket Umroh*, *Langganan SaaS*).
   - `slug`: Identifier URL ramah SEO.
2. **`product_type_fields`**:
   - Menentukan kolom dinamis yang wajib diisi pada jenis produk tersebut.
   - `field_name`: Kunci nama field (contoh: `durasi_kontrak`, `fitur_tambahan`, `kuota_peserta`).
   - `field_type`: Tipe data (`text`, `number`, `boolean`, `select`, `date`, `currency`).
   - `is_required`: Validasi form otomatis.
3. **`product_field_values`**:
   - Menyimpan nilai konkret untuk masing-masing produk berdasarkan definisi field.
   - Dilengkapi caching di level query agar performa baca tetap setara dengan kolom statis.

---

## 3. Entitas Kualifikasi Prospek & Pipeline

1. **`leads`**:
   - Menyimpan informasi identitas prospek: nama, nomor WhatsApp (terenkripsi), email, perusahaan.
   - `icp_score`: Skor kelayakan (0-100) yang dihasilkan oleh microservice AI.
   - `stage`: Tahapan pipeline (contoh: `discovery`, `researched`, `contacted`, `proposal_sent`, `negotiation`, `won`, `lost`).
   - `consent_status`: Status kepatuhan UU PDP (`given`, `revoked`, `pending`).
2. **`lead_activities`**:
   - Catatan interaksi historis (riwayat chat, broadcast terkirim, klik proposal, catatan rapat internal staf).

---

## 4. Mekanisme Audit Trail (Kepatuhan UU PDP)

Setiap aksi perubahan data sensitif dicatat ke tabel **`audit_logs`**:
- `user_id`: Pengguna yang mengeksekusi tindakan.
- `action`: Jenis kegiatan (`CREATE`, `UPDATE`, `DELETE`, `EXPORT`, `ANONYMIZE`).
- `entity_type`: Model yang dimanipulasi (misal: `App\Models\Lead`).
- `old_values` & `new_values`: JSON delta perubahan data.
- `ip_address` & `user_agent`: Metadata keamanan jaringan.

Tabel `audit_logs` diatur memiliki hak akses *append-only* untuk menjamin integritas catatan audit.
