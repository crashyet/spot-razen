<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Services\GoogleAdsConversionService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class KirimKonversiIklanJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Jumlah percobaan maksimal jika terjadi kegagalan jaringan. */
    public int $tries = 3;

    /** Jeda waktu antar percobaan ulang (detik). */
    public array $backoff = [30, 120, 300];

    public Lead $lead;
    public string $eventName;
    public float $value;

    /**
     * Inisialisasi job pengiriman konversi.
     */
    public function __construct(Lead $lead, string $eventName = 'Lead', float $value = 0.0)
    {
        $this->lead = $lead;
        $this->eventName = $eventName;
        $this->value = $value;
    }

    /**
     * Eksekusi job pengiriman konversi ke Google Ads API.
     */
    public function handle(GoogleAdsConversionService $conversionService): void
    {
        Log::info("Memulai KirimKonversiIklanJob [{$this->eventName}] untuk Lead #{$this->lead->id}");
        $result = $conversionService->uploadConversion($this->lead, $this->eventName, $this->value);
        Log::info("Hasil KirimKonversiIklanJob Lead #{$this->lead->id}: " . json_encode($result));
    }
}
