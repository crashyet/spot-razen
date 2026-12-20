<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\BroadcastCampaign;
use App\Models\BroadcastRecipient;
use App\Models\Lead;
use App\Models\ProspectInteraction;
use Illuminate\Support\Facades\Log;

class BroadcastWarmupService
{
    public function __construct(
        protected OutboundGateway $gateway
    ) {}

    /**
     * Mempersiapkan dan menyaring calon penerima broadcast dari segmen (BC-03).
     * Mengevaluasi setiap prospek terhadap aturan validasi OutboundGateway::boleh_kirim()
     * sebelum kampanye dijalankan.
     */
    public function siapkanPenerima(BroadcastCampaign $campaign): array
    {
        // Hapus penerima lama jika sebelumnya masih berstatus draf
        $campaign->recipients()->delete();

        $leadsQuery = null;
        if ($campaign->segment) {
            $leadsQuery = $campaign->segment->buildQuery();
        } else {
            $leadsQuery = Lead::where('merek_id', $campaign->merek_id)
                ->where(function ($q) {
                    $q->where('apakah_digabung', false)->orWhereNull('apakah_digabung');
                });
        }

        $leads = $leadsQuery->get();
        $total = $leads->count();
        $lolos = 0;
        $ditolak = 0;

        foreach ($leads as $lead) {
            $evaluasi = $this->gateway->boleh_kirim($lead, $campaign->kanal);
            $isAllowed = (bool) ($evaluasi['allowed'] ?? $evaluasi['boleh'] ?? false);
            $alasan = $evaluasi['reason'] ?? $evaluasi['alasan'] ?? 'Gagal validasi OutboundGateway';

            if ($isAllowed) {
                // Pembagian varian Uji A/B acak/seimbang (BC-10)
                $varian = null;
                if ($campaign->apakah_ab_test) {
                    $ratioA = $campaign->rasio_varian_a ?: 50;
                    if ($ratioA === 50) {
                        $varian = ($lolos % 2 === 0) ? 'A' : 'B';
                    } else {
                        $cycle = 10;
                        $varian = (($lolos % $cycle) < (int) round(($ratioA / 100) * $cycle)) ? 'A' : 'B';
                    }
                }

                $campaign->recipients()->create([
                    'prospek_id' => $lead->id,
                    'nomor_tujuan' => $lead->telepon ?? $lead->email ?? '',
                    'status' => 'menunggu',
                    'varian_ab' => $varian,
                    'alasan_penolakan' => null,
                ]);
                $lolos++;
            } else {
                $campaign->recipients()->create([
                    'prospek_id' => $lead->id,
                    'nomor_tujuan' => $lead->telepon ?? $lead->email ?? '-',
                    'status' => 'ditolak_filter',
                    'alasan_penolakan' => $alasan,
                ]);
                $ditolak++;
            }
        }

        $campaign->update([
            'total_target' => $total,
            'total_lolos_filter' => $lolos,
            'total_ditolak_filter' => $ditolak,
        ]);

        return [
            'total' => $total,
            'lolos' => $lolos,
            'ditolak' => $ditolak,
        ];
    }

    /**
     * Menjalankan pemrosesan batch pengiriman broadcast dengan jeda acak dan circuit breaker (BC-03, BC-08).
     */
    public function prosesBroadcast(
        BroadcastCampaign $campaign,
        int $batchSize = 20,
        bool $simulateDelay = false
    ): array {
        if ($campaign->status !== 'berjalan') {
            return [
                'success' => false,
                'circuit_breaker' => false,
                'message' => "Kampanye tidak dapat diproses karena berstatus '{$campaign->status}'.",
                'diproses' => 0,
            ];
        }

        // Periksa jam kerja operasional (08:00 - 20:00 WIB)
        if (! $this->gateway->isWithinOperatingHours()) {
            return [
                'success' => false,
                'circuit_breaker' => false,
                'message' => 'Pengiriman ditunda: Di luar jam operasional yang diizinkan (08:00 - 20:00 WIB).',
                'diproses' => 0,
            ];
        }

        // Periksa Circuit Breaker sebelum batch dimulai (BC-08)
        if ($this->evaluasiCircuitBreaker($campaign)) {
            return [
                'success' => false,
                'circuit_breaker' => true,
                'message' => 'Kampanye dihentikan otomatis oleh Circuit Breaker karena angka kegagalan melebihi ambang batas.',
                'diproses' => 0,
            ];
        }

        // Batasi sesuai kuota harian kampanye (BC-03)
        $sentToday = $campaign->recipients()
            ->where('status', 'terkirim')
            ->whereDate('terkirim_pada', now()->toDateString())
            ->count();
        $remainingQuota = max(0, (int) ($campaign->kuota_harian ?: 50) - $sentToday);
        if ($remainingQuota === 0) {
            return [
                'success' => true,
                'circuit_breaker' => false,
                'completed' => false,
                'message' => 'Kuota pengiriman harian kampanye telah tercapai. Sisa penerima akan dilanjutkan besok.',
                'diproses' => 0,
                'terkirim' => 0,
                'gagal' => 0,
            ];
        }

        $recipients = $campaign->recipients()
            ->where('status', 'menunggu')
            ->with(['lead.brand'])
            ->limit(min($batchSize, $remainingQuota))
            ->get();

        if ($recipients->isEmpty()) {
            // Periksa apakah masih ada penerima yang menunggu di seluruh antrean
            $sisaMenunggu = $campaign->recipients()->where('status', 'menunggu')->count();
            if ($sisaMenunggu === 0) {
                $campaign->update([
                    'status' => 'selesai',
                    'selesai_pada' => now(),
                ]);
            }

            return [
                'success' => true,
                'circuit_breaker' => false,
                'completed' => ($sisaMenunggu === 0),
                'diproses' => 0,
                'terkirim' => 0,
                'gagal' => 0,
            ];
        }

        $terkirim = 0;
        $gagal = 0;

        foreach ($recipients as $recipient) {
            $lead = $recipient->lead;
            if (! $lead) {
                $recipient->update([
                    'status' => 'gagal',
                    'alasan_penolakan' => 'Data prospek tidak ditemukan.',
                ]);
                $campaign->increment('total_gagal');
                $gagal++;
                continue;
            }

            // Format template pesan dengan placeholder dinamis (mendukung A/B testing subjek & isi - BC-10)
            $templateTeks = $campaign->pesan;
            $subjekEmail = $campaign->nama;
            if ($campaign->apakah_ab_test) {
                if ($recipient->varian_ab === 'B') {
                    $templateTeks = $campaign->pesan_b ?: $campaign->pesan;
                    $subjekEmail = $campaign->subjek_b ?: $campaign->nama;
                } else {
                    $templateTeks = $campaign->pesan_a ?: $campaign->pesan;
                    $subjekEmail = $campaign->subjek_a ?: $campaign->nama;
                }
            } elseif (!empty($campaign->subjek_a)) {
                $subjekEmail = $campaign->subjek_a;
            }

            $pesanTerformat = $this->renderPesan($templateTeks, $lead, $campaign);

            // Kirim pesan melalui OutboundGateway (Aturan Emas #2)
            $hasilKirim = $this->gateway->kirimPesan(
                $lead,
                $campaign->kanal,
                $pesanTerformat,
                [
                    'subject' => $subjekEmail,
                    'campaign_id' => $campaign->id,
                    'campaign_name' => $campaign->nama,
                    'is_broadcast' => true,
                ]
            );

            if ($hasilKirim['success']) {
                $recipient->update([
                    'status' => 'terkirim',
                    'pesan_terformat' => $pesanTerformat,
                    'terkirim_pada' => now(),
                ]);

                $campaign->increment('total_terkirim');
                $terkirim++;
            } else {
                $recipient->update([
                    'status' => 'gagal',
                    'pesan_terformat' => $pesanTerformat,
                    'alasan_penolakan' => $hasilKirim['message'] ?? 'Pengiriman gagal dari gateway',
                ]);

                $campaign->increment('total_gagal');
                $gagal++;

                Log::warning("Broadcast recipient #{$recipient->id} failed: " . ($hasilKirim['message'] ?? 'Unknown error'));
            }

            // Evaluasi Circuit Breaker secara real-time setiap pesan gagal terdeteksi (BC-08)
            $campaign->refresh();
            if ($this->evaluasiCircuitBreaker($campaign)) {
                return [
                    'success' => false,
                    'circuit_breaker' => true,
                    'message' => 'Kampanye dihentikan otomatis di tengah batch oleh Circuit Breaker.',
                    'diproses' => ($terkirim + $gagal),
                    'terkirim' => $terkirim,
                    'gagal' => $gagal,
                ];
            }

            // Terapkan jeda acak (random jitter delay) 15-45 detik bila simulateDelay aktif
            if ($simulateDelay) {
                $minDelay = max(1, $campaign->jeda_min_detik);
                $maxDelay = max($minDelay, $campaign->jeda_maks_detik);
                $delaySec = rand($minDelay, $maxDelay);
                sleep($delaySec);
            }
        }

        // Cek kembali sisa antrean
        $sisaAntrean = $campaign->recipients()->where('status', 'menunggu')->count();
        if ($sisaAntrean === 0) {
            $campaign->update([
                'status' => 'selesai',
                'selesai_pada' => now(),
            ]);
        }

        return [
            'success' => true,
            'circuit_breaker' => false,
            'completed' => ($sisaAntrean === 0),
            'diproses' => ($terkirim + $gagal),
            'terkirim' => $terkirim,
            'gagal' => $gagal,
        ];
    }

    /**
     * Memeriksa dan memicu Circuit Breaker jika tingkat kegagalan melampaui ambang batas (BC-08).
     */
    public function evaluasiCircuitBreaker(BroadcastCampaign $campaign): bool
    {
        $totalDiproses = $campaign->total_terkirim + $campaign->total_gagal;

        // Circuit breaker aktif setelah minimal 10 pesan dicoba dikirim untuk menghindari false positive di awal
        if ($totalDiproses < 10) {
            return false;
        }

        $tingkatKegagalan = ($campaign->total_gagal / $totalDiproses) * 100;
        $ambangBatas = (float) $campaign->ambang_gagal_persen;

        if ($tingkatKegagalan > $ambangBatas) {
            $alasan = sprintf(
                "Circuit Breaker aktif otomatis: Tingkat kegagalan (%.2f%%) melampaui batas toleransi (%.2f%%). Pengiriman dihentikan demi menjaga reputasi nomor.",
                $tingkatKegagalan,
                $ambangBatas
            );

            $campaign->update([
                'status' => 'dihentikan_circuit_breaker',
                'alasan_jeda' => $alasan,
            ]);

            AuditLog::record(
                action: 'circuit_breaker_triggered',
                auditable: $campaign,
                description: "Kampanye broadcast {$campaign->nama} dihentikan darurat oleh Circuit Breaker (Kegagalan {$tingkatKegagalan}% > {$ambangBatas}%)."
            );

            Log::error("CIRCUIT BREAKER TRIGGERED for Broadcast Campaign #{$campaign->id}: {$alasan}");

            return true;
        }

        return false;
    }

    /**
     * Menjeda kampanye broadcast secara manual oleh Manajer Pemasaran atau Super Admin (BC-03).
     */
    public function jedaKampanye(BroadcastCampaign $campaign, string $alasan = 'Dijeda manual oleh pengguna'): bool
    {
        if ($campaign->status !== 'berjalan' && $campaign->status !== 'terjadwal') {
            return false;
        }

        $campaign->update([
            'status' => 'dijeda',
            'alasan_jeda' => $alasan,
        ]);

        AuditLog::record(
            action: 'pause_broadcast_campaign',
            auditable: $campaign,
            description: "Kampanye broadcast {$campaign->nama} dijeda: {$alasan}"
        );

        return true;
    }

    /**
     * Melanjutkan kembali kampanye broadcast yang sedang dijeda (BC-03).
     */
    public function lanjutkanKampanye(BroadcastCampaign $campaign): bool
    {
        if ($campaign->status !== 'dijeda' && $campaign->status !== 'dihentikan_circuit_breaker') {
            return false;
        }

        $campaign->update([
            'status' => 'berjalan',
            'alasan_jeda' => null,
            'dimulai_pada' => $campaign->dimulai_pada ?? now(),
        ]);

        AuditLog::record(
            action: 'resume_broadcast_campaign',
            auditable: $campaign,
            description: "Kampanye broadcast {$campaign->nama} dilanjutkan kembali."
        );

        return true;
    }

    /**
     * Merender template pesan dengan placeholder prospek dan brand.
     */
    public function renderPesan(string $template, Lead $lead, BroadcastCampaign $campaign): string
    {
        $brandName = $campaign->brand ? $campaign->brand->nama : ($lead->brand?->nama ?? 'Razen Smart Service');

        $replacements = [
            '{nama}' => $lead->nama,
            '{merek}' => $brandName,
            '{brand}' => $brandName,
            '{email}' => $lead->email ?? '',
            '{telepon}' => $lead->telepon ?? '',
            '{kota}' => $lead->kota ?? '',
            '{perusahaan}' => $lead->nama_perusahaan ?? $lead->nama,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }

    /**
     * Mendapatkan laporan kesehatan dan reputasi nomor pengirim WhatsApp (BC-08).
     */
    public function getKesehatanNomor(?int $brandId = null): array
    {
        $health = $this->gateway->getWaGateway()->checkHealth();
        $isConnected = !empty($health['connected']);

        // Hitung metrik pengiriman 24 jam terakhir
        $cutoff24h = now()->subHours(24);
        $totalSent = BroadcastRecipient::where('status', 'terkirim')
            ->where('updated_at', '>=', $cutoff24h)
            ->count();
        $totalFailed = BroadcastRecipient::where('status', 'gagal')
            ->where('updated_at', '>=', $cutoff24h)
            ->count();

        $totalAttempts = $totalSent + $totalFailed;
        $failureRate = $totalAttempts > 0 ? round(($totalFailed / $totalAttempts) * 100, 2) : 0.0;

        $reputation = 'HEALTHY';
        if (!$isConnected) {
            $reputation = 'DISCONNECTED';
        } elseif ($failureRate > 15.0) {
            $reputation = 'CRITICAL';
        } elseif ($failureRate > 5.0) {
            $reputation = 'WARNING';
        }

        return [
            'gateway_connected' => $isConnected,
            'gateway_status' => $health['status'] ?? 'unknown',
            'reputation' => $reputation,
            'failure_rate_percent' => $failureRate,
            'total_sent_24h' => $totalSent,
            'total_failed_24h' => $totalFailed,
            'details' => $health['details'] ?? [],
        ];
    }
}
