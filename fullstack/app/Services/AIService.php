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
}
