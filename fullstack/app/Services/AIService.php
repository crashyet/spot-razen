<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIService
{
    /** Base URL layanan mikro FastAPI AI. */
    protected string $baseUrl;

    /** Kunci rahasia Bearer Token untuk otentikasi. */
    protected string $secretKey;

    /** Inisialisasi konfigurasi layanan AI. */
    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.ai_service.url', 'http://localhost:8001'), '/');
        $this->secretKey = config('services.ai_service.secret_key', 'razen_ai_secret_random_token_98374827364');
    }

    /**
     * Helper terpadu untuk panggilan HTTP POST ke FastAPI dengan otentikasi Bearer.
     *
     * @param string $path
     * @param array<string, mixed> $payload
     * @param int $timeout
     * @return array<string, mixed>
     */
    protected function postApi(string $path, array $payload, int $timeout = 25): array
    {
        $url = "{$this->baseUrl}/{$path}";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ])->timeout($timeout)->post($url, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("FastAPI AI call failed ({$path}): " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI AI service gagal ({$path}): " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** Menghasilkan balasan percakapan kualifikasi dan intent extraction via LLM/RAG. */
    public function queryChat(array $payload): array
    {
        return $this->postApi('api/v1/ai/chat/query', $payload, 20);
    }

    /** Menganalisis riset prospek & menghitung skor ICP (Lead Research Engine). */
    public function analyzeLeadResearch(array $payload): array
    {
        $res = $this->postApi('api/v1/ai/research/analyze', $payload, 30);
        return $res['success'] ? (array) $res['data'] : [];
    }

    /** Mengindeks berkas/teks pengetahuan produk ke Qdrant Vector DB via FastAPI RAG Engine (MP-04, CB-01). */
    public function embedKnowledgeDocument(array $payload): array
    {
        return $this->postApi('api/v1/ai/knowledge/embed', $payload, 30);
    }

    /** Menghapus embedding pengetahuan produk dari Qdrant Vector DB (MP-04). */
    public function deleteKnowledgeDocument(array $payload): array
    {
        return $this->postApi('api/v1/ai/knowledge/delete', $payload, 15);
    }

    /** Menjalankan audit kepatuhan konten & klaim terlarang via FastAPI Compliance Engine (MP-08, LP-08). */
    public function auditCompliance(array $payload, int $timeout = 4): array
    {
        return $this->postApi('api/v1/ai/compliance/audit', $payload, $timeout);
    }

    /** Mengambil status pemakaian dan kuota anggaran harian LLM (RS-07, DB-06). */
    public function getBudgetStatus(): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/budget/status";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
            ])->timeout(10)->get($url);

            return $response->successful()
                ? ['success' => true, 'data' => $response->json()]
                : ['success' => false, 'error' => $response->body()];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI budget status gagal: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /** Memperbarui batas kuota anggaran harian LLM dalam USD (RS-07, DB-06). */
    public function setDailyBudget(float $dailyBudgetUsd): array
    {
        return $this->postApi('api/v1/ai/budget/set', ['daily_budget_usd' => $dailyBudgetUsd], 10);
    }

    /** Mengekstrak data kontak dari foto kartu nama menggunakan AI OCR (LD-02). */
    public function extractBusinessCard(string $imageBase64, string $mimeType = 'image/jpeg', ?int $brandId = null): array
    {
        return $this->postApi('api/v1/ai/lead/ocr-card', [
            'image_base64' => $imageBase64,
            'mime_type' => $mimeType,
            'brand_id' => $brandId,
        ], 25);
    }

    /** Meminta saran pemetaan segmen prospek yang cocok untuk produk tertentu via AI (SG-05). */
    public function suggestSegmentsForProduct(array $payload): array
    {
        return $this->postApi('api/v1/ai/segment/suggest', $payload, 20);
    }

    /** Menghasilkan variasi naskah copywriting pesan siaran/broadcast via AI (BC-06). */
    public function generateBroadcastCopy(array $payload): array
    {
        return $this->postApi('api/v1/ai/broadcast/generate-copy', $payload, 20);
    }

    /** Menghasilkan draf landing page otomatis berbasis profil produk resmi (LP-01). */
    public function generateLandingPageDraft(array $payload): array
    {
        return $this->postApi('api/v1/ai/landing/generate-draft', $payload, 30);
    }
}
