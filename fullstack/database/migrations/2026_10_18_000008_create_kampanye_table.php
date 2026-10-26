<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel kampanye untuk MP-05. */
    public function up(): void
    {
        Schema::create('kampanye', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->restrictOnDelete();
            $table->foreignId('penanggung_jawab_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('slug', 180)->unique();
            $table->string('kanal', 30)->default('outbound'); // outbound, ads
            $table->text('tujuan')->nullable();
            $table->decimal('target_metrik', 15, 2)->default(0);
            $table->decimal('anggaran', 15, 2)->default(0);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('status', 20)->default('draft')->index(); // draft, running, paused, completed
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Constraint komposit di level database: menjamin produk_id dan merek_id saling konsisten
            $table->foreign(['produk_id', 'merek_id'])
                ->references(['id', 'merek_id'])
                ->on('produk')
                ->restrictOnDelete();

            // Unique key komposit untuk relasi foreign key dari template_pemasaran
            $table->unique(['id', 'merek_id']);
        });
    }

    /** Membatalkan migrasi tabel kampanye. */
    public function down(): void
    {
        Schema::dropIfExists('kampanye');
    }
};
