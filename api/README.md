# Razen AI Intelligence Microservice
> "Otak Cerdas" Terpusat untuk Sistem Pemasaran Otomatis Terpadu (Razen Smart Service)
> Mengacu pada Blueprint Master: `docs/prd/00_OVERVIEW_AND_ARCHITECTURE.md` dan `docs/prd/06_PRD_PYTHON_AI_API_SERVICE.md`.

---

## 1. Ikhtisar & Arsitektur Layanan

Layanan ini dibangun menggunakan **Python 3.12+**, **FastAPI**, **AsyncIO**, dan **Pydantic v2 (Strict Schema Enforcement)**. Microservice ini melayani 5 fungsi kecerdasan bisnis utama:

1. **Lead Research & ICP Scoring Engine** (`POST /api/v1/ai/research/analyze`):
   - Meringkas bisnis prospek, mengekstrak pain points operasional, memisahkan secara ketat *Verified Facts* vs *Assumptions*, serta menghitung skor ICP (0-100).
2. **Hybrid RAG Knowledge Base** (`POST /api/v1/ai/knowledge/embed`, `POST /api/v1/ai/knowledge/delete`):
   - Dense vector retrieval digabung dengan Sparse BM25 keyword search via Reciprocal Rank Fusion (RRF), dilengkapi filter multi-tenant (`brand_id`, `product_id`) dan filter dokumen kedaluwarsa (`valid_until`).
3. **Conversational Qualification Agent** (`POST /api/v1/ai/chat/query`):
   - Chatbot kualifikasi WhatsApp/Inbox CS dengan aturan *Zero-Price Hallucination*, intent classifier, slot-filling, dan *Smart Handover Detector* (mengalihkan ke staf CS jika komplain, nego harga, atau diminta).
4. **Proposal Narrative Synthesizer** (`POST /api/v1/ai/proposal/synthesize`):
   - Merangkai narasi solusi kustom dari hasil riset prospek ke template blok proposal PDF.
5. **Content Compliance & Prohibited Claim Checker** (`POST /api/v1/ai/compliance/audit`):
   - Audit teks promosi terhadap kebijakan Meta Ads, UU PDP No. 27/2022, dan regulasi perizinan usaha (Kemenag/PPIU).
6. **CS Quality Analytics** (`POST /api/v1/ai/analytics/score-chat`):
   - Evaluasi percakapan CS manusia/bot mencakup empati, akurasi, dan kecepatan tanggapan.

---

## 2. Cara Menjalankan Layanan

### Menjalankan di Lokal (Development):
```powershell
cd c:\Users\DELL\Documents\razen_system\api

# 1. Aktifkan virtual environment
.\venv\Scripts\Activate.ps1

# 2. Jalankan server (Hot-reload)
python main.py
# Atau:
uvicorn app.main:app --host 0.0.0.0 --port 8001 --reload
```

Dokumentasi interaktif Swagger UI akan dapat diakses di:
👉 **`http://localhost:8001/docs`**

---

## 3. Integrasi dengan Core Backend (Laravel)

File helper integrasi telah disiapkan di Laravel:
- Konfigurasi: `fullstack/config/ai.php`
- Service Class: `fullstack/app/Services/AIService.php`

Contoh pemanggilan dari Controller/Job di Laravel:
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
                'product_name' => 'Sewa Excavator 20 Ton',
                'icp_criteria' => 'Kontraktor jalan atau gedung di Jawa Timur'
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

## 4. Bagian yang Perlu Diubah oleh User (.env)

Buka file `api/.env`:

| Variabel | Nilai Default / Placeholder Saat Ini | Yang Perlu Diubah |
|---|---|---|
| `AI_SERVICE_SECRET_KEY` | `razen_ai_secret_random_token_98374827364` | Samakan dengan nilai `AI_SERVICE_SECRET_KEY` pada `.env` Laravel. |
| `DEFAULT_FAST_MODEL` | `gemini/gemini-1.5-flash` | Pilih model default untuk chatting (`gpt-4o-mini`, `gemini/gemini-1.5-flash`, atau `claude-3-5-haiku`). |
| `GEMINI_API_KEY` | `AIzaSyRandomGeminiPlaceholderKeyXyz987654` | Ganti dengan Google AI Studio / Gemini API Key asli Anda. |
| `OPENAI_API_KEY` | `sk-random-openai-placeholder-key-xyz123456` | Ganti dengan OpenAI API Key asli Anda (jika menggunakan OpenAI). |
| `ANTHROPIC_API_KEY` | `sk-ant-random-placeholder-key-xyz000000` | Ganti dengan Anthropic API Key asli Anda (jika menggunakan Claude). |
| `QDRANT_URL` | `""` (kosong = local storage) | Biarkan kosong untuk penyimpanan vektor lokal di `data/qdrant_storage`, atau isi URL cluster Qdrant Cloud. |
