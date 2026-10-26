<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel lead_duplicates untuk peninjauan dan penggabungan duplikat (LD-08). */
    public function up(): void
    {
        Schema::create('lead_duplicates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete();
            $table->foreignId('lead_id')->constrained('leads')->restrictOnDelete();
            $table->foreignId('duplicate_lead_id')->constrained('leads')->restrictOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('similarity_reason', 100); // same_whatsapp, same_email, same_name_company
            $table->string('status', 20)->default('pending')->index(); // pending, ignored, merged
            $table->json('merged_data_snapshot')->nullable();
            $table->timestamp('merged_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Mencegah pasangan identik tercatat berulang
            $table->unique(['lead_id', 'duplicate_lead_id']);

            // Constraint komposit di level database: menjamin kedua lead berasal dari brand yang sama
            $table->foreign(['lead_id', 'brand_id'])
                ->references(['id', 'brand_id'])
                ->on('leads')
                ->restrictOnDelete();

            $table->foreign(['duplicate_lead_id', 'brand_id'])
                ->references(['id', 'brand_id'])
                ->on('leads')
                ->restrictOnDelete();
        });
    }

    /** Membatalkan migrasi tabel lead_duplicates. */
    public function down(): void
    {
        Schema::dropIfExists('lead_duplicates');
    }
};
