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
];
