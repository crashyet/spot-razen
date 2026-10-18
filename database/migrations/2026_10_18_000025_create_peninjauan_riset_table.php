<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel peninjauan_riset untuk RS-06. */
    public function up(): void
    {
        Schema::create('peninjauan_riset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('riset_prospek_id')->constrained('riset_prospek')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('peninjau_user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('tindakan', ['submit', 'request_revision', 'approved', 'rejected']);
            $table->text('catatan_peninjauan')->nullable();
            $table->decimal('skor_kecocokan_saat_tinjau', 5, 2)->nullable();
            $table->unsignedInteger('versi_dokumen')->default(1);
            $table->json('snapshot_persetujuan')->nullable();
            $table->timestamps();

            $table->index(['riset_prospek_id', 'tindakan', 'versi_dokumen'], 'idx_review_research_action');
        });
    }

    /** Membatalkan migrasi tabel peninjauan_riset. */
    public function down(): void
    {
        Schema::dropIfExists('peninjauan_riset');
    }
};
