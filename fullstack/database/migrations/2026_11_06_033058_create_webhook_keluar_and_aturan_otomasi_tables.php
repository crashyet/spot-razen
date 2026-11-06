<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('webhook_keluar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->nullable()->constrained('merek')->nullOnDelete();
            $table->string('nama', 100);
            $table->string('url_tujuan', 255);
            $table->string('pemicu_event', 50); // order.paid, lead.created, lead.won, refund.approved
            $table->string('kunci_rahasia', 100)->nullable();
            $table->boolean('apakah_aktif')->default(true);
            $table->timestamp('terakhir_dipicu_pada')->nullable();
            $table->integer('respons_terakhir_status')->nullable();
            $table->text('respons_terakhir_pesan')->nullable();
            $table->timestamps();
        });

        Schema::create('aturan_otomasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->nullable()->constrained('merek')->nullOnDelete();
            $table->string('nama', 150);
            $table->string('deskripsi', 255)->nullable();
            $table->string('pemicu', 50); // lead_baru, skor_panas, pesanan_lunas
            $table->json('kondisi')->nullable(); // [{"field": "skor", "operator": ">=", "nilai": 80}]
            $table->json('aksi')->nullable(); // [{"tipe": "tugaskan_cs"}, {"tipe": "notifikasi_internal"}]
            $table->boolean('apakah_aktif')->default(true);
            $table->integer('jumlah_dieksekusi')->default(0);
            $table->timestamp('dieksekusi_terakhir_pada')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aturan_otomasi');
        Schema::dropIfExists('webhook_keluar');
    }
};
