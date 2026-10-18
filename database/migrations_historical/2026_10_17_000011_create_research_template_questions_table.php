<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel pertanyaan template riset. */
    public function up(): void
    {
        Schema::create('research_template_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('research_templates')->cascadeOnDelete();
            $table->string('section_name', 100);
            $table->text('question_text');
            $table->string('field_type', 50); // text, textarea, select, radio, checkbox, number
            $table->json('options')->nullable();
            $table->string('scoring_factor_key', 50)->nullable();
            $table->decimal('weight_contribution', 5, 2)->default(0.00);
            $table->boolean('is_mandatory')->default(true);
            $table->unsignedInteger('order_index')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['id', 'template_id'], 'uniq_rtq_id_tpl');
        });
    }

    /** Membatalkan migrasi tabel research_template_questions. */
    public function down(): void
    {
        Schema::dropIfExists('research_template_questions');
    }
};
