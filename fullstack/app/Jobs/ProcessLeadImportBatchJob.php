<?php

namespace App\Jobs;

use App\Models\LeadImportBatch;
use App\Support\LeadImporter;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessLeadImportBatchJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Jumlah percobaan maksimal jika terjadi kegagalan sistem worker. */
    public int $tries = 3;

    /** Batas waktu eksekusi pekerjaan (detik) untuk batch besar. */
    public int $timeout = 600;

    public function __construct(
        public int $batchId
    ) {}

    /** Mengeksekusi pekerjaan pemrosesan impor batch prospek (R11). */
    public function handle(): void
    {
        // Kunci atomik: Hanya izinkan satu worker memproses batch yang statusnya queued atau failed
        $affected = LeadImportBatch::where('id', $this->batchId)
            ->whereIn('status', ['queued', 'failed'])
            ->update([
                'status' => 'processing',
                'started_at' => now(),
                'error_message' => null,
            ]);

        if ($affected === 0) {
            Log::info("Job impor batch #{$this->batchId} dilewati karena sedang diproses oleh worker lain atau sudah selesai.");
            return;
        }

        /** @var LeadImportBatch|null $batch */
        $batch = LeadImportBatch::find($this->batchId);
        if (! $batch) {
            return;
        }

        try {
            LeadImporter::processBatch($batch);
        } catch (\Throwable $e) {
            Log::error("Kegagalan kritis eksekusi worker impor batch #{$batch->id}: " . $e->getMessage(), [
                'batch_id' => $batch->id,
                'trace' => $e->getTraceAsString(),
            ]);

            $batch->update([
                'status' => 'failed',
                'error_message' => 'Proses terhenti: ' . $e->getMessage(),
            ]);

            throw $e;
        }
    }
}

