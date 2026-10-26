<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel log_audit untuk AK-02. */
    public function up(): void
    {
        Schema::create('log_audit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pengguna', 150)->nullable();
            $table->string('peran_pengguna', 50)->nullable();
            $table->string('tindakan', 50)->index();
            $table->string('tipe_entitas', 100)->nullable()->index();
            $table->unsignedBigInteger('id_entitas')->nullable()->index();
            $table->text('deskripsi')->nullable();
            $table->json('nilai_lama')->nullable();
            $table->json('nilai_baru')->nullable();
            $table->string('alamat_ip', 45)->nullable();
            $table->text('peramban')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /** Membatalkan migrasi tabel log_audit. */
    public function down(): void
    {
        Schema::dropIfExists('log_audit');
    }
};
