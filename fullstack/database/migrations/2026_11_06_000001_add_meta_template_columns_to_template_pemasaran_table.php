<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi penambahan kolom Meta WhatsApp Template (BC-02). */
    public function up(): void
    {
        Schema::table('template_pemasaran', function (Blueprint $table) {
            if (!Schema::hasColumn('template_pemasaran', 'meta_template_id')) {
                $table->string('meta_template_id', 100)->nullable()->after('susunan_blok');
            }
            if (!Schema::hasColumn('template_pemasaran', 'meta_kategori')) {
                $table->string('meta_kategori', 30)->nullable()->default('MARKETING')->after('meta_template_id');
            }
            if (!Schema::hasColumn('template_pemasaran', 'meta_status')) {
                $table->string('meta_status', 30)->default('draft')->index()->after('meta_kategori');
            }
            if (!Schema::hasColumn('template_pemasaran', 'meta_bahasa')) {
                $table->string('meta_bahasa', 10)->default('id')->after('meta_status');
            }
            if (!Schema::hasColumn('template_pemasaran', 'meta_variabel')) {
                $table->json('meta_variabel')->nullable()->after('meta_bahasa');
            }
            if (!Schema::hasColumn('template_pemasaran', 'meta_alasan_penolakan')) {
                $table->text('meta_alasan_penolakan')->nullable()->after('meta_variabel');
            }
            if (!Schema::hasColumn('template_pemasaran', 'meta_disinkronkan_pada')) {
                $table->timestamp('meta_disinkronkan_pada')->nullable()->after('meta_alasan_penolakan');
            }
        });
    }

    /** Membatalkan migrasi penambahan kolom Meta WhatsApp Template. */
    public function down(): void
    {
        Schema::table('template_pemasaran', function (Blueprint $table) {
            $table->dropColumn([
                'meta_template_id',
                'meta_kategori',
                'meta_status',
                'meta_bahasa',
                'meta_variabel',
                'meta_alasan_penolakan',
                'meta_disinkronkan_pada',
            ]);
        });
    }
};

