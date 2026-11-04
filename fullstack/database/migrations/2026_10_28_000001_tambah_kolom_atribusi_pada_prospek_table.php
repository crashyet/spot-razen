<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi penambahan kolom atribusi iklan pada tabel prospek (AD-03). */
    public function up(): void
    {
        Schema::table('prospek', function (Blueprint $table) {
            $table->string('gclid', 120)->nullable()->index()->after('catatan');
            $table->string('fbclid', 120)->nullable()->index()->after('gclid');
            $table->string('ttclid', 120)->nullable()->after('fbclid');
            $table->string('utm_source', 100)->nullable()->after('ttclid');
            $table->string('utm_medium', 100)->nullable()->after('utm_source');
            $table->string('utm_campaign', 150)->nullable()->after('utm_medium');
            $table->string('utm_content', 150)->nullable()->after('utm_campaign');
            $table->string('utm_term', 150)->nullable()->after('utm_content');
            $table->text('halaman_mendarat')->nullable()->after('utm_term');
            $table->json('first_touch_atribusi')->nullable()->after('halaman_mendarat');
        });
    }

    /** Membatalkan penambahan kolom atribusi. */
    public function down(): void
    {
        Schema::table('prospek', function (Blueprint $table) {
            $table->dropIndex(['gclid']);
            $table->dropIndex(['fbclid']);
            $table->dropColumn([
                'gclid',
                'fbclid',
                'ttclid',
                'utm_source',
                'utm_medium',
                'utm_campaign',
                'utm_content',
                'utm_term',
                'halaman_mendarat',
                'first_touch_atribusi',
            ]);
        });
    }
};
