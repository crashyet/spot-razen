<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel persetujuan_prospek untuk SG-06, AK-03. */
    public function up(): void
    {
        Schema::create('persetujuan_prospek', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->nullable()->constrained('merek')->restrictOnDelete();
            $table->foreignId('prospek_id')->constrained('prospek')->cascadeOnDelete();
            $table->foreignId('dicatat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kanal', 20); // whatsapp, email
            $table->string('status_persetujuan', 30); // opt_in, public_business, no_consent, unsubscribed
            $table->text('teks_persetujuan')->nullable();
            $table->timestamp('diperoleh_pada')->nullable();
            $table->string('url_sumber', 255)->nullable();
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel persetujuan_prospek. */
    public function down(): void
    {
        Schema::dropIfExists('persetujuan_prospek');
    }
};
