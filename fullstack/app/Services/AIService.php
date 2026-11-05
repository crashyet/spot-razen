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

    /** Menghasilkan balasan percakapan kualifikasi dan intent extraction via LLM/RAG. */
    public function queryChat(array $payload): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/chat/query";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ])->timeout(20)->post($url, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("FastAPI AI chat query gagal: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI AI service gagal: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** Menganalisis riset prospek & menghitung skor ICP (Lead Research Engine). */
    public function analyzeLeadResearch(array $payload): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/research/analyze";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($url, $payload);

            return $response->successful() ? $response->json() : [];
        } catch (\Throwable $e) {
            Log::error("Gagal riset prospek AI: " . $e->getMessage());
            return [];
        }
    }

    /** Mengindeks berkas/teks pengetahuan produk ke Qdrant Vector DB via FastAPI RAG Engine (MP-04, CB-01). */
    public function embedKnowledgeDocument(array $payload): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/knowledge/embed";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($url, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("FastAPI embed knowledge gagal: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI AI service gagal saat embed: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** Menghapus embedding pengetahuan produk dari Qdrant Vector DB (MP-04). */
    public function deleteKnowledgeDocument(array $payload): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/knowledge/delete";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ])->timeout(15)->post($url, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("FastAPI delete knowledge gagal: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI AI service gagal saat delete: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** Menjalankan audit kepatuhan konten & klaim terlarang via FastAPI Compliance Engine (MP-08, LP-08). */
    public function auditCompliance(array $payload): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/compliance/audit";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ])->timeout(15)->post($url, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("FastAPI compliance audit gagal: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI AI service gagal saat compliance audit: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** Mengambil status pemakaian dan kuota anggaran harian LLM (RS-07, DB-06). */
    public function getBudgetStatus(): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/budget/status";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
            ])->timeout(10)->get($url);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("FastAPI budget status gagal: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI AI service gagal saat cek budget: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** Memperbarui batas kuota anggaran harian LLM dalam USD (RS-07, DB-06). */
    public function setDailyBudget(float $dailyBudgetUsd): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/budget/set";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ])->timeout(10)->post($url, [
                'daily_budget_usd' => $dailyBudgetUsd,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("FastAPI set budget gagal: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI AI service gagal saat set budget: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** Mengekstrak data kontak dari foto kartu nama menggunakan AI OCR (LD-02). */
    public function extractBusinessCard(string $imageBase64, string $mimeType = 'image/jpeg', ?int $brandId = null): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/lead/ocr-card";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ])->timeout(25)->post($url, [
                'image_base64' => $imageBase64,
                'mime_type' => $mimeType,
                'brand_id' => $brandId,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("FastAPI OCR card extraction gagal: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI OCR gagal: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** Meminta saran pemetaan segmen prospek yang cocok untuk produk tertentu via AI (SG-05). */
    public function suggestSegmentsForProduct(array $payload): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/segment/suggest";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ])->timeout(20)->post($url, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("FastAPI suggest segments gagal: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI AI saran segmen gagal: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** Menghasilkan variasi naskah copywriting pesan siaran/broadcast via AI (BC-06). */
    public function generateBroadcastCopy(array $payload): array
    {
        $url = "{$this->baseUrl}/api/v1/ai/broadcast/generate-copy";

        try {
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$this->secretKey}",
                'Content-Type' => 'application/json',
            ])->timeout(20)->post($url, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("FastAPI broadcast copy generation gagal: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Koneksi ke FastAPI AI broadcast copy gagal: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
