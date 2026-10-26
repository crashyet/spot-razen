<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel varian_produk untuk MP-03. */
    public function up(): void
    {
        Schema::create('varian_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->string('kode', 50)->nullable();
            $table->decimal('harga', 15, 2)->default(0);
            $table->date('berlaku_hingga')->nullable();
            $table->unsignedInteger('kuota')->nullable();
            $table->boolean('apakah_kuota_tak_terbatas')->default(true);
            $table->text('syarat_khusus')->nullable();
            $table->string('status', 20)->default('available')->index();
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel varian_produk. */
    public function down(): void
    {
        Schema::dropIfExists('varian_produk');
    }
};
