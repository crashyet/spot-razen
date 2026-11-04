<?php

namespace App\Console\Commands;

use App\Models\BroadcastCampaign;
use App\Services\BroadcastWarmupService;
use Illuminate\Console\Command;

class ProcessBroadcastCampaignsCommand extends Command
{
    /** The name and signature of the console command. */
    protected $signature = 'broadcast:process {--campaign= : ID kampanye broadcast tertentu} {--batch=20 : Jumlah pesan per siklus batch}';

    /** The console command description. */
    protected $description = 'Memproses pengiriman pesan kampanye broadcast dengan pacing bertahap dan Circuit Breaker (BC-03, BC-08)';

    public function handle(BroadcastWarmupService $service): int
    {
        $campaignId = $this->option('campaign');
        $batchSize = (int) $this->option('batch');

        $query = BroadcastCampaign::query();

        if ($campaignId) {
            $query->where('id', $campaignId);
        } else {
            // Ambil kampanye yang sedang berjalan, atau terjadwal yang sudah memasuki waktu kirim
            $query->where(function ($q) {
                $q->where('status', 'berjalan')
                  ->orWhere(function ($sub) {
                      $sub->where('status', 'terjadwal')
                          ->where('jadwal_kirim', '<=', now());
                  });
            });
        }

        $campaigns = $query->get();

        if ($campaigns->isEmpty()) {
            $this->info('Tidak ada kampanye broadcast yang perlu diproses saat ini.');
            return Command::SUCCESS;
        }

        $this->info("Menemukan {$campaigns->count()} kampanye broadcast untuk diproses...");

        foreach ($campaigns as $campaign) {
            if ($campaign->status === 'terjadwal') {
                $campaign->update([
                    'status' => 'berjalan',
                    'dimulai_pada' => now(),
                ]);
                $this->info("Kampanye #{$campaign->id} ({$campaign->nama}) diubah dari 'terjadwal' menjadi 'berjalan'.");
            }

            $this->line("Memproses kampanye #{$campaign->id} ({$campaign->nama})...");

            $result = $service->prosesBroadcast($campaign, $batchSize);

            if ($result['circuit_breaker'] ?? false) {
                $this->error("⚠️ PERINGATAN: Kampanye #{$campaign->id} dihentikan oleh Circuit Breaker! " . ($result['message'] ?? ''));
            } elseif ($result['completed'] ?? false) {
                $this->info("✅ Kampanye #{$campaign->id} selesai dikirim ke seluruh antrean penerima.");
            } else {
                $this->info("Siklus batch kampanye #{$campaign->id}: {$result['terkirim']} terkirim, {$result['gagal']} gagal.");
            }
        }

        return Command::SUCCESS;
    }
}
