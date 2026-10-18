<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel produk untuk MP-02, MP-06, MP-08. */
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->foreignId('tipe_produk_id')->constrained('tipe_produk')->restrictOnDelete();
            $table->foreignId('pemilik_id')->nullable()->constrained('users')->restrictOnDelete(); // Pemilik sah otoritas MP-08
            $table->string('nama', 150);
            $table->string('slug', 180)->unique();
            $table->longText('deskripsi')->nullable();
            $table->text('target_pasar')->nullable();
            $table->string('wilayah_layanan', 255)->nullable();
            $table->text('syarat_ketentuan')->nullable();
            $table->json('faq')->nullable();
            $table->json('jalur_media')->nullable();
            $table->json('nilai_bidang_kustom')->nullable();
            $table->string('status', 20)->default('draft')->index(); // draft, active, paused, archived
            $table->timestamps();

            // Constraint unik komposit untuk foreign key integritas multi-brand
            $table->unique(['id', 'merek_id']);
        });
    }

    /** Membatalkan migrasi tabel produk. */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
