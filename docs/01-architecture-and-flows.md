# 01. Arsitektur Sistem & Alur Kerja (Architecture and Flows)

Dokumen ini mendeskripsikan topologi sistem **SPOT (Sistem Pemasaran Otomatis Terpadu)**, interaksi antar-service dalam monorepo, serta alur end-to-end pemrosesan data inbound dan outbound.

---

## 1. Topologi Layanan (Distributed Monorepo)

SPOT mengadopsi pola arsitektur **Distributed Monorepo** yang memisahkan tanggung jawab komputasi ke dalam tiga service independen yang berkomunikasi melalui HTTP REST API dan event-driven webhook:

```mermaid
graph TB
    subgraph ClientLayer["Klien & Pengguna"]
        Browser["Web Browser (Admin / Staff / Publik)"]
        WAClients["Pengguna WhatsApp (Prospek)"]
    end

    subgraph CoreService["Fullstack Core (Laravel 13 - Port 8000)"]
        WebUI["Blade UI + Tailwind CSS v4"]
        AppLogic["Business Logic Controllers & Services"]
        DB[(Database: SQLite / MySQL)]
        QueueWorker["Laravel Queue Worker"]
    end

    subgraph AIService["AI Intelligence Microservice (FastAPI - Port 8001)"]
        FastAPIApp["FastAPI REST Endpoints"]
        RAG["Hybrid RAG (Dense + BM25 Fusion)"]
        ResearchEngine["AI ICP Research & Scorer"]
        ProposalEngine["Proposal Narrative Synthesizer"]
        VectorDB[(Qdrant Vector Store)]
        LLM["LiteLLM (Gemini / OpenAI / Claude)"]
    end

    subgraph WAService["WhatsApp Gateway (Node.js - Port 8002)"]
        Baileys["Baileys Multi-Device Client"]
        SessionStore["Local Session Store"]
    end

    Browser -->|HTTP / HTTPS| WebUI
    WAClients <-->|WA Protocol| Baileys
    Baileys -->|Incoming Webhook POST| AppLogic
    AppLogic -->|Outgoing Message POST| Baileys
    AppLogic <-->|Synchronous REST API| FastAPIApp
    QueueWorker -->|Async AI Jobs| FastAPIApp
    FastAPIApp <--> VectorDB
    FastAPIApp <--> LLM
```

---

## 2. Alur Kerja Inbound (Iklan Berbayar ke Konversi)

Jalur inbound menangani prospek yang datang dari iklan digital (Meta Ads, Google Ads, TikTok Ads) hingga penyelesaian transaksi.

```mermaid
sequenceDiagram
    autonumber
    actor Lead as Calon Klien
    participant Ads as Meta / Google / TikTok
    participant Web as Laravel Webhook & Landing Page
    participant Payment as Duitku Payment Gateway
    participant AI as FastAPI Microservice
    participant WA as WA Gateway

    alt Melalui Instant Lead Form
        Lead->>Ads: Mengisi Formulir Iklan
        Ads->>Web: Webhook Instant Form Submission
        Web->>Web: Validasi Data, Enkripsi PII, Simpan Lead
    else Melalui Landing Page
        Lead->>Web: Akses Landing Page via UTM Link
        Web->>Web: Catat Session, UTM, & Click ID (fbclid/gclid)
        Lead->>Payment: Checkout Produk & Pilih Metode Pembayaran
        Payment-->>Web: Callback Webhook Notifikasi Pembayaran Sukses
    end

    Web->>AI: Trigger Kualifikasi Awal & Lead Scoring
    Web->>WA: Kirim Notifikasi Konfirmasi Pembelian / Tiket Konsultasi
    WA-->>Lead: Pesan WhatsApp Otomatis
    Web->>Ads: Kirim Event Konversi Terverifikasi via Server-Side CAPI
```

---

## 3. Alur Kerja Outbound (Jemput Bola & AI Proposal)

Jalur outbound dirancang untuk mendeteksi target prospek potensial secara otomatis, melakukan riset terverifikasi, dan menyusun proposal bisnis berbasis AI.

```mermaid
sequenceDiagram
    autonumber
    actor Staff as Staf Riset / Manajer
    participant Core as Laravel Backend
    participant Discovery as Serper / Google Places
    participant AI as FastAPI AI Service
    participant PDF as Generator Proposal PDF
    actor Prospect as Target Prospek

    Staff->>Core: Masukkan Kueri Pencarian (Niche, Kota, Radius)
    Core->>Discovery: Eksekusi Pencarian Data Tempat / Usaha
    Discovery-->>Core: Data Mentah Usaha (Nama, Alamat, Rating, No HP)
    Core->>Core: Deduplikasi Nomor & Verifikasi Riwayat Kontak
    Core->>AI: Kirim Data Prospek untuk Analisis ICP & Riset
    AI->>AI: Ekstraksi Pain Points, Verifikasi Fakta vs Asumsi
    AI-->>Core: Skor Kelayakan ICP (0-100) & Ringkasan Riset
    Staff->>Core: Setujui Prospek untuk Diberikan Penawaran
    Core->>PDF: Generate Proposal Bisnis PDF + Kalkulasi RAB Dinamis
    Core->>Prospect: Kirim Broadcast Penawaran via WhatsApp / Email (Rate-Limited)
```

---

## 4. Mekanisme Antrean & Queue Workers

Untuk menjaga latensi UI tetap rendah (< 200ms), proses komputasi berat dijalankan secara asinkron via database queue:
- `ProcessLeadResearchJob`: Mengirim permintaan riset ke AI service.
- `SendWhatsappBroadcastJob`: Mengirim pesan WA berurutan dengan jeda adaptif (mencegah banned nomor).
- `SendMetaCapiEventJob`: Menghubungi endpoint Meta Conversions API.
- `GenerateProposalPdfJob`: Merender dokumen PDF dengan DomPDF / Browsershot.
