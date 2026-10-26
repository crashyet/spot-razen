<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel content_compliance_reviews untuk MP-08 dan BC-02. */
    public function up(): void
    {
        Schema::create('content_compliance_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marketing_template_id')->constrained('marketing_templates')->restrictOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->restrictOnDelete();
            $table->string('action', 30)->index(); // submit, request_revision, approve, grant_exception, archive
            $table->text('review_notes')->nullable();
            $table->json('checklist_results')->nullable(); // hasil checklist kepatuhan aturan klaim
            $table->boolean('is_exception')->default(false)->index(); // penanda apakah review merupakan persetujuan pengecualian
            $table->string('exception_reason_category', 50)->nullable(); // kategori alasan pengecualian resmi
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /** Membatalkan migrasi tabel content_compliance_reviews. */
    public function down(): void
    {
        Schema::dropIfExists('content_compliance_reviews');
    }
};
