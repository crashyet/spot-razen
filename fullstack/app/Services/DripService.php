<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\DripCampaign;
use App\Models\DripParticipant;
use App\Models\DripStep;
use App\Models\GlobalBlock;
use App\Models\Lead;
use App\Models\ProspectInteraction;
use App\Models\SolutionProposal;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DripService
{
    public function __construct(
        protected OutboundGateway $gateway
    ) {}

    /** Mendaftarkan prospek ke alur urutan pesan otomatis (Drip Sequence) berdasarkan event pemicu (BC-05). */
    public function daftarkanProspek(Lead $lead, string $trigger = 'proposal_sent', ?SolutionProposal $proposal = null): ?DripParticipant
    {
        // Cari kampanye drip aktif untuk brand dan pemicu yang cocok
        $campaign = DripCampaign::where('merek_id', $lead->merek_id)
            ->where('pemicu', $trigger)
            ->where('apakah_aktif', true)
            ->with(['steps' => fn ($q) => $q->where('apakah_aktif', true)->orderBy('nomor_langkah', 'asc')])
            ->first();

        if (!$campaign || $campaign->steps->isEmpty()) {
            return null;
        }

        $step1 = $campaign->steps->first();
        $jadwalPertama = now()->addDays((int) $step1->jeda_hari)->addHours((int) $step1->jeda_jam);

        // Buat atau daftarkan ulang peserta jika alur sebelumnya sudah selesai
        $participant = DripParticipant::updateOrCreate(
            [
                'urutan_drip_id' => $campaign->id,
                'prospek_id' => $lead->id,
            ],
            [
                'proposal_solusi_id' => $proposal?->id,
                'langkah_saat_ini' => 0,
                'jadwal_eksekusi_berikutnya' => $jadwalPertama,
                'status' => 'active',
                'alasan_berhenti' => null,
                'terdaftar_pada' => now(),
                'terakhir_dikirim_pada' => null,
                'selesai_pada' => null,
            ]
        );

        AuditLog::record(
            action: 'enroll_drip_participant',
            auditable: $lead,
            description: "Prospek {$lead->nama} didaftarkan ke alur drip: {$campaign->nama} (Langkah #1 dijadwalkan: {$jadwalPertama->format('d/m/Y H:i')})."
        );

        return $participant;
    }

    /** Menghentikan seluruh alur drip aktif untuk prospek tertentu (Auto-Stop saat balas/bayar/opt-out) (BC-05). */
    public function hentikanDrip(Lead $lead, string $alasan = 'stopped_replied'): int
    {
        $activeParticipants = DripParticipant::where('prospek_id', $lead->id)
            ->where('status', 'active')
            ->get();

        if ($activeParticipants->isEmpty()) {
            return 0;
        }

        $count = 0;
        foreach ($activeParticipants as $participant) {
            $participant->update([
                'status' => $alasan,
                'alasan_berhenti' => $alasan,
                'jadwal_eksekusi_berikutnya' => null,
                'selesai_pada' => now(),
            ]);
            $count++;

            AuditLog::record(
                action: 'auto_stop_drip',
                auditable: $lead,
                description: "Alur drip {$participant->campaign?->nama} untuk prospek {$lead->nama} dihentikan otomatis (Alasan: {$alasan})."
            );
        }

        return $count;
    }

    /** Memproses seluruh pengiriman langkah drip yang sudah masuk jadwal jatuh tempo (BC-05). */
    public function prosesLangkahTerjadwal(): array
    {
        $now = now();
        $participants = DripParticipant::where('status', 'active')
            ->whereNotNull('jadwal_eksekusi_berikutnya')
            ->where('jadwal_eksekusi_berikutnya', '<=', $now)
            ->with(['lead.brand', 'lead.product', 'campaign.steps', 'proposal'])
            ->get();

        $terkirim = 0;
        $dihentikan = 0;
        $gagal = 0;

        foreach ($participants as $participant) {
            $lead = $participant->lead;

            if (!$lead) {
                $participant->update(['status' => 'completed', 'selesai_pada' => $now]);
                continue;
            }

            // 1. Verifikasi Kondisi Auto-Stop (Auto-Gugur)
            // A. Cek apakah sudah lunas / deal won
            if ($lead->status === 'won' || ($participant->proposal && $participant->proposal->status === 'won')) {
                $this->hentikanDrip($lead, 'stopped_paid');
                $dihentikan++;
                continue;
            }

            // B. Cek apakah nomor terblokir / opt-out
            if (GlobalBlock::isBlocked('whatsapp', (string) $lead->telepon_ternormalisasi ?: (string) $lead->telepon)) {
                $this->hentikanDrip($lead, 'stopped_opt_out');
                $dihentikan++;
                continue;
            }

            // C. Cek apakah prospek telah membalas chat setelah tanggal terdaftar
            $hasReplied = ProspectInteraction::where('prospek_id', $lead->id)
                ->where('waktu_interaksi', '>=', $participant->terdaftar_pada)
                ->where(function ($q) {
                    $q->where('ringkasan', 'like', 'Pesan Masuk%')
                      ->orWhere('tipe_interaksi', 'whatsapp_inbound');
                })
                ->exists();

            if ($hasReplied) {
                $this->hentikanDrip($lead, 'stopped_replied');
                $dihentikan++;
                continue;
            }

            // 2. Dapatkan Langkah Drip Berikutnya
            $nextStepNumber = $participant->langkah_saat_ini + 1;
            $step = $participant->campaign->steps
                ->where('nomor_langkah', $nextStepNumber)
                ->where('apakah_aktif', true)
                ->first();

            if (!$step) {
                // Seluruh urutan langkah telah selesai
                $participant->update([
                    'status' => 'completed',
                    'jadwal_eksekusi_berikutnya' => null,
                    'selesai_pada' => $now,
                ]);
                continue;
            }

            // 3. Render Template Pesan dengan Variabel Dinamis
            $message = $this->renderPesan($step->template_pesan, $lead, $participant->proposal);

            // 4. Kirim Pesan Terlindungi Melalui OutboundGateway (Aturan Emas #2)
            $sendResult = $this->gateway->kirimPesan($lead, 'whatsapp', $message, [
                'sender_name' => "Drip Sequence: {$participant->campaign->nama} Step #{$nextStepNumber}",
            ]);

            if ($sendResult['success']) {
                $terkirim++;

                // Cari apakah ada langkah selanjutnya setelah ini
                $followingStep = $participant->campaign->steps
                    ->where('nomor_langkah', $nextStepNumber + 1)
                    ->where('apakah_aktif', true)
                    ->first();

                if ($followingStep) {
                    $nextSchedule = now()->addDays((int) $followingStep->jeda_hari)->addHours((int) $followingStep->jeda_jam);
                    $participant->update([
                        'langkah_saat_ini' => $nextStepNumber,
                        'terakhir_dikirim_pada' => $now,
                        'jadwal_eksekusi_berikutnya' => $nextSchedule,
                    ]);
                } else {
                    $participant->update([
                        'langkah_saat_ini' => $nextStepNumber,
                        'terakhir_dikirim_pada' => $now,
                        'jadwal_eksekusi_berikutnya' => null,
                        'status' => 'completed',
                        'selesai_pada' => $now,
                    ]);
                }
            } else {
                $gagal++;
                Log::warning("Drip pengiriman gagal untuk prospek {$lead->id}: {$sendResult['message']}");
            }
        }

        return [
            'diproses' => $participants->count(),
            'terkirim' => $terkirim,
            'dihentikan' => $dihentikan,
            'gagal' => $gagal,
        ];
    }

    /** Mengganti token placeholder dengan data riil prospek dan penawaran. */
    protected function renderPesan(string $template, Lead $lead, ?SolutionProposal $proposal = null): string
    {
        $brandName = $lead->brand ? $lead->brand->nama : ($proposal?->brand?->nama ?? 'Razen');
        $productName = $lead->product ? $lead->product->nama : ($proposal?->items->first()?->product?->nama ?? 'Solusi Bisnis');
        $proposalUrl = $proposal ? $proposal->getPublicUrl() : '';
        $paymentUrl = '';

        if ($proposal && $proposal->orders()->exists()) {
            $latestOrder = $proposal->orders()->latest()->first();
            $paymentUrl = url("/pesanan/{$latestOrder->nomor_pesanan}/bayar");
        }

        $replacements = [
            '{nama}' => $lead->nama,
            '{merek}' => $brandName,
            '{produk}' => $productName,
            '{link_proposal}' => $proposalUrl,
            '{link_pembayaran}' => $paymentUrl,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }
}
