<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel product_type_fields untuk MP-01 (Konfigurasi Field Dinamis).
     */
    public function up(): void
    {
        Schema::create('product_type_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_type_id')->constrained('product_types')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('field_key', 60);
            $table->string('input_type', 30); // text, number, date, select, textarea, file
            $table->boolean('is_required')->default(false);
            $table->integer('sort_order')->default(0);
            $table->json('options')->nullable(); // Opsi untuk tipe select
            $table->json('usage_purposes')->nullable(); // e.g. ['profil_produk', 'landing_page', 'proposal']
            $table->timestamps();

            $table->unique(['product_type_id', 'field_key']);
        });
    }

    /**
     * Membatalkan migrasi tabel product_type_fields.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_type_fields');
    }
};
