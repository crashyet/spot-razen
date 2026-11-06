<?php

namespace App\Services\WhatsApp;

use App\Contracts\WhatsAppGatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Driver WhatsApp Gateway berbasis Baileys (wa-service).
 * Digunakan untuk tahap uji coba / prototyping internal (BC-01).
 */
class BaileysDriver implements WhatsAppGatewayInterface
{
    protected string $baseUrl;
    protected string $apiKey;
    protected string $defaultInstance;

    public function __construct(array $config = [])
    {
        $this->baseUrl = rtrim($config['url'] ?? config('services.wa_service.url', 'http://localhost:8080'), '/');
        $this->apiKey = $config['api_key'] ?? config('services.wa_service.api_key', '429683C4C977415CAAFCCE10F7D57E11');
        $this->defaultInstance = $config['default_instance'] ?? config('services.wa_service.default_instance', 'razen_main');
    }

    /** {@inheritdoc} */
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

            Log::warning("Gagal mengirim pesan WA via Baileys ke {$number}: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Pengecualian koneksi wa-service Baileys: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** {@inheritdoc} */
    public function sendMediaMessage(
        string $number,
        string $media,
        string $caption = '',
        string $fileName = 'dokumen.pdf',
        string $mediaType = 'document',
        ?string $instance = null
    ): array {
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
                'error' => $response->successful() ? null : $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Gagal mengirim media WA via Baileys ke {$number}: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** {@inheritdoc} */
    public function checkHealth(?string $instance = null): array
    {
        $targetInstance = $instance ?: $this->defaultInstance;
        $url = "{$this->baseUrl}/instance/connectionState/{$targetInstance}";

        try {
            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
            ])->timeout(5)->get($url);

            if ($response->successful()) {
                $data = $response->json();
                $state = $data['instance']['state'] ?? $data['state'] ?? 'open';
                return [
                    'connected' => in_array(strtolower($state), ['open', 'connected']),
                    'status' => $state,
                    'details' => $data,
                ];
            }

            return [
                'connected' => false,
                'status' => 'disconnected',
                'details' => ['error' => $response->body()],
            ];
        } catch (\Throwable $e) {
            return [
                'connected' => false,
                'status' => 'unreachable',
                'details' => ['error' => $e->getMessage()],
            ];
        }
    }

    /** {@inheritdoc} */
    public function verifyNumber(string $number, ?string $instance = null): array
    {
        $targetInstance = $instance ?: $this->defaultInstance;
        $normalized = \App\Support\ContactNormalizer::normalizePhone($number);

        if (!$normalized) {
            return [
                'registered' => false,
                'jid' => null,
                'formatted_number' => $number,
                'error' => 'Format nomor tidak valid',
            ];
        }

        $url = "{$this->baseUrl}/chat/whatsappNumbers/{$targetInstance}";

        try {
            $response = Http::withHeaders([
                'apikey' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->timeout(10)->post($url, [
                'numbers' => [$normalized],
            ]);

            if ($response->successful()) {
                $results = $response->json();
                $first = is_array($results) && count($results) > 0 ? $results[0] : null;

                $exists = !empty($first['exists']);
                return [
                    'registered' => $exists,
                    'jid' => $first['jid'] ?? null,
                    'formatted_number' => $normalized,
                    'error' => null,
                ];
            }

            return [
                'registered' => false,
                'jid' => null,
                'formatted_number' => $normalized,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::warning("Gagal verifikasi nomor WA via Baileys: " . $e->getMessage());
            return [
                'registered' => false,
                'jid' => null,
                'formatted_number' => $normalized,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** {@inheritdoc} */
    public function sendTemplateMessage(
        string $number,
        string $templateName,
        string $languageCode = 'id',
        array $components = [],
        ?string $instance = null
    ): array {
        // Fallback untuk driver Baileys: ekstrak teks parameter menjadi pesan biasa
        $renderedText = "[Template: {$templateName}]\n";
        foreach ($components as $component) {
            if (($component['type'] ?? '') === 'body' && !empty($component['parameters'])) {
                foreach ($component['parameters'] as $param) {
                    $renderedText .= ($param['text'] ?? '') . " ";
                }
            }
        }
        return $this->sendTextMessage($number, trim($renderedText), $instance);
    }

    /** {@inheritdoc} */
    public function registerTemplate(array $templateData): array
    {
        return [
            'success' => true,
            'template_id' => 'BAILEY-' . uniqid(),
            'status' => 'APPROVED',
            'data' => $templateData,
        ];
    }

    /** {@inheritdoc} */
    public function getTemplateStatus(string $templateName): array
    {
        return [
            'success' => true,
            'status' => 'APPROVED',
            'rejected_reason' => null,
            'data' => ['name' => $templateName, 'status' => 'APPROVED'],
        ];
    }
}

