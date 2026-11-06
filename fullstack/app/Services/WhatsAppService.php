<?php

namespace App\Services;

use App\Contracts\WhatsAppGatewayInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Service WhatsApp Gateway — mengimplementasikan WhatsAppGatewayInterface.
 * Mendukung delegasi ke driver aktif (Baileys/Meta Cloud API/Log).
 */
class WhatsAppService implements WhatsAppGatewayInterface
{
    protected ?WhatsAppGatewayInterface $driver = null;

    /** URL gateway layanan WhatsApp Baileys. */
    protected string $baseUrl;

    /** Kunci otentikasi API gateway. */
    protected string $apiKey;

    /** Nama sesi instans WhatsApp bawaan. */
    protected string $defaultInstance;

    public function __construct(?WhatsAppGatewayInterface $driver = null)
    {
        $this->driver = $driver;
        $this->baseUrl = rtrim(config('services.wa_service.url', 'http://localhost:8080'), '/');
        $this->apiKey = config('services.wa_service.api_key', '429683C4C977415CAAFCCE10F7D57E11');
        $this->defaultInstance = config('services.wa_service.default_instance', 'razen_main');
    }

    /** {@inheritdoc} */
    public function sendTextMessage(string $number, string $text, ?string $instance = null): array
    {
        if ($this->driver) {
            return $this->driver->sendTextMessage($number, $text, $instance);
        }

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

    /** {@inheritdoc} */
    public function sendMediaMessage(
        string $number,
        string $media,
        string $caption = '',
        string $fileName = 'dokumen.pdf',
        string $mediaType = 'document',
        ?string $instance = null
    ): array {
        if ($this->driver) {
            return $this->driver->sendMediaMessage($number, $media, $caption, $fileName, $mediaType, $instance);
        }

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
            Log::error("Gagal mengirim media WA ke {$number}: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** {@inheritdoc} */
    public function checkHealth(?string $instance = null): array
    {
        if ($this->driver) {
            return $this->driver->checkHealth($instance);
        }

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

            return ['connected' => false, 'status' => 'disconnected'];
        } catch (\Throwable $e) {
            return ['connected' => false, 'status' => 'unreachable'];
        }
    }

    /** {@inheritdoc} */
    public function verifyNumber(string $number, ?string $instance = null): array
    {
        if ($this->driver) {
            return $this->driver->verifyNumber($number, $instance);
        }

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

                return [
                    'registered' => !empty($first['exists']),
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
        if ($this->driver) {
            return $this->driver->sendTemplateMessage($number, $templateName, $languageCode, $components, $instance);
        }

        // Delegasikan ke WhatsAppManager secara dinamis
        return app(WhatsAppManager::class)->sendTemplateMessage($number, $templateName, $languageCode, $components, $instance);
    }

    /** {@inheritdoc} */
    public function registerTemplate(array $templateData): array
    {
        if ($this->driver) {
            return $this->driver->registerTemplate($templateData);
        }

        return app(WhatsAppManager::class)->registerTemplate($templateData);
    }

    /** {@inheritdoc} */
    public function getTemplateStatus(string $templateName): array
    {
        if ($this->driver) {
            return $this->driver->getTemplateStatus($templateName);
        }

        return app(WhatsAppManager::class)->getTemplateStatus($templateName);
    }
}
