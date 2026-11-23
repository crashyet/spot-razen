# 06. Chatbot Omnichannel & Pipeline CS (Chatbot and CS Pipeline)

Dokumen ini menguraikan arsitektur penanganan interaksi pelanggan multi-channel, mekanisme Hybrid RAG, serta manajemen alur percakapan antara AI dan agen CS manusia.

---

## 1. Arsitektur Hybrid RAG (Retrieval-Augmented Generation)

Chatbot customer service memanfaatkan kombinasi penelusuran vektor (Qdrant) dan penelusuran kata kunci (BM25) via Reciprocal Rank Fusion (RRF):

```mermaid
flowchart LR
    Query[Pertanyaan Pengguna] --> Dense[Dense Vector Search\nQdrant]
    Query --> Sparse[Sparse Keyword Search\nBM25]
    Dense --> RRF[Reciprocal Rank Fusion\nPerangkingan Skor]
    Sparse --> RRF
    RRF --> Context[Konteks Dokumen Teratas]
    Context --> Guardrail[Guardrail Anti-Halusinasi Harga]
    Guardrail --> LLM[LiteLLM: Gemini / GPT]
    LLM --> Response[Jawaban Terverifikasi ke User]
```

### Karakteristik Utama:
- **Zero-Price Hallucination**: Chatbot dilarang keras menyebutkan angka atau diskon harga yang tidak tertera pada dokumen produk aktif.
- **Multi-Brand Filtering**: Knowledge base diindeks dengan metadata `brand_id` sehingga chatbot brand A tidak akan membocorkan data brand B.
- **Filter Kedaluwarsa**: Dokumen promosi yang telah melampaui tanggal `valid_until` otomatis dikecualikan dari hasil pencarian.

---

## 2. Kotak Masuk Terpadu (Omnichannel Inbox)

Antarmuka dasbor staf CS menyediakan manajemen pesan terpusat:
- **Tampilan Real-Time**: Pesan WhatsApp masuk seketika diperbarui tanpa reload halaman.
- **Catatan Internal (Internal Notes)**: Staf CS dapat menyematkan catatan internal pada obrolan yang hanya terlihat oleh tim sendiri.
- **Label & Segmentasi**: Pengelompokan status kontak (misal: *Hot Lead*, *Menunggu Pembayaran*, *Eskalasi Teknis*).

---

## 3. Smart Handover (AI ke Agen Manusia)

Sistem secara otomatis mendeteksi momen kapan percakapan harus dialihkan dari chatbot AI ke staf CS:
- **Pemicu Pengalihan Otomatis**:
  - Pelanggan mengajukan komplain atau nada bicara terdeteksi kecewa/frustrasi.
  - Pelanggan meminta negosiasi harga khusus atau permintaan kustom.
  - Pengguna secara eksplisit mengetik *"bicara dengan staf"* atau *"hubungi admin"*.
- **Pemberitahuan CS**: Notifikasi audio dan visual muncul di dasbor staf yang sedang bertugas.

---

## 4. Evaluasi Mutu Chatbot & Analitik Eksekutif

- **Scoring Kualitas CS Otomatis**: Endpoint AI mengevaluasi transkrip obrolan berdasarkan parameter keramahan, kecepatan, dan akurasi informasi.
- **Dashboard Metrik Utama**:
  - **ROAS** (*Return on Ad Spend*) per kampanye iklan.
  - **CPL** (*Cost Per Lead*) dan **CAC** (*Customer Acquisition Cost*).
  - Waktu respons rata-rata (*Average Response Time*) staf CS.
