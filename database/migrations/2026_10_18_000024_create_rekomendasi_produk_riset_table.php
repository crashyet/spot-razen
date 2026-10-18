<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel rekomendasi_produk_riset untuk RS-04. */
    public function up(): void
    {
        Schema::create('rekomendasi_produk_riset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('riset_prospek_id')->constrained('riset_prospek')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('produk_id')->constrained('produk')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('kebutuhan_riset_id')->nullable()->constrained('kebutuhan_riset')->restrictOnDelete()->cascadeOnUpdate();
            $table->text('alasan_kecocokan');
            $table->decimal('estimasi_nilai', 15, 2)->nullable();
            $table->unsignedInteger('skor_prioritas')->default(1);
            $table->boolean('apakah_aktif')->default(true);
            $table->timestamps();

            // Constraint komposit isolasi merek riset, produk merek, dan kebutuhan riset
            $table->foreign(['riset_prospek_id', 'merek_id'], 'fk_rpr_research_brand')
                ->references(['id', 'merek_id'])->on('riset_prospek')
                ->cascadeOnDelete()->cascadeOnUpdate();

            $table->foreign(['produk_id', 'merek_id'], 'fk_rpr_product_brand')
                ->references(['id', 'merek_id'])->on('produk')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->foreign(['kebutuhan_riset_id', 'riset_prospek_id'], 'fk_rpr_need_research')
                ->references(['id', 'riset_prospek_id'])->on('kebutuhan_riset')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unique(['riset_prospek_id', 'produk_id'], 'uniq_rpr_research_product');
        });
    }

    /** Membatalkan migrasi tabel rekomendasi_produk_riset. */
    public function down(): void
    {
        Schema::dropIfExists('rekomendasi_produk_riset');
    }
};
