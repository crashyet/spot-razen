<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel segmen untuk SG-04. */
    public function up(): void
    {
        Schema::create('segmen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama', 100);
            $table->string('slug', 120)->unique();
            $table->string('tipe', 20)->default('dynamic'); // dynamic, static
            $table->text('deskripsi')->nullable();
            $table->json('kriteria_filter')->nullable();
            $table->unsignedInteger('jumlah_anggota')->default(0);
            $table->boolean('apakah_aktif')->default(true);
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel segmen. */
    public function down(): void
    {
        Schema::dropIfExists('segmen');
    }
};
