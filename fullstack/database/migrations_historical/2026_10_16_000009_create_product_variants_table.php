<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel product_variants untuk MP-03 (Varian dan Paket Produk).
     */
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            // Menggunakan restrictOnDelete secara non-destruktif agar riwayat data varian terjaga
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->string('name', 150);
            $table->string('sku', 80);
            $table->decimal('price', 15, 2)->default(0);
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->integer('quota')->nullable(); // null = tanpa batas, 0 = habis / tidak tersedia
            $table->text('special_conditions')->nullable();
            $table->text('tax_info')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['product_id', 'sku']);
        });
    }

    /**
     * Membatalkan migrasi tabel product_variants.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
