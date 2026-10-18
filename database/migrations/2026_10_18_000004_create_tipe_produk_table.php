<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel tipe_produk untuk MP-01. */
    public function up(): void
    {
        Schema::create('tipe_produk', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('slug', 120)->unique();
            $table->text('deskripsi')->nullable();
            $table->boolean('apakah_aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel tipe_produk. */
    public function down(): void
    {
        Schema::dropIfExists('tipe_produk');
    }
};
