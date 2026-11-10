<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel penilaian kualitas percakapan untuk CS-10. */
    public function up(): void
    {
        Schema::create('penilaian_kualitas_percakapan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
            $table->foreignId('prospek_id')->constrained('prospek')->cascadeOnDelete();
            $table->foreignId('interaksi_id')->nullable()->constrained('interaksi_prospek')->nullOnDelete();
            $table->foreignId('staf_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('penilai_id')->constrained('users')->cascadeOnDelete();
            $table->string('tipe_subjek', 20)->default('cs'); // cs atau bot
            $table->unsignedTinyInteger('skor_kecepatan')->default(100); // 1-100
            $table->unsignedTinyInteger('skor_ketepatan')->default(100); // 1-100
            $table->unsignedTinyInteger('skor_nada')->default(100); // 1-100
            $table->unsignedTinyInteger('skor_kepatuhan_klaim')->default(100); // 1-100
            $table->unsignedTinyInteger('skor_akhir')->default(100); // 1-100
            $table->string('status_pembinaan', 30)->default('baik'); // sangat_baik, baik, perlu_pembinaan
            $table->text('catatan_pembinaan')->nullable();
            $table->json('daftar_periksa')->nullable();
            $table->boolean('dibantu_ai')->default(false);
            $table->timestamps();

            $table->index(['merek_id', 'tipe_subjek']);
            $table->index(['staf_id', 'created_at']);
        });
    }

    /** Membatalkan migrasi tabel penilaian kualitas percakapan. */
    public function down(): void
    {
        Schema::dropIfExists('penilaian_kualitas_percakapan');
    }
};
