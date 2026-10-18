<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel daftar_blokir_global untuk SG-07, BC-07. */
    public function up(): void
    {
        Schema::create('daftar_blokir_global', function (Blueprint $table) {
            $table->id();
            $table->string('tipe_blokir', 20)->index(); // whatsapp, phone, email, domain
            $table->string('nilai_pengenal', 255)->index();
            $table->text('alasan')->nullable();
            $table->string('sumber', 100)->default('admin_input');
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tipe_blokir', 'nilai_pengenal']);
        });
    }

    /** Membatalkan migrasi tabel daftar_blokir_global. */
    public function down(): void
    {
        Schema::dropIfExists('daftar_blokir_global');
    }
};
