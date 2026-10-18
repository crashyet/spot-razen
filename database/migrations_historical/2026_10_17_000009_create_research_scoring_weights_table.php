<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel konfigurasi bobot penilaian riset prospek. */
    public function up(): void
    {
        Schema::create('research_scoring_weights', function (Blueprint $table) {
            $table->id();
            $table->string('scope_type', 20); // 'global' atau 'brand'
            $table->unsignedBigInteger('scope_id')->default(0); // 0 untuk global, brand_id untuk brand
            $table->foreignId('brand_id')->nullable()->constrained('brands')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('version')->default(1);
            $table->string('factor_key', 50);
            $table->string('factor_label', 100);
            $table->decimal('weight_percentage', 5, 2);
            $table->string('description', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['scope_type', 'scope_id', 'version', 'factor_key'], 'uniq_scope_ver_factor');
        });
    }

    /** Membatalkan migrasi tabel research_scoring_weights. */
    public function down(): void
    {
        Schema::dropIfExists('research_scoring_weights');
    }
};
