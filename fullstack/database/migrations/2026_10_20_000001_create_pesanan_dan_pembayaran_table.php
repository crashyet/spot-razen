<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel pesanan dan pembayaran (OP-01, OP-02). */
    public function up(): void
    {
        if (!Schema::hasTable('pesanan')) {
            Schema::create('pesanan', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_pesanan', 50)->unique();
                $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
                $table->foreignId('prospek_id')->nullable()->constrained('prospek')->nullOnDelete();
                $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
                $table->foreignId('varian_produk_id')->nullable()->constrained('varian_produk')->nullOnDelete();
                $table->foreignId('kampanye_id')->nullable()->constrained('kampanye')->nullOnDelete();
                $table->string('sumber', 50)->default('landing_page')->index(); // landing_page, whatsapp, manual
                $table->unsignedInteger('jumlah')->default(1);
                $table->decimal('total_harga', 15, 2)->default(0);
                $table->string('status', 40)->default('menunggu_pembayaran')->index(); // menunggu_pembayaran, dibayar, diproses, selesai, dibatalkan
                $table->text('catatan')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('dibayar_pada')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('pembayaran')) {
            Schema::create('pembayaran', function (Blueprint $table) {
                $table->id();
                $table->foreignId('pesanan_id')->constrained('pesanan')->cascadeOnDelete();
                $table->string('nomor_transaksi', 80)->unique();
                $table->string('penyedia', 50)->default('duitku')->index();
                $table->string('metode_pembayaran', 50)->nullable();
                $table->string('referensi_pembayaran', 100)->nullable();
                $table->text('tautan_pembayaran')->nullable();
                $table->decimal('jumlah', 15, 2)->default(0);
                $table->string('status', 40)->default('pending')->index(); // pending, sukses, gagal, kedaluwarsa
                $table->json('data_callback')->nullable();
                $table->timestamp('waktu_dibayar')->nullable();
                $table->timestamps();
            });
        }
    }

    /** Membatalkan migrasi tabel pesanan dan pembayaran. */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('pesanan');
    }
};
