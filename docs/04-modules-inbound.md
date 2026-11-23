# 04. Modul Pemasaran Inbound & Otomasi Iklan (Inbound Modules)

Modul inbound bertugas menangkap prospek dari jalur berbayar (*paid traffic*), memvalidasi konversi, dan menyelaraskan data dengan platform periklanan digital.

---

## 1. Webhook Lead Form Terpadu (Meta, Google, TikTok)

Sistem menyediakan endpoint penerima webhook terpusat di `fullstack/routes/api.php`:

```text
POST /api/webhook/leads/{provider}
Provider yang didukung: 'meta', 'google', 'tiktok'
```

### Alur Kerja Penanganan Webhook:
1. **Verifikasi Tanda Tangan (Signature Verification)**:
   - Header payload dicocokkan dengan secret key webhook platform iklan untuk mencegah spoofing request.
2. **Normalisasi Data Masuk**:
   - Skema payload yang berbeda-beda dari tiap penyedia dinormalisasi ke struktur entitas `Lead` internal.
3. **Penyimpanan & Enkripsi**:
   - Kolom nomor telepon dan email secara otomatis dienkripsi dan dicek terhadap aturan izin privasi (UU PDP).
4. **Trigger Otomasi**:
   - Sistem memicu dispatch event `LeadCreated` untuk ditangani oleh background queue worker.

---

## 2. Builder Landing Page & Pelacakan Attribution

Aplikasi menyajikan landing page produk dengan kemampuan pelacakan atribusi pemasaran:
- **Pelacakan UTM Lengkap**: Menyimpan parameter `utm_source`, `utm_medium`, `utm_campaign`, `utm_term`, dan `utm_content` ke dalam sesi pengguna.
- **Click ID Capturing**: Menangkap `fbclid` (Meta), `gclid` (Google), dan `ttclid` (TikTok) untuk pelacakan server-side yang akurat.
- **Formulir Responsif**: Komponen formulir pemesanan dan formulir konsultasi cepat dengan validasi real-time.

---

## 3. Integrasi Pembayaran (Duitku Payment Gateway)

Proses transaksi online ditangani melalui Duitku Payment Gateway:
- **Metode Pembayaran**: Virtual Account (BCA, Mandiri, BNI, BRI), QRIS Dinamis, dan E-Wallet (OVO, Dana, ShopeePay).
- **Callback Notifikasi (`POST /api/webhook/duitku/callback`)**:
  - Memverifikasi checksum SHA256 dari parameter callback.
  - Memperbarui status transaksi menjadi `PAID`.
  - Memicu pembuatan invoice otomatis dan pengiriman tiket/konfirmasi WhatsApp.

---

## 4. Server-Side Conversions API (CAPI)

Untuk mengatasi keterbatasan pelacakan client-side (seperti ad-blocker dan kebijakan privasi browser):
- **Meta Conversions API**: Mengirim event `Purchase` dan `Lead` terverifikasi langsung dari server ke endpoint Graph API Meta.
- **Google Ads Offline Conversion Tracking**: Mengunggah data konversi yang cocok dengan nilai `gclid` yang tersimpan.
- **Pencocokan Data Hash**: Data email dan nomor telepon di-hash dengan SHA-256 sebelum dikirimkan ke endpoint CAPI sesuai standar industri.
