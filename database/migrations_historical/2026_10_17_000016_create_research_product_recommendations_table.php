<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel rekomendasi produk riset prospek. */
    public function up(): void
    {
        Schema::create('research_product_recommendations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_id')->constrained('prospect_researches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('need_id')->nullable()->constrained('research_needs')->restrictOnDelete()->cascadeOnUpdate();
            $table->text('match_reason');
            $table->decimal('estimated_value', 15, 2)->nullable();
            $table->unsignedInteger('priority_score')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Constraint komposit isolasi brand riset, produk brand, dan kebutuhan riset
            $table->foreign(['research_id', 'brand_id'], 'fk_rpr_research_brand')
                ->references(['id', 'brand_id'])->on('prospect_researches')
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreign(['product_id', 'brand_id'], 'fk_rpr_product_brand')
                ->references(['id', 'brand_id'])->on('products')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->foreign(['need_id', 'research_id'], 'fk_rpr_need_research')
                ->references(['id', 'research_id'])->on('research_needs')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unique(['research_id', 'product_id'], 'uniq_rpr_research_product');
        });
    }

    /** Membatalkan migrasi tabel research_product_recommendations. */
    public function down(): void
    {
        Schema::dropIfExists('research_product_recommendations');
    }
};
