# 🛡️ Kebijakan Keamanan (Security Policy)

PT. Razen Smart Service berkomitmen menjaga integritas, kerahasiaan, dan ketersediaan data pengguna serta sistem **SPOT (Sistem Pemasaran Otomatis Terpadu)**. Kami mengapresiasi bantuan peneliti keamanan independen dan komunitas developer dalam menemukan serta melaporkan celah kerentanan secara bertanggung jawab (*responsible disclosure*).

---

## 📦 Versi yang Didukung

Hanya versi rilis aktif berikut yang saat ini menerima pembaruan keamanan (security patches):

| Komponen / Service | Versi Saat Ini | Status Dukungan Keamanan |
|:---|:---:|:---:|
| **Core Fullstack (Laravel)** | `v1.x` (`main`) | ✅ Didukung Aktif |
| **AI Microservice (FastAPI)** | `v1.x` (`main`) | ✅ Didukung Aktif |
| **WA Gateway (Baileys/Express)** | `v1.x` (`main`) | ✅ Didukung Aktif |
| Versi Rilis Lama | `< v1.0.0` | ❌ Tidak Didukung |

---

## 🚨 Tata Cara Melaporkan Kerentanan

Jika Anda menemukan potensi celah keamanan (vulnerability) pada sistem SPOT:

1. **JANGAN membuka GitHub Issue publik** atau membagikan temuan kerentanan di forum umum sebelum perbaikan dirilis.
2. Laporkan secara privat melalui salah satu metode berikut:
   - **GitHub Private Vulnerability Reporting:** Buka tab [Security Advisories](https://github.com/spot-razen/security/advisories) di repositori dan klik **Report a vulnerability**.
   - **Email Keamanan:** Kirim email terenkripsi atau berformat rahasia ke: `security@razen.co.id` dengan subjek `[SECURITY] Laporan Kerentanan: <Nama Komponen>`.

### Informasi yang Dibutuhkan dalam Laporan:
- **Deskripsi Kerentanan:** Penjelasan teknis mengenai sifat bug (misal: SQL Injection, Auth Bypass, IDOR, SSRF, RCE, kebocoran data privasi UU PDP).
- **Langkah Reproduksi (PoC):** Langkah-langkah detail, skrip, atau curl command untuk mereproduksi masalah secara aman tanpa merusak data produksi.
- **Komponen Terdampak:** Service (`fullstack/`, `api/`, atau `wa-service/`), route, atau file kode terkait.
- **Dampak Potensial:** Estimasi risiko eksploitasi terhadap data atau integritas sistem.
- **Usulan Mitigasi:** Saran perbaikan kode jika Anda memilikinya (opsional).

---

## ⏱️ SLA Respons & Penanganan

Tim Keamanan Razen berkomitmen memproses laporan dengan batas waktu berikut:

| Tahapan | Target Waktu (SLA) |
|:---|:---|
| **Konfirmasi Penerimaan Laporan** | Maksimal 1 x 24 jam kerja |
| **Validasi & Penilaian Risiko (Triage)** | 2 – 3 hari kerja |
| **Penyusunan & Pengujian Patch** | 3 – 7 hari kerja (tergantung tingkat keparahan CVSS) |
| **Penerbitan Patch & Release Notes** | Segera setelah patch tervalidasi di lingkungan staging |

---

## 🔒 Standar Kepatuhan Privasi Data (UU PDP No. 27/2022)

Sistem SPOT mematuhi Undang-Undang Perlindungan Data Pribadi (UU PDP) Republik Indonesia:
- Seluruh data PII (*Personally Identifiable Information*) seperti nomor telepon WhatsApp dan email prospek dienkripsi pada layer penyimpanan.
- Hak Subjek Data (Hak untuk dilupakan / *Right to erasure* dan ekspor data) difasilitasi melalui modul kepatuhan di `fullstack/app/Services/ComplianceService.php` dan `api/app/services/compliance_engine.py`.
- Laporan terkait insiden kebocoran data pribadi akan diproses dengan prioritas tertinggi (*Critical Severity*).

---

## 🏆 Program Pengakuan (Hall of Fame)

Untuk menghargai kontribusi yang valid dan mematuhi prinsip *responsible disclosure*, nama atau identitas Anda akan dicantumkan pada bagian **Security Contributors / Hall of Fame** di release notes resmi kami.
