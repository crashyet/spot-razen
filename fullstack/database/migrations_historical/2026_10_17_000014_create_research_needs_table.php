<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel kebutuhan dan fakta prospek. */
    public function up(): void
    {
        Schema::create('research_needs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_id')->constrained('prospect_researches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('statement_type', ['fact', 'assumption'])->default('assumption');
            $table->string('category', 50); // problem, urgency, growth_goal, budget, technical
            $table->text('need_statement');
            $table->enum('priority_level', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('confidence_level', ['low', 'medium', 'high'])->default('medium');
            $table->enum('validation_status', ['unverified', 'verified', 'disproved'])->default('unverified');
            $table->text('evidence_summary')->nullable();
            $table->text('validation_notes')->nullable();
            $table->timestamp('converted_from_assumption_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['id', 'research_id'], 'uniq_rn_id_research');
        });
    }

    /** Membatalkan migrasi tabel research_needs. */
    public function down(): void
    {
        Schema::dropIfExists('research_needs');
    }
};
