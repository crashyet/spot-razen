<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel products untuk MP-02 dan MP-06 (Master Produk dan Status).
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete();
            $table->foreignId('product_type_id')->constrained('product_types')->restrictOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->longText('description')->nullable();
            $table->text('target_market')->nullable();
            $table->string('service_area', 255)->nullable();
            $table->text('terms_conditions')->nullable();
            $table->json('faq')->nullable();
            $table->json('media_paths')->nullable();
            $table->json('custom_field_values')->nullable();
            $table->string('status', 20)->default('draft')->index(); // draft, active, paused, archived
            $table->timestamps();

            // Constraint unik komposit untuk foreign key integritas brand dari campaigns
            $table->unique(['id', 'brand_id']);
        });
    }

    /**
     * Membatalkan migrasi tabel products.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
