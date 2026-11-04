<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel koneksi akun iklan untuk AD-01. */
    public function up(): void
    {
        Schema::create('koneksi_akun_iklan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->string('platform', 30)->index(); // google, meta, tiktok
            $table->string('account_id', 50)->index(); // Customer ID Google / Ad Account ID Meta
            $table->string('nama_akun', 150);
            $table->string('status_koneksi', 30)->default('active')->index(); // active, expired, disconnected
            $table->dateTime('token_kedaluwarsa_pada')->nullable();
            $table->json('metadata')->nullable(); // Developer token, client id, refresh status, settings
            $table->timestamps();

            $table->unique(['merek_id', 'platform', 'account_id']);
        });
    }

    /** Membatalkan migrasi tabel koneksi_akun_iklan. */
    public function down(): void
    {
        Schema::dropIfExists('koneksi_akun_iklan');
    }
};
