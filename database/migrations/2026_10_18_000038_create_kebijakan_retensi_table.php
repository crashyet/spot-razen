<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel kebijakan_retensi untuk kepatuhan data (AK-07). */
    public function up(): void
    {
        if (!Schema::hasTable('kebijakan_retensi')) {
            Schema::create('kebijakan_retensi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('merek_id')->nullable()->constrained('merek')->nullOnDelete();
                $table->foreignId('dibuat_oleh_id')->constrained('users')->cascadeOnDelete();
                $table->string('nama', 150);
                $table->string('tipe_entitas', 50)->default('prospek')->index();
                $table->unsignedInteger('periode_hari')->default(180);
                $table->string('tindakan', 30)->default('anonimkan')->index(); // anonimkan, hapus
                $table->boolean('apakah_aktif')->default(true)->index();
                $table->text('deskripsi')->nullable();
                $table->timestamp('dieksekusi_terakhir_pada')->nullable();
                $table->timestamps();
            });
        }
    }

    /** Membatalkan migrasi tabel kebijakan_retensi. */
    public function down(): void
    {
        Schema::dropIfExists('kebijakan_retensi');
    }
};
