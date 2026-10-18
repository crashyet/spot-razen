<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel leads untuk kontak individu dan prospek bisnis (LD-02, SG-01). */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete();
            $table->foreignId('business_id')->nullable()->constrained('lead_businesses')->restrictOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->restrictOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained('campaigns')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name', 150);
            $table->string('job_title', 100)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('normalized_phone', 30)->nullable()->index();
            $table->string('email', 150)->nullable()->index();
            $table->string('city', 100)->nullable();
            $table->text('address')->nullable();
            $table->text('notes')->nullable();
            $table->json('custom_attributes')->nullable();
            $table->string('whatsapp_consent_status', 20)->default('unverified')->index(); // granted, revoked, unverified
            $table->string('email_consent_status', 20)->default('unverified')->index(); // granted, revoked, unverified
            $table->boolean('is_merged')->default(false)->index();
            $table->foreignId('merged_into_lead_id')->nullable()->constrained('leads')->nullOnDelete();
            $table->timestamps();

            // Constraint unik komposit untuk foreign key komposit anak (sources, consents, duplicates)
            $table->unique(['id', 'brand_id']);
        });
    }

    /** Membatalkan migrasi tabel leads. */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
