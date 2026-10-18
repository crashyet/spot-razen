<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.
</laravel-boost-guidelines>

# Aturan Standar Pengembangan Kode Smart Service (Permanen)

Pedoman ini mengikat seluruh pekerjaan pengkodean pada repositori **Smart Service** (`C:\laragon\www\smart-service`).
Wajib dipatuhi sebelum menulis kode, selama implementasi, dan sebelum tugas dinyatakan selesai.

---

## 1. Pemisahan Mutlak: Blade, JavaScript, dan CSS

### A. Blade (`resources/views/`)
Blade HANYA digunakan untuk:
- Struktur HTML, komponen Blade, dan directive presentasional sederhana.
- Menampilkan data dan formulir.
- **DILARANG KERAS**:
  1. Menulis tag `<script>` atau logika JavaScript di dalam file Blade.
  2. Menulis tag `<style>` di dalam file Blade.
  3. Menggunakan inline event handler: `onclick`, `onchange`, `oninput`, `onsubmit`, `onkeydown`, dsb.
  4. Menggunakan inline `style="..."` untuk styling statis (gunakan utility class Tailwind v4).
  5. Menulis logika bisnis panjang via `@php` atau query database langsung di Blade.

*Catatan*: Penggunaan utility class Tailwind pada elemen Blade sangat dianjurkan. Inline `style` hanya diizinkan untuk nilai dinamis murni dari database yang tidak dapat di-generate utility (misalnya background color hex dinamis: `style="background-color: {{ $brand->hex }};"`).

### B. JavaScript (`resources/js/`)
Seluruh interaksi frontend wajib ditulis di direktori `resources/js/`:
- Modal dialog, filter dinamis, AJAX/fetch, upload preview, drag-and-drop, state interaktif.
- Hubungkan markup Blade dengan JavaScript menggunakan atribut `data-*` (misal: `data-confirm="..."`, `data-action="..."`).
- Gunakan modul JS terpisah per fitur atau domain (misal: `resources/js/desainer_konten/`).
- Daftarkan modul ke pipeline Vite existing (`resources/js/app.js`).
- Jangan memindahkan validasi atau otorisasi server-side ke frontend.

### C. CSS (`resources/css/`)
- Gunakan Tailwind CSS v4 utility classes untuk 95%+ kebutuhan antarmuka.
- Jika memerlukan styling khusus yang tidak efisien dengan Tailwind, letakkan di `resources/css/`.
- Jangan membuat selector global yang membocorkan gaya ke modul lain.

---

## 2. Batas Panjang File dan Tanggung Jawab Tunggal

- **Ukuran Ideal**: 200–250 baris per file.
- **Di atas 250 baris**: Wajib dievaluasi dan dipecah berdasarkan batas tanggung jawab alami.
- **Di atas 300 baris**: **DILARANG KERAS** untuk file baru atau hasil refaktor tanpa persetujuan eksplisit.

### Pembagian Tanggung Jawab Alami:
- **Controller**: Menangani HTTP request/response dan delegasi (hindari controller gemuk).
- **Form Request**: Validasi data form (`app/Http/Requests/`).
- **Policy**: Otorisasi akses data dan aksi (`app/Policies/`).
- **Service**: Logika bisnis kompleks multi-langkah (`app/Services/`).
- **Model**: Definisi relasi Eloquent, scope, casts, mutators.
- **Blade View**: Hanya markup HTML presentasi; pecah menjadi partials logis (`header`, `filter`, `table`, `form`, `modal`, `show`, atau sub-seksi domain spesifik).
- **JavaScript**: Interaksi antarmuka klien.

---

## 3. Aturan Standar Komentar Kode
- Komentar kode WAJIB singkat, satu baris, dan berbahasa Indonesia.
- Contoh yang benar: `/** Relasi kampanye produk. */`
- Dilarang menggunakan komentar PHPDoc tiga baris untuk penjelasan sederhana.
- Pertahankan PHPDoc multiline hanya jika diperlukan untuk `@param`, `@return`, generic types, atau anotasi teknis penting.
- Untuk Blade (`{{-- ... --}}`), CSS (`/* ... */`), dan JavaScript (`// ...`), gunakan komentar satu baris yang ringkas.

---

## 4. Standar UI/UX: Larangan Kode SRS & Kewajiban Modal CRUD Sederhana

## 4. Standar UI/UX, Modal CRUD, Dropdown Kustom, dan Label Natural

1. **Seluruh Form Tambah/Ubah Wajib Modal Popup**:
   - Seluruh formulir Tambah/Ubah (termasuk formulir panjang dan editor blok) wajib menggunakan komponen modal terpadu (`<x-modal>`) yang muncul di tengah layar dengan background backdrop blur (`backdrop-blur-xs bg-slate-900/40`).
   - Modal memiliki header, deskripsi, isi form dengan scroll internal (`max-h-[90dvh]`), dan tombol aksi jelas (Batal & Simpan Navy `#1D2F8C`).
   - Wajib mempertahankan isi form dan membuka modal kembali secara otomatis (`:autoOpen`) jika validasi gagal.
   - Rute langsung `/create` dan `/edit` wajib mengarahkan ke halaman index konteks terkait dengan modal terbuka otomatis (`?action=create` atau `?action=edit&edit_id=...`).

2. **Seluruh Dropdown Form Wajib Menggunakan Desain Kustom**:
   - Dilarang menggunakan `<select>` bawaan OS/browser untuk form aplikasi.
   - Gunakan komponen `<x-custom-select>` yang berpenampilan modern (background putih, border halus, rounded-xl, shadow lembut, hover state, pilihan aktif navy/soft blue).
   - Wajib mendukung aksesibilitas keyboard: Arrow Up/Down, Enter, Escape, tab index, dan terintegrasi mulus dengan pengiriman form Laravel serta validasi old input.

3. **Larangan Keras Kode SRS dan Penamaan Teknis (Label Natural)**:
   - Dilarang menampilkan kode requirement SRS seperti `(MP-08)`, `(LP-02)`, `(PR-01)`, `(BC-04)`, `(SG-08)` pada judul, label, teks bantuan, placeholder, card, modal, notifikasi, maupun pesan validasi.
   - Dilarang menggunakan label blok bertanda pagar `#` seperti `Blok #1: HERO`. Gunakan Bahasa Indonesia yang natural: "Sorotan Utama", "Manfaat Produk", "Daftar Harga", "Testimoni", "Tanya Jawab", "Hitung Mundur", "Tombol Ajakan".

4. **Semua Tombol Wajib Berfungsi Nyata**:
   - Tidak boleh ada tombol mati, tautan `href="#"`, tombol submit di luar form tanpa atribut `form`, atau event listener yang tidak terpasang.
   - Tombol empty state ("Tambah Aset Pertama", "Buat Template Baru", dsb.) wajib terhubung dengan modal menggunakan `data-modal-open`.
   - Tombol navigasi ("Kembali ke Daftar", "Kembali", "Batal") wajib menggunakan tautan HTML `<a>` dengan route Laravel yang valid, bukan JavaScript palsu.

---

## 5. Quality Gate Otomatis Sebelum Menyatakan Selesai

Setiap agen pengembang wajib menjalankan pemeriksaan otomatis sebelum mengakhiri pekerjaan:
1. **Audit Standar Kode**:
   ```sh
   php scripts/audit_standards.php
   ```
   *Wajib 0 pelanggaran (zero inline script, zero inline style/handlers, file <250-300 lines).*
2. **Audit UI Menyeluruh (SRS & Handlers)**:
   ```sh
   php scripts/audit_full_ui.php
   ```
   *Wajib 0 temuan kode SRS pada UI, 0 inline handler, 0 inline script/style.*
3. **Kompilasi Blade View**:
   ```sh
   php artisan view:cache && php artisan view:clear
   ```
4. **Build Frontend Vite**:
   ```sh
   npm run build
   ```
5. **Regresi Automated Tests**:
   ```sh
   php artisan test
   ```
   *Seluruh unit dan feature tests wajib passed.*
6. **Verifikasi Browser Nyata**:
   *Wajib menguji interaksi formulir modal, tombol empty state, dropdown kustom, dan navigasi langsung di browser.*

