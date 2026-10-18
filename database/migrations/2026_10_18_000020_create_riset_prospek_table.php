<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel riset_prospek untuk RS-01, RS-05, RS-06. */
    public function up(): void
    {
        Schema::create('riset_prospek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('prospek_id')->constrained('prospek')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('template_riset_id')->constrained('template_riset')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('nomor_riset', 50)->unique();
            $table->string('judul', 200);
            $table->enum('status', ['draft', 'submitted', 'reviewed', 'approved', 'rejected', 'archived'])->default('draft')->index();
            $table->date('tanggal_riset');
            $table->foreignId('analis_user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('versi')->default(1);
            $table->boolean('apakah_dikunci')->default(false);
            $table->decimal('skor_kecocokan', 5, 2)->nullable();
            $table->string('tipe_cakupan_skor', 20)->default('global');
            $table->unsignedBigInteger('id_cakupan_skor')->default(0);
            $table->unsignedInteger('versi_skor')->default(1);
            $table->json('rincian_skor')->nullable();
            $table->text('ringkasan_eksekutif')->nullable();
            $table->text('catatan')->nullable();
            $table->json('snapshot_template')->nullable();
            $table->timestamp('diajukan_pada')->nullable();
            $table->timestamp('disetujui_pada')->nullable();
            $table->boolean('apakah_disunting_manusia')->default(false);
            $table->foreignId('terakhir_disunting_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Constraint komposit isolasi merek dan template
            $table->foreign(['prospek_id', 'merek_id'], 'fk_pr_lead_brand')
                ->references(['id', 'merek_id'])->on('prospek')
                ->restrictOnDelete()->cascadeOnUpdate();

            $table->unique(['id', 'merek_id'], 'uniq_pr_id_brand');
            $table->unique(['id', 'template_riset_id'], 'uniq_pr_id_tpl');
        });
    }

    /** Membatalkan migrasi tabel riset_prospek. */
    public function down(): void
    {
        Schema::dropIfExists('riset_prospek');
    }
};
