<?php

namespace App\Services\WhatsApp;

use App\Contracts\WhatsAppGatewayInterface;
use App\Support\ContactNormalizer;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Driver WhatsApp Business Cloud API Resmi (Meta Graph API) (BC-01).
 * Digunakan untuk tahap produksi dengan kepatuhan penuh terhadap kebijakan Meta.
 */
class MetaCloudApiDriver implements WhatsAppGatewayInterface
{
    protected string $accessToken;
    protected string $phoneNumberId;
    protected string $wabaId;
    protected string $apiVersion;
    protected string $baseUrl;

    public function __construct(array $config = [])
    {
        $metaConfig = $config['meta_cloud'] ?? config('services.wa_service.meta_cloud', []);
        $this->accessToken = $metaConfig['access_token'] ?? env('META_WA_ACCESS_TOKEN', '');
        $this->phoneNumberId = $metaConfig['phone_number_id'] ?? env('META_WA_PHONE_NUMBER_ID', '');
        $this->wabaId = $metaConfig['waba_id'] ?? env('META_WA_BUSINESS_ACCOUNT_ID', '');
        $this->apiVersion = $metaConfig['api_version'] ?? env('META_WA_API_VERSION', 'v21.0');
        $this->baseUrl = "https://graph.facebook.com/{$this->apiVersion}";
    }

    /** {@inheritdoc} */
    public function sendTextMessage(string $number, string $text, ?string $instance = null): array
    {
        $normalized = ContactNormalizer::normalizePhone($number);
        $url = "{$this->baseUrl}/{$this->phoneNumberId}/messages";

        try {
            $response = Http::withToken($this->accessToken)
                ->timeout(15)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => $normalized,
                    'type' => 'text',
                    'text' => [
                        'preview_url' => false,
                        'body' => $text,
                    ],
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::error("Gagal mengirim pesan WhatsApp Cloud API ke {$number}: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Pengecualian koneksi WhatsApp Cloud API: " . $e->getMessage());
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
        $normalized = ContactNormalizer::normalizePhone($number);
        $url = "{$this->baseUrl}/{$this->phoneNumberId}/messages";
        $type = in_array($mediaType, ['image', 'video', 'audio', 'document']) ? $mediaType : 'document';

        $mediaPayload = [
            'link' => $media,
        ];

        if (!empty($caption) && in_array($type, ['image', 'video', 'document'])) {
            $mediaPayload['caption'] = $caption;
        }

        if ($type === 'document' && !empty($fileName)) {
            $mediaPayload['filename'] = $fileName;
        }

        try {
            $response = Http::withToken($this->accessToken)
                ->timeout(25)
                ->post($url, [
                    'messaging_product' => 'whatsapp',
                    'recipient_type' => 'individual',
                    'to' => $normalized,
                    'type' => $type,
                    $type => $mediaPayload,
                ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::error("Gagal mengirim media WhatsApp Cloud API ke {$number}: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Pengecualian koneksi media WhatsApp Cloud API: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** {@inheritdoc} */
    public function checkHealth(?string $instance = null): array
    {
        $url = "{$this->baseUrl}/{$this->phoneNumberId}";

        try {
            $response = Http::withToken($this->accessToken)
                ->timeout(5)
                ->get($url);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'connected' => true,
                    'status' => 'verified',
                    'details' => $data,
                ];
            }

            return [
                'connected' => false,
                'status' => 'auth_error',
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
        $normalized = ContactNormalizer::normalizePhone($number);

        if (!$normalized || strlen($normalized) < 9) {
            return [
                'registered' => false,
                'jid' => null,
                'formatted_number' => $number,
                'error' => 'Format nomor telepon tidak valid',
            ];
        }

        // WhatsApp Business Cloud API: verifikasi format kontak E.164
        // Format standar Indonesia: 628xxxxxxxx (10-14 digit)
        $isValidE164 = preg_match('/^628[1-9][0-9]{6,11}$/', $normalized);

        return [
            'registered' => (bool) $isValidE164,
            'jid' => $isValidE164 ? "{$normalized}@s.whatsapp.net" : null,
            'formatted_number' => $normalized,
            'error' => $isValidE164 ? null : 'Nomor tidak sesuai pola seluler WhatsApp Indonesia',
        ];
    }

    /** {@inheritdoc} */
    public function sendTemplateMessage(
        string $number,
        string $templateName,
        string $languageCode = 'id',
        array $components = [],
        ?string $instance = null
    ): array {
        $normalized = ContactNormalizer::normalizePhone($number);
        $url = "{$this->baseUrl}/{$this->phoneNumberId}/messages";

        $payload = [
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => $normalized,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => [
                    'code' => $languageCode,
                ],
            ],
        ];

        if (!empty($components)) {
            $payload['template']['components'] = $components;
        }

        try {
            $response = Http::withToken($this->accessToken)
                ->timeout(20)
                ->post($url, $payload);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'data' => $response->json(),
                ];
            }

            Log::error("Gagal mengirim pesan template WA Meta ke {$number}: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Pengecualian koneksi sendTemplateMessage: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** {@inheritdoc} */
    public function registerTemplate(array $templateData): array
    {
        if (empty($this->wabaId)) {
            return [
                'success' => false,
                'error' => 'WABA ID (META_WA_BUSINESS_ACCOUNT_ID) belum dikonfigurasi.',
            ];
        }

        $url = "{$this->baseUrl}/{$this->wabaId}/message_templates";

        try {
            $response = Http::withToken($this->accessToken)
                ->timeout(20)
                ->post($url, [
                    'name' => $templateData['name'],
                    'category' => strtoupper($templateData['category'] ?? 'MARKETING'),
                    'components' => $templateData['components'] ?? [],
                    'language' => $templateData['language'] ?? 'id',
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'success' => true,
                    'template_id' => $data['id'] ?? null,
                    'status' => $data['status'] ?? 'PENDING',
                    'data' => $data,
                ];
            }

            Log::error("Gagal mendaftarkan template ke Meta: " . $response->body());
            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            Log::error("Pengecualian registerTemplate: " . $e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /** {@inheritdoc} */
    public function getTemplateStatus(string $templateName): array
    {
        if (empty($this->wabaId)) {
            return [
                'success' => false,
                'error' => 'WABA ID (META_WA_BUSINESS_ACCOUNT_ID) belum dikonfigurasi.',
            ];
        }

        $url = "{$this->baseUrl}/{$this->wabaId}/message_templates";

        try {
            $response = Http::withToken($this->accessToken)
                ->timeout(10)
                ->get($url, [
                    'name' => $templateName,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                $templates = $data['data'] ?? [];
                if (!empty($templates)) {
                    $item = $templates[0];
                    return [
                        'success' => true,
                        'status' => $item['status'] ?? 'UNKNOWN',
                        'rejected_reason' => $item['rejected_reason'] ?? null,
                        'data' => $item,
                    ];
                }

                return [
                    'success' => false,
                    'error' => 'Template tidak ditemukan di Meta Business Account.',
                ];
            }

            return [
                'success' => false,
                'error' => $response->body(),
            ];
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}

