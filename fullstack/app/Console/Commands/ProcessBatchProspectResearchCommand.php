<?php

namespace App\Console\Commands;

use App\Jobs\ProcessBatchProspectResearchJob;
use App\Models\Lead;
use App\Services\AIService;
use Illuminate\Console\Command;

/**
 * Command Pemicu Antrean Riset Massal Prospek dengan Batas Biaya Harian (RS-07).
 */
class ProcessBatchProspectResearchCommand extends Command
{
    protected $signature = 'research:process-batch {--limit=10 : Jumlah prospek yang diproses} {--brand= : Filter ID Brand}';

    protected $description = 'Mengeksekusi antrean riset prospek otomatis massal dengan pembatasan anggaran biaya harian LLM (RS-07)';

    public function handle(AIService $aiService): int
    {
        // Periksa status budget LLM harian
        $budget = $aiService->getBudgetStatus();
        if (!empty($budget['data']['is_budget_exceeded'])) {
            $this->warn("Pengeluaran LLM hari ini telah melampaui batas anggaran ($" . ($budget['data']['daily_budget_usd'] ?? 0) . " USD). Riset massal ditunda.");
            return Command::SUCCESS;
        }

        $limit = (int) $this->option('limit');
        $query = Lead::whereNotIn('status', ['won', 'lost', 'archived'])
            ->whereDoesntHave('researches');

        if ($this->option('brand')) {
            $query->where('merek_id', $this->option('brand'));
        }

        $leadIds = $query->limit($limit)->pluck('id')->toArray();

        if (empty($leadIds)) {
            $this->info("Tidak ada prospek baru yang membutuhkan riset otomatis.");
            return Command::SUCCESS;
        }

        $this->info("Mengirim " . count($leadIds) . " prospek ke antrean riset massal (Job: ProcessBatchProspectResearchJob)...");

        ProcessBatchProspectResearchJob::dispatchSync($leadIds);

        $this->info("Selesai memproses batch riset.");
        return Command::SUCCESS;
    }
}

