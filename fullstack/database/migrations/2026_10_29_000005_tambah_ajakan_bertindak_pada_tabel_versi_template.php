<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi penambahan kolom ajakan_bertindak pada tabel versi_template_pemasaran (U10). */
    public function up(): void
    {
        Schema::table('versi_template_pemasaran', function (Blueprint $table) {
            $table->string('ajakan_bertindak', 150)->nullable()->after('tajuk_utama');
        });
    }

    /** Membatalkan migrasi penambahan kolom ajakan_bertindak. */
    public function down(): void
    {
        Schema::table('versi_template_pemasaran', function (Blueprint $table) {
            $table->dropColumn('ajakan_bertindak');
        });
    }
};

