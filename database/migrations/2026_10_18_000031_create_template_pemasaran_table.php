<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel template_pemasaran untuk MP-04, PR-01, LP-01, LP-02, BC-02. */
    public function up(): void
    {
        Schema::create('template_pemasaran', function (Blueprint $table) {
            $table->id();
            $table->string('id_publik', 40)->unique();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->foreignId('produk_id')->nullable()->constrained('produk')->nullOnDelete();
            $table->foreignId('kampanye_id')->nullable()->constrained('kampanye')->nullOnDelete();
            $table->string('kategori', 30)->index(); // landing_page, seksi_proposal, naskah_pesan, faq
            $table->string('judul', 200);
            $table->string('slug', 220);
            $table->string('tajuk_utama', 255)->nullable();
            $table->longText('isi_konten');
            $table->string('ajakan_bertindak', 150)->nullable();
            $table->json('item_faq')->nullable();
            $table->json('susunan_blok')->nullable();
            $table->unsignedInteger('versi')->default(1);
            $table->string('status', 25)->default('draft')->index(); // draft, submitted, revision_requested, approved, archived
            $table->string('status_kepatuhan', 25)->default('pending')->index(); // pending, passed, flagged, exception_granted
            $table->text('catatan_kepatuhan')->nullable();
            $table->foreignId('dibuat_oleh_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('ditinjau_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('ditinjau_pada')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['merek_id', 'slug']);
            $table->index(['merek_id', 'kategori']);
            $table->index(['merek_id', 'status']);

            // Constraint komposit multi-brand bebas konflik: produk dan kampanye wajib milik merek yang sama
            $table->foreign(['produk_id', 'merek_id'])
                ->references(['id', 'merek_id'])
                ->on('produk')
                ->restrictOnDelete();

            $table->foreign(['kampanye_id', 'merek_id'])
                ->references(['id', 'merek_id'])
                ->on('kampanye')
                ->restrictOnDelete();
        });
    }

    /** Membatalkan migrasi tabel template_pemasaran. */
    public function down(): void
    {
        Schema::dropIfExists('template_pemasaran');
    }
};
