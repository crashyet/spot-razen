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
];
