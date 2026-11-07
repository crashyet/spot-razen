<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel laporan kecepatan landing page (LP-10). */
    public function up(): void
    {
        Schema::create('laporan_kecepatan_landing_page', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_pemasaran_id')->constrained('template_pemasaran')->cascadeOnDelete();
            $table->unsignedInteger('versi')->default(1);
            $table->unsignedSmallInteger('skor_kecepatan')->default(90);
            $table->decimal('waktu_lcp', 5, 2)->default(1.80); // Largest Contentful Paint dalam detik
            $table->decimal('waktu_fcp', 5, 2)->default(0.90); // First Contentful Paint dalam detik
            $table->decimal('waktu_ttfb', 6, 2)->default(150.00); // Time to First Byte dalam milidetik
            $table->decimal('total_ukuran_kb', 8, 2)->default(250.00); // Total payload halaman
            $table->string('status', 30)->default('lolos'); // lolos, peringatan, kritis
            $table->string('jaringan_uji', 50)->default('Mobile 4G (1.6 Mbps / 150ms RTT)');
            $table->json('audit_rincian')->nullable(); // detail checklist optimasi mobile-first
            $table->json('peringatan')->nullable(); // daftar catatan peringatan jika di bawah ambang batas
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /** Membatalkan migrasi tabel laporan kecepatan landing page. */
    public function down(): void
    {
        Schema::dropIfExists('laporan_kecepatan_landing_page');
    }
};

