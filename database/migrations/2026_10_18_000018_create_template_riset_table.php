<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel template_riset untuk RS-02. */
    public function up(): void
    {
        Schema::create('template_riset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->nullable()->constrained('merek')->cascadeOnDelete();
            $table->string('tipe_cakupan', 20)->default('global');
            $table->string('kode', 50)->unique();
            $table->string('judul', 150);
            $table->text('deskripsi')->nullable();
            $table->string('nama_industri', 100)->nullable();
            $table->string('slug', 120)->nullable();
            $table->unsignedInteger('versi')->default(1);
            $table->boolean('apakah_aktif')->default(true)->index();
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel template_riset. */
    public function down(): void
    {
        Schema::dropIfExists('template_riset');
    }
};
