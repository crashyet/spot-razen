# Standar Pengkodean Permanen Smart Service

Seluruh instruksi pada file aturan ini mengikat setiap agen AI yang bekerja pada repositori `smart-service`.

## 1. Pemisahan Mutlak Blade, JavaScript, dan CSS
- **Blade (`resources/views/`)**:
  - Hanya untuk struktur HTML, directive Blade, komponen Blade, dan rendering data/form.
  - **DILARANG KERAS**:
    - Tag `<script>` di dalam Blade.
    - Tag `<style>` di dalam Blade.
    - Inline event handler: `onclick`, `onchange`, `oninput`, `onsubmit`, `onkeydown`, dsb.
    - Atribut `style="..."` untuk styling statis (wajib menggunakan Tailwind v4 utility classes).
    - Logika bisnis panjang dalam `@php` atau query database langsung di Blade.
  - Inline `style` hanya diizinkan untuk nilai dinamis yang berasal dari database (contoh: warna hex dinamis merek).
- **JavaScript (`resources/js/`)**:
  - Seluruh interaksi UI (modal, dropdown, filter, async fetch, confirm dialog, upload preview) wajib diletakkan di `resources/js/`.
  - Hubungkan dengan markup Blade menggunakan atribut semantik `data-*` (misal: `data-confirm="..."`, `data-action="..."`).
  - Daftarkan modul ke pipeline Vite (`resources/js/app.js`).
- **CSS (`resources/css/`)**:
  - Gunakan utilitas Tailwind v4 untuk styling umum.
  - Gunakan berkas CSS di `resources/css/` hanya untuk styling kustom yang kompleks.

## 2. Batas Panjang File dan Tanggung Jawab
- **Target Ideal**: 200–250 baris per file.
- **Di atas 250 baris**: Wajib dievaluasi dan dipecah secara modular.
- **Di atas 300 baris**: DILARANG untuk file baru atau hasil refaktor tanpa izin/alasan teknis konkret.
- **Tanggung Jawab**:
  - Controller: Tipis, delegasikan ke Form Request, Policy, Service.
  - Blade: Modular, gunakan partials (`partials/`).

## 3. Format Komentar Kode
- Komentar kode WAJIB singkat, satu baris, dan berbahasa Indonesia.
- Contoh: `/** Relasi kampanye produk. */`
- Dilarang PHPDoc multiline untuk penjelasan sederhana.

## 4. Standar UI/UX, Modal CRUD, Dropdown Kustom, dan Tombol Nyata
- **Seluruh Form Tambah/Ubah Wajib Modal Popup**: Form Tambah/Ubah (termasuk form panjang dan editor blok) wajib berupa popup modal (`<x-modal>`) di tengah layar dengan background backdrop blur (`backdrop-blur-xs bg-slate-900/40`), tombol aksi Batal & Simpan Navy `#1D2F8C`, scroll internal, dan mempertahankan input form (`:autoOpen`) jika validasi gagal. Rute `/create` dan `/edit` wajib mengarahkan ke halaman index konteks terkait dengan modal terbuka otomatis (`?action=create` atau `?action=edit&edit_id=...`).
- **Seluruh Dropdown Form Wajib Menggunakan Desain Kustom**: Gunakan `<x-custom-select>`, jangan menggunakan tampilan bawaan browser/Windows. Mendukung navigasi keyboard lengkap (Panah, Enter, Esc), terintegrasi form, dan tidak terpotong container modal.
- **Larangan Kode SRS & Penamaan Teknis (Label Natural)**: Dilarang memunculkan kode requirement teknis SRS seperti `(MP-08)`, `(LP-02)`, `(PR-01)`, `(BC-04)`, `(SG-08)` pada judul, label, teks bantuan, placeholder, card, tombol, modal, notifikasi, maupun pesan validasi. Dilarang menggunakan tanda pagar `#` pada penamaan blok (gunakan: Sorotan Utama, Manfaat Produk, Galeri, Testimoni, Daftar Harga, Tanya Jawab, Hitung Mundur, Tombol Ajakan).
- **Semua Tombol Wajib Berfungsi Nyata**: Tidak boleh ada tombol mati, `href="#"`, tombol submit tanpa form valid, atau event handler yang gagal terpasang. Tombol empty state ("Tambah Aset Pertama", dsb.) wajib membuka modal dengan `data-modal-open`. Tombol "Kembali ke Daftar" atau "Batal" wajib berupa tautan HTML `<a>` dengan route Laravel yang sah.

## 5. Quality Gate Wajib Sebelum Tugas Selesai
1. `php scripts/audit_standards.php` (harus 0 violation).
2. `php scripts/audit_full_ui.php` (harus 0 temuan SRS, 0 inline handler/script/style).
3. `php artisan view:cache && php artisan view:clear` (sukses tanpa error).
4. `npm run build` (sukses tanpa error).
5. `php artisan test` (semua test lulus).
6. Pengujian browser nyata pada interaksi modal, dropdown kustom, dan tombol.
