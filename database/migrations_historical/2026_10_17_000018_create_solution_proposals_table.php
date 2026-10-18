<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel solution_proposals. */
    public function up(): void
    {
        Schema::create('solution_proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('lead_id')->constrained('leads')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('research_id')->constrained('prospect_researches')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('proposal_number', 50)->unique();
            $table->string('title', 200);
            $table->unsignedInteger('version')->default(1);
            $table->enum('status', ['draft', 'submitted', 'approved', 'presented', 'accepted', 'revised', 'rejected'])->default('draft')->index();
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('author_user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->decimal('total_estimated_value', 15, 2)->default(0.00);
            $table->decimal('discount_amount', 15, 2)->default(0.00);
            $table->decimal('final_offered_value', 15, 2)->default(0.00);
            $table->date('proposal_date');
            $table->date('valid_until');
            $table->text('executive_summary')->nullable();
            $table->text('terms_and_conditions')->nullable();
            $table->boolean('is_locked')->default(false);
            $table->json('research_snapshot')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('presented_at')->nullable();
            $table->timestamps();

            // Kunci unik komposit untuk foreign key relasional produk & review
            $table->unique(['id', 'brand_id'], 'uniq_sp_id_brand');

            // Constraint komposit isolasi brand dari lead dan riset
            $table->foreign(['lead_id', 'brand_id'], 'fk_sp_lead_brand')
                ->references(['id', 'brand_id'])->on('leads')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->foreign(['research_id', 'brand_id'], 'fk_sp_research_brand')
                ->references(['id', 'brand_id'])->on('prospect_researches')
                ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /** Membatalkan migrasi tabel solution_proposals. */
    public function down(): void
    {
        Schema::dropIfExists('solution_proposals');
    }
};
