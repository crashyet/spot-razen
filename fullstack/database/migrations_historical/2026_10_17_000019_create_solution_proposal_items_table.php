<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel solution_proposal_items. */
    public function up(): void
    {
        Schema::create('solution_proposal_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('solution_proposals')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('product_variant_id')->nullable()->constrained('product_variants')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('need_id')->nullable()->constrained('research_needs')->nullOnDelete()->cascadeOnUpdate();
            $table->text('solution_description');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 15, 2)->default(0.00);
            $table->decimal('discount_percentage', 5, 2)->default(0.00);
            $table->decimal('subtotal', 15, 2)->default(0.00);
            $table->unsignedInteger('order_index')->default(1);
            $table->timestamps();

            // Constraint komposit isolasi brand dari proposal dan produk
            $table->foreign(['proposal_id', 'brand_id'], 'fk_spi_proposal_brand')
                ->references(['id', 'brand_id'])->on('solution_proposals')
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreign(['product_id', 'brand_id'], 'fk_spi_product_brand')
                ->references(['id', 'brand_id'])->on('products')
                ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /** Membatalkan migrasi tabel solution_proposal_items. */
    public function down(): void
    {
        Schema::dropIfExists('solution_proposal_items');
    }
};
