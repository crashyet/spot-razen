<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel dokumen riset prospek. */
    public function up(): void
    {
        Schema::create('prospect_researches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('lead_id')->constrained('leads')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('template_id')->constrained('research_templates')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('research_number', 50)->unique();
            $table->string('title', 200);
            $table->enum('status', ['draft', 'submitted', 'reviewed', 'approved', 'rejected', 'archived'])->default('draft');
            $table->date('research_date');
            $table->foreignId('analyst_user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('version')->default(1);
            $table->boolean('is_locked')->default(false);
            $table->decimal('fit_score', 5, 2)->nullable();
            $table->string('scoring_scope_type', 20)->default('global');
            $table->unsignedBigInteger('scoring_scope_id')->default(0);
            $table->unsignedInteger('scoring_version')->default(1);
            $table->json('scoring_breakdown')->nullable();
            $table->text('executive_summary')->nullable();
            $table->text('notes')->nullable();
            $table->json('template_snapshot')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            // Constraint komposit isolasi brand dan template
            $table->foreign(['lead_id', 'brand_id'], 'fk_pr_lead_brand')
                ->references(['id', 'brand_id'])->on('leads')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unique(['id', 'brand_id'], 'uniq_pr_id_brand');
            $table->unique(['id', 'template_id'], 'uniq_pr_id_tpl');
        });
    }

    /** Membatalkan migrasi tabel prospect_researches. */
    public function down(): void
    {
        Schema::dropIfExists('prospect_researches');
    }
};
