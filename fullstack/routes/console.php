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

// Penjadwalan eksekusi alur pesan otomatis Drip Campaigns setiap jam (BC-05)
\Illuminate\Support\Facades\Schedule::command('drip:process')->hourly();

// Penjadwalan harian pengingat jatuh tempo pembayaran jam 09:00 WIB (OP-05)
\Illuminate\Support\Facades\Schedule::command('pesanan:ingatkan-jatuh-tempo')->dailyAt('09:00');

// Penjadwalan batch pacing pengiriman pesan broadcast (BC-03, BC-08)
\Illuminate\Support\Facades\Schedule::command('broadcast:process')->everyFiveMinutes();

// Penjadwalan berkala pencarian calon lead dari Google Places / Direktori B2B (LD-06)
\Illuminate\Support\Facades\Schedule::command('lead:discover-scheduled')->hourly();
