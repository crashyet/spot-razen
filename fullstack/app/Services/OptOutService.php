<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\LeadConsent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OptOutService
{
    /** Kata kunci berhenti berlangganan dari pesan masuk (BC-07). */
    public const KATA_KUNCI = ['STOP', 'BERHENTI', 'UNSUBSCRIBE', 'BLOKIR'];

    public function __construct(private WhatsAppService $wa)
    {
    }

    /** Memeriksa apakah isi pesan adalah permintaan berhenti. */
    public function adalahPermintaanBerhenti(string $teks): bool
    {
        return in_array(strtoupper(trim($teks)), self::KATA_KUNCI, true);
    }

    /** Mencabut izin semua kanal, memblokir kontak, dan mengirim satu konfirmasi (BC-07, SG-06, SG-07). */
    public function prosesBerhentiWhatsApp(Lead $lead, string $teks, ?string $instance = null): void
    {
        DB::transaction(function () use ($lead, $teks) {
            $lead->update([
                'status_persetujuan_whatsapp' => 'revoked',
                'status_persetujuan_email' => 'revoked',
            ]);

            foreach (['whatsapp', 'email'] as $kanal) {
                LeadConsent::create([
                    'prospek_id' => $lead->id,
                    'merek_id' => $lead->merek_id,
                    'kanal' => $kanal,
                    'status_persetujuan' => 'withdrawn',
                    'waktu_persetujuan' => now(),
                    'catatan' => "Permintaan berhenti via pesan WhatsApp: \"{$teks}\" (BC-07)",
                ]);
            }

            $this->blokir('whatsapp', $lead->telepon_ternormalisasi ?: $lead->telepon);
            $this->blokir('email', $lead->email);

            AuditLog::record(
                action: 'whatsapp_opt_out',
                auditable: $lead,
                description: "Prospek {$lead->nama} meminta berhenti via WhatsApp; izin dicabut dan kontak diblokir."
            );
        });

        // Konfirmasi transaksional dikirim langsung tanpa filter pemasaran
        try {
            $this->wa->sendTextMessage(
                $lead->telepon_ternormalisasi ?: $lead->telepon,
                'Permintaan Anda telah kami terima. Anda tidak akan menerima pesan pemasaran lagi dari kami.',
                $instance
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim konfirmasi berhenti WhatsApp: '.$e->getMessage());
        }
    }

    /** Menambahkan kontak ke daftar blokir global bila belum ada. */
    private function blokir(string $tipe, ?string $nilai): void
    {
        if (empty($nilai)) {
            return;
        }

        $entri = new GlobalBlock(['type' => $tipe, 'identifier' => $nilai]);
        GlobalBlock::firstOrCreate(
            ['tipe_blokir' => $tipe, 'nilai_pengenal' => $entri->identifier],
            ['alasan' => 'Permintaan berhenti via WhatsApp (BC-07)', 'sumber' => 'whatsapp_stop']
        );
    }
}
