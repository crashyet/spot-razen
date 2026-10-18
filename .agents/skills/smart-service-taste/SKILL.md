---
name: smart-service-taste
description: Panduan standar resmi proyek Smart Service untuk seluruh pekerjaan UI/UX, frontend, backend Laravel, refactor, audit kode, dan alur pengembangan fitur. Wajib dibaca dan diterapkan setiap kali mengerjakan tugas dalam proyek ini.
---

# Smart Service Taste & Quality Skill

Skill ini menetapkan standar mutu, estetika visual, gaya penulisan kode, dan prosedur kerja wajib untuk seluruh ekosistem aplikasi **Smart Service** (Laravel + Vite + Tailwind/Vanilla CSS + Blade).

Setiap kali agen AI atau pengembang mengerjakan tugas pada repositori ini, rujuk dan patuhi berkas acuan spesifik berikut sesuai ranah pekerjaannya:

---

## 1. Modul Acuan Standar

| Kategori | Berkas Acuan | Ringkasan Cakupan |
| :--- | :--- | :--- |
| **Desain Antarmuka & Visual** | [ui.md](./references/ui.md) | Palet warna resmi (`#1D2F8C`, dsb.), standar modal form backdrop blur, sidebar interaktif, header waktu lokal, estetika compact, drawer mobile, dan larangan kode SRS di UI. |
| **Arsitektur & Standar Kode** | [code.md](./references/code.md) | Batas panjang file (200-250 baris), pemisahan Blade/CSS/JS, standar Controller & Form Request, format komentar satu baris bahasa Indonesia, dan protokol keamanan data. |
| **Alur Kerja & Pengujian** | [workflow.md](./references/workflow.md) | 9 tahapan pengembangan wajib, validasi linting/cache/build, pengujian Laravel, serta prinsip kejujuran verifikasi. |
| **Cakupan SRS & Fitur** | [audit_srs_dan_pembersihan.md](./references/audit_srs_dan_pembersihan.md) | Referensi cakupan SRS, fitur, dan keputusan pembersihan (dibaca on-demand saat tugas berkaitan dengan cakupan fitur; tidak memicu audit ulang). |
| **Struktur Database** | [rancangan_database_bahasa_indonesia.md](./references/rancangan_database_bahasa_indonesia.md) | Referensi skema 42 tabel dan konvensi penamaan Bahasa Indonesia (dibaca on-demand saat bekerja pada query/model; tidak memicu migrasi ulang). |

---

## 2. Instruksi Wajib untuk Agen AI

Sebelum membuat rencana aksi atau menulis kode:
1. **Identifikasi Domain Tugas**: Tentukan apakah pekerjaan melibatkan UI, backend, atau keduanya.
2. **Baca Berkas Referensi Terkait**:
   - Jika mengubah Blade, CSS, atau layout visual: baca [references/ui.md](./references/ui.md).
   - Jika membuat/mengubah Controller, Request, Model, Blade, atau JS: baca [references/code.md](./references/code.md).
   - Jika berkaitan dengan lingkup modul atau keputusan pembersihan fitur: baca [references/audit_srs_dan_pembersihan.md](./references/audit_srs_dan_pembersihan.md).
   - Jika berkaitan dengan struktur kolom, relasi, atau skema tabel: baca [references/rancangan_database_bahasa_indonesia.md](./references/rancangan_database_bahasa_indonesia.md).
   - Selalu ikuti 9 langkah pada [references/workflow.md](./references/workflow.md).
   *(Catatan: Referensi SRS dan skema database hanya dibaca saat relevan dengan topik tugas, tidak untuk memicu audit atau migrasi ulang).*
3. **Patuhi Batasan Kritis**:
   - Dilarang menjalankan migration destruktif (`migrate:fresh`, `db:wipe`).
   - Dilarang menampilkan kode teknis SRS seperti `MP-05` di layar pengguna.
   - Pertahankan desain Landing Page dan Login yang sudah disetujui.
   - Komentar kode wajib singkat, satu baris, dan berbahasa Indonesia.
4. **Terapkan 4 Quality Gate Permanen**:
   - **Functional Gate**: Seluruh alur kerja dan fitur terverifikasi tuntas.
   - **Code Quality Gate**: Modular, max 200-250 baris (evaluasi jika >300 baris), form create/edit konsolidasi, zero inline script/handler.
   - **Security Gate**: Multi-brand isolation, RBAC, form request, atomic transaction, pengenal publik pada URL.
   - **UI/UX Gate**: Palet warna Smart Service, responsive layout, modal backdrop blur, zero JavaScript runtime error.
