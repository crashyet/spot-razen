<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Penjadwalan harian pemeriksaan proposal kedaluwarsa (PR-08)
\Illuminate\Support\Facades\Schedule::command('proposal:cek-kedaluwarsa')->dailyAt('00:01');

// Penjadwalan harian pelaksanaan kebijakan retensi data (AK-07)
\Illuminate\Support\Facades\Schedule::command('retensi:jalankan')->dailyAt('02:00');

