<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel bobot_skor_riset untuk RS-05. */
    public function up(): void
    {
        Schema::create('bobot_skor_riset', function (Blueprint $table) {
            $table->id();
            $table->string('tipe_cakupan', 20)->default('global');
            $table->unsignedBigInteger('id_cakupan')->default(0);
            $table->foreignId('merek_id')->nullable()->constrained('merek')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('versi')->default(1);
            $table->string('kunci_faktor', 50);
            $table->string('label_faktor', 100);
            $table->decimal('bobot', 5, 2);
            $table->string('deskripsi', 255)->nullable();
            $table->boolean('apakah_aktif')->default(true);
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tipe_cakupan', 'id_cakupan', 'versi', 'kunci_faktor'], 'uniq_scope_ver_factor');
        });
    }

    /** Membatalkan migrasi tabel bobot_skor_riset. */
    public function down(): void
    {
        Schema::dropIfExists('bobot_skor_riset');
    }
};
