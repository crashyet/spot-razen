<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi perubahan foreign key prospek_id pada tabel pesanan menjadi SET NULL (S05). */
    public function up(): void
    {
        if (Schema::hasTable('pesanan') && Schema::hasColumn('pesanan', 'prospek_id')) {
            Schema::table('pesanan', function (Blueprint $table) {
                if (DB::getDriverName() !== 'sqlite') {
                    $table->dropForeign(['prospek_id']);
                }
                $table->unsignedBigInteger('prospek_id')->nullable()->change();
                if (DB::getDriverName() !== 'sqlite') {
                    $table->foreign('prospek_id')->references('id')->on('prospek')->nullOnDelete();
                }
            });
        }
    }

    /** Membatalkan migrasi dan mengembalikan foreign key prospek_id ke mode cascade on delete. */
    public function down(): void
    {
        if (Schema::hasTable('pesanan') && Schema::hasColumn('pesanan', 'prospek_id')) {
            Schema::table('pesanan', function (Blueprint $table) {
                if (DB::getDriverName() !== 'sqlite') {
                    $table->dropForeign(['prospek_id']);
                    $table->foreign('prospek_id')->references('id')->on('prospek')->cascadeOnDelete();
                }
            });
        }
    }
};

