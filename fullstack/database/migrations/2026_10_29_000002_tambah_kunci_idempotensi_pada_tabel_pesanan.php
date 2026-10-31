<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menambahkan kolom kunci_idempotensi yang unik dan aman pada tabel pesanan (R06). */
    public function up(): void
    {
        if (Schema::hasTable('pesanan') && !Schema::hasColumn('pesanan', 'kunci_idempotensi')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->string('kunci_idempotensi', 100)->nullable()->unique()->after('nomor_pesanan');
            });
        }
    }

    /** Membatalkan penambahan kolom kunci_idempotensi. */
    public function down(): void
    {
        if (Schema::hasTable('pesanan') && Schema::hasColumn('pesanan', 'kunci_idempotensi')) {
            Schema::table('pesanan', function (Blueprint $table) {
                $table->dropUnique(['kunci_idempotensi']);
                $table->dropColumn('kunci_idempotensi');
            });
        }
    }
};

