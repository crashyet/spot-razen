<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel peninjauan_kepatuhan_konten untuk MP-08, LP-08. */
    public function up(): void
    {
        Schema::create('peninjauan_kepatuhan_konten', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_pemasaran_id')->constrained('template_pemasaran')->restrictOnDelete();
            $table->foreignId('peninjau_id')->constrained('users')->restrictOnDelete();
            $table->string('tindakan', 30)->index(); // submit, request_revision, approve, grant_exception, archive
            $table->text('catatan_peninjauan')->nullable();
            $table->json('hasil_checklist')->nullable(); // hasil checklist kepatuhan aturan klaim
            $table->boolean('apakah_pengecualian')->default(false)->index(); // penanda persetujuan pengecualian pemilik produk
            $table->string('kategori_alasan_pengecualian', 50)->nullable(); // kategori alasan resmi
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /** Membatalkan migrasi tabel peninjauan_kepatuhan_konten. */
    public function down(): void
    {
        Schema::dropIfExists('peninjauan_kepatuhan_konten');
    }
};
