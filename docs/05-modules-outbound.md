# 05. Modul Pemasaran Outbound & Generator Proposal AI (Outbound Modules)

Modul outbound dirancang untuk mendeteksi target prospek potensial (*lead discovery*), menganalisis profil usaha, dan menghasilkan penawaran bisnis yang relevan secara otomatis.

---

## 1. Mesin Pencarian Prospek (Lead Discovery Engine)

Fitur ini membantu staf riset mengidentifikasi prospek usaha baru tanpa perlu scraping manual:
- **Integrasi Serper & Google Places API**:
  - Pencarian berbasis kata kunci usaha (misal: *"Klinik Gigi Surabaya"*, *"Jasa Ekspedisi Semarang"*).
  - Mengambil nama usaha, alamat fisik, nomor kontak WhatsApp, koordinat, situs web, dan rating ulasan.
- **Deduplikasi Cerdas**:
  - Memeriksa nomor telepon terhadap database prospek aktif dan daftar hitam (*suppression list*) untuk mencegah spamming ke kontak yang sama.

---

## 2. AI Research & Analisis ICP (FastAPI Microservice)

Setiap prospek yang ditemukan dapat dianalisis oleh modul AI di `api/app/services/research_engine.py`:
- **Ekstraksi Masalah (Pain Points)**: Menemukan potensi tantangan bisnis prospek berdasarkan deskripsi dan kategori usahanya.
- **Pemisahan Fakta vs. Asumsi**:
  - *Verified Facts*: Data yang secara eksplisit tertera pada profil atau website resmi prospek.
  - *Assumptions*: Hipotesis kebutuhan solusi yang perlu divalidasi lebih lanjut oleh tim sales.
- **Penilaian Skor ICP (0 - 100)**:
  - Skor kecocokan profil prospek terhadap produk yang ditawarkan brand. Hanya prospek dengan skor di atas ambang batas yang disarankan untuk dikirimi proposal.

---

## 3. Generator Proposal Bisnis PDF & Kalkulasi RAB

Sistem dapat menyusun proposal bisnis siap kirim dalam format PDF:
- **Sintesis Narasi Solusi**: Menggabungkan hasil riset AI ke dalam bab pengantar masalah dan rekomendasi solusi.
- **Rencana Anggaran Biaya (RAB) Dinamis**: Menghitung rincian biaya secara otomatis berdasarkan varian produk yang dipilih.
- **Token Akses Publik Aman**: Setiap dokumen proposal diberikan token tautan acak dengan masa berlaku tertentu (*expiration date*).

---

## 4. Mesin Broadcast Penawaran & Drip Campaign

Pengiriman penawaran dilakukan dengan memperhatikan keselamatan nomor dan etika komunikasi:
- **Pengatur Kecepatan (Rate Limiter)**: Mengatur jeda acak antar-pesan WhatsApp (15–45 detik per pesan) untuk menghindari pemblokiran akun.
- **Pemanasan Akun (Warming Schedule)**: Membatasi volume broadcast harian secara bertahap untuk nomor WhatsApp yang baru terhubung.
- **Tautan Berhenti Berlangganan (Unsubscribe)**:
  - Setiap pesan broadcast menyertakan petunjuk berhenti berlangganan (misal: balas `STOP` untuk opt-out), mematuhi standar UU PDP.
