<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel pelacakan antrean impor prospek (R11). */
    public function up(): void
    {
        Schema::create('lead_import_batches', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('merek_id')->constrained('merek')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('file_path', 255);
            $table->string('original_filename', 255);
            $table->string('extension', 10)->default('csv');
            $table->string('status', 20)->default('queued')->index(); // queued, processing, completed, failed
            $table->string('source_type', 50)->default('csv_import');
            $table->string('legal_basis', 50)->default('consent');
            $table->json('column_mapping');
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('processed_rows')->default(0);
            $table->unsignedInteger('imported_rows')->default(0);
            $table->unsignedInteger('skipped_rows')->default(0);
            $table->unsignedInteger('failed_rows')->default(0);
            $table->unsignedInteger('checkpoint_offset')->default(0);
            $table->json('failed_details')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();
        });
    }

    /** Membatalkan migrasi tabel lead_import_batches. */
    public function down(): void
    {
        Schema::dropIfExists('lead_import_batches');
    }
};

