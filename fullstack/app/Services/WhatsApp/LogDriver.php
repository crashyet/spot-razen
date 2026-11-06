<?php

namespace App\Services\WhatsApp;

use App\Contracts\WhatsAppGatewayInterface;
use Illuminate\Support\Facades\Log;

/**
 * Driver WhatsApp Mock/Log untuk pengujian lokal dan pengujian unit tanpa layanan eksternal.
 */
class LogDriver implements WhatsAppGatewayInterface
{
    /** {@inheritdoc} */
    public function sendTextMessage(string $number, string $text, ?string $instance = null): array
    {
        Log::info("[WhatsApp LogDriver] Mengirim pesan teks ke {$number} (Instance: " . ($instance ?: 'default') . "): {$text}");

        return [
            'success' => true,
            'data' => [
                'messageId' => 'LOG-' . uniqid(),
                'status' => 'logged',
                'recipient' => $number,
                'content' => $text,
            ],
        ];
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
        Log::info("[WhatsApp LogDriver] Mengirim berkas {$mediaType} '{$fileName}' ke {$number} (Caption: {$caption}, URL: {$media})");

        return [
            'success' => true,
            'data' => [
                'messageId' => 'LOG-' . uniqid(),
                'status' => 'logged',
                'recipient' => $number,
                'fileName' => $fileName,
            ],
        ];
    }

    /** {@inheritdoc} */
    public function checkHealth(?string $instance = null): array
    {
        return [
            'connected' => true,
            'status' => 'mock_ready',
            'details' => ['driver' => 'log'],
        ];
    }

    /** {@inheritdoc} */
    public function verifyNumber(string $number, ?string $instance = null): array
    {
        $normalized = \App\Support\ContactNormalizer::normalizePhone($number);
        $isValid = !empty($normalized) && strlen($normalized) >= 9;

        Log::info("[WhatsApp LogDriver] Verifikasi nomor WA {$number} -> " . ($isValid ? 'VALID' : 'INVALID'));

        return [
            'registered' => $isValid,
            'jid' => $isValid ? "{$normalized}@s.whatsapp.net" : null,
            'formatted_number' => $normalized ?: $number,
            'error' => $isValid ? null : 'Nomor tidak valid',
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
        Log::info("[WhatsApp LogDriver] Mengirim template {$templateName} (bahasa: {$languageCode}) ke {$number}");
        return [
            'success' => true,
            'data' => [
                'messageId' => 'LOG-TMPL-' . uniqid(),
                'template' => $templateName,
                'recipient' => $number,
            ],
        ];
    }

    /** {@inheritdoc} */
    public function registerTemplate(array $templateData): array
    {
        Log::info("[WhatsApp LogDriver] Mendaftarkan template Meta: " . ($templateData['name'] ?? ''));
        return [
            'success' => true,
            'template_id' => 'LOG-TPL-' . uniqid(),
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

