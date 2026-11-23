# 🤝 Panduan Kontribusi (Contributing Guide)

Terima kasih atas ketertarikan Anda untuk berkontribusi pada pengembangan **SPOT (Sistem Pemasaran Otomatis Terpadu)**! Repositori ini dikelola sebagai monorepo multi-service. Panduan ini dirancang untuk memastikan setiap perubahan kode tetap berkualitas tinggi, teruji, dan sesuai standar arsitektur sistem.

---

## 📑 Daftar Isi
1. [Struktur Monorepo](#1-struktur-monorepo)
2. [Alur Pengembangan (Git Flow)](#2-alur-pengembangan-git-flow)
3. [Standar Pesan Commit (Conventional Commits)](#3-standar-pesan-commit-conventional-commits)
4. [Standar Penulisan Kode (Coding Guidelines)](#4-standar-penulisan-kode-coding-guidelines)
5. [Menjalankan Pengujian (Quality Gate)](#5-menjalankan-pengujian-quality-gate)
6. [Checklist Pengajuan Pull Request (PR)](#6-checklist-pengajuan-pull-request-pr)

---

## 1. Struktur Monorepo

Proyek SPOT terbagi menjadi tiga service utama:
- **`fullstack/`**: Aplikasi core Laravel 13 (PHP 8.3+) + UI Blade + Tailwind CSS v4 + Vite.
- **`api/`**: AI Intelligence Microservice FastAPI (Python 3.11+) + Qdrant Vector Search + LiteLLM.
- **`wa-service/`**: WhatsApp Gateway Node.js 22 (TypeScript) + Baileys multi-device.

---

## 2. Alur Pengembangan (Git Flow)

1. **Fork Repositori**: Buat fork ke akun GitHub Anda atau clone branch aktif jika Anda anggota tim internal.
2. **Sinkronisasi Branch Terbaru**:
   ```bash
   git checkout main
   git pull origin main
   ```
3. **Buat Branch Fitur / Perbaikan**:
   Gunakan format penamaan branch yang deskriptif:
   - Fitur baru: `feat/nama-fitur` (contoh: `feat/dynamic-product-pricing`)
   - Perbaikan bug: `fix/nama-bug` (contoh: `fix/whatsapp-webhook-dedup`)
   - Dokumentasi: `docs/nama-dokumen` (contoh: `docs/api-specs-v1`)
   - Refactoring: `refactor/nama-komponen` (contoh: `refactor/lead-scoring-service`)

4. **Kembangkan Perubahan**: Terapkan perubahan dengan lingkup (*scope*) yang terisolasi dan hindari perubahan tak terkait (*unrelated changes*).

---

## 3. Standar Pesan Commit (Conventional Commits)

Kami mewajibkan format commit berstandar **[Conventional Commits](https://www.conventionalcommits.org/)**:

```text
<type>(<scope>): <deskripsi singkat dalam kalimat aktif>
```

### Tipe Commit:
| Tipe | Penggunaan | Contoh |
|:---|:---|:---|
| `feat` | Penambahan fitur fungsional baru | `feat(inbound): tambah webhook handler lead ads TikTok` |
| `fix` | Perbaikan bug atau galat operasional | `fix(cs): perbaiki race condition auto lead assign` |
| `docs` | Perubahan atau penambahan dokumentasi | `docs(api): perbarui spesifikasi endpoint RAG chat` |
| `refactor` | Perubahan struktur kode tanpa mengubah fungsi | `refactor(proposal): pisahkan generator RAB ke service terpisah` |
| `test` | Menambah atau memperbaiki automated tests | `test(compliance): tambah unit test audit klaim terlarang` |
| `style` | Formatting kode tanpa mempengaruhi logika | `style(views): sesuaikan utility class Tailwind` |
| `chore` | Update dependensi, konfigurasi build, atau tool | `chore(deps): update litellm ke versi 1.40` |

---

## 4. Standar Penulisan Kode (Coding Guidelines)

### A. Komponen Fullstack (Laravel / Blade / JS / CSS)
- **Blade (`resources/views/`)**: Hanya untuk struktur HTML semantik dan presentasi data.
  - ❌ **Dilarang**: Menyisipkan tag `<script>`, tag `<style>`, inline event handler (`onclick`, `onsubmit`), atau static inline style.
  - ✅ **Gunakan**: Utility classes Tailwind v4. Hubungkan interaktivitas UI menggunakan `data-*` attribute ke file JavaScript modular.
- **JavaScript (`resources/js/`)**: Modul interaktif didaftarkan melalui Vite bundler (`resources/js/app.js`).
- **Batasan Panjang File**: Ideal 200–250 baris per file. Maksimal 300 baris (jika melampaui, wajib dipecah menjadi Service, Form Request, Policy, atau Blade Partials).
- **Komentar Kode**: Ringkas, satu baris, dan berbahasa Indonesia baku.

### B. Komponen AI Microservice (Python / FastAPI)
- Terapkan **Pydantic v2 strict schema** pada setiap request payload dan response model.
- Gunakan asynchronous handler (`async def`) untuk seluruh endpoint non-blocking I/O.
- Terapkan guardrail anti-halusinasi harga: pastikan bot tidak memberikan estimasi harga di luar knowledge base terverifikasi.

---

## 5. Menjalankan Pengujian (Quality Gate)

Sebelum mengajukan Pull Request, Anda **wajib** memastikan seluruh pengecekan lokal lulus tanpa error:

```bash
# 1. Jalankan audit standar sintaks Blade & CSS Laravel
cd fullstack && php scripts/audit_standards.php && cd ..

# 2. Validasi kompilasi Blade view & asset Vite
cd fullstack && php artisan view:cache && php artisan view:clear && npm run build && cd ..

# 3. Jalankan automated test suite backend Laravel
cd fullstack && php artisan test && cd ..

# 4. Jalankan automated test suite AI service
cd api && pytest && cd ..

# Atau jalankan seluruh test melalui Makefile di root:
make test
```

---

## 6. Checklist Pengajuan Pull Request (PR)

Pastikan checklist berikut terpenuhi sebelum meminta review:
- [ ] Judul PR mengikuti konvensi `type(scope): Deskripsi singkat`.
- [ ] Menjelaskan masalah yang diselesaikan dan solusi yang diimplementasikan.
- [ ] Menautkan nomor Issue terkait (contoh: `Closes #42`).
- [ ] Seluruh automated test lulus (`make test` exit code 0).
- [ ] File baru atau perubahannya tidak melanggar batas baris kode (< 300 baris).
- [ ] Tidak ada file konfigurasi rahasia (`.env`), API key, atau token sesi yang ter-commit.
- [ ] Dokumentasi di folder `docs/` telah diperbarui jika ada perubahan API, skema DB, atau alur kerja sistem.
