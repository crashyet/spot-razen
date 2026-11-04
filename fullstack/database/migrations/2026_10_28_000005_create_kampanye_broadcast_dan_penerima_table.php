<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Run the migrations (BC-03, BC-08). */
    public function up(): void
    {
        Schema::create('kampanye_broadcast', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
            $table->foreignId('segmen_id')->nullable()->constrained('segmen')->nullOnDelete();
            $table->foreignId('template_pemasaran_id')->nullable()->constrained('template_pemasaran')->nullOnDelete();
            $table->foreignId('dibuat_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama');
            $table->string('kanal')->default('whatsapp'); // whatsapp, email
            $table->text('pesan');
            $table->enum('status', [
                'draf',
                'terjadwal',
                'berjalan',
                'dijeda',
                'selesai',
                'dihentikan_circuit_breaker',
            ])->default('draf');
            $table->timestamp('jadwal_kirim')->nullable();
            $table->unsignedInteger('kuota_harian')->default(50);
            $table->unsignedInteger('jeda_min_detik')->default(15);
            $table->unsignedInteger('jeda_maks_detik')->default(45);
            $table->decimal('ambang_gagal_persen', 5, 2)->default(3.00); // Circuit breaker trigger (default 3%)
            $table->unsignedInteger('total_target')->default(0);
            $table->unsignedInteger('total_lolos_filter')->default(0);
            $table->unsignedInteger('total_ditolak_filter')->default(0);
            $table->unsignedInteger('total_terkirim')->default(0);
            $table->unsignedInteger('total_gagal')->default(0);
            $table->text('alasan_jeda')->nullable();
            $table->timestamp('dimulai_pada')->nullable();
            $table->timestamp('selesai_pada')->nullable();
            $table->timestamps();
        });

        Schema::create('penerima_broadcast', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kampanye_broadcast_id')->constrained('kampanye_broadcast')->cascadeOnDelete();
            $table->foreignId('prospek_id')->constrained('prospek')->cascadeOnDelete();
            $table->string('nomor_tujuan');
            $table->enum('status', [
                'menunggu',
                'terkirim',
                'gagal',
                'ditolak_filter',
            ])->default('menunggu');
            $table->text('pesan_terformat')->nullable();
            $table->string('alasan_penolakan')->nullable();
            $table->timestamp('terkirim_pada')->nullable();
            $table->timestamps();

            $table->index(['kampanye_broadcast_id', 'status']);
        });
    }

    /** Reverse the migrations. */
    public function down(): void
    {
        Schema::dropIfExists('penerima_broadcast');
        Schema::dropIfExists('kampanye_broadcast');
    }
};
