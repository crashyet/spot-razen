<?php

namespace App\Services;

use App\Contracts\WhatsAppGatewayInterface;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\LeadConsent;
use App\Models\ProspectInteraction;
use App\Support\ContactNormalizer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Pintu Gerbang Tunggal Pengiriman Pesan Keluar (OutboundGateway)
 * 
 * Mengimplementasikan Aturan Emas Arsitektur #2:
 * "Satu Pintu Keluar (OutboundGateway::boleh_kirim()): Tidak ada modul atau skrip yang boleh
 * langsung menembak API WhatsApp atau Email. Semua pesan keluar wajib lewat OutboundGateway yang
 * mengecek status izin (consent), daftar blokir (blacklist), jam kirim kerja, jendela 24 jam WhatsApp,
 * dan batas kuota harian."
 * 
 * Referensi SRS: BC-01, BC-02, BC-07, AK-03, SG-06, SG-07.
 */
class OutboundGateway
{
    protected WhatsAppGatewayInterface $waGateway;

    public function __construct(WhatsAppGatewayInterface $waGateway)
    {
        $this->waGateway = $waGateway;
    }

    /** Mendapatkan instance gateway WhatsApp aktif (BC-08). */
    public function getWaGateway(): WhatsAppGatewayInterface
    {
        return $this->waGateway;
    }

    /**
     * Memeriksa apakah waktu saat ini berada di dalam jam operasional (08.00–20.00 WIB) (BC-01, BC-09).
     */
    public function isWithinOperatingHours(?string $channel = null): bool
    {
        $tz = config('smartservice.outbound.zona_waktu', 'Asia/Jakarta');
        $now = Carbon::now($tz);
        $startHour = (int) config('smartservice.outbound.jam_kerja_mulai', 8);
        $endHour = (int) config('smartservice.outbound.jam_kerja_selesai', 20);

        return ($now->hour >= $startHour && $now->hour < $endHour);
    }

    /**
     * Memvalidasi apakah pesan keluar sah dan diizinkan untuk dikirimkan (Aturan Emas #2, BC-01, AK-03).
     *
     * @param Lead $lead Prospek penerima pesan
     * @param string $channel Saluran komunikasi ('whatsapp', 'email', 'sms')
     * @param string|null $content Isi pesan (opsional)
     * @param bool $isReply Apakah ini balasan langsung atas interaksi user terkini
     * @param bool $isTemplate Apakah pesan menggunakan Template Resmi WhatsApp Business
     * @return array [
     *     'allowed' => bool,
     *     'code' => string,
     *     'reason' => ?string,
     *     'details' => array
     * ]
     */
    public function boleh_kirim(
        Lead $lead,
        string $channel = 'whatsapp',
        ?string $content = null,
        bool $isReply = false,
        bool $isTemplate = false
    ): array {
        $channel = strtolower($channel);

        // 1. Validasi Identifikasi Kontak Sesuai Kanal
        $phone = $lead->telepon_ternormalisasi ?: ContactNormalizer::normalizePhone($lead->telepon);
        $email = $lead->email ?: ContactNormalizer::normalizeEmail($lead->email);

        if ($channel === 'whatsapp' && empty($phone)) {
            return [
                'allowed' => false,
                'code' => 'MISSING_PHONE',
                'reason' => 'Prospek tidak memiliki nomor telepon atau format tidak valid.',
                'details' => ['channel' => $channel],
            ];
        }

        // 1b. Validasi Nomor Terdaftar di WhatsApp (SG-02)
        if ($channel === 'whatsapp' && $lead->is_whatsapp_valid === false) {
            return [
                'allowed' => false,
                'code' => 'INVALID_WHATSAPP_NUMBER',
                'reason' => 'Nomor telepon teridentifikasi tidak terdaftar di WhatsApp.',
                'details' => ['identifier' => $phone, 'channel' => 'whatsapp'],
            ];
        }

        if ($channel === 'email' && empty($email)) {
            return [
                'allowed' => false,
                'code' => 'MISSING_EMAIL',
                'reason' => 'Prospek tidak memiliki alamat email yang valid.',
                'details' => ['channel' => $channel],
            ];
        }

        // 2. Pemeriksaan Daftar Pemblokiran Global (SG-07, BC-07)
        if ($channel === 'whatsapp' && GlobalBlock::isBlocked('whatsapp', $phone)) {
            return [
                'allowed' => false,
                'code' => 'GLOBAL_BLOCKED',
                'reason' => 'Nomor telepon terdaftar dalam daftar pemblokiran global (Global Blacklist).',
                'details' => ['identifier' => $phone, 'type' => 'whatsapp'],
            ];
        }

        if ($channel === 'email' && GlobalBlock::isBlocked('email', $email)) {
            return [
                'allowed' => false,
                'code' => 'GLOBAL_BLOCKED',
                'reason' => 'Alamat email terdaftar dalam daftar pemblokiran global (Global Blacklist).',
                'details' => ['identifier' => $email, 'type' => 'email'],
            ];
        }

        // Cek kata kunci STOP / UNSUBSCRIBE pada riwayat interaksi terakhir jika ada
        if ($content && preg_match('/\b(stop|berhenti|unsubscribe|blokir)\b/i', $content)) {
            return [
                'allowed' => false,
                'code' => 'OPT_OUT_DETECTED',
                'reason' => 'Pesan terdeteksi memuat perintah opt-out (STOP/Berhenti).',
                'details' => [],
            ];
        }

        // 3. Validasi Bukti Izin Kontak / Consent (AK-03, SG-06)
        // Pengecualian: balasan langsung atas chat/pertanyaan inbound pelanggan (customer-initiated)
        if (!$isReply) {
            $hasConsent = false;
            if ($channel === 'whatsapp') {
                $statusAttr = $lead->status_persetujuan_whatsapp ?? $lead->whatsapp_consent_status;
                if (in_array(strtolower((string)$statusAttr), ['granted', 'diberikan'])) {
                    $hasConsent = true;
                } else {
                    $hasConsent = LeadConsent::where('prospek_id', $lead->id)
                        ->where('kanal', 'whatsapp')
                        ->whereIn('status_persetujuan', ['granted', 'diberikan'])
                        ->exists();
                }

                if (!$hasConsent) {
                    return [
                        'allowed' => false,
                        'code' => 'NO_CONSENT',
                        'reason' => 'Prospek belum memberikan izin (consent) sah untuk menerima pesan pemasaran WhatsApp.',
                        'details' => ['status' => $statusAttr],
                    ];
                }
            } elseif ($channel === 'email') {
                $statusAttr = $lead->status_persetujuan_email ?? $lead->email_consent_status;
                if (in_array(strtolower((string)$statusAttr), ['granted', 'diberikan'])) {
                    $hasConsent = true;
                } else {
                    $hasConsent = LeadConsent::where('prospek_id', $lead->id)
                        ->where('kanal', 'email')
                        ->whereIn('status_persetujuan', ['granted', 'diberikan'])
                        ->exists();
                }

                if (!$hasConsent) {
                    return [
                        'allowed' => false,
                        'code' => 'NO_CONSENT',
                        'reason' => 'Prospek belum memberikan izin (consent) sah untuk menerima email.',
                        'details' => ['status' => $statusAttr],
                    ];
                }
            }
        }

        // 4. Jam Kerja Operasional (08.00–20.00 WIB) (BC-01)
        if (!$isReply && !$this->isWithinOperatingHours($channel)) {
            $tz = config('smartservice.outbound.zona_waktu', 'Asia/Jakarta');
            $now = Carbon::now($tz);
            $startHour = (int) config('smartservice.outbound.jam_kerja_mulai', 8);
            $endHour = (int) config('smartservice.outbound.jam_kerja_selesai', 20);

            return [
                'allowed' => false,
                'code' => 'OUTSIDE_OPERATING_HOURS',
                'reason' => "Pengiriman pesan di luar jam kerja yang diizinkan ({$startHour}.00–{$endHour}.00 {$tz}). Waktu saat ini: {$now->format('H:i')}.",
                'details' => ['current_hour' => $now->hour, 'start' => $startHour, 'end' => $endHour],
            ];
        }

        // 5. Jendela 24 Jam WhatsApp (Customer Care Window)
        if ($channel === 'whatsapp' && config('smartservice.outbound.enforce_24h_window', true) && !$isTemplate && !$isReply) {
            $lastInbound = ProspectInteraction::where('prospek_id', $lead->id)
                ->where('tipe_interaksi', 'whatsapp')
                ->where('ringkasan', 'like', 'Pesan Masuk%')
                ->latest('waktu_interaksi')
                ->first();

            if ($lastInbound) {
                $hoursElapsed = Carbon::parse($lastInbound->waktu_interaksi)->diffInHours(now());
                if ($hoursElapsed >= 24) {
                    return [
                        'allowed' => false,
                        'code' => 'OUTSIDE_24H_WINDOW',
                        'reason' => 'Jendela 24 jam interaksi WhatsApp telah kedaluwarsa. Pesan biasa dilarang dan wajib menggunakan Template Pesan Resmi Meta.',
                        'details' => ['hours_elapsed' => $hoursElapsed],
                    ];
                }
            }
        }

        // 6. Batas Kuota Harian Pengiriman (Anti-Spam & Health Guard / BC-07)
        if ($channel === 'whatsapp') {
            $instance = config('services.wa_service.default_instance', 'razen_main');
            $today = Carbon::today()->format('Y-m-d');
            $cacheKey = "outbound:wa_count:{$instance}:{$today}";
            $currentCount = (int) Cache::get($cacheKey, 0);
            $maxQuota = (int) config('smartservice.outbound.kuota_harian_whatsapp', 500);

            if ($currentCount >= $maxQuota) {
                return [
                    'allowed' => false,
                    'code' => 'DAILY_QUOTA_EXCEEDED',
                    'reason' => "Batas kuota pengiriman WhatsApp harian ({$maxQuota} pesan/hari) telah tercapai.",
                    'details' => ['current' => $currentCount, 'max' => $maxQuota],
                ];
            }
        }

        if ($channel === 'email') {
            $brandId = $lead->merek_id ?? 'default';
            $today = Carbon::today()->format('Y-m-d');
            $cacheKey = "outbound:email_count:{$brandId}:{$today}";
            $currentCount = (int) Cache::get($cacheKey, 0);
            $maxQuota = (int) config('smartservice.outbound.kuota_harian_email', 1000);

            if ($currentCount >= $maxQuota) {
                return [
                    'allowed' => false,
                    'code' => 'DAILY_QUOTA_EXCEEDED',
                    'reason' => "Batas kuota pengiriman email harian ({$maxQuota} email/hari) telah tercapai.",
                    'details' => ['current' => $currentCount, 'max' => $maxQuota],
                ];
            }
        }

        return [
            'allowed' => true,
            'code' => 'ALLOWED',
            'reason' => null,
            'details' => [
                'channel' => $channel,
                'target' => $channel === 'whatsapp' ? $phone : $email,
            ],
        ];
    }

    /**
     * Mengirim pesan teks melalui pintu gerbang tunggal dengan pengamanan penuh (BC-01).
     *
     * @param Lead $lead Prospek tujuan
     * @param string $channel Saluran pengiriman ('whatsapp', 'email')
     * @param string $content Teks pesan
     * @param array $options Opsi tambahan [
     *     'is_reply' => bool,
     *     'is_template' => bool,
     *     'instance' => ?string,
     *     'sender_name' => ?string,
     * ]
     * @return array [
     *     'success' => bool,
     *     'code' => string,
     *     'message' => ?string,
     *     'data' => ?array
     * ]
     */
    public function kirimPesan(Lead $lead, string $channel, string $content, array $options = []): array
    {
        $isReply = (bool) ($options['is_reply'] ?? false);
        $isTemplate = (bool) ($options['is_template'] ?? false);

        // 1. Validasi Keabsahan Pengiriman (Pintu Masuk Wajib)
        $validasi = $this->boleh_kirim($lead, $channel, $content, $isReply, $isTemplate);
        if (!$validasi['allowed']) {
            Log::warning("Pesan keluar ditolak oleh OutboundGateway: [{$validasi['code']}] {$validasi['reason']} ke Lead #{$lead->id}");

            // Catat log penolakan
            ProspectInteraction::create([
                'merek_id' => $lead->merek_id,
                'prospek_id' => $lead->id,
                'tipe_interaksi' => $channel,
                'nama_kontak' => $options['sender_name'] ?? 'Sistem RazenFlow',
                'waktu_interaksi' => now(),
                'ringkasan' => "Pengiriman Ditolak [{$validasi['code']}]: {$validasi['reason']}",
                'sentimen_prospek' => 'neutral',
                'apakah_selesai' => true,
            ]);

            return [
                'success' => false,
                'code' => $validasi['code'],
                'message' => $validasi['reason'],
                'data' => $validasi['details'],
            ];
        }

        // 2. Eksekusi Pengiriman Berdasarkan Saluran
        if ($channel === 'whatsapp') {
            $phone = $options['target_jid'] ?? ($lead->telepon_ternormalisasi ?: ContactNormalizer::normalizePhone($lead->telepon));
            $instance = $options['instance'] ?? config('services.wa_service.default_instance', 'razen_main');

            // AK-08: Mode Sandbox Eksplisit
            $isSandbox = !empty($options['is_sandbox']) || config('services.sandbox_mode', env('APP_SANDBOX_MODE', false));
            $sandboxWhitelist = array_filter(explode(',', (string) env('SANDBOX_TEST_NUMBERS', '085183700720,6285183700720')));
            $normalizedWhitelist = array_map(fn($n) => ContactNormalizer::normalizePhone($n), $sandboxWhitelist);

            if ($isSandbox && !in_array($phone, $normalizedWhitelist, true)) {
                Log::info("[SANDBOX MODE - AK-08] Pesan ke {$phone} dialihkan simulasi aman karena bukan nomor uji terdaftar: {$content}");
                
                ProspectInteraction::create([
                    'merek_id' => $lead->merek_id,
                    'prospek_id' => $lead->id,
                    'tipe_interaksi' => 'whatsapp',
                    'nama_kontak' => ($options['sender_name'] ?? 'Staf CS/Sales') . ' (Sandbox)',
                    'waktu_interaksi' => now(),
                    'ringkasan' => "[SANDBOX MODE SIMULASI] Pesan Keluar: {$content}",
                    'sentimen_prospek' => 'neutral',
                    'apakah_selesai' => true,
                ]);

                return [
                    'success' => true,
                    'code' => 'SANDBOX_SIMULATED',
                    'message' => 'Pesan berhasil disimulasikan dalam mode sandbox.',
                    'data' => ['simulated_recipient' => $phone, 'sandbox' => true],
                ];
            }

            $result = $this->waGateway->sendTextMessage($phone, $content, $instance);

            if ($result['success'] ?? false) {
                // Inkrementasi kuota harian
                $today = Carbon::today()->format('Y-m-d');
                $cacheKey = "outbound:wa_count:{$instance}:{$today}";
                Cache::increment($cacheKey);

                // Catat riwayat interaksi pesan keluar
                ProspectInteraction::create([
                    'merek_id' => $lead->merek_id,
                    'prospek_id' => $lead->id,
                    'tipe_interaksi' => 'whatsapp',
                    'nama_kontak' => $options['sender_name'] ?? 'Staf CS/Sales',
                    'waktu_interaksi' => now(),
                    'ringkasan' => "Pesan Keluar (WA): {$content}",
                    'sentimen_prospek' => 'positive',
                    'apakah_selesai' => true,
                ]);

                return [
                    'success' => true,
                    'code' => 'SENT',
                    'message' => 'Pesan WhatsApp berhasil dikirim.',
                    'data' => $result['data'] ?? [],
                ];
            }

            return [
                'success' => false,
                'code' => 'GATEWAY_ERROR',
                'message' => $result['error'] ?? 'Gagal mengirim pesan melalui WhatsApp gateway.',
                'data' => $result,
            ];
        }

        if ($channel === 'email') {
            $email = $lead->email ?: ContactNormalizer::normalizeEmail($lead->email);
            $subject = $options['subject'] ?? 'Informasi & Penawaran Solusi';
            $brand = $options['brand'] ?? $lead->brand;

            try {
                \Illuminate\Support\Facades\Mail::to($email)
                    ->send(new \App\Mail\MarketingEmail($lead, $subject, $content, $brand));

                $today = Carbon::today()->format('Y-m-d');
                $brandId = $brand?->id ?? 'default';
                $cacheKey = "outbound:email_count:{$brandId}:{$today}";
                Cache::increment($cacheKey);

                ProspectInteraction::create([
                    'merek_id' => $lead->merek_id,
                    'prospek_id' => $lead->id,
                    'tipe_interaksi' => 'email',
                    'nama_kontak' => $options['sender_name'] ?? ($brand?->nama ?: 'Sistem Email Marketing'),
                    'waktu_interaksi' => now(),
                    'ringkasan' => "Email Keluar: {$subject}",
                    'sentimen_prospek' => 'positive',
                    'apakah_selesai' => true,
                ]);

                return [
                    'success' => true,
                    'code' => 'SENT',
                    'message' => 'Email pemasaran berhasil dikirim.',
                    'data' => [
                        'to' => $email,
                        'subject' => $subject,
                    ],
                ];
            } catch (\Throwable $e) {
                Log::error("Gagal mengirim email pemasaran ke {$email}: {$e->getMessage()}");

                return [
                    'success' => false,
                    'code' => 'EMAIL_SEND_FAILED',
                    'message' => "Gagal mengirim email: {$e->getMessage()}",
                    'data' => [],
                ];
            }
        }

        return [
            'success' => false,
            'code' => 'UNSUPPORTED_CHANNEL',
            'message' => "Saluran '{$channel}' belum didukung untuk pengiriman langsung.",
            'data' => [],
        ];
    }

    /**
     * Mengirim berkas media/dokumen invoice/proposal dengan pengamanan penuh (BC-01, PR-04).
     */
    public function kirimMedia(Lead $lead, string $channel, string $mediaUrl, string $caption = '', array $options = []): array
    {
        $isReply = (bool) ($options['is_reply'] ?? false);
        $isTemplate = (bool) ($options['is_template'] ?? false);

        $validasi = $this->boleh_kirim($lead, $channel, $caption, $isReply, $isTemplate);
        if (!$validasi['allowed']) {
            return [
                'success' => false,
                'code' => $validasi['code'],
                'message' => $validasi['reason'],
                'data' => $validasi['details'],
            ];
        }

        if ($channel === 'whatsapp') {
            $phone = $options['target_jid'] ?? ($lead->telepon_ternormalisasi ?: ContactNormalizer::normalizePhone($lead->telepon));
            $instance = $options['instance'] ?? config('services.wa_service.default_instance', 'razen_main');
            $fileName = $options['file_name'] ?? 'dokumen.pdf';
            $mediaType = $options['media_type'] ?? 'document';

            $result = $this->waGateway->sendMediaMessage($phone, $mediaUrl, $caption, $fileName, $mediaType, $instance);

            if ($result['success'] ?? false) {
                $today = Carbon::today()->format('Y-m-d');
                $cacheKey = "outbound:wa_count:{$instance}:{$today}";
                Cache::increment($cacheKey);

                ProspectInteraction::create([
                    'merek_id' => $lead->merek_id,
                    'prospek_id' => $lead->id,
                    'tipe_interaksi' => 'whatsapp',
                    'nama_kontak' => $options['sender_name'] ?? 'Staf CS/Sales',
                    'waktu_interaksi' => now(),
                    'ringkasan' => "Media Keluar (WA): {$fileName} - {$caption}",
                    'sentimen_prospek' => 'positive',
                    'apakah_selesai' => true,
                ]);

                return [
                    'success' => true,
                    'code' => 'SENT',
                    'message' => 'Media berhasil dikirim ke WhatsApp.',
                    'data' => $result['data'] ?? [],
                ];
            }

            return [
                'success' => false,
                'code' => 'GATEWAY_ERROR',
                'message' => $result['error'] ?? 'Gagal mengirim berkas media melalui WhatsApp gateway.',
                'data' => $result,
            ];
        }

        return [
            'success' => false,
            'code' => 'UNSUPPORTED_CHANNEL',
            'message' => "Saluran '{$channel}' belum didukung untuk media.",
            'data' => [],
        ];
    }

    /**
     * Memvalidasi apakah nomor telepon target terdaftar di WhatsApp secara real-time (SG-02).
     * Jika target adalah instance Model Lead, kolom is_whatsapp_valid akan diperbarui secara otomatis.
     *
     * @param Lead|string $target
     * @param string|null $instance
     * @return array ['registered' => bool, 'jid' => ?string, 'formatted_number' => string, 'error' => ?string]
     */
    public function validasiNomorWhatsApp(Lead|string $target, ?string $instance = null): array
    {
        $phone = $target instanceof Lead ? ($target->telepon_ternormalisasi ?: $target->telepon) : $target;
        $result = $this->waGateway->verifyNumber($phone, $instance);

        if ($target instanceof Lead && isset($result['registered'])) {
            $target->is_whatsapp_valid = (bool) $result['registered'];
            $target->saveQuietly();
        }

        return $result;
    }
}
