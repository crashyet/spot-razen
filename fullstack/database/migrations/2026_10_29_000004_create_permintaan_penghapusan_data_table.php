<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel alur permintaan penghapusan data / Hak untuk Dilupakan PDP (S20). */
    public function up(): void
    {
        Schema::create('permintaan_penghapusan_data', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket', 50)->unique();
            $table->foreignId('prospek_id')->nullable()->constrained('prospek')->nullOnDelete();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->string('nama_pemohon', 150);
            $table->string('email_pemohon', 150)->nullable()->index();
            $table->string('telepon_pemohon', 50)->nullable()->index();
            $table->text('alasan_penghapusan')->nullable();
            $table->string('status', 30)->default('diajukan')->index(); // diajukan, diverifikasi, disetujui, ditolak, selesai
            $table->boolean('apakah_identitas_terverifikasi')->default(false);
            $table->boolean('apakah_ada_transaksi_finansial')->default(false);
            $table->string('tindakan_disetujui', 20)->nullable(); // anonimkan, hapus
            $table->text('catatan_peninjau')->nullable();
            $table->foreignId('diajukan_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('ditinjau_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('disetujui_pada')->nullable();
            $table->timestamp('dieksekusi_pada')->nullable();
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel permintaan_penghapusan_data. */
    public function down(): void
    {
        Schema::dropIfExists('permintaan_penghapusan_data');
    }
};

