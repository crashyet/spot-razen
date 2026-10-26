<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel lead_sources untuk pencatatan asal data dan dasar hukum (LD-07). */
    public function up(): void
    {
        Schema::create('lead_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete();
            $table->foreignId('lead_id')->constrained('leads')->restrictOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained('campaigns')->nullOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source_type', 50); // manual_input, campaign_inbound, public_directory, referral
            $table->string('reference_name', 255)->nullable();
            $table->string('legal_basis', 100); // legitimate_interest, consent, contract, public_data
            $table->text('notes')->nullable();
            $table->timestamp('acquired_at');
            $table->timestamps();

            // Constraint komposit di level database: menjamin lead_id dan brand_id saling konsisten
            $table->foreign(['lead_id', 'brand_id'])
                ->references(['id', 'brand_id'])
                ->on('leads')
                ->restrictOnDelete();
        });
    }

    /** Membatalkan migrasi tabel lead_sources. */
    public function down(): void
    {
        Schema::dropIfExists('lead_sources');
    }
};
