# 📋 Catatan Perubahan (Changelog)

Semua perubahan penting pada proyek **SPOT (Sistem Pemasaran Otomatis Terpadu)** akan dicatat dalam berkas ini.

Format penulisan berpedoman pada prinsip [Keep a Changelog](https://keepachangelog.com/id/1.0.0/), dan versi proyek mengikuti [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [1.0.0] - 2024-11-20

### Ditambahkan (Added)
- **Arsitektur Monorepo**: Integrasi tiga service utama (`fullstack/` Laravel 13, `api/` FastAPI Python, dan `wa-service/` Node.js Baileys).
- **Core Multi-Brand & Dynamic Product**:
  - Isolasi data multi-brand dengan middleware scoping data.
  - Skema produk dinamis (`ProductType` dan `ProductTypeField`) tanpa migrasi database.
  - Role-Based Access Control (RBAC) 6 peran pengguna.
- **Jalur Inbound & Periklanan**:
  - Webhook handler untuk Meta Ads, Google Ads, dan TikTok Ads instant lead form.
  - Integrasi payment gateway Duitku (Virtual Account, QRIS, E-Wallet).
  - Server-Side Conversions API (CAPI) untuk Meta dan Google Ads.
- **Jalur Outbound & AI Microservice**:
  - Lead discovery otomatis via Serper API dan Google Places API.
  - AI Research Engine (FastAPI) untuk analisis ICP dan ekstraksi data prospek.
  - Generator Proposal PDF otomatis dengan kalkulasi RAB dinamis.
  - Broadcast multi-channel (WhatsApp & Email) berkecepatan teratur (*rate-limited*).
- **Omnichannel CS & Hybrid RAG**:
  - WhatsApp Gateway Baileys multi-device dengan hot-reload sesi.
  - Hybrid RAG Chatbot (Qdrant vector retrieval + BM25 keyword matching).
  - Guardrail anti-halusinasi harga dan smart handover ke CS manusia.
  - Dashboard analitik eksekutif (ROAS, CAC, CPL, performa agen CS).
- **Kepatuhan Regulasi**:
  - Modul kepatuhan UU PDP No. 27/2022 (pencatatan persetujuan/consent, hak hapus, hak ekspor, audit log).
