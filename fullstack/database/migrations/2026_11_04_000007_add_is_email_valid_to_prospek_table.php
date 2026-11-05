<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom is_email_valid pada tabel prospek untuk SG-02.
     */
    public function up(): void
    {
        Schema::table('prospek', function (Blueprint $table) {
            if (!Schema::hasColumn('prospek', 'is_email_valid')) {
                $table->boolean('is_email_valid')->nullable()->default(null)->after('status_persetujuan_email')->index();
            }
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::table('prospek', function (Blueprint $table) {
            if (Schema::hasColumn('prospek', 'is_email_valid')) {
                $table->dropColumn('is_email_valid');
            }
        });
    }
};

