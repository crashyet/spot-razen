<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel bidang_tipe_produk untuk MP-01. */
    public function up(): void
    {
        Schema::create('bidang_tipe_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipe_produk_id')->constrained('tipe_produk')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('kunci_bidang', 60);
            $table->string('tipe_input', 30); // text, number, date, select, textarea, file
            $table->boolean('apakah_wajib')->default(false);
            $table->integer('urutan')->default(0);
            $table->json('pilihan')->nullable();
            $table->json('tujuan_penggunaan')->nullable();
            $table->timestamps();

            $table->unique(['tipe_produk_id', 'kunci_bidang']);
        });
    }

    /** Membatalkan migrasi tabel bidang_tipe_produk. */
    public function down(): void
    {
        Schema::dropIfExists('bidang_tipe_produk');
    }
};
