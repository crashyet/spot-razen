# Panduan Gaya Dokumentasi Teknis (Documentation Style Guide)

Panduan standar penulisan dokumentasi teknis resmi untuk proyek **SPOT (Sistem Pemasaran Otomatis Terpadu) — PT. Razen Smart Service**. Panduan ini dijadikan acuan dasar bagi seluruh pengembang dan kontributor saat menulis `README.md`, modul teknis di `docs/`, catatan arsitektur, panduan API, maupun runbook operasional.

---

## Daftar Isi

- [Prinsip Inti](#prinsip-inti)
- [Struktur & Jenis Dokumen](#struktur--jenis-dokumen)
- [Standar Bahasa & Gaya Penulisan](#standar-bahasa--gaya-penulisan)
- [Standar Format Markdown](#standar-format-markdown)
- [Penulisan Blok Kode & Perintah Terminal](#penulisan-blok-kode--perintah-terminal)
- [Diagram Alur (Mermaid)](#diagram-alur-mermaid)
- [Kotak Peringatan (GitHub Markdown Alerts)](#kotak-peringatan-github-markdown-alerts)
- [Daftar Periksa Uji Kelayakan (Review Checklist)](#daftar-periksa-uji-kelayakan-review-checklist)

---

## Prinsip Inti

Setiap dokumen teknis yang dipublikasikan dalam repositori SPOT wajib berpedoman pada 6 prinsip:

| Prinsip | Panduan Implementasi |
|:---|:---|
| **Kejelasan (*Clarity*)** | Sampaikan langsung apa yang perlu dipahami atau dilakukan pembaca tanpa bertele-tele. |
| **Akurasi (*Accuracy*)** | Seluruh perintah, contoh kode, endpoint, dan konfigurasi `.env` wajib diverifikasi terhadap kode aktual. |
| **Keterbacaan Cepat (*Scannability*)** | Manfaatkan sub-heading, tabel perbandingan, bullet points, dan teks tebal untuk mempermudah pemindaian visual dalam 30 detik. |
| **Kemudahan Pemeliharaan (*Maintainability*)** | Hindari mencantumkan nomor baris file statis (misal: `controller.php:125`) yang cepat usang seiring commit baru. |
| **Konsistensi (*Consistency*)** | Gunakan terminologi, penamaan port, dan format path yang seragam di seluruh dokumen. |
| **Berorientasi Pengguna (*Task-Oriented*)** | Tulis dokumentasi dari sudut pandang pemecahan masalah pengguna atau pengembang, bukan sekadar mencatat detail implementasi penulis. |

---

## Struktur & Jenis Dokumen

| Jenis Dokumen | Tujuan | Struktur Wajib |
|:---|:---|:---|
| **Root README** | Orientasi cepat pengunjung & pengembang baru | Header/Badges, Ringkasan Masalah, Arsitektur, Fitur Utama, Quick Start, Port Matrix, Struktur Kode, FAQ, Lisensi |
| **Sub-Service README** | Panduan operasional per microservice | Gambaran modul, prasyarat, instalasi lokal, konfigurasi `.env`, testing, daftar endpoint |
| **Technical Guide (`docs/`)** | Bedah teknis mendalam per modul sistem | Breadcrumb navigasi, Ringkasan, Diagram Mermaid, Bedah Kode & Model, Keamanan/UU PDP, Referensi Terkait |
| **API / Webhook Reference** | Spesifikasi kontrak data antar-service | Endpoint path, metode HTTP, headers autentikasi, contoh request JSON, contoh response JSON, verifikasi signature |

---

## Standar Bahasa & Gaya Penulisan

1. **Bahasa Utama**: Gunakan Bahasa Indonesia yang baku, formal, dan teknis.
2. **Istilah Rekayasa Perangkat Lunak**: Istilah teknis standar industri tetap dipertahankan dalam bahasa Inggris (misalnya: *repository*, *monorepo*, *hot-reload*, *reverse proxy*, *payload*, *webhook*, *rate limiting*, *token*, *lead*, *funnel*).
3. **Kalimat Aktif & Lugas**: Utamakan kalimat imperatif aktif untuk panduan instruksi (contoh: *"Jalankan migrasi basis data"* alih-alih *"Migrasi basis data sebaiknya dilakukan oleh Anda"*).
4. **Hindari Janji Kosong & Spekulasi**: Dokumentasikan hanya fungsionalitas yang telah terpasang di codebase. Jangan mencantumkan label persentase progres fiktif atau fitur yang belum dibuat.

---

## Standar Format Markdown

### Breadcrumb & Navigasi
Setiap berkas dalam direktori `docs/` wajib menyertakan breadcrumb di baris paling atas untuk memudahkan navigasi pembaca:

```markdown
[← Kembali ke README](../README.md) | [Daftar Isi Dokumen](./README.md)
```

### Judul & Hirarki Heading
- Gunakan tepat satu `# H1` di baris pertama sebagai judul dokumen.
- Gunakan `## H2` untuk seksi utama, `### H3` untuk sub-seksi, dan `#### H4` untuk detail teknis spesifik. Hindari melompati level heading (misal dari H2 langsung ke H4).
- Cantumkan **Daftar Isi** (*Table of Contents*) pada dokumen yang memiliki lebih dari 3 seksi utama.

---

## Penulisan Blok Kode & Perintah Terminal

1. **Wajib Label Sintaks Bahasa**: Setiap blok kode wajib memiliki identifier bahasa (contoh: `bash`, `php`, `python`, `typescript`, `json`, `sql`, `yaml`).
2. **Perintah Terminal Siap Salin (*Copy-Paste Friendly*)**:
   - **DILARANG** menyertakan tanda prompt shell (`$` atau `>`) pada perintah yang ditujukan untuk disalin pengguna.

#### Contoh Benar:
```bash
make install
make dev-all
```

#### Contoh Salah:
```bash
$ make install
$ make dev-all
```

*(Catatan: Tanda prompt `$` hanya diperbolehkan jika menampilkan transkrip output interaktif terminal).*

---

## Diagram Alur (Mermaid)

Semua diagram arsitektur, urutan proses, dan skema data harus menggunakan **Mermaid.js** agar dapat dirender otomatis oleh GitHub dan mudah diubah melalui git diff:

- **Arsitektur & Topologi**: `flowchart TD` atau `flowchart LR`.
- **Alur Pesan / Request Antar-Service**: `sequenceDiagram`.
- **Skema Basis Data**: `erDiagram`.
- **Transisi Status**: `stateDiagram-v2`.

Pastikan node label yang memiliki karakter kurung atau tanda hubung diberi tanda kutip ganda, misalnya: `node["FastAPI (:8001)"]`.

---

## Kotak Peringatan (GitHub Markdown Alerts)

Gunakan fitur GitHub Alerts secara proporsional untuk menonjolkan informasi kritis:

> [!NOTE]
> Memberikan konteks tambahan, penjelasan latar belakang, atau informasi default sistem.

> [!TIP]
> Saran efisiensi, shortcut pengembangan, atau praktik rekayasa terbaik.

> [!IMPORTANT]
> Persyaratan krusial atau langkah prasyarat wajib yang tidak boleh dilewati.

> [!WARNING]
> Peringatan potensi kegagalan, perilaku *breaking changes*, atau batasan sistem.

> [!CAUTION]
> Tindakan berisiko tinggi yang dapat menyebabkan kehilangan data permanen atau pelanggaran kepatuhan hukum (misal: penghapusan database, kebocoran data PII UU PDP).

---

## Daftar Periksa Uji Kelayakan (Review Checklist)

Sebelum melakukan commit atau mengajukan Pull Request dokumentasi:

- [ ] Seluruh tautan (*hyperlinks*) relatif antar-file berfungsi dan tidak menghasilkan 404.
- [ ] Semua blok kode memiliki label bahasa yang valid (`bash`, `php`, `python`, dll).
- [ ] Perintah terminal dapat dieksekusi langsung tanpa modifikasi tanda prompt `$`.
- [ ] Diagram Mermaid valid secara sintaksis dan ter-render dengan baik.
- [ ] Informasi konfigurasi port dan variabel `.env` selaras dengan `Makefile` dan `.env.example`.
- [ ] Mematuhi aturan kepatuhan UU PDP No. 27/2022 dan hak cipta PT. Razen Smart Service.
