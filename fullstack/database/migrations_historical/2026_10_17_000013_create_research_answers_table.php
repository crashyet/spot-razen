<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel jawaban analisis riset prospek. */
    public function up(): void
    {
        Schema::create('research_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_id')->constrained('prospect_researches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('question_id')->constrained('research_template_questions')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('template_id')->constrained('research_templates')->restrictOnDelete()->cascadeOnUpdate();
            $table->text('answer_text')->nullable();
            $table->json('selected_options')->nullable();
            $table->decimal('score_value', 5, 2)->nullable();
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            // Constraint komposit pengunci template riset dan pertanyaan
            $table->foreign(['research_id', 'template_id'], 'fk_ra_research_template')
                ->references(['id', 'template_id'])->on('prospect_researches')
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreign(['question_id', 'template_id'], 'fk_ra_question_template')
                ->references(['id', 'template_id'])->on('research_template_questions')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unique(['research_id', 'question_id'], 'uniq_ra_research_question');
        });
    }

    /** Membatalkan migrasi tabel research_answers. */
    public function down(): void
    {
        Schema::dropIfExists('research_answers');
    }
};
