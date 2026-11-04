<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi penambahan kolom pelacakan proposal dan termin DP pesanan (PR-04, PR-06, OP-04). */
    public function up(): void
    {
        Schema::table('proposal_solusi', function (Blueprint $table) {
            if (!Schema::hasColumn('proposal_solusi', 'dibuka_pertama_kali_pada')) {
                $table->timestamp('dibuka_pertama_kali_pada')->nullable()->after('dipresentasikan_pada');
            }
            if (!Schema::hasColumn('proposal_solusi', 'dibuka_terakhir_pada')) {
                $table->timestamp('dibuka_terakhir_pada')->nullable()->after('dibuka_pertama_kali_pada');
            }
            if (!Schema::hasColumn('proposal_solusi', 'jumlah_dilihat')) {
                $table->unsignedInteger('jumlah_dilihat')->default(0)->after('dibuka_terakhir_pada');
            }
            if (!Schema::hasColumn('proposal_solusi', 'persentase_dp')) {
                $table->decimal('persentase_dp', 5, 2)->default(30.00)->after('total_harga');
            }
            if (!Schema::hasColumn('proposal_solusi', 'catatan_klien')) {
                $table->text('catatan_klien')->nullable()->after('syarat_dan_ketentuan');
            }
            if (!Schema::hasColumn('proposal_solusi', 'disetujui_klien_pada')) {
                $table->timestamp('disetujui_klien_pada')->nullable()->after('dibuka_terakhir_pada');
            }
        });

        Schema::table('pesanan', function (Blueprint $table) {
            if (!Schema::hasColumn('pesanan', 'proposal_solusi_id')) {
                $table->foreignId('proposal_solusi_id')->nullable()->after('kampanye_id')->constrained('proposal_solusi')->nullOnDelete();
            }
            if (!Schema::hasColumn('pesanan', 'tipe_tagihan')) {
                $table->string('tipe_tagihan', 30)->default('lunas')->after('sumber')->index(); // lunas, dp, pelunasan
            }
            if (!Schema::hasColumn('pesanan', 'jatuh_tempo_pada')) {
                $table->timestamp('jatuh_tempo_pada')->nullable()->after('dibayar_pada');
            }
        });
    }

    /** Membatalkan migrasi penambahan kolom pelacakan proposal dan pesanan. */
    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            if (Schema::hasColumn('pesanan', 'proposal_solusi_id')) {
                $table->dropForeign(['proposal_solusi_id']);
                $table->dropColumn('proposal_solusi_id');
            }
            if (Schema::hasColumn('pesanan', 'tipe_tagihan')) {
                $table->dropColumn('tipe_tagihan');
            }
            if (Schema::hasColumn('pesanan', 'jatuh_tempo_pada')) {
                $table->dropColumn('jatuh_tempo_pada');
            }
        });

        Schema::table('proposal_solusi', function (Blueprint $table) {
            $cols = ['dibuka_pertama_kali_pada', 'dibuka_terakhir_pada', 'jumlah_dilihat', 'persentase_dp', 'catatan_klien', 'disetujui_klien_pada'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('proposal_solusi', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
