<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi penambahan kolom data pengayaan pada perusahaan_prospek (SG-03). */
    public function up(): void
    {
        Schema::table('perusahaan_prospek', function (Blueprint $table) {
            if (!Schema::hasColumn('perusahaan_prospek', 'data_pengayaan')) {
                $table->json('data_pengayaan')->nullable()->after('atribut_khusus');
            }
            if (!Schema::hasColumn('perusahaan_prospek', 'bidang_manual')) {
                $table->json('bidang_manual')->nullable()->after('data_pengayaan');
            }
        });
    }

    /** Membatalkan migrasi. */
    public function down(): void
    {
        Schema::table('perusahaan_prospek', function (Blueprint $table) {
            if (Schema::hasColumn('perusahaan_prospek', 'bidang_manual')) {
                $table->dropColumn('bidang_manual');
            }
            if (Schema::hasColumn('perusahaan_prospek', 'data_pengayaan')) {
                $table->dropColumn('data_pengayaan');
            }
        });
    }
};

