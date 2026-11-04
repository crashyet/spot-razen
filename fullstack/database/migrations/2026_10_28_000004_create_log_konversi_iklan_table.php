<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel log pengiriman konversi server-side untuk AD-02 dan AD-08. */
    public function up(): void
    {
        Schema::create('log_konversi_iklan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prospek_id')->constrained('prospek')->cascadeOnDelete();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->string('platform', 30)->index(); // google, meta, tiktok
            $table->string('nama_event', 50)->index(); // Lead, Qualified, Purchase
            $table->string('gclid', 120)->nullable()->index();
            $table->string('fbclid', 120)->nullable()->index();
            $table->decimal('nilai_konversi', 15, 2)->default(0);
            $table->string('mata_uang', 10)->default('IDR');
            $table->string('status_pengiriman', 20)->default('pending')->index(); // pending, sent, failed
            $table->unsignedTinyInteger('jumlah_percobaan')->default(0);
            $table->json('respons_api')->nullable();
            $table->text('pesan_kesalahan')->nullable();
            $table->dateTime('waktu_konversi');
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel log_konversi_iklan. */
    public function down(): void
    {
        Schema::dropIfExists('log_konversi_iklan');
    }
};
