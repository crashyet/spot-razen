<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel peninjauan_proposal untuk PR-05. */
    public function up(): void
    {
        Schema::create('peninjauan_proposal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_solusi_id')->constrained('proposal_solusi')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('merek_id')->nullable()->constrained('merek')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('peninjau_user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('tindakan', ['approved', 'request_revision', 'rejected']);
            $table->text('catatan_peninjauan')->nullable();
            $table->unsignedInteger('versi_proposal')->default(1);
            $table->json('snapshot_persetujuan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /** Membatalkan migrasi tabel peninjauan_proposal. */
    public function down(): void
    {
        Schema::dropIfExists('peninjauan_proposal');
    }
};
