<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel biaya iklan harian untuk AD-05. */
    public function up(): void
    {
        Schema::create('biaya_iklan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->foreignId('kampanye_id')->nullable()->constrained('kampanye')->nullOnDelete();
            $table->string('platform', 30)->index(); // google, meta, tiktok
            $table->string('external_campaign_id', 50)->index();
            $table->string('external_campaign_name', 180);
            $table->date('tanggal')->index();
            $table->decimal('biaya', 15, 2)->default(0); // Biaya dalam IDR
            $table->unsignedInteger('impresi')->default(0);
            $table->unsignedInteger('klik')->default(0);
            $table->unsignedInteger('konversi')->default(0);
            $table->decimal('cpl', 15, 2)->default(0); // Cost per lead harian
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['merek_id', 'platform', 'external_campaign_id', 'tanggal'], 'unik_biaya_iklan_harian');
        });
    }

    /** Membatalkan migrasi tabel biaya_iklan. */
    public function down(): void
    {
        Schema::dropIfExists('biaya_iklan');
    }
};
