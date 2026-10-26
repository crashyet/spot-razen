<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel marketing_template_versions untuk riwayat versi template. */
    public function up(): void
    {
        Schema::create('marketing_template_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marketing_template_id')->constrained('marketing_templates')->restrictOnDelete();
            $table->unsignedInteger('version_number');
            $table->string('title', 200);
            $table->string('headline', 255)->nullable();
            $table->longText('body_content');
            $table->json('layout_sections')->nullable();
            $table->json('faq_items')->nullable();
            $table->text('changelog')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->unique(['marketing_template_id', 'version_number'], 'mkt_template_versions_unique');
        });
    }

    /** Membatalkan migrasi tabel marketing_template_versions. */
    public function down(): void
    {
        Schema::dropIfExists('marketing_template_versions');
    }
};
