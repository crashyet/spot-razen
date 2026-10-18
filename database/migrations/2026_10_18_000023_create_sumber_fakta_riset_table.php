<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel sumber_fakta_riset untuk RS-08. */
    public function up(): void
    {
        Schema::create('sumber_fakta_riset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('riset_prospek_id')->constrained('riset_prospek')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('kebutuhan_riset_id')->nullable()->constrained('kebutuhan_riset')->nullOnDelete();
            $table->enum('tipe_sumber', ['official_website', 'social_media', 'annual_report', 'news_press', 'direct_interview', 'regulatory_filing', 'other']);
            $table->string('judul', 200);
            $table->string('url_atau_referensi', 500);
            $table->date('tanggal_publikasi')->nullable();
            $table->date('tanggal_diambil');
            $table->text('cuplikan_data_ekstraksi');
            $table->enum('skor_kredibilitas', ['high', 'medium', 'low'])->default('high');
            $table->text('catatan')->nullable();
            $table->boolean('apakah_rusak')->default(false);
            $table->timestamps();

            // Constraint komposit bukti dan kebutuhan dari riset yang sama
            $table->foreign(['kebutuhan_riset_id', 'riset_prospek_id'], 'fk_rs_need_research')
                ->references(['id', 'riset_prospek_id'])->on('kebutuhan_riset')
                ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /** Membatalkan migrasi tabel sumber_fakta_riset. */
    public function down(): void
    {
        Schema::dropIfExists('sumber_fakta_riset');
    }
};
