<?php

namespace App\Jobs;

use App\Models\MarketingTemplate;
use App\Services\LandingPageSpeedService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UkurKecepatanLandingPageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /** Jumlah percobaan maksimal jika terjadi kendala sementara. */
    public int $tries = 2;

    /** Batas waktu eksekusi pengukuran nyata browser (detik). */
    public int $timeout = 60;

    public function __construct(
        public int $templateId,
        public ?string $targetUrl = null
    ) {}

    /** Menjalankan pengukuran LCP browser nyata di latar belakang (LP-10). */
    public function handle(LandingPageSpeedService $speedService): void
    {
        $template = MarketingTemplate::find($this->templateId);
        if (! $template) {
            return;
        }

        Log::info("Memulai pengukuran LCP nyata untuk Template #{$template->id} (v{$template->versi})");
        $report = $speedService->ukurKecepatanNyata($template, $this->targetUrl);
        Log::info("Selesai ukur LCP Template #{$template->id}: LCP {$report->waktu_lcp}s (Status: {$report->status})");
    }
}

