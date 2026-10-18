<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel item_proposal_solusi untuk PR-03. */
    public function up(): void
    {
        Schema::create('item_proposal_solusi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('proposal_solusi_id')->constrained('proposal_solusi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('merek_id')->nullable()->constrained('merek')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('produk_id')->nullable()->constrained('produk')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('varian_produk_id')->nullable()->constrained('varian_produk')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('kebutuhan_riset_id')->nullable()->constrained('kebutuhan_riset')->nullOnDelete()->cascadeOnUpdate();
            $table->text('deskripsi_solusi')->nullable();
            $table->string('nama_item', 150)->nullable();
            $table->unsignedInteger('kuantitas')->default(1);
            $table->decimal('harga_satuan', 15, 2)->default(0.00);
            $table->decimal('persentase_diskon', 5, 2)->default(0.00);
            $table->decimal('persentase_pajak', 5, 2)->default(0.00);
            $table->decimal('subtotal', 15, 2)->default(0.00);
            $table->decimal('total_harga', 15, 2)->default(0.00);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel item_proposal_solusi. */
    public function down(): void
    {
        Schema::dropIfExists('item_proposal_solusi');
    }
};
