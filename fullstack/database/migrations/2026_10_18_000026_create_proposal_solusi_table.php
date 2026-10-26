<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel proposal_solusi untuk PR-01 s/d PR-07. */
    public function up(): void
    {
        Schema::create('proposal_solusi', function (Blueprint $table) {
            $table->id();
            $table->string('id_publik', 40)->unique();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('prospek_id')->constrained('prospek')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('riset_prospek_id')->nullable()->constrained('riset_prospek')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('nomor_proposal', 50)->unique();
            $table->string('judul', 200);
            $table->unsignedInteger('versi')->default(1);
            $table->enum('status', ['draft', 'submitted', 'approved', 'presented', 'accepted', 'revised', 'rejected', 'won', 'lost'])->default('draft')->index();
            $table->foreignId('staf_sales_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('penulis_user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->decimal('subtotal', 15, 2)->default(0.00);
            $table->decimal('jumlah_diskon', 15, 2)->default(0.00);
            $table->decimal('jumlah_pajak', 15, 2)->default(0.00);
            $table->decimal('total_harga', 15, 2)->default(0.00);
            $table->date('tanggal_proposal')->nullable();
            $table->date('berlaku_hingga')->nullable();
            $table->text('ringkasan_eksekutif')->nullable();
            $table->text('syarat_dan_ketentuan')->nullable();
            $table->boolean('apakah_dikunci')->default(false);
            $table->json('snapshot_riset')->nullable();
            $table->json('muatan_seksi')->nullable();
            $table->text('alasan_kalah')->nullable();
            $table->timestamp('diajukan_pada')->nullable();
            $table->timestamp('disetujui_pada')->nullable();
            $table->timestamp('dipresentasikan_pada')->nullable();
            $table->timestamps();

            // Constraint komposit isolasi merek dari prospek dan riset
            $table->foreign(['prospek_id', 'merek_id'], 'fk_sp_lead_brand')
                ->references(['id', 'merek_id'])->on('prospek')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unique(['id', 'merek_id'], 'uniq_sp_id_brand');
        });
    }

    /** Membatalkan migrasi tabel proposal_solusi. */
    public function down(): void
    {
        Schema::dropIfExists('proposal_solusi');
    }
};
