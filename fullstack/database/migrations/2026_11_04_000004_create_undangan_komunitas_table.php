<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel undangan_komunitas (LD-05). */
    public function up(): void
    {
        Schema::create('undangan_komunitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
            $table->foreignId('produk_id')->nullable()->constrained('produk')->nullOnDelete();
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_komunitas', 150);
            $table->string('kode_unik', 50)->unique();
            $table->text('deskripsi')->nullable();
            $table->text('pesan_sambutan')->nullable();
            $table->unsignedInteger('total_pendaftar')->default(0);
            $table->boolean('apakah_aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi undangan_komunitas. */
    public function down(): void
    {
        Schema::dropIfExists('undangan_komunitas');
    }
};

