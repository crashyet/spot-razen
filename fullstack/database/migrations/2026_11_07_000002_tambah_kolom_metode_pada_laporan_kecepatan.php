<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan penambahan kolom metadata pengukuran nyata LP-10. */
    public function up(): void
    {
        Schema::table('laporan_kecepatan_landing_page', function (Blueprint $table) {
            $table->string('url_diuji', 500)->nullable()->after('versi');
            $table->string('metode_pengukuran', 80)->default('Chrome Headless (Mobile 4G)')->after('jaringan_uji');
            $table->unsignedSmallInteger('skor_kecepatan')->nullable()->change();
            $table->decimal('waktu_lcp', 5, 2)->nullable()->change();
            $table->decimal('waktu_fcp', 5, 2)->nullable()->change();
            $table->decimal('waktu_ttfb', 6, 2)->nullable()->change();
            $table->decimal('total_ukuran_kb', 8, 2)->nullable()->change();
        });
    }

    /** Membatalkan penambahan kolom metadata pengukuran nyata LP-10. */
    public function down(): void
    {
        Schema::table('laporan_kecepatan_landing_page', function (Blueprint $table) {
            $table->dropColumn(['url_diuji', 'metode_pengukuran']);
        });
    }
};

