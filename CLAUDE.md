# Smart Service Development Guidelines

Panduan ini menyelaraskan instruksi pengembangan proyek **Smart Service** (`C:\laragon\www\smart-service`) dengan standar `AGENTS.md` dan `.agents/skills/smart-service-taste/`.

---

## 1. Pemisahan Tanggung Jawab (Blade, JavaScript, CSS)

- **Blade (`resources/views/`)**: Hanya untuk struktur HTML dan presentasi data.
  - **Dilarang**: Tag `<script>`, tag `<style>`, inline event handler (`onclick`, `onchange`, `onsubmit`, dsb.), dan static inline `style="..."`.
  - Utility class Tailwind v4 sangat dianjurkan. Dynamic style diperbolehkan hanya untuk nilai runtime murni dari database (contoh: warna hex merek).
- **JavaScript (`resources/js/`)**: Seluruh interaksi UI (modal, konfirmasi, filter dinamis, preview).
  - Hubungkan DOM dengan JavaScript menggunakan `data-*` attribute (misal: `data-confirm="..."`).
  - Masukkan ke bundler Vite (`resources/js/app.js`).
- **CSS (`resources/css/`)**: Styling khusus bila tidak memadai dengan Tailwind utility classes.

---

## 2. Batasan Panjang File

- **Ukuran Ideal**: 200–250 baris per file.
- **Di atas 250 baris**: Wajib dievaluasi dan dipecah secara alami.
- **Di atas 300 baris**: Tidak diperkenankan untuk file kode baru atau refaktor tanpa persetujuan eksplisit.
- Terapkan Single Responsibility Principle (Controller tipis, Form Request untuk validasi, Policy untuk otorisasi, Service untuk logika kompleks, Partials untuk Blade).

---

## 3. Komentar Kode

- Komentar kode WAJIB singkat, satu baris, dan berbahasa Indonesia.
- Contoh: `/** Relasi kampanye produk. */`
- Dilarang PHPDoc multiline untuk penjelasan sepele.

---

## 4. Quality Gate Sebelum Penyelesaian

1. Jalankan `php scripts/audit_standards.php` (wajib 0 pelanggaran).
2. Jalankan `php artisan view:cache && php artisan view:clear` (validasi kompilasi Blade).
3. Jalankan `npm run build` (validasi asset Vite).
4. Jalankan `php artisan test` (seluruh pengujian lulus).
