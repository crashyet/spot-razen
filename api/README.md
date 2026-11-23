# 🧠 Razen AI Intelligence Microservice (FastAPI + LiteLLM + Qdrant)

Microservice kecerdasan buatan terpusat untuk **SPOT (Sistem Pemasaran Otomatis Terpadu) — PT. Razen Smart Service**. Service ini menangani riset prospek otomatis (*ICP scoring*), hybrid RAG (*knowledge base retrieval*), kualifikasi chat dengan jaminan anti-halusinasi harga, sintesis proposal dinamis, dan audit kepatuhan konten promosi.

---

## Daftar Isi

- [Ikhtisar Layanan](#ikhtisar-layanan)
- [Fungsi Kecerdasan Bisnis](#fungsi-kecerdasan-bisnis)
- [Prasyarat Sistem](#prasyarat-sistem)
- [Cara Menjalankan Layanan](#cara-menjalankan-layanan)
- [Konfigurasi Variabel Lingkungan (.env)](#konfigurasi-variabel-lingkungan-env)
- [Daftar Endpoint REST API](#daftar-endpoint-rest-api)
- [Integrasi dengan Core Laravel](#integrasi-dengan-core-laravel)
- [Pengujian (Testing)](#pengujian-testing)
- [Dokumentasi Terkait](#dokumentasi-terkait)

---

## Ikhtisar Layanan

Layanan ini dibangun menggunakan stack modern:
- **Framework**: [FastAPI](https://fastapi.tiangolo.com) (Python 3.11+) dengan arsitektur non-blocking asynchronous (`asyncio`).
- **Skema Validasi**: Pydantic v2 (*Strict Type Enforcement*).
- **LLM Abstraction**: [LiteLLM](https://github.com/BerriAI/litellm) (kompatibel lintas model: Google Gemini 1.5/2.0, OpenAI GPT-4o, Anthropic Claude 3.5).
- **Vector Database**: [Qdrant](https://qdrant.tech) (mendukung mode penyimpanan lokal tanpa server tambahan atau Qdrant Cloud cluster).
- **Pencarian Hibrida**: Dense semantic vector embeddings dikombinasikan dengan Sparse BM25 keyword matching via Reciprocal Rank Fusion (RRF).

---

## Fungsi Kecerdasan Bisnis

1. **Lead Research & ICP Scoring Engine**:
   Menganalisis profil calon prospek bisnis secara instan, mengekstrak tantangan operasional, memisahkan secara ketat **Fakta Terverifikasi** vs **Asumsi**, serta memberikan skor ICP (0–100).
2. **Hybrid RAG Knowledge Base**:
   Menyimpan dokumen dan informasi produk per brand secara terisolasi (`brand_id`, `product_id`) dengan filter kedaluwarsa (`valid_until`).
3. **Conversational Qualification Agent**:
   Chatbot kualifikasi percakapan dengan garansi **Zero-Price Hallucination**, slot-filling, intent classification, dan *Smart Handover Detector* (mengalihkan ke staf CS saat ada komplain atau negosiasi khusus).
4. **Proposal Narrative Synthesizer**:
   Menyusun teks solusi bisnis yang dipersonalisasi dari data riset prospek ke dalam blok template proposal PDF.
5. **Content Compliance & Prohibited Claim Checker**:
   Audit otomatis teks iklan/promosi terhadap regulasi Meta Ads Policy, UU PDP No. 27/2022, dan aturan perizinan usaha.
6. **CS Quality Analytics**:
   Evaluasi otomatis rekaman percakapan CS mencakup dimensi empati, akurasi jawaban, dan ketepatan solusi.

---

## Prasyarat Sistem

- Python 3.11 atau lebih baru
- Virtual environment (`venv`) atau package manager Python (pip/uv)

---

## Cara Menjalankan Layanan

### Menjalankan Secara Mandiri:
```bash
# 1. Pindah ke direktori api
cd api

# 2. Siapkan virtual environment
python3 -m venv .venv
source .venv/bin/activate    # Di Windows: .venv\Scripts\activate

# 3. Pasang dependensi
pip install -r requirements.txt

# 4. Siapkan konfigurasi .env
cp .env.example .env

# 5. Jalankan server FastAPI
python main.py
# Atau menggunakan uvicorn langsung:
uvicorn app.main:app --host 0.0.0.0 --port 8001 --reload
```

Dokumentasi interaktif OpenAPI / Swagger UI dapat diakses di:
👉 **[http://localhost:8001/docs](http://localhost:8001/docs)**

---

## Konfigurasi Variabel Lingkungan (.env)

| Variabel | Deskripsi | Rekomendasi Pengaturan |
|:---|:---|:---|
| `AI_SERVICE_PORT` | Port server FastAPI | `8001` |
| `AI_SERVICE_SECRET_KEY` | Kunci otentikasi Bearer Token dari Laravel | Samakan dengan `AI_SERVICE_SECRET_KEY` di Laravel |
| `DEFAULT_FAST_MODEL` | Model cepat untuk kualifikasi chat | `gemini/gemini-1.5-flash` atau `gpt-4o-mini` |
| `DEFAULT_REASONING_MODEL` | Model penalaran untuk riset mendalam & proposal | `gemini/gemini-1.5-pro` atau `claude-3-5-sonnet` |
| `GEMINI_API_KEY` | Kunci API Google AI Studio | Diperlukan jika menggunakan model Gemini |
| `OPENAI_API_KEY` | Kunci API OpenAI | Diperlukan jika menggunakan model OpenAI |
| `ANTHROPIC_API_KEY` | Kunci API Anthropic | Diperlukan jika menggunakan model Claude |
| `QDRANT_URL` | URL instance Qdrant | Kosongkan untuk penyimpanan lokal di `data/qdrant_storage` |

---

## Daftar Endpoint REST API

| Metode | Endpoint Path | Fungsi |
|:---:|:---|:---|
| `POST` | `/api/v1/ai/research/analyze` | Analisis profil prospek dan scoring ICP |
| `POST` | `/api/v1/ai/knowledge/embed` | Menambahkan dokumen ke RAG knowledge base |
| `POST` | `/api/v1/ai/knowledge/delete` | Menghapus dokumen dari RAG knowledge base |
| `POST` | `/api/v1/ai/chat/query` | Respon kualifikasi chat dengan RAG guardrail |
| `POST` | `/api/v1/ai/proposal/synthesize` | Merangkai narasi solusi kustom proposal PDF |
| `POST` | `/api/v1/ai/compliance/audit` | Audit klaim promosi iklan terhadap regulasi & UU PDP |
| `POST` | `/api/v1/ai/analytics/score-chat` | Scoring kualitas percakapan CS manusia/bot |
| `GET` | `/health` | Pemeriksaan kesehatan layanan & koneksi LLM |

---

## Integrasi dengan Core Laravel

Integrasi dari Laravel dilakukan melalui kelas service `App\Services\AIService`:

```php
use App\Services\AIService;

class LeadController extends Controller
{
    public function research(AIService $ai, Lead $lead)
    {
        $result = $ai->analyzeLeadResearch([
            'lead_name' => $lead->company_name,
            'website_url' => $lead->website,
            'industry_category' => $lead->category,
            'scraped_text' => $lead->raw_scraped_data,
            'target_product' => [
                'product_name' => 'Paket Branding Korporat',
                'icp_criteria' => 'Perusahaan B2B dengan omzet menengah'
            ]
        ]);

        $lead->update([
            'icp_score' => $result['icp_score'],
            'research_summary' => $result['business_summary'],
        ]);
    }
}
```

---

## Pengujian (Testing)

```bash
# Jalankan unit test pytest
pytest tests/ -v
```

---

## Dokumentasi Terkait

- [Arsitektur Sistem & Alur Data](../docs/01-architecture-and-flows.md)
- [Modul Outbound & AI Research](../docs/05-modules-outbound.md)
- [Chatbot & RAG Guardrail](../docs/06-chatbot-and-cs-pipeline.md)
- [Spesifikasi REST API](../docs/07-api-and-webhooks.md)
