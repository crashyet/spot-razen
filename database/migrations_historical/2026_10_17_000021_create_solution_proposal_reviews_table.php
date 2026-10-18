<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel solution_proposal_reviews. */
    public function up(): void
    {
        Schema::create('solution_proposal_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_id')->constrained('solution_proposals')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('reviewer_user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('action', ['approved', 'request_revision', 'rejected']);
            $table->text('review_notes')->nullable();
            $table->unsignedInteger('proposal_version');
            $table->json('approved_snapshot')->nullable();
            $table->timestamp('created_at')->useCurrent();

            // Constraint komposit isolasi brand dari proposal dengan perlindungan histori RESTRICT
            $table->foreign(['proposal_id', 'brand_id'], 'fk_spr_proposal_brand')
                ->references(['id', 'brand_id'])->on('solution_proposals')
                ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /** Membatalkan migrasi tabel solution_proposal_reviews. */
    public function down(): void
    {
        Schema::dropIfExists('solution_proposal_reviews');
    }
};
