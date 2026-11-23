# 10. Panduan Pengguna & Matriks Keterlacakan (User Guide & Traceability Matrix)

Dokumen ini menyediakan Standar Operasional Prosedur (SOP) ringkas untuk setiap peran pengguna serta matriks keterlacakan terhadap kebutuhan spesifikasi proyek (SRS).

---

## 1. Standar Operasional Prosedur (SOP) per Peran

### 👨‍💼 A. Manajer Pemasaran (Marketing Manager)
1. **Memantau Dasbor Analitik**:
   - Memeriksa metrik ROAS kampanye iklan dan biaya per prospek (CPL) setiap pagi.
2. **Mengatur Anggaran & Kampanye**:
   - Menghubungkan akun iklan baru atau memperbarui webhook form pendaftaran di menu *Pengaturan Iklan*.
3. **Mengevaluasi Kinerja CS**:
   - Memeriksa skor evaluasi otomatis obrolan tim CS di menu *Analisis Kualitas CS*.

---

### 👩‍💻 B. Staf Customer Service & Sales
1. **Menangani Inbox Omnichannel**:
   - Membuka menu *Kotak Masuk* untuk memantau pesan prospek yang dialihkan dari bot (*Handover*).
2. **Memperbarui Tahapan Pipeline (Kanban)**:
   - Menggeser kartu prospek dari kolom *Contacted* ke *Negotiation* atau *Won* setelah terjadi kesepakatan.
3. **Merekam Catatan Prospek**:
   - Menambahkan catatan kebutuhan spesifik klien pada panel detail prospek.

---

### 🔍 C. Staf Riset & Data
1. **Menjalankan Penemuan Prospek**:
   - Menginput kata kunci target usaha dan wilayah di menu *Discovery*.
2. **Memverifikasi Hasil Riset AI**:
   - Meninjau ringkasan fakta vs asumsi serta skor ICP sebelum proposal diterbitkan.

---

## 2. Matriks Keterlacakan Kebutuhan (SRS Traceability Matrix)

| ID Kebutuhan | Deskripsi Kebutuhan Sistem | Modul / Kode Implementasi | Dokumen Terkait |
|:---:|:---|:---|:---:|
| **REQ-CORE-01** | Isolasi data multi-brand pada tingkat query | `fullstack/app/Http/Middleware/ScopeBrand.php` | [`01-architecture-and-flows.md`](./01-architecture-and-flows.md) |
| **REQ-CORE-02** | Skema produk dinamis tanpa migrasi skema | `fullstack/app/Models/ProductType.php` | [`03-database-schema.md`](./03-database-schema.md) |
| **REQ-INB-01** | Integrasi webhook lead Meta, Google, TikTok | `fullstack/app/Http/Controllers/WebhookController.php` | [`04-modules-inbound.md`](./04-modules-inbound.md) |
| **REQ-INB-02** | Integrasi payment gateway Duitku & notifikasi | `fullstack/app/Services/DuitkuService.php` | [`04-modules-inbound.md`](./04-modules-inbound.md) |
| **REQ-OUT-01** | Lead discovery via Serper & Google Places | `fullstack/app/Services/LeadDiscoveryService.php` | [`05-modules-outbound.md`](./05-modules-outbound.md) |
| **REQ-OUT-02** | Riset ICP & pemisahan fakta vs asumsi | `api/app/services/research_engine.py` | [`05-modules-outbound.md`](./05-modules-outbound.md) |
| **REQ-CS-01** | Hybrid RAG chatbot anti-halusinasi harga | `api/app/services/rag_engine.py` | [`06-chatbot-and-cs-pipeline.md`](./06-chatbot-and-cs-pipeline.md) |
| **REQ-CS-02** | Omnichannel WhatsApp gateway multi-device | `wa-service/src/server.ts` | [`06-chatbot-and-cs-pipeline.md`](./06-chatbot-and-cs-pipeline.md) |
| **REQ-SEC-01** | Kepatuhan privasi data & audit trail (UU PDP) | `fullstack/app/Services/ComplianceService.php` | [`08-security-compliance-and-ops.md`](./08-security-compliance-and-ops.md) |
| **REQ-AUTO-01** | Mesin aturan otomasi Trigger-Condition-Action | `fullstack/app/Services/AutomationEngine.php` | [`09-workflow-and-risk-mitigation.md`](./09-workflow-and-risk-mitigation.md) |
