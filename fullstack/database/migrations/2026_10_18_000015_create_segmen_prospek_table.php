<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel segmen_prospek untuk SG-04. */
    public function up(): void
    {
        Schema::create('segmen_prospek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('segmen_id')->constrained('segmen')->cascadeOnDelete();
            $table->foreignId('prospek_id')->constrained('prospek')->cascadeOnDelete();
            $table->timestamp('added_at')->nullable()->useCurrent();
            $table->timestamp('ditambahkan_pada')->nullable()->useCurrent();
            $table->timestamps();

            $table->unique(['segmen_id', 'prospek_id']);
        });
    }

    /** Membatalkan migrasi tabel segmen_prospek. */
    public function down(): void
    {
        Schema::dropIfExists('segmen_prospek');
    }
};
