<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel jadwal_pencarian_lead (LD-06). */
    public function up(): void
    {
        Schema::create('jadwal_pencarian_lead', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kata_kunci', 150);
            $table->string('lokasi', 100);
            $table->string('penyedia', 50)->default('mock_directory');
            $table->string('frekuensi', 20)->default('daily')->index(); // daily, weekly, monthly
            $table->unsignedInteger('kuota_maksimal')->default(20);
            $table->boolean('apakah_aktif')->default(true)->index();
            $table->timestamp('terakhir_dijalankan_at')->nullable();
            $table->unsignedInteger('total_ditemukan')->default(0);
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi jadwal_pencarian_lead. */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_pencarian_lead');
    }
};

