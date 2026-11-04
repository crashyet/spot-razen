<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Operasional Smart Service
    |--------------------------------------------------------------------------
    | Pengaturan batas waktu layanan (SLA) respons pertama staf CS/Sales.
    | Nilai fleksibel dan dapat dikonfigurasi via environment atau konfigurasi aplikasi.
    */
    'sla_respons_pertama_menit' => (int) env('SLA_RESPONS_PERTAMA_MENIT', 120),

    /*
    |--------------------------------------------------------------------------
    | Profil Bisnis & Bot WhatsApp Default
    |--------------------------------------------------------------------------
    | Seluruh nomor WhatsApp bot, email perusahaan, dan identitas brand
    | diambil secara terpusat dari berkas .env sehingga mudah diubah sewaktu-waktu.
    */
    'company' => [
        'name' => env('COMPANY_NAME', 'PT. Razen Smart Service'),
        'whatsapp_bot_number' => env('WHATSAPP_BOT_NUMBER', '085183700720'),
        'email' => env('COMPANY_EMAIL', env('MAIL_FROM_ADDRESS', 'kontak@razen.co.id')),
        'phone' => env('COMPANY_PHONE', env('WHATSAPP_BOT_NUMBER', '085183700720')),
    ],

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Pintu Gerbang Keluar (OutboundGateway) (BC-01, AK-03)
    |--------------------------------------------------------------------------
    | Parameter validasi jam operasional (08.00–20.00 WIB), batas kuota harian,
    | serta penegakan jendela 24 jam interaksi WhatsApp resmi.
    */
    'outbound' => [
        'jam_kerja_mulai' => env('OUTBOUND_START_HOUR', 8),
        'jam_kerja_selesai' => env('OUTBOUND_END_HOUR', 20),
        'zona_waktu' => env('OUTBOUND_TIMEZONE', 'Asia/Jakarta'),
        'kuota_harian_whatsapp' => (int) env('WA_DAILY_QUOTA', 500),
        'enforce_24h_window' => (bool) env('WA_ENFORCE_24H_WINDOW', true),
    ],
];
