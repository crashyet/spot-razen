<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel aset_merek untuk MP-04, MP-07, MP-08. */
    public function up(): void
    {
        Schema::create('aset_merek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->foreignId('tipe_produk_id')->nullable()->constrained('tipe_produk')->nullOnDelete();
            $table->foreignId('produk_id')->nullable()->constrained('produk')->nullOnDelete();
            $table->string('nama_aset', 150);
            $table->string('tipe_aset', 30)->index(); // logo, palet_warna, tipografi, panduan_merek, aturan_klaim
            $table->string('jalur_berkas', 255)->nullable();
            $table->string('kode_warna_hex', 20)->nullable();
            $table->json('muatan_aturan')->nullable(); // frasa terlarang, teks wajib, nomor izin, disclaimer, batasan klaim
            $table->boolean('apakah_aktif')->default(true)->index();
            $table->foreignId('dibuat_oleh_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['merek_id', 'tipe_aset']);

            // Constraint komposit multi-brand: menjamin produk_id milik merek_id yang sama
            $table->foreign(['produk_id', 'merek_id'])
                ->references(['id', 'merek_id'])
                ->on('produk')
                ->restrictOnDelete();
        });
    }

    /** Membatalkan migrasi tabel aset_merek. */
    public function down(): void
    {
        Schema::dropIfExists('aset_merek');
    }
};
