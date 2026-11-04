<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi penambahan kolom pengingat jatuh tempo pesanan (OP-05). */
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            if (!Schema::hasColumn('pesanan', 'pengingat_terakhir_pada')) {
                $table->timestamp('pengingat_terakhir_pada')->nullable()->after('jatuh_tempo_pada');
            }
            if (!Schema::hasColumn('pesanan', 'jumlah_pengingat')) {
                $table->unsignedInteger('jumlah_pengingat')->default(0)->after('pengingat_terakhir_pada');
            }
        });
    }

    /** Membatalkan migrasi penambahan kolom pengingat jatuh tempo. */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            if (Schema::hasColumn('pesanan', 'jumlah_pengingat')) {
                $table->dropColumn('jumlah_pengingat');
            }
            if (Schema::hasColumn('pesanan', 'pengingat_terakhir_pada')) {
                $table->dropColumn('pengingat_terakhir_pada');
            }
        });
    }
};
