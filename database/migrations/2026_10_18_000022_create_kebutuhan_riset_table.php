<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel kebutuhan_riset untuk RS-03. */
    public function up(): void
    {
        Schema::create('kebutuhan_riset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('riset_prospek_id')->constrained('riset_prospek')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('tipe_pernyataan', ['fact', 'assumption'])->default('assumption');
            $table->string('kategori', 50); // problem, urgency, growth_goal, budget, technical
            $table->text('pernyataan_kebutuhan');
            $table->enum('tingkat_prioritas', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('tingkat_keyakinan', ['low', 'medium', 'high'])->default('medium');
            $table->enum('status_validasi', ['unverified', 'verified', 'disproved'])->default('unverified');
            $table->text('ringkasan_bukti')->nullable();
            $table->text('catatan_validasi')->nullable();
            $table->timestamp('diubah_dari_asumsi_pada')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->foreignId('diverifikasi_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['id', 'riset_prospek_id'], 'uniq_rn_id_research');
        });
    }

    /** Membatalkan migrasi tabel kebutuhan_riset. */
    public function down(): void
    {
        Schema::dropIfExists('kebutuhan_riset');
    }
};
