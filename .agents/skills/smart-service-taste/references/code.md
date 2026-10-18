# Standar Penulisan Kode Smart Service

Pedoman ini mengikat seluruh source code pada proyek Smart Service, mencakup backend PHP/Laravel, frontend Blade, CSS, dan JavaScript.

---

## 1. Arsitektur dan Struktur File

- **Pemisahan Kode Berlaku Global**: Aturan modularitas dan pemisahan tanggung jawab berlaku untuk **SEMUA file aplikasi**, seluruh role, dan seluruh modul (Backend, Frontend Blade, CSS, JS, Test).
- **Prinsip Tanggung Jawab Tunggal (*Single Responsibility*)**: Setiap file, class, method, atau partial harus memiliki tujuan spesifik yang terdefinisi dengan jelas. File dengan tanggung jawab berbeda wajib dipecah menjadi unit-unit terpisah yang kohesif.
- **Batasan Panjang File**:
  - Ukuran ideal file berkisar antara **200–250 baris** atau kurang.
  - Lakukan evaluasi mendalam dan wajib lakukan pemecahan jika file mendekati atau melebihi **300 baris**.
  - Jika satu file terpaksa di atas 300 baris karena satu tanggung jawab yang tidak wajar dipecah (misalnya seeder komprehensif atau kamus pemetaan), dokumentasikan alasannya dengan jelas.
  - **Hindari Over-Splitting**: Dilarang memotong file kecil berlebihan (misalnya 5-10 baris) hanya demi mengejar angka metrik jika pemecahan tersebut mengaburkan konteks atau mempersulit navigasi.
- **Kering (*DRY - Don't Repeat Yourself*)**: Hindari duplikasi logika bisnis maupun markup berulang. Ekstraksi hanya jika ada pola berulang nyata.
- **Hindari Abstraksi Berlebihan (*KISS / YAGNI*)**: Jangan membuat antarmuka (*interface*), trait perantara, atau lapisan wrapper jika tidak ada kebutuhan polimorfisme atau variasi logika yang konkret.

---

## 2. Template Blade dan Antarmuka Modular

- **Fokus Blade**: Template Blade hanya bertugas menyusun markup HTML, struktur DOM, dan rendering data presentasi.
- **Penyederhanaan dan Konsolidasi Partial (6 Kategori Standar)**:
  - Gunakan enam kategori partial utama yang modular dan kohesif:
    1. `header.blade.php` — judul halaman, deskripsi, dan tindakan utama halaman.
    2. `filter.blade.php` — bilah pencarian dan penyaringan data.
    3. `table.blade.php` — tabel data, baris record, pagination, dan aksi tabel.
    4. `form.blade.php` — seluruh kelompok input untuk proses Tambah/Edit.
    5. `modal.blade.php` — dialog modal Tambah/Edit dan dialog fitur yang sesuai.
    6. `show.blade.php` — informasi dan bagian detail suatu record.
  - **Prinsip Modularitas**: Keenam partial tersebut adalah pola standar, bukan kewajiban membuat file kosong jika modul tidak memerlukan kategori tersebut.
  - **Struktur Modul Standar**:
    ```text
    nama_fitur/
    ├── index.blade.php
    ├── create.blade.php
    ├── edit.blade.php
    ├── show.blade.php
    └── partials/
        ├── header.blade.php
        ├── filter.blade.php
        ├── table.blade.php
        ├── form.blade.php
        ├── modal.blade.php
        └── show.blade.php
    ```
- **Pembagian Tanggung Jawab Halaman**:
  - `index.blade.php`: Mengorkestrasi pemanggilan header, filter, tabel, dan modal. Tidak menampung seluruh markup komponen tersebut secara inline.
  - `create.blade.php` & `edit.blade.php`: Fallback akses langsung atau no-JS, menggunakan kembali `partials/form.blade.php`.
  - `show.blade.php` (folder utama): Menjadi kerangka layout halaman detail dan menyertakan `partials/show.blade.php`.
  - `partials/show.blade.php`: Berisi informasi detail profil, sumber, izin, atau seksi data terkait tanpa menduplikasi kerangka layout luar.
  - `partials/form.blade.php`: Berisi semua kelompok field input Tambah/Edit, digunakan bersama dengan parameter record dan mode.
  - `partials/modal.blade.php`: Menyusun modal dialog Tambah/Edit menggunakan komponen `<x-modal>` global dan menyertakan `partials/form.blade.php`.
- **Konsolidasi Partial Sejenis**:
  - Gabungkan partial berkategori sama apabila memiliki proses dan tanggung jawab yang sejenis (contoh: `form-dasar`, `form-kontak`, `form-relasi` digabung menjadi `form.blade.php`; `modal-tambah` dan `modal-ubah` digabung menjadi `modal.blade.php`; `show-profil`, `show-sumber`, `show-izin` digabung menjadi `show.blade.php`).
  - Dilarang membuat file mikro berlebihan untuk hanya satu input, satu judul, atau satu tombol.
  - Batasan baris: ideal 200–250 baris, target maksimum ~300 baris per file.
- **Format Komentar Blade**:
  - Gunakan komentar satu baris yang ringkas: `{{-- Keterangan singkat --}}`.

---

## 3. CSS dan JavaScript

- **Pemisahan Berkas Wajib**:
  - Seluruh stylesheet kustom wajib berada dalam berkas CSS terpisah di `resources/css/`.
  - Seluruh logika interaktif JavaScript wajib berada dalam modul JS terpisah di `resources/js/`.
  - **Dilarang keras**: Menulis blok tag `<style>...</style>` atau tag `<script>...</script>` langsung di dalam berkas `.blade.php`.
  - **Dilarang keras**: Menggunakan atribut inline `style="..."` untuk penataan statis. Gunakan utilitas Tailwind v4. Pengecualian inline style hanya diizinkan untuk nilai dinamis database (misal: warna hex dinamis).
- **Interaktivitas Bersih Tanpa Inline Handler**:
  - Dilarang menggunakan inline attribute handler seperti `onclick="..."`, `onchange="..."`, `oninput="..."`, `onsubmit="..."`, dsb.
  - Gunakan selektor modern, event listener (`element.addEventListener`), dan atribut data semantik (seperti `data-confirm="..."`, `data-action="..."`, `data-target-id="..."`).
- **Asset Bundling**:
  - Selalu pertahankan dan manfaatkan pipeline Vite Laravel (`@vite(['resources/css/app.css', 'resources/js/app.js'])`).
- **Format Komentar**:
  - CSS: `/* Penjelasan ringkas */`
  - JavaScript: `// Penjelasan ringkas`

---

## 4. Controller dan Logika Backend

- **Audit dan Tanggung Jawab Controller**:
  - Audit controller dari seluruh role secara konsisten.
  - Kelompokkan berdasarkan domain fitur dan tanggung jawab.
  - Logika CRUD standar yang saling berkaitan erat tetap ditempatkan dalam satu resource controller yang kohesif.
  - Operasi proses khusus (seperti validasi status, approval alur, ekspor data) dapat dipisahkan ke dalam single-action controller (`__invoke`) atau sub-controller khusus.
- **Validasi dan Otorisasi Standar Laravel**:
  - Gunakan **Form Request Class** (`php artisan make:request`) untuk semua validasi input kompleks. Jangan membebani controller dengan array validasi panjang.
  - Gunakan **Policy Class** atau Gate untuk otorisasi akses tindakan dan resource data.
- **Eloquent dan Layering**:
  - Manfaatkan fitur native Eloquent (Relationships, Query Scopes, Model Casts, Accessors/Mutators).
  - Dilarang membuat lapisan Service Layer atau Repository Pattern secara membabi buta tanpa kebutuhan arsitektural yang nyata.
- **Integritas Data dan Multi-Brand**:
  - Bungkus operasi multi-tabel dalam transaksi database (`DB::transaction(...)`).
  - Catat perubahan sensitif ke dalam mekanisme Audit Log yang ada.
  - Wajib menjaga isolasi data multi-brand dan Role-Based Access Control (RBAC) pada setiap query.

---

## 5. Standar Komentar Kode

- **Prinsip Utama**: Ringkas, padat, satu baris jika memungkinkan, dan **wajib berbahasa Indonesia**.
- **Contoh Sesuai Standar**:
  ```php
  /** Relasi kampanye produk. */
  public function campaigns(): HasMany
  {
      return $this->hasMany(Campaign::class);
  }
  ```
- **Hindari PHPDoc Tiga Baris**: Jangan gunakan format multiline berulang hanya untuk mendeskripsikan hal sepele:
  ```php
  // SALAH (Dilarang):
  /**
   * Mengambil nama produk
   *
   * @return string
   */
  ```
- Pertahankan PHPDoc multiline hanya apabila memuat anotasi teknis esensial seperti `@param`, `@return`, generic collections, atau type hint yang tidak didukung langsung oleh native PHP.
- Jangan menambahkan komentar pada baris kode yang sudah jelas maksudnya (*self-documenting code*).

---

## 6. Protokol Keamanan dan Batasan Sistem

- **Migration Historis**: Dilarang mengubah file migration yang sudah lama/historis. Tambahkan migration baru jika memerlukan perubahan skema.
- **Larangan Perintah Destruktif**: Dilarang keras menjalankan `php artisan migrate:fresh`, `php artisan migrate:refresh`, atau `php artisan db:wipe` yang dapat menghapus data operasional.
- **Proteksi Data**: Dilarang menghapus atau mereset data pengguna dan transaksi yang sudah ada.
- **Konfigurasi Lingkungan**: Dilarang memodifikasi nilai file `.env`, kredensial production, API key, atau secret token.
- **Routing & Middleware**: Jangan mengubah URL publik, nama route, urutan middleware, atau izin akses yang sudah berjalan tanpa instruksi/kebutuhan eksplisit.
- **Batas Cakupan Modul**: Dilarang menyentuh atau mengerjakan modul AI, integrasi API pihak ketiga eksternal, bot chat, payment gateway, atau tugas bagian tim lain.
- **Kerahasiaan Kode SRS**: Dokumen SRS hanya digunakan sebagai spesifikasi fungsional backend dan alur, dilarang menampilkan kode ID dokumen SRS pada antarmuka publik atau dasbor.
- **Proteksi Berkas Impor/Ekspor**:
  - Semua output berkas CSV wajib disanitasi dari formula injection (karakter awalan `=`, `+`, `-`, `@`, `\t`, `\r` wajib dinetralkan dengan apostrof).
  - Alur proses bertahap wajib menggunakan token sesi terkontrol server (server-side UUID/token) untuk mencegah path traversal dan eksekusi ulang berkas.
  - Kesalahan database mentah (SQL error, nama tabel/kolom) dilarang bocor ke pengguna atau berkas laporan gagal; gunakan pesan semantik yang aman dan catat detail ke log internal.
  - Cache entitas dalam iterasi transaksi batch wajib dibersihkan atau ditunda jika transaksi baris mengalami rollback.

---

## 7. Pemeriksaan Kualitas Otomatis (*Pre-Completion Quality Gate*)

Sebelum menyatakan pekerjaan coding selesai, agen wajib mengeksekusi skrip audit standar:
```sh
php scripts/audit_standards.php
```
Skrip ini memvalidasi:
- Zero `<script>` tag di dalam file Blade.
- Zero `<style>` tag di dalam file Blade.
- Zero inline attribute handlers (`onclick`, `onchange`, `oninput`, `onsubmit`, dsb.).
- Batas panjang file (target <250 baris, evaluasi ketat <300 baris).

Jika terdapat temuan pelanggaran pada berkas yang disentuh, **wajib diperbaiki langsung** sebelum melaporkan tugas kepada pengguna.
