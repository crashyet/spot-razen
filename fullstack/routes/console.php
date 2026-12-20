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

// Penjadwalan berkala verifikasi real-time nomor WhatsApp prospek (SG-02)
\Illuminate\Support\Facades\Schedule::command('lead:verify-whatsapp --limit=50')->hourly();

// Penjadwalan harian pengalihan prospek dingin ke alur drip nurture (CS-09)
\Illuminate\Support\Facades\Schedule::command('lead:nurture-cold --days=7')->dailyAt('08:30');

// Penjadwalan mingguan laporan analitik bisnis via email setiap Senin 08:00 WIB (DB-07)
\Illuminate\Support\Facades\Schedule::command('report:send-scheduled --periode=mingguan')->weeklyOn(1, '08:00');

// Penjadwalan harian sinkronisasi biaya iklan harian (AD-05)
\Illuminate\Support\Facades\Schedule::command('ads:sync-costs')->dailyAt('01:30');

// Penjadwalan harian pencadangan basis data otomatis jam 03:00 WIB dengan retensi 30 hari (AK-06)
\Illuminate\Support\Facades\Schedule::command('backup:database --keep=30')->dailyAt('03:00');
