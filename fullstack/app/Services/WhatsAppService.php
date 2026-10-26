<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /** URL gateway layanan WhatsApp Baileys. */
    protected string $baseUrl;

    /** Kunci otentikasi API gateway. */
    protected string $apiKey;

    /** Nama sesi instans WhatsApp bawaan. */
    protected string $defaultInstance;

    /** Inisialisasi kredensial konfigurasi gateway. */
    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.wa_service.url', 'http://localhost:8080'), '/');
        $this->apiKey = config('services.wa_service.api_key', '429683C4C977415CAAFCCE10F7D57E11');
        $this->defaultInstance = config('services.wa_service.default_instance', 'razen_main');
    }

    /** Mengirim pesan teks ke nomor tujuan dengan emulasi mengetik anti-ban. */
    public function sendTextMessage(string $number, string $text, ?string $instance = null): array
    {
        $targetInstance = $instance ?: $this->defaultInstance;
        $url = "{$this->baseUrl}/message/sendText/{$targetInstance}";

        try {
            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(10)->post($url, [
                'number' => $number,
                'text' => $text,
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::warning("Gagal mengirim pesan WA ke {$number}: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Pengecualian koneksi wa-service: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** Mengirim berkas media/dokumen invoice atau proposal ke WhatsApp. */
    public function sendMediaMessage(string $number, string $media, string $caption = '', string $fileName = 'dokumen.pdf', string $mediaType = 'document', ?string $instance = null): array
    {
        $targetInstance = $instance ?: $this->defaultInstance;
        $url = "{$this->baseUrl}/message/sendMedia/{$targetInstance}";

        try {
            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(20)->post($url, [
                'number' => $number,
                'media' => $media,
                'mediatype' => $mediaType,
                'caption' => $caption,
                'fileName' => $fileName,
            ]);

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
            ];
        } catch (\Throwable $e) {
            Log::error("Gagal mengirim media WA ke {$number}: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
