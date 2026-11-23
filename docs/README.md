# 📚 Hub Dokumentasi Teknis SPOT

Selamat datang di pusat dokumentasi resmi **SPOT (Sistem Pemasaran Otomatis Terpadu)** oleh **PT. Razen Smart Service**. Dokumentasi ini dirancang mendalam untuk memandu tim engineering, DevOps, QA, maupun stakeholder dalam memahami dan memelihara ekosistem monorepo SPOT.

---

## 🧭 Panduan Jalur Baca (Reading Path by Role)

Pilih jalur membaca yang paling sesuai dengan kebutuhan peran Anda:

```mermaid
flowchart TD
    Role[Pilih Peran Anda]
    Role --> Dev[Developer / Engineer]
    Role --> Ops[DevOps / System Admin]
    Role --> QA[QA / Product Manager]

    Dev --> D1["01 Arsitektur & Alur"]
    Dev --> D2["02 Setup & Konfigurasi"]
    Dev --> D3["03 Skema Database"]
    Dev --> D4["07 Referensi API & Webhook"]

    Ops --> O1["02 Setup & Konfigurasi"]
    Ops --> O2["08 Keamanan & Operasional"]
    Ops --> O3["09 Mitigasi Risiko"]

    QA --> Q1["04 Modul Inbound"]
    QA --> Q2["05 Modul Outbound"]
    QA --> Q3["06 Chatbot & Pipeline CS"]
    QA --> Q4["10 Panduan SOP & Traceability"]
```

---

## 📑 Indeks Modul Dokumentasi

| Bab | Berkas Dokumen | Lingkup Pembahasan |
|:---:|:---|:---|
| **01** | [`01-architecture-and-flows.md`](./01-architecture-and-flows.md) | Topologi monorepo 3-service, diagram alur data inbound/outbound, event-driven queue. |
| **02** | [`02-installation-and-setup.md`](./02-installation-and-setup.md) | Panduan instalasi lokal/staging, kamus lengkap variabel `.env`, setup SSL & reverse proxy. |
| **03** | [`03-database-schema.md`](./03-database-schema.md) | Entity Relationship Diagram (ERD), skema dynamic product engine, indeks & migrasi. |
| **04** | [`04-modules-inbound.md`](./04-modules-inbound.md) | Form ads tracking (Meta, Google, TikTok), Landing Page builder, integrasi Duitku & CAPI. |
| **05** | [`05-modules-outbound.md`](./05-modules-outbound.md) | Lead discovery (Serper/Places), deduplikasi, AI Research ICP, generator proposal PDF, broadcast. |
| **06** | [`06-chatbot-and-cs-pipeline.md`](./06-chatbot-and-cs-pipeline.md) | Hybrid RAG (Qdrant + BM25), omnichannel inbox CS, evaluasi mutu chat, dashboard analitik. |
| **07** | [`07-api-and-webhooks.md`](./07-api-and-webhooks.md) | Kontrak REST API antar-service, incoming webhooks (Ads & Payment), outgoing triggers. |
| **08** | [`08-security-compliance-and-ops.md`](./08-security-compliance-and-ops.md) | Matriks 6 peran RBAC, audit log immutable, kepatuhan UU PDP No. 27/2022, strategi backup. |
| **09** | [`09-workflow-and-risk-mitigation.md`](./09-workflow-and-risk-mitigation.md) | Automation Rule Engine visual, guardrail anti-halusinasi harga, mitigasi risiko operasional. |
| **10** | [`10-user-guide-and-traceability.md`](./10-user-guide-and-traceability.md) | Standar Operasional Prosedur (SOP) per peran, matrik keterlacakan kebutuhan SRS. |

---

## 📐 Standar & Panduan Kontributor

- [Panduan Gaya Dokumentasi Teknis (DOCUMENTATION_STYLE_GUIDE.md)](./DOCUMENTATION_STYLE_GUIDE.md) — Aturan penulisan, formatting, blok kode, dan diagram Mermaid.
- [Panduan AI Coding Assistant (CLAUDE.md)](../CLAUDE.md) — Panduan perintah, port, dan aturan arsitektur untuk asisten AI.

---

## 🏛️ Tata Kelola Repositori

Untuk berkontribusi atau melaporkan masalah, silakan mengacu pada berkas tata kelola berikut:
- [Kebijakan Keamanan (SECURITY.md)](../SECURITY.md)
- [Panduan Kontribusi (CONTRIBUTING.md)](../CONTRIBUTING.md)
- [Pedoman Perilaku Komunitas (CODE_OF_CONDUCT.md)](../CODE_OF_CONDUCT.md)
- [Catatan Rilis (CHANGELOG.md)](../CHANGELOG.md)
- [Lisensi Penggunaan (LICENSE)](../LICENSE)
