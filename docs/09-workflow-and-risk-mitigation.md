# 09. Mesin Alur Otomasi & Mitigasi Risiko (Workflow and Risk Mitigation)

Dokumen ini menjabarkan cara kerja **Automation Rule Engine** serta strategi mitigasi risiko terhadap kendala teknis dan operasional.

---

## 1. Automation Rule Engine (Trigger → Condition → Action)

Sistem SPOT dilengkapi mesin aturan otomasi visual yang memungkinkan pembuat kampanye mendesain logika alur kerja otomatis:

```mermaid
flowchart TD
    Trigger[1. Trigger Pemicu\nContoh: Lead Baru Terdaftar] --> Cond{2. Evaluasi Kondisi\nNilai ICP >= 80 & Kota = Surabaya?}
    Cond -->|Ya| ActionTrue[3. Eksekusi Aksi A\nGenerate Proposal & Kirim WA]
    Cond -->|Tidak| ActionFalse[4. Eksekusi Aksi B\nMasukkan ke Drip Nurturing Campaign]
```

### Komponen Mesin Otomasi:
- **Triggers**: `lead_created`, `payment_completed`, `chat_unhandled_5min`, `proposal_viewed`.
- **Conditions**: Pengecekan atribut profil (kota, rentang budget, skor ICP, brand).
- **Actions**: `send_whatsapp_message`, `assign_to_staff`, `trigger_ai_research`, `send_capi_event`.

---

## 2. Mitigasi Risiko Teknis & Anti-Halusinasi

### A. Pencegahan Halusinasi Harga & Diskon (Zero-Price Hallucination)
- **Problem**: Model LLM umum berpotensi mengarang harga produk atau menjanjikan diskon fiktif kepada prospek.
- **Mitigasi**:
  1. Prompt injection guardrail tingkat sistem yang melarang penyebutan nominal mata uang di luar konteks yang diambil (*retrieved*) dari database produk aktif.
  2. Lapisan validasi post-generation (*output parsing*) yang memverifikasi setiap angka harga terhadap daftar harga resmi brand sebelum pesan diteruskan ke WhatsApp prospek.

### B. Proteksi Akun WhatsApp dari Blokir Meta (Anti-Ban Measures)
- **Problem**: Pengiriman pesan massal berpotensi ditandai sebagai spam oleh algoritma keamanan WhatsApp.
- **Mitigasi**:
  1. Penerapan jeda acak (jitter) 15–45 detik pada antrean pengiriman broadcast.
  2. Pembatasan kuota pengiriman harian berjenjang (*warming up*) untuk nomor telepon yang baru didaftarkan.
  3. Memastikan setiap pesan memiliki opsi opt-out yang jelas dan dihormati seketika oleh sistem.
