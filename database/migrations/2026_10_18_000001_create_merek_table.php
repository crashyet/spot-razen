<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel merek untuk MP-07. */
    public function up(): void
    {
        Schema::create('merek', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('slug', 120)->unique();
            $table->string('nama_perusahaan', 150)->nullable();
            $table->string('jalur_logo', 255)->nullable();
            $table->string('warna_utama', 20)->default('#1D2F8C');
            $table->string('nomor_whatsapp', 30)->nullable();
            $table->string('email_pengirim', 100)->nullable();
            $table->string('domain', 100)->nullable();
            $table->boolean('apakah_aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel merek. */
    public function down(): void
    {
        Schema::dropIfExists('merek');
    }
};
