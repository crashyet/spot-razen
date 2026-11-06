<?php

namespace App\Services;

use App\Contracts\WhatsAppGatewayInterface;
use App\Services\WhatsApp\BaileysDriver;
use App\Services\WhatsApp\LogDriver;
use App\Services\WhatsApp\MetaCloudApiDriver;
use Illuminate\Support\Manager;

/**
 * Manajer Gateway WhatsApp multi-driver (BC-01).
 * Memungkinkan pergantian driver via konfigurasi: 'baileys' (uji coba), 'meta_cloud' (produksi), 'log' (pengujian).
 */
class WhatsAppManager extends Manager implements WhatsAppGatewayInterface
{
    /** Dapatkan driver bawaan dari konfigurasi (SRS mewajibkan Meta Cloud API resmi jika kredensial tersedia). */
    public function getDefaultDriver(): string
    {
        return $this->config->get('services.wa_service.driver', env('WHATSAPP_DRIVER', env('META_WA_ACCESS_TOKEN') ? 'meta_cloud' : 'baileys'));
    }

    /** Buat driver Baileys (wa-service). */
    protected function createBaileysDriver(): WhatsAppGatewayInterface
    {
        return new BaileysDriver($this->config->get('services.wa_service', []));
    }

    /** Buat driver WhatsApp Business Cloud API Resmi (Meta Graph API). */
    protected function createMetaCloudDriver(): WhatsAppGatewayInterface
    {
        return new MetaCloudApiDriver($this->config->get('services.wa_service', []));
    }

    /** Buat driver Log untuk pengujian lokal/unit. */
    protected function createLogDriver(): WhatsAppGatewayInterface
    {
        return new LogDriver();
    }

    /** {@inheritdoc} */
    public function sendTextMessage(string $number, string $text, ?string $instance = null): array
    {
        return $this->driver()->sendTextMessage($number, $text, $instance);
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
        return $this->driver()->sendMediaMessage($number, $media, $caption, $fileName, $mediaType, $instance);
    }

    /** {@inheritdoc} */
    public function checkHealth(?string $instance = null): array
    {
        return $this->driver()->checkHealth($instance);
    }

    /** {@inheritdoc} */
    public function verifyNumber(string $number, ?string $instance = null): array
    {
        return $this->driver()->verifyNumber($number, $instance);
    }

    /** {@inheritdoc} */
    public function sendTemplateMessage(
        string $number,
        string $templateName,
        string $languageCode = 'id',
        array $components = [],
        ?string $instance = null
    ): array {
        return $this->driver()->sendTemplateMessage($number, $templateName, $languageCode, $components, $instance);
    }

    /** {@inheritdoc} */
    public function registerTemplate(array $templateData): array
    {
        return $this->driver()->registerTemplate($templateData);
    }

    /** {@inheritdoc} */
    public function getTemplateStatus(string $templateName): array
    {
        return $this->driver()->getTemplateStatus($templateName);
    }
}

