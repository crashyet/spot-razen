<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel brand_assets untuk aset merek dan kepatuhan. */
    public function up(): void
    {
        Schema::create('brand_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete();
            $table->foreignId('product_type_id')->nullable()->constrained('product_types')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('asset_name', 150);
            $table->string('asset_type', 30)->index(); // logo, color_palette, typography, guideline_doc, editorial_rule, claim_rule
            $table->string('file_path', 255)->nullable();
            $table->string('color_hex', 20)->nullable();
            $table->json('rules_payload')->nullable(); // frasa terlarang, teks wajib, nomor izin, disclaimer, batasan klaim
            $table->boolean('is_active')->default(true)->index();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            // Indeks komposit untuk pencarian cepat aset dan aturan per brand
            $table->index(['brand_id', 'asset_type']);

            // Constraint komposit multi-brand: menjamin product_id milik brand_id yang sama
            $table->foreign(['product_id', 'brand_id'])
                ->references(['id', 'brand_id'])
                ->on('products')
                ->restrictOnDelete();
        });
    }

    /** Membatalkan migrasi tabel brand_assets. */
    public function down(): void
    {
        Schema::dropIfExists('brand_assets');
    }
};
