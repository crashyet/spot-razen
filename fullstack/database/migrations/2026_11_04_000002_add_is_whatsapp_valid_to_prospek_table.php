<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi penambahan kolom validasi WhatsApp pada prospek (SG-02). */
    public function up(): void
    {
        Schema::table('prospek', function (Blueprint $table) {
            if (!Schema::hasColumn('prospek', 'is_whatsapp_valid')) {
                $table->boolean('is_whatsapp_valid')->nullable()->default(null)->after('status_persetujuan_whatsapp')->index();
            }
        });
    }

    /** Membatalkan penambahan kolom validasi WhatsApp. */
    public function down(): void
    {
        Schema::table('prospek', function (Blueprint $table) {
            if (Schema::hasColumn('prospek', 'is_whatsapp_valid')) {
                $table->dropColumn('is_whatsapp_valid');
            }
        });
    }
};

