<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel campaigns untuk MP-05 (Manajemen Kampanye Pemasaran).
     */
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('pic_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 150);
            $table->string('slug', 180)->unique();
            $table->string('channel', 30)->default('outbound'); // 'outbound' (Jemput Bola) atau 'ads' (Iklan)
            $table->text('objective')->nullable();
            $table->decimal('target_metric', 15, 2)->default(0);
            $table->decimal('budget', 15, 2)->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 20)->default('draft')->index(); // draft, running, paused, completed
            $table->text('notes')->nullable();
            $table->timestamps();

            // Constraint komposit di level database: menjamin product_id dan brand_id saling konsisten
            $table->foreign(['product_id', 'brand_id'])
                ->references(['id', 'brand_id'])
                ->on('products')
                ->restrictOnDelete();
        });
    }

    /**
     * Membatalkan migrasi tabel campaigns.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
