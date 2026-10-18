<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel prospek untuk SG-01. */
    public function up(): void
    {
        Schema::create('prospek', function (Blueprint $table) {
            $table->id();
            $table->string('id_publik', 40)->unique();
            $table->foreignId('merek_id')->constrained('merek')->restrictOnDelete();
            $table->foreignId('perusahaan_prospek_id')->nullable()->constrained('perusahaan_prospek')->nullOnDelete();
            $table->foreignId('sumber_prospek_id')->nullable()->constrained('sumber_prospek')->nullOnDelete();
            $table->foreignId('produk_id')->nullable()->constrained('produk')->nullOnDelete();
            $table->foreignId('kampanye_id')->nullable()->constrained('kampanye')->nullOnDelete();
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('tipe', 20)->default('business'); // person, business
            $table->string('nama', 150);
            $table->string('jabatan', 100)->nullable();
            $table->string('telepon', 30)->nullable()->index();
            $table->string('telepon_ternormalisasi', 30)->nullable()->index();
            $table->string('email', 150)->nullable()->index();
            $table->text('alamat')->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->text('catatan')->nullable();
            $table->json('atribut_khusus')->nullable();
            $table->string('status_persetujuan_whatsapp', 20)->default('unverified')->index();
            $table->string('status_persetujuan_email', 20)->default('unverified')->index();
            $table->boolean('apakah_digabung')->default(false)->index();
            $table->foreignId('digabung_ke_prospek_id')->nullable()->constrained('prospek')->nullOnDelete();
            $table->string('dasar_hukum', 50)->default('public_business_data');
            $table->unsignedInteger('skor')->default(0)->index();
            $table->string('status', 20)->default('new')->index(); // new, qualified, proposal, negotiation, won, lost
            $table->timestamps();

            $table->unique(['id', 'merek_id']);
        });
    }

    /** Membatalkan migrasi tabel prospek. */
    public function down(): void
    {
        Schema::dropIfExists('prospek');
    }
};
