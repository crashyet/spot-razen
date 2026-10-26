<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel balasan_cepat untuk CS-06. */
    public function up(): void
    {
        if (!Schema::hasTable('balasan_cepat')) {
            Schema::create('balasan_cepat', function (Blueprint $table) {
                $table->id();
                $table->foreignId('merek_id')->nullable()->constrained('merek')->nullOnDelete();
                $table->foreignId('dibuat_oleh_id')->constrained('users')->cascadeOnDelete();
                $table->string('judul', 150);
                $table->string('kategori', 50)->default('umum')->index();
                $table->text('isi_pesan');
                $table->boolean('apakah_aktif')->default(true)->index();
                $table->timestamps();
            });
        }
    }

    /** Membatalkan migrasi tabel balasan_cepat. */
    public function down(): void
    {
        Schema::dropIfExists('balasan_cepat');
    }
};
