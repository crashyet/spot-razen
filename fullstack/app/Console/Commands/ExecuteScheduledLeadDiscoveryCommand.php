<?php

namespace App\Console\Commands;

use App\Models\ScheduledLeadDiscovery;
use App\Services\LeadDiscovery\LeadDiscoveryManager;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

/**
 * Command Pencarian Terjadwal Berulang dengan Kuota per Sumber (LD-06).
 */
class ExecuteScheduledLeadDiscoveryCommand extends Command
{
    protected $signature = 'lead:discover-scheduled {--force : Jalankan semua jadwal tanpa memeriksa rentang waktu}';

    protected $description = 'Mengeksekusi jadwal pencarian calon lead berkala (harian/mingguan) dengan batas kuota (LD-06)';

    public function handle(LeadDiscoveryManager $discoveryManager): int
    {
        $this->info('Memulai pemrosesan jadwal pencarian calon lead berkala...');

        $query = ScheduledLeadDiscovery::where('apakah_aktif', true);
        $schedules = $query->get();

        $executedCount = 0;
        $totalStaged = 0;

        foreach ($schedules as $schedule) {
            if (!$this->option('force') && !$schedule->isDue()) {
                continue;
            }

            $this->line("Menjalankan jadwal #{$schedule->id}: '{$schedule->kata_kunci}' di {$schedule->lokasi} (Penyedia: {$schedule->penyedia}, Kuota: {$schedule->kuota_maksimal})");

            $result = $discoveryManager->searchAndStage(
                [
                    'query' => $schedule->kata_kunci,
                    'location' => $schedule->lokasi,
                    'limit' => $schedule->kuota_maksimal,
                    'merek_id' => $schedule->merek_id,
                ],
                $schedule->merek_id,
                $schedule->dibuat_oleh_id,
                $schedule->penyedia
            );

            if ($result['success']) {
                $staged = $result['staged_count'] ?? 0;
                $schedule->update([
                    'terakhir_dijalankan_at' => now(),
                    'total_ditemukan' => $schedule->total_ditemukan + $staged,
                ]);

                $executedCount++;
                $totalStaged += $staged;

                $this->info(" -> Berhasil menemukan {$result['total_found']} data ({$staged} baru masuk antrean).");
            } else {
                $this->warn(" -> Gagal: " . ($result['error'] ?? 'Terjadi kesalahan sistem'));
                Log::warning("Pencarian terjadwal #{$schedule->id} gagal: " . ($result['error'] ?? ''));
            }
        }

        $this->info("Selesai. {$executedCount} jadwal dieksekusi, total {$totalStaged} calon lead baru masuk antrean tinjau.");
        return Command::SUCCESS;
    }
}

