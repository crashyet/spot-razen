<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi penambahan kolom metadata pada tabel interaksi_prospek. */
    public function up(): void
    {
        Schema::table('interaksi_prospek', function (Blueprint $table) {
            $table->json('metadata')->nullable()->after('catatan');
        });
    }

    /** Membatalkan migrasi penambahan kolom metadata. */
    public function down(): void
    {
        Schema::table('interaksi_prospek', function (Blueprint $table) {
            $table->dropColumn('metadata');
        });
    }
};
