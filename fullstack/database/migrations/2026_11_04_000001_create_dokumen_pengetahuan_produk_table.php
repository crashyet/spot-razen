<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel dokumen basis pengetahuan produk (MP-04, CB-01). */
    public function up(): void
    {
        Schema::create('dokumen_pengetahuan_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->foreignId('diunggah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->string('judul', 200);
            $table->string('tipe_dokumen', 50)->default('BROCHURE'); // BROCHURE, FAQ, TERMS, PRICE_LIST, MANUAL
            $table->string('nama_berkas_asli', 255)->nullable();
            $table->string('jalur_berkas', 255)->nullable();
            $table->unsignedBigInteger('ukuran_berkas')->nullable();
            $table->string('tipe_mime', 100)->nullable();
            $table->longText('teks_konten');
            $table->string('status_indeks', 30)->default('menunggu'); // menunggu, terindeks, gagal
            $table->integer('vektor_chunk_count')->default(0);
            $table->text('pesan_error')->nullable();
            $table->date('berlaku_hingga')->nullable();
            $table->timestamp('terakhir_disinkronkan_pada')->nullable();
            $table->timestamps();

            $table->index(['produk_id', 'status_indeks']);
        });
    }

    /** Membatalkan migrasi. */
    public function down(): void
    {
        Schema::dropIfExists('dokumen_pengetahuan_produk');
    }
};

