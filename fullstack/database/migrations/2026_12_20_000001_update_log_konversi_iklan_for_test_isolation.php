<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Memisahkan data uji diagnostik pelacakan dari tabel prospek produksi (AD-06). */
    public function up(): void
    {
        Schema::table('log_konversi_iklan', function (Blueprint $table) {
            $table->unsignedBigInteger('prospek_id')->nullable()->change();
            if (!Schema::hasColumn('log_konversi_iklan', 'apakah_uji')) {
                $table->boolean('apakah_uji')->default(false)->after('platform')->index();
            }
            if (!Schema::hasColumn('log_konversi_iklan', 'nama_uji')) {
                $table->string('nama_uji', 150)->nullable()->after('apakah_uji');
            }
        });
    }

    /** Membatalkan migrasi pemisahan data uji diagnostik. */
    public function down(): void
    {
        Schema::table('log_konversi_iklan', function (Blueprint $table) {
            if (Schema::hasColumn('log_konversi_iklan', 'nama_uji')) {
                $table->dropColumn('nama_uji');
            }
            if (Schema::hasColumn('log_konversi_iklan', 'apakah_uji')) {
                $table->dropColumn('apakah_uji');
            }
        });
    }
};
