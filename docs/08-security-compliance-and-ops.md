# 08. Kepatuhan Keamanan, Privasi & Operasional (Security, Compliance, and Ops)

Dokumen ini menjelaskan kontrol keamanan teknis, penegakan privasi sesuai UU No. 27/2022 tentang Perlindungan Data Pribadi (UU PDP), serta prosedur operasional sistem.

---

## 1. Matriks Role-Based Access Control (RBAC)

Aplikasi menerapkan kontrol hak akses granular berdasarkan 6 peran:

| Modul / Fitur | Super Admin | Manajer Pemasaran | Staf CS & Sales | Staf Riset & Data | Desainer Konten | Pengguna Publik |
|:---|:---:|:---:|:---:|:---:|:---:|:---:|
| **Manajemen Brand & User** | ✅ Penuh | ❌ | ❌ | ❌ | ❌ | ❌ |
| **Konfigurasi Budget Ads** | ✅ Penuh | ✅ Penuh | ❌ | ❌ | ❌ | ❌ |
| **Lead Discovery & Riset** | ✅ Penuh | ✅ Lihat/Setujui | ❌ | ✅ Penuh | ❌ | ❌ |
| **Omnichannel CS & Chat** | ✅ Penuh | ✅ Pantau | ✅ Penuh | ❌ | ❌ | ❌ |
| **Katalog & Dynamic Schema** | ✅ Penuh | ✅ Kelola | 👁️ Lihat Saja | 👁️ Lihat Saja | ✅ Edit Tampilan | 👁️ Publik View |
| **Audit Log & Privasi Data** | ✅ Penuh | ❌ | ❌ | ❌ | ❌ | ❌ |

---

## 2. Kepatuhan UU Perlindungan Data Pribadi (UU PDP No. 27/2022)

Sistem SPOT mengimplementasikan kewajiban pengendali data pribadi:
1. **Pencatatan Persetujuan (Consent Logging)**:
   - Setiap formulir publik merekam persetujuan eksplisit, cap waktu (*timestamp*), serta versi klausul privasi yang disetujui.
2. **Hak Menghapus Data (Right to Erasure / Dilupakan)**:
   - Endpoint dan tombol di admin panel untuk menghapus atau menganonimkan data prospek secara permanen jika diminta oleh pemilik data.
3. **Hak Portabilitas Data**:
   - Kemampuan mengekspor seluruh riwayat data terkait prospek dalam format terstruktur (JSON/CSV).
4. **Enkripsi Data Sensitif (At Rest & In Transit)**:
   - Menggunakan TLS 1.3 untuk transmisi jaringan.
   - Kolom nomor kontak WhatsApp dan surel dienkripsi menggunakan kunci `APP_KEY` sebelum disimpan ke tabel basis data.

---

## 3. Strategi Cadangan & Pemulihan (Backup & Disaster Recovery)

- **Database Backup**:
  - Snapshot harian otomatis disimpan ke storage terisolasi dengan retensi 30 hari.
- **Sesi WhatsApp**:
  - Folder `wa-service/sessions/` dicadangkan secara berkala untuk menghindari kebutuhan pemindaian ulang QR code jika terjadi kegagalan server.
- **Qdrant Vector Database**:
  - Pengambilan snapshot berkala koleksi embedding vektor produk dan knowledge base.
