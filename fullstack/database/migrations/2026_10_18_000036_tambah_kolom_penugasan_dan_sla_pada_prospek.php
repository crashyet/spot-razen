<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi penambahan kolom penugasan dan pemantauan SLA prospek (CS-03, CS-05, PR-08). */
    public function up(): void
    {
        Schema::table('prospek', function (Blueprint $table) {
            if (!Schema::hasColumn('prospek', 'ditugaskan_ke_id')) {
                $table->foreignId('ditugaskan_ke_id')->nullable()->after('dibuat_oleh_id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('prospek', 'waktu_ditugaskan')) {
                $table->timestamp('waktu_ditugaskan')->nullable()->after('ditugaskan_ke_id')->index();
            }
            if (!Schema::hasColumn('prospek', 'waktu_respons_pertama')) {
                $table->timestamp('waktu_respons_pertama')->nullable()->after('waktu_ditugaskan');
            }
            if (!Schema::hasColumn('prospek', 'status_sla')) {
                $table->string('status_sla', 30)->default('menunggu')->after('waktu_respons_pertama')->index();
            }
        });

        Schema::table('proposal_solusi', function (Blueprint $table) {
            $table->string('status', 30)->default('draft')->change();
        });
    }

    /** Membatalkan migrasi penambahan kolom penugasan prospek. */
    public function down(): void
    {
        Schema::table('prospek', function (Blueprint $table) {
            $table->dropForeign(['ditugaskan_ke_id']);
            $table->dropColumn(['ditugaskan_ke_id', 'waktu_ditugaskan', 'waktu_respons_pertama', 'status_sla']);
        });
    }
};
