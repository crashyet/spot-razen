<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi penambahan kolom Uji A/B Broadcast (BC-10). */
    public function up(): void
    {
        Schema::table('kampanye_broadcast', function (Blueprint $table) {
            if (!Schema::hasColumn('kampanye_broadcast', 'apakah_ab_test')) {
                $table->boolean('apakah_ab_test')->default(false)->after('pesan')->index();
            }
            if (!Schema::hasColumn('kampanye_broadcast', 'subjek_a')) {
                $table->string('subjek_a')->nullable()->after('apakah_ab_test');
            }
            if (!Schema::hasColumn('kampanye_broadcast', 'pesan_a')) {
                $table->text('pesan_a')->nullable()->after('subjek_a');
            }
            if (!Schema::hasColumn('kampanye_broadcast', 'subjek_b')) {
                $table->string('subjek_b')->nullable()->after('pesan_a');
            }
            if (!Schema::hasColumn('kampanye_broadcast', 'pesan_b')) {
                $table->text('pesan_b')->nullable()->after('subjek_b');
            }
            if (!Schema::hasColumn('kampanye_broadcast', 'rasio_varian_a')) {
                $table->unsignedInteger('rasio_varian_a')->default(50)->after('pesan_b');
            }
            if (!Schema::hasColumn('kampanye_broadcast', 'varian_pemenang')) {
                $table->string('varian_pemenang', 10)->nullable()->after('rasio_varian_a');
            }
        });

        Schema::table('penerima_broadcast', function (Blueprint $table) {
            if (!Schema::hasColumn('penerima_broadcast', 'varian_ab')) {
                $table->string('varian_ab', 5)->nullable()->after('pesan_terformat')->index();
            }
            if (!Schema::hasColumn('penerima_broadcast', 'apakah_dibalas')) {
                $table->boolean('apakah_dibalas')->default(false)->after('varian_ab')->index();
            }
            if (!Schema::hasColumn('penerima_broadcast', 'dibalas_pada')) {
                $table->timestamp('dibalas_pada')->nullable()->after('apakah_dibalas');
            }
        });
    }

    /** Membatalkan migrasi Uji A/B Broadcast. */
    public function down(): void
    {
        Schema::table('penerima_broadcast', function (Blueprint $table) {
            $table->dropColumn(['varian_ab', 'apakah_dibalas', 'dibalas_pada']);
        });

        Schema::table('kampanye_broadcast', function (Blueprint $table) {
            $table->dropColumn([
                'apakah_ab_test',
                'subjek_a',
                'pesan_a',
                'subjek_b',
                'pesan_b',
                'rasio_varian_a',
                'varian_pemenang',
            ]);
        });
    }
};
