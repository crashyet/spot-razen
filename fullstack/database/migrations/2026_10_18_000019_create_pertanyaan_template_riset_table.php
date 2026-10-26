<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel pertanyaan_template_riset untuk RS-02. */
    public function up(): void
    {
        Schema::create('pertanyaan_template_riset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_riset_id')->constrained('template_riset')->cascadeOnDelete();
            $table->string('nama_seksi', 100);
            $table->text('teks_pertanyaan');
            $table->string('tipe_bidang', 50)->default('text'); // text, textarea, select, radio, checkbox, number
            $table->json('opsi')->nullable();
            $table->string('kunci_faktor_skor', 50)->nullable();
            $table->decimal('kontribusi_bobot', 5, 2)->default(0.00);
            $table->boolean('apakah_wajib')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('apakah_aktif')->default(true);
            $table->string('target_analisis', 50)->nullable();
            $table->timestamps();

            $table->unique(['id', 'template_riset_id'], 'uniq_rtq_id_tpl');
        });
    }

    /** Membatalkan migrasi tabel pertanyaan_template_riset. */
    public function down(): void
    {
        Schema::dropIfExists('pertanyaan_template_riset');
    }
};
