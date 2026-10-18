<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel sumber bukti dan referensi data riset prospek. */
    public function up(): void
    {
        Schema::create('research_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_id')->constrained('prospect_researches')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('need_id')->nullable()->constrained('research_needs')->nullOnDelete();
            $table->enum('source_type', ['official_website', 'social_media', 'annual_report', 'news_press', 'direct_interview', 'regulatory_filing', 'other']);
            $table->string('title', 200);
            $table->string('url_or_reference', 500);
            $table->date('publication_date')->nullable();
            $table->date('retrieval_date');
            $table->text('extracted_data_snippet');
            $table->enum('credibility_score', ['high', 'medium', 'low'])->default('high');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Constraint komposit bukti dan kebutuhan dari riset yang sama
            $table->foreign(['need_id', 'research_id'], 'fk_rs_need_research')
                ->references(['id', 'research_id'])->on('research_needs')
                ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /** Membatalkan migrasi tabel research_sources. */
    public function down(): void
    {
        Schema::dropIfExists('research_sources');
    }
};
