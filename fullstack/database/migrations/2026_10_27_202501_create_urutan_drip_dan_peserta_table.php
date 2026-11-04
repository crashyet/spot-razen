<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel urutan pesan otomatis (Drip Sequences) untuk BC-05. */
    public function up(): void
    {
        Schema::create('urutan_drip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
            $table->string('nama', 120);
            $table->string('slug', 150);
            $table->string('pemicu', 50)->default('proposal_sent')->index(); // lead_created, proposal_sent, invoice_pending, manual
            $table->boolean('apakah_aktif')->default(true)->index();
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            $table->unique(['merek_id', 'slug']);
        });

        Schema::create('langkah_drip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('urutan_drip_id')->constrained('urutan_drip')->cascadeOnDelete();
            $table->unsignedInteger('nomor_langkah')->default(1);
            $table->unsignedInteger('jeda_hari')->default(1); // jeda hari dari langkah sebelumnya
            $table->unsignedInteger('jeda_jam')->default(0);
            $table->text('template_pesan'); // mendukung variabel {nama}, {merek}, {produk}, {link_proposal}, {link_pembayaran}
            $table->boolean('apakah_aktif')->default(true);
            $table->timestamps();

            $table->unique(['urutan_drip_id', 'nomor_langkah']);
        });

        Schema::create('peserta_drip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('urutan_drip_id')->constrained('urutan_drip')->cascadeOnDelete();
            $table->foreignId('prospek_id')->constrained('prospek')->cascadeOnDelete();
            $table->foreignId('proposal_solusi_id')->nullable()->constrained('proposal_solusi')->nullOnDelete();
            $table->unsignedInteger('langkah_saat_ini')->default(0);
            $table->timestamp('jadwal_eksekusi_berikutnya')->nullable()->index();
            $table->string('status', 40)->default('active')->index(); // active, completed, stopped_replied, stopped_paid, stopped_opt_out, paused
            $table->string('alasan_berhenti', 100)->nullable();
            $table->timestamp('terdaftar_pada')->useCurrent();
            $table->timestamp('terakhir_dikirim_pada')->nullable();
            $table->timestamp('selesai_pada')->nullable();
            $table->timestamps();

            $table->unique(['urutan_drip_id', 'prospek_id']);
        });
    }

    /** Membatalkan migrasi tabel urutan pesan otomatis. */
    public function down(): void
    {
        Schema::dropIfExists('peserta_drip');
        Schema::dropIfExists('langkah_drip');
        Schema::dropIfExists('urutan_drip');
    }
};
