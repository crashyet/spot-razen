<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan antrean tinjau calon prospek hasil pencarian (LD-01, LD-03). */
    public function up(): void
    {
        Schema::create('calon_prospek_pencarian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('penyedia', 50)->default('google_places');
            $table->string('tempat_id_eksternal', 150)->nullable()->index();
            $table->string('nama_bisnis', 200);
            $table->string('kategori', 100)->nullable()->index();
            $table->string('telepon', 50)->nullable();
            $table->string('telepon_ternormalisasi', 50)->nullable()->index();
            $table->text('alamat')->nullable();
            $table->string('kota', 100)->nullable()->index();
            $table->string('provinsi', 100)->nullable();
            $table->string('situs_web', 255)->nullable();
            $table->decimal('rating', 3, 2)->nullable();
            $table->unsignedInteger('total_ulasan')->default(0);
            $table->json('koordinat')->nullable();
            $table->string('status', 20)->default('pending')->index(); // pending, imported, ignored
            $table->foreignId('prospek_id')->nullable()->constrained('prospek')->nullOnDelete();
            $table->string('kata_kunci_pencarian', 150)->nullable();
            $table->string('lokasi_pencarian', 150)->nullable();
            $table->timestamps();

            $table->unique(['merek_id', 'penyedia', 'tempat_id_eksternal'], 'calon_prospek_unique_tempat');
        });
    }

    /** Membatalkan pembuatan antrean tinjau calon prospek. */
    public function down(): void
    {
        Schema::dropIfExists('calon_prospek_pencarian');
    }
};

