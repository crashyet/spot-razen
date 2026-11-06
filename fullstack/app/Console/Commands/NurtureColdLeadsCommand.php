<?php

namespace App\Console\Commands;

use App\Models\AuditLog;
use App\Models\DripParticipant;
use App\Models\Lead;
use App\Services\DripService;
use Illuminate\Console\Command;

/**
 * Command Otomatis Mendaftarkan Prospek Dingin ke Jalur Nurture Drip (CS-09).
 */
class NurtureColdLeadsCommand extends Command
{
    protected $signature = 'lead:nurture-cold {--days=7 : Batas hari tanpa interaksi untuk diklasifikasikan sebagai prospek dingin}';

    protected $description = 'Mendeteksi prospek dingin yang tidak aktif dan mendaftarkannya otomatis ke alur pesan nurture (CS-09)';

    public function handle(DripService $dripService): int
    {
        $days = (int) $this->option('days');
        $cutoffDate = now()->subDays($days);

        $this->info("Mendeteksi prospek dingin tanpa interaksi sejak {$cutoffDate->format('Y-m-d')} (>= {$days} hari)...");

        // Cari prospek aktif yang tidak memiliki interaksi terbaru sebelum cutoffDate
        $coldLeads = Lead::whereNotIn('status', ['won', 'lost', 'archived'])
            ->where(function ($q) use ($cutoffDate) {
                $q->whereDoesntHave('interactions')
                  ->orWhereDoesntHave('interactions', function ($iq) use ($cutoffDate) {
                      $iq->where('waktu_interaksi', '>=', $cutoffDate);
                  });
            })
            ->whereDoesntHave('dripParticipants', function ($dpq) {
                $dpq->where('status', 'active');
            })
            ->get();

        $enrolledCount = 0;

        foreach ($coldLeads as $lead) {
            $participant = $dripService->daftarkanProspek($lead, 'lead_dingin');

            // Fallback coba pemicu cold_lead_nurture jika tidak ada
            if (!$participant) {
                $participant = $dripService->daftarkanProspek($lead, 'cold_lead_nurture');
            }

            if ($participant) {
                $enrolledCount++;
                $this->line(" [→] Prospek {$lead->nama} ({$lead->telepon}) didaftarkan ke urutan nurture.");

                AuditLog::record(
                    action: 'cold_lead_auto_nurture',
                    auditable: $lead,
                    description: "Prospek {$lead->nama} otomatis dialihkan ke alur nurture pesan (tidak ada aktivitas > {$days} hari)."
                );
            }
        }

        $this->info("Pemeriksaan selesai. Sebanyak {$enrolledCount} prospek dingin didaftarkan ke alur drip nurture.");
        return Command::SUCCESS;
    }
}

