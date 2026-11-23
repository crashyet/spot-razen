# 07. Spesifikasi API & Webhook (API and Webhooks)

Dokumen ini mendokumentasikan antarmuka pemrograman aplikasi (API) internal, kontrak komunikasi antar-service, serta skema webhook yang didukung.

---

## 1. Komunikasi Antar-Service (Laravel ↔ FastAPI)

Komunikasi dari Laravel Core (`fullstack/`) ke AI Microservice (`api/`) diproteksi menggunakan **Bearer Token** (`AI_SERVICE_SECRET_KEY`).

### A. Endpoint Riset Prospek
- **Method & Path**: `POST /api/v1/ai/research/analyze`
- **Request Body**:
  ```json
  {
    "lead_id": 42,
    "brand_id": 1,
    "business_name": "Klinik Sehat Prima",
    "business_category": "Kesehatan & Gigi",
    "city": "Surabaya",
    "website_url": "https://kliniksehatprima.com",
    "notes": "Memiliki 3 cabang aktif"
  }
  ```
- **Response Model (200 OK)**:
  ```json
  {
    "status": "success",
    "icp_score": 85,
    "verified_facts": [
      "Beroperasi lebih dari 5 tahun",
      "Memiliki fasilitas reservasi online sederhana"
    ],
    "assumptions": [
      "Membutuhkan sistem reminder jadwal pasien otomatis via WhatsApp"
    ],
    "recommended_products": ["Paket Otomasi Booking WA", "Website Landing Page"]
  }
  ```

---

### B. Endpoint Query Chatbot RAG
- **Method & Path**: `POST /api/v1/ai/chat/query`
- **Request Body**:
  ```json
  {
    "brand_id": 1,
    "session_id": "wa_6281234567890",
    "message": "Berapa biaya pembuatan website untuk klinik gigi?",
    "channel": "whatsapp"
  }
  ```
- **Response Model (200 OK)**:
  ```json
  {
    "status": "success",
    "reply_text": "Untuk paket pembuatan website klinik, kami memiliki opsi mulai dari Paket Starter dan Profesional sesuai kebutuhan fitur Anda. Apakah Anda berkenan jika kami kirimkan rincian proposalnya?",
    "confidence_score": 0.94,
    "requires_handover": false,
    "intent": "inquiry_pricing"
  }
  ```

---

## 2. Webhook Masuk (Incoming Webhooks)

### A. Webhook WhatsApp Gateway (dari Node.js Baileys)
- **Path**: `POST /api/webhook/whatsapp`
- **Header**: `Authorization: Bearer <WA_SERVICE_API_KEY>`
- **Payload Struktur**:
  ```json
  {
    "event": "messages.upsert",
    "instance": "razen-cs",
    "data": {
      "from": "6281234567890@s.whatsapp.net",
      "sender_name": "Budi Santoso",
      "message_text": "Halo, saya tertarik dengan layanan pemasaran otomatis.",
      "timestamp": 1732281600
    }
  }
  ```

---

### B. Webhook Pembayaran Duitku
- **Path**: `POST /api/webhook/duitku/callback`
- **Parameter Form / JSON**:
  - `merchantOrderId`: ID unik order transaksi.
  - `resultCode`: `00` menandakan pembayaran sukses.
  - `signature`: Hash SHA256 (`merchantCode + amount + merchantOrderId + apiKey`).
