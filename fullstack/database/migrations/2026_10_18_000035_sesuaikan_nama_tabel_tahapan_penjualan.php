<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan penyesuaian nama tabel ke Bahasa Indonesia yang konsisten (Tahapan Penjualan). */
    public function up(): void
    {
        if (Schema::hasTable('tahapan_pipeline_produk') && ! Schema::hasTable('tahapan_penjualan_produk')) {
            Schema::rename('tahapan_pipeline_produk', 'tahapan_penjualan_produk');
        }

        if (Schema::hasTable('prospek_pipeline_produk') && ! Schema::hasTable('prospek_tahapan_penjualan')) {
            Schema::rename('prospek_pipeline_produk', 'prospek_tahapan_penjualan');
        }
    }

    /** Membatalkan penyesuaian nama tabel. */
    public function down(): void
    {
        if (Schema::hasTable('prospek_tahapan_penjualan') && ! Schema::hasTable('prospek_pipeline_produk')) {
            Schema::rename('prospek_tahapan_penjualan', 'prospek_pipeline_produk');
        }

        if (Schema::hasTable('tahapan_penjualan_produk') && ! Schema::hasTable('tahapan_pipeline_produk')) {
            Schema::rename('tahapan_penjualan_produk', 'tahapan_pipeline_produk');
        }
    }
};
