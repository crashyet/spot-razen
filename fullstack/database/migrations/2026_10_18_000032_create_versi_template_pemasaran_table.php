<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel versi_template_pemasaran untuk LP-02, PR-01. */
    public function up(): void
    {
        Schema::create('versi_template_pemasaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_pemasaran_id')->constrained('template_pemasaran')->restrictOnDelete();
            $table->unsignedInteger('nomor_versi');
            $table->string('judul', 200);
            $table->string('tajuk_utama', 255)->nullable();
            $table->longText('isi_konten');
            $table->json('susunan_blok')->nullable();
            $table->json('item_faq')->nullable();
            $table->text('catatan_perubahan')->nullable();
            $table->foreignId('dibuat_oleh_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['template_pemasaran_id', 'nomor_versi'], 'uq_versi_template_nomor');
        });
    }

    /** Membatalkan migrasi tabel versi_template_pemasaran. */
    public function down(): void
    {
        Schema::dropIfExists('versi_template_pemasaran');
    }
};
