# Alur Kerja Pengembangan Smart Service

Dokumen ini memuat prosedur standar operasi yang wajib dipatuhi oleh pengembang maupun agen AI dalam mengerjakan setiap tugas, perbaikan bug, audit, atau penambahan fitur pada Smart Service.

---

## 1. Siklus Prosedur Pengembangan (9 Langkah Wajib)

Setiap tugas wajib mengikuti 9 tahapan berurutan berikut:

```
[1. Baca SRS & Batasan] ──> [2. Periksa Implementasi Eksisting] ──> [3. Tinjau Taste Skill]
                                                                            │
┌───────────────────────────────────────────────────────────────────────────┘
▼
[4. Rancang Sesuai Tanggung Jawab] ──> [5. Hindari Duplikasi] ──> [6. Batasi Cakupan]
                                                                        │
┌───────────────────────────────────────────────────────────────────────┘
▼
[7. Analisis Dampak & Keamanan] ──> [8. Jalankan Pengujian Valid] ──> [9. Laporan Transparan]
```

1. **Baca SRS dan Batasan Pekerjaan**: Pahami kebutuhan fungsional secara mendalam dan pastikan tidak melanggar batasan proyek.
2. **Periksa Struktur dan Implementasi yang Sudah Ada**: Telusuri Controller, Model, View, Route, dan file aset terkait sebelum menulis kode baru.
3. **Periksa Taste Skill Sebelum Eksekusi**: Selalu jadikan pedoman UI, standar kode, dan komentar di skill ini sebagai acuan utama.
4. **Susun Perubahan Berdasarkan Tanggung Jawab**: Tempatkan logika pada layer yang tepat (Form Request untuk validasi, Policy untuk otorisasi, dsb.).
5. **Hindari Duplikasi File Maupun Logika**: Jangan membuat controller atau blade baru jika sudah ada modul yang semestinya menangani fitur tersebut.
6. **Lakukan Perubahan Hanya pada Cakupan yang Diperlukan**: Jaga perubahan tetap terlokalisasi (*surgical edit*), jangan menyentuh modul yang tidak diminta.
7. **Periksa Keamanan, Kompatibilitas, dan Dampak Perubahan**: Pastikan multi-brand isolation tetap aman, migration historis tidak tersentuh, dan data aman.
8. **Jalankan Pengujian yang Relevan**: Uji secara langsung menggunakan terminal atau command yang sesuai.
9. **Laporkan File yang Berubah Beserta Hasil Pengujian**: Jelaskan ringkasan perubahan dan sertakan bukti eksekusi pengujian secara jujur.

---

## 2. Perintah Verifikasi dan Pengujian

Jalankan perintah berikut pada terminal proyek sesuai cakupan pekerjaan yang dilakukan:

### Audit Standar Kode Otomatis
Untuk memvalidasi batas baris, pemisahan Blade/CSS/JS, dan ketiadaan inline handler:
```powershell
php scripts/audit_standards.php
```

### Verifikasi Routing
Untuk memastikan rute baru atau terubah terdaftar dengan nama, URL, dan controller yang tepat:
```powershell
php artisan route:list
```

### Validasi Kompilasi Blade
Untuk mendeteksi kesalahan sintaksis atau ekspresi Blade sebelum halaman diakses di browser:
```powershell
php artisan view:cache
```

### Verifikasi Build Aset Frontend
Untuk memverifikasi bahwa berkas CSS dan JavaScript di `resources/` lolos bundler Vite tanpa syntax error:
```powershell
npm run build
```

### Menjalankan Automated Test
Untuk memverifikasi fungsionalitas logika bisnis, otorisasi, dan regresi:
```powershell
php artisan test
```

---

## 3. Ketentuan Integritas Pengujian

- **Larangan Klaim Palsu**: Dilarang menyatakan bahwa pengujian berhasil jika perintah uji belum benar-benar dijalankan di terminal dan menghasilkan kode keluar `0`.
- **Penanganan Error**: Jika salah satu tahap verifikasi menghasilkan pesan kegagalan (*error/warning*), selidiki dan selesaikan akar permasalahannya sebelum menyelesaikan tugas.
- **Transparansi Hasil**: Cantumkan cuplikan output hasil uji di dalam ringkasan laporan akhir untuk pengguna.

---

## 4. Quality Gate Permanen (Wajib untuk Semua Tahap)

Setiap implementasi fitur, perbaikan bug, atau refactor pada Tahap 8, Tahap 9, 10, 11, dan tahap berikutnya **wajib lolos 4 pemeriksaan Quality Gate** sebelum pekerjaan dinyatakan selesai:

| Quality Gate | Definisi & Kriteria Kelulusan | Bukti Pemeriksaan Wajib |
| :--- | :--- | :--- |
| **A. Functional Gate** | Seluruh fitur dalam scope bekerja sesuai spesifikasi bisnis, alur proses lengkap, validasi data bekerja, dan tidak ada tombol/link dekoratif yang tidak berfungsi. | Hasil pengujian fitur nyata (eksekusi Feature/Unit test PHPUnit dan skenario penggunaan). |
| **B. Code Quality Gate** | Struktur modular, prinsip DRY, file ideal 200–250 baris (evaluasi & dokumentasi jika >300 baris), pemisahan Blade/CSS/JS (tanpa inline script/handler), tidak ada duplikasi form create/edit, dan komentar singkat berbahasa Indonesia. | Inventaris ukuran baris file yang dibuat/diubah dan audit grep inline script/handler. |
| **C. Security Gate** | Hak akses RBAC terverifikasi, isolasi multi-brand ketat pada setiap query, pencegahan akses lintas brand, validasi integritas relasi, transaksi database atomik, URL publik menggunakan pengenal publik (UUID/public ID), dan proteksi riwayat audit/snapshot. | Verifikasi Policy, Form Request, composite key/scope brand, dan test isolasi brand. |
| **D. UI/UX Gate** | Desain enterprise clean sesuai palet Smart Service, responsif di desktop/tablet/mobile, label Bahasa Indonesia, penanganan error & recovery old input yang andal, modal dengan backdrop blur, tanpa panah dekoratif, dan lolos uji interaksi browser tanpa JavaScript error. | Pengujian interaksi browser (screenshot/DOM/console check) dan verifikasi render view. |

### Larangan Keras Anti-Pola:
1. **Dilarang** membuat Blade berukuran raksasa (600–800 baris). Wajib gunakan partial standar (`header`, `filter`, `table`, `form`, `modal`, `show`).
2. **Dilarang** menyisipkan `<script>` inline atau event handler inline (`onclick`, `onchange`) di dalam file Blade.
3. **Dilarang** menduplikasi formulir panjang antara `create.blade.php` dan `edit.blade.php`.
4. **Dilarang** membuat Controller melampaui batas kewajaran atau memuat logika yang seharusnya berada di Form Request/Policy.
5. **Dilarang** mengklaim 100% selesai hanya karena jumlah test PHPUnit lulus tanpa memeriksa UI dan fungsionalitas nyata di browser.
6. **Dilarang** melanjutkan ke tahap berikutnya sebelum Quality Gate tahap berjalan diselesaikan dan diverifikasi.
