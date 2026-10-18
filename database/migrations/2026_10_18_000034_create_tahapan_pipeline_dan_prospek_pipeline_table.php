<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel tahapan pipeline dan prospek pipeline untuk CS-04. */
    public function up(): void
    {
        Schema::create('tahapan_pipeline_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->string('nama', 100);
            $table->string('slug', 100);
            $table->unsignedInteger('urutan')->default(1);
            $table->string('warna', 30)->default('#1D2F8C');
            $table->string('jenis_tahap', 20)->default('biasa'); // biasa, menang, kalah
            $table->boolean('apakah_aktif')->default(true);
            $table->json('aturan_perpindahan')->nullable();
            $table->json('pemicu_aksi')->nullable();
            $table->timestamps();

            $table->unique(['produk_id', 'slug']);
            $table->index(['produk_id', 'urutan']);
        });

        Schema::create('prospek_pipeline_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prospek_id')->constrained('prospek')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->foreignId('tahapan_id')->constrained('tahapan_pipeline_produk')->restrictOnDelete();
            $table->decimal('nilai_estimasi', 15, 2)->nullable();
            $table->string('kategori_alasan_kalah', 50)->nullable();
            $table->text('alasan_kalah')->nullable();
            $table->foreignId('ditangani_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('diperbarui_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('waktu_pindah_tahap')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['prospek_id', 'produk_id']);
            $table->index(['produk_id', 'tahapan_id']);
        });
    }

    /** Membatalkan migrasi tabel tahapan pipeline dan prospek pipeline. */
    public function down(): void
    {
        Schema::dropIfExists('prospek_pipeline_produk');
        Schema::dropIfExists('tahapan_pipeline_produk');
    }
};
