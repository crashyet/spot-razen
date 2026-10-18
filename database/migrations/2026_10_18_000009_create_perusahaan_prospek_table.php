<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel perusahaan_prospek untuk SG-01. */
    public function up(): void
    {
        Schema::create('perusahaan_prospek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('slug', 180);
            $table->string('kategori_industri', 100)->nullable();
            $table->string('skala', 50)->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('telepon_ternormalisasi', 30)->nullable()->index();
            $table->string('email', 150)->nullable();
            $table->string('situs_web', 255)->nullable();
            $table->string('kota', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->json('atribut_khusus')->nullable();
            $table->timestamps();

            $table->unique(['merek_id', 'slug']);
        });
    }

    /** Membatalkan migrasi tabel perusahaan_prospek. */
    public function down(): void
    {
        Schema::dropIfExists('perusahaan_prospek');
    }
};
