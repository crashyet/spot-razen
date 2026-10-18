<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel sumber_prospek untuk LD-07. */
    public function up(): void
    {
        Schema::create('sumber_prospek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->unsignedBigInteger('prospek_id')->nullable()->index();
            $table->unsignedBigInteger('kampanye_id')->nullable()->index();
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama', 150)->default('Sumber Prospek');
            $table->string('tipe_sumber', 50); // csv_import, direct_form, public_web, manual
            $table->timestamp('tanggal_ambil')->nullable();
            $table->string('dasar_hukum', 50)->default('legitimate_interest');
            $table->string('pengenal_sumber', 255)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel sumber_prospek. */
    public function down(): void
    {
        Schema::dropIfExists('sumber_prospek');
    }
};
