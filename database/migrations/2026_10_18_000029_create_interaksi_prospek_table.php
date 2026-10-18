<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel interaksi_prospek untuk CS-08, PR-06. */
    public function up(): void
    {
        Schema::create('interaksi_prospek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->nullable()->constrained('merek')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('prospek_id')->constrained('prospek')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('proposal_solusi_id')->nullable()->constrained('proposal_solusi')->nullOnDelete();
            $table->string('kanal', 30)->nullable();
            $table->string('tipe_interaksi', 50);
            $table->string('nama_kontak', 150)->nullable();
            $table->string('jabatan_kontak', 100)->nullable();
            $table->dateTime('waktu_interaksi')->nullable();
            $table->text('ringkasan')->nullable();
            $table->string('sentimen_prospek', 30)->default('neutral');
            $table->string('tindak_lanjut', 255)->nullable();
            $table->date('tanggal_tindak_lanjut')->nullable();
            $table->boolean('apakah_selesai')->default(true);
            $table->text('catatan')->nullable();
            $table->string('status', 30)->default('completed');
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel interaksi_prospek. */
    public function down(): void
    {
        Schema::dropIfExists('interaksi_prospek');
    }
};
