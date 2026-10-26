<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel merek_pengguna untuk AK-01. */
    public function up(): void
    {
        Schema::create('merek_pengguna', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['merek_id', 'user_id']);
        });
    }

    /** Membatalkan migrasi tabel merek_pengguna. */
    public function down(): void
    {
        Schema::dropIfExists('merek_pengguna');
    }
};
