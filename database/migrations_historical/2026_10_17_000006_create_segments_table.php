<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel segments untuk segmentasi dinamis dan statis (SG-04). */
    public function up(): void
    {
        Schema::create('segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 150);
            $table->string('slug', 180);
            $table->string('type', 20)->default('dynamic')->index(); // dynamic, static
            $table->text('description')->nullable();
            $table->json('filters')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['brand_id', 'slug']);
            $table->unique(['id', 'brand_id']);
        });
    }

    /** Membatalkan migrasi tabel segments. */
    public function down(): void
    {
        Schema::dropIfExists('segments');
    }
};
