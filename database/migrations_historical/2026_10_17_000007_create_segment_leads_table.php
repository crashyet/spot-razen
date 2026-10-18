<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel segment_leads untuk keanggotaan segmen statis. */
    public function up(): void
    {
        Schema::create('segment_leads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('segment_id')->constrained('segments')->cascadeOnDelete();
            $table->foreignId('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->timestamp('added_at')->useCurrent();

            $table->unique(['segment_id', 'lead_id']);
        });
    }

    /** Membatalkan migrasi tabel segment_leads. */
    public function down(): void
    {
        Schema::dropIfExists('segment_leads');
    }
};
