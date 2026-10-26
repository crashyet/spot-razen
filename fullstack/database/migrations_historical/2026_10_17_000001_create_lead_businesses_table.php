<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel lead_businesses untuk profil perusahaan (SG-01). */
    public function up(): void
    {
        Schema::create('lead_businesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 150);
            $table->string('slug', 180);
            $table->string('industry_category', 100);
            $table->string('scale', 30)->nullable(); // micro, small, medium, enterprise
            $table->string('phone', 30)->nullable();
            $table->string('normalized_phone', 30)->nullable()->index();
            $table->string('email', 150)->nullable()->index();
            $table->string('website', 255)->nullable();
            $table->string('city', 100)->nullable();
            $table->text('address')->nullable();
            $table->json('custom_attributes')->nullable();
            $table->timestamps();

            // Constraint unik komposit untuk isolasi brand dan foreign key komposit anak
            $table->unique(['brand_id', 'slug']);
            $table->unique(['id', 'brand_id']);
        });
    }

    /** Membatalkan migrasi tabel lead_businesses. */
    public function down(): void
    {
        Schema::dropIfExists('lead_businesses');
    }
};
