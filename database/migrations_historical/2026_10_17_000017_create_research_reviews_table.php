<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel peninjauan, persetujuan, dan snapshot riset prospek. */
    public function up(): void
    {
        Schema::create('research_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_id')->constrained('prospect_researches')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('reviewer_user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('action', ['submit', 'request_revision', 'approved', 'rejected']);
            $table->text('review_notes')->nullable();
            $table->decimal('fit_score_at_review', 5, 2)->nullable();
            $table->unsignedInteger('document_version')->default(1);
            $table->json('approved_snapshot')->nullable();
            $table->timestamps();

            $table->index(['research_id', 'action', 'document_version'], 'idx_review_research_action');
        });
    }

    /** Membatalkan migrasi tabel research_reviews. */
    public function down(): void
    {
        Schema::dropIfExists('research_reviews');
    }
};
