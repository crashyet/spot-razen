<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel duplikat_prospek untuk LD-08. */
    public function up(): void
    {
        Schema::create('duplikat_prospek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->nullable()->constrained('merek')->restrictOnDelete();
            $table->foreignId('prospek_utama_id')->constrained('prospek')->cascadeOnDelete();
            $table->foreignId('prospek_duplikat_id')->constrained('prospek')->cascadeOnDelete();
            $table->foreignId('ditinjau_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('alasan_kecocokan', 100);
            $table->string('status', 20)->default('pending'); // pending, merged, ignored
            $table->json('cuplikan_data_penggabungan')->nullable();
            $table->timestamp('digabung_pada')->nullable();
            $table->timestamp('bisa_dibatalkan_hingga')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel duplikat_prospek. */
    public function down(): void
    {
        Schema::dropIfExists('duplikat_prospek');
    }
};
