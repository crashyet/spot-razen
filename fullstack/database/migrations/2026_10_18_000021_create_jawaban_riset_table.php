<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel jawaban_riset untuk RS-02. */
    public function up(): void
    {
        Schema::create('jawaban_riset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('riset_prospek_id')->constrained('riset_prospek')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('pertanyaan_template_riset_id')->constrained('pertanyaan_template_riset')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('template_riset_id')->constrained('template_riset')->restrictOnDelete()->cascadeOnUpdate();
            $table->text('teks_jawaban')->nullable();
            $table->json('opsi_terpilih')->nullable();
            $table->decimal('nilai_skor', 5, 2)->nullable();
            $table->string('catatan', 255)->nullable();
            $table->text('kutipan_bukti')->nullable();
            $table->boolean('apakah_tidak_diketahui')->default(false);
            $table->timestamps();

            // Constraint komposit pengunci template riset dan pertanyaan
            $table->foreign(['riset_prospek_id', 'template_riset_id'], 'fk_ra_research_template')
                ->references(['id', 'template_riset_id'])->on('riset_prospek')
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreign(['pertanyaan_template_riset_id', 'template_riset_id'], 'fk_ra_question_template')
                ->references(['id', 'template_riset_id'])->on('pertanyaan_template_riset')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unique(['riset_prospek_id', 'pertanyaan_template_riset_id'], 'uniq_ra_research_question');
        });
    }

    /** Membatalkan migrasi tabel jawaban_riset. */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_riset');
    }
};
