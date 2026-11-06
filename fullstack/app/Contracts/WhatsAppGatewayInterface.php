<?php

namespace App\Contracts;

/**
 * Kontrak Antarmuka Layanan WhatsApp Gateway (BC-01)
 * 
 * Memungkinkan pergantian penyedia gateway WhatsApp tanpa merubah logika bisnis
 * (misal: Baileys saat uji coba/prototyping, WhatsApp Business Cloud API Meta saat production).
 */
interface WhatsAppGatewayInterface
{
    /**
     * Mengirim pesan teks ke nomor tujuan.
     *
     * @param string $number Nomor telepon tujuan (format 628xxx atau lokal 08xxx)
     * @param string $text Isi pesan
     * @param string|null $instance Nama instance/session WhatsApp
     * @return array ['success' => bool, 'data' => ?array, 'error' => ?string]
     */
    public function sendTextMessage(string $number, string $text, ?string $instance = null): array;

    /**
     * Mengirim berkas media/dokumen invoice atau proposal ke nomor tujuan.
     *
     * @param string $number Nomor telepon tujuan
     * @param string $media URL publik atau path berkas media
     * @param string $caption Keterangan / takarir pesan
     * @param string $fileName Nama berkas tampilan (misal: penawaran.pdf)
     * @param string $mediaType Tipe media ('document', 'image', 'audio', 'video')
     * @param string|null $instance Nama instance/session WhatsApp
     * @return array ['success' => bool, 'data' => ?array, 'error' => ?string]
     */
    public function sendMediaMessage(
        string $number,
        string $media,
        string $caption = '',
        string $fileName = 'dokumen.pdf',
        string $mediaType = 'document',
        ?string $instance = null
    ): array;

    /**
     * Memeriksa status kesehatan dan konektivitas gateway.
     *
     * @param string|null $instance Nama instance
     * @return array ['connected' => bool, 'status' => string, 'details' => ?array]
     */
    public function checkHealth(?string $instance = null): array;

    /**
     * Memvalidasi apakah nomor telepon terdaftar di akun WhatsApp secara real-time (SG-02).
     *
     * @param string $number Nomor telepon tujuan
     * @param string|null $instance Nama instance
     * @return array ['registered' => bool, 'jid' => ?string, 'formatted_number' => string, 'error' => ?string]
     */
    public function verifyNumber(string $number, ?string $instance = null): array;

    /**
     * Mengirim pesan template resmi WhatsApp (BC-02, BC-03).
     *
     * @param string $number Nomor tujuan
     * @param string $templateName Nama template terdaftar di Meta
     * @param string $languageCode Kode bahasa (misal: 'id', 'en_US')
     * @param array $components Komponen parameter body/header/button
     * @param string|null $instance
     * @return array ['success' => bool, 'data' => ?array, 'error' => ?string]
     */
    public function sendTemplateMessage(
        string $number,
        string $templateName,
        string $languageCode = 'id',
        array $components = [],
        ?string $instance = null
    ): array;

    /**
     * Mendaftarkan template baru ke Meta WhatsApp Business Account (BC-02).
     *
     * @param array $templateData [name, category, language, components]
     * @return array ['success' => bool, 'template_id' => ?string, 'status' => ?string, 'error' => ?string]
     */
    public function registerTemplate(array $templateData): array;

    /**
     * Mengambil status persetujuan template dari Meta WhatsApp Business Account (BC-02).
     *
     * @param string $templateName
     * @return array ['success' => bool, 'status' => ?string, 'rejected_reason' => ?string, 'data' => ?array, 'error' => ?string]
     */
    public function getTemplateStatus(string $templateName): array;
}

