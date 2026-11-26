<?php

return [
    // Header & Navigasi Kampanye
    'campaign_list_title' => 'Daftar Kampanye',
    'campaign_list_desc' => 'Kelola seluruh kampanye pemasaran, saluran promosi, anggaran, dan jadwal pelaksanaan.',
    'running_campaigns_title' => 'Kampanye Berjalan',
    'running_campaigns_desc' => 'Pantau kampanye yang sedang aktif dilaksanakan.',
    'running_badge' => 'Berjalan',
    'add_campaign' => 'Buat Kampanye',
    'create_campaign_title' => 'Buat Kampanye Baru',
    'create_campaign_desc' => 'Rencanakan target promosi, alokasi anggaran, dan saluran pemasaran kampanye.',
    'edit_campaign' => 'Ubah Kampanye',

    // Filter Kampanye
    'search' => 'Pencarian',
    'search_placeholder' => 'Cari berdasarkan nama atau tujuan...',
    'brand' => 'Brand',
    'all_brands' => 'Semua Brand',
    'channel' => 'Saluran',
    'all_channels' => 'Semua Saluran',
    'channel_outbound' => 'Jemput Bola (Outbound)',
    'channel_ads' => 'Iklan Berbayar (Ads)',
    'status' => 'Status',
    'all_status' => 'Semua Status',
    'filter' => 'Filter',
    'reset_filter' => 'Atur Ulang Filter',

    // Status Kampanye
    'status_draft' => 'Draf',
    'status_running' => 'Berjalan',
    'status_paused' => 'Dijeda',
    'status_completed' => 'Selesai',

    // Kolom Tabel Kampanye
    'campaign_col' => 'Kampanye',
    'brand_product_col' => 'Brand & Produk',
    'channel_col' => 'Saluran',
    'period_col' => 'Periode',
    'status_col' => 'Status',
    'actions_col' => 'Aksi',
    'detail' => 'Detail',
    'edit' => 'Ubah',
    'all_products' => 'Semua Produk',

    // Empty States Kampanye
    'empty_campaign_list' => 'Belum ada kampanye pemasaran.',
    'empty_running_campaigns' => 'Belum ada kampanye yang sedang berjalan.',
    'empty_filtered_campaigns' => 'Tidak ada kampanye yang sesuai dengan filter.',

    // Header & Statistik Broadcast WA
    'broadcast_title' => 'Broadcast WhatsApp',
    'broadcast_desc' => 'Kelola pengiriman pesan WhatsApp terjadwal kepada kontak yang telah memberikan persetujuan.',
    'add_broadcast' => 'Buat Broadcast',
    'create_broadcast_title' => 'Buat Broadcast Baru',
    'create_broadcast_desc' => 'Pilih segmen sasaran, atur naskah pesan, serta tentukan jadwal pengiriman.',
    'stat_total_broadcast' => 'Total Broadcast',
    'stat_total_broadcast_desc' => 'Seluruh arsip broadcast',
    'stat_running' => 'Sedang Berjalan',
    'stat_running_desc' => 'Sedang diproses scheduler',
    'stat_sent' => 'Pesan Terkirim',
    'stat_sent_desc' => 'Telah diverifikasi gateway',
    'stat_stopped' => 'Pengiriman Dihentikan',
    'stat_stopped_desc' => 'Penghentian darurat keselamatan',

    // Tabel Broadcast
    'broadcast_list' => 'Daftar Broadcast',
    'broadcast_name_col' => 'Nama Broadcast & Brand',
    'target_segment_col' => 'Segmen Sasaran',
    'delivery_settings_col' => 'Pengaturan Pengiriman',
    'progress_col' => 'Progres',
    'failure_rate_col' => 'Tingkat Kegagalan',
    'status_broadcast_draft' => 'Draf',
    'status_broadcast_scheduled' => 'Terjadwal',
    'status_broadcast_running' => 'Berjalan',
    'status_broadcast_paused' => 'Dijeda',
    'status_broadcast_stopped' => 'Pengiriman Dihentikan',
    'status_broadcast_completed' => 'Selesai',
    'detail_and_audit' => 'Detail & Audit',
    'pause' => 'Jeda',
    'resume' => 'Lanjutkan',
    'empty_broadcast' => 'Belum ada broadcast WhatsApp.',
    'empty_broadcast_desc' => 'Buat broadcast untuk mengelola pengiriman pesan kepada kontak yang memenuhi ketentuan.',
    'messages_per_day' => ':count pesan/hari',
    'delay_seconds' => 'Jeda: :min s.d. :max dtk',
    'all_brand_prospects' => 'Semua Prospek Brand',

    // Header & Statistik Integrasi Iklan
    'ads_integration_title' => 'Integrasi Iklan',
    'ads_integration_desc' => 'Pantau koneksi platform iklan, biaya kampanye, dan data performa pemasaran.',
    'tracking_diagnostics' => 'Diagnostik Pelacakan',
    'sync_costs' => 'Sinkronkan Biaya',
    'stat_total_ad_cost' => 'Total Biaya Iklan',
    'stat_total_clicks' => 'Total Klik',
    'stat_total_impressions' => 'Total Tayangan',

    // Status Koneksi Platform
    'status_connected' => 'Terhubung',
    'status_unconfigured' => 'Belum Dikonfigurasi',
    'status_attention' => 'Perlu Perhatian',
    'status_failed' => 'Koneksi Gagal',

    // Riwayat Biaya Iklan
    'ad_cost_history' => 'Riwayat Biaya Iklan Harian',
    'date_col' => 'Tanggal',
    'platform_col' => 'Platform',
    'ad_campaign_col' => 'Kampanye Iklan',
    'cost_col' => 'Biaya',
    'impressions_col' => 'Tayangan',
    'clicks_col' => 'Klik',
    'cpl_col' => 'CPL',
    'internal_campaign_col' => 'Kampanye Internal',
    'empty_ad_costs' => 'Belum ada data biaya iklan.',

    // Diagnostik Pelacakan Iklan
    'diagnostics_title' => 'Diagnostik Pelacakan Iklan',
    'diagnostics_desc' => 'Periksa koneksi platform iklan, kelengkapan data pelacakan, dan status pengiriman konversi.',
    'back_to_ads' => 'Kembali',
    'google_connection_status' => 'Status Koneksi Google Ads',
    'unconfigured_msg' => 'Koneksi Google Ads belum tersedia.',
    'unconfigured_desc' => 'Periksa konfigurasi integrasi Google Ads sebelum menjalankan diagnostik.',
    'failed_msg' => 'Pemeriksaan koneksi gagal.',
    'failed_desc' => 'Terjadi kendala saat memeriksa integrasi. Silakan periksa konfigurasi atau log sistem.',
    'connected_msg' => 'Berhasil terhubung ke Google Ads API!',
    'connected_desc' => 'Kredensial integrasi tervalidasi dengan akun Google Ads.',
    'detected_accounts' => 'Akun Iklan Terdeteksi',

    // Pengujian Konversi
    'test_conversion_title' => 'Pengujian Pelacakan Konversi',
    'test_conversion_desc' => 'Periksa kesiapan data dan format konversi sebelum digunakan dalam integrasi iklan.',
    'test_demo_notice' => 'Data formulir ini hanya digunakan untuk simulasi pengujian dan tidak dikirim ke akun iklan produksi.',
    'run_test' => 'Jalankan Pengujian',
    'prospect_name' => 'Nama Prospek',
    'email' => 'Email',
    'phone' => 'Nomor Telepon',
    'click_id' => 'Google Click ID (GCLID)',
    'event_name' => 'Nama Event Konversi',
    'conversion_value' => 'Nilai Konversi (IDR)',

    // Riwayat Konversi
    'conversion_history' => 'Riwayat Pengiriman Konversi',
    'time_col' => 'Waktu',
    'prospect_col' => 'Prospek',
    'event_col' => 'Event',
    'tracking_id_col' => 'ID Pelacakan',
    'value_col' => 'Nilai',
    'notes_col' => 'Keterangan',
    'empty_conversions' => 'Belum ada riwayat pengiriman konversi.',
];
