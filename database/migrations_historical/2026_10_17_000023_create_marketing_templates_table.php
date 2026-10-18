<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi pembuatan tabel marketing_templates untuk MP-04, PR-01, LP-01, LP-02, LP-08. */
    public function up(): void
    {
        Schema::create('marketing_templates', function (Blueprint $table) {
            $table->id();
            $table->string('public_id', 40)->unique();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained('campaigns')->nullOnDelete();
            $table->string('category', 30)->index(); // landing_page, proposal_section, message_script, faq
            $table->string('title', 200);
            $table->string('slug', 220);
            $table->string('headline', 255)->nullable();
            $table->longText('body_content');
            $table->string('call_to_action', 150)->nullable();
            $table->json('faq_items')->nullable();
            $table->json('layout_sections')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->string('status', 25)->default('draft')->index(); // draft, submitted, revision_requested, approved, archived
            $table->string('compliance_status', 25)->default('pending')->index(); // pending, passed, flagged, exception_granted
            $table->text('compliance_notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['brand_id', 'slug']);
            $table->index(['brand_id', 'category']);
            $table->index(['brand_id', 'status']);

            // Constraint komposit multi-brand: menjamin product_id milik brand_id yang sama
            $table->foreign(['product_id', 'brand_id'])
                ->references(['id', 'brand_id'])
                ->on('products')
                ->restrictOnDelete();
        });
    }

    /** Membatalkan migrasi tabel marketing_templates. */
    public function down(): void
    {
        Schema::dropIfExists('marketing_templates');
    }
};
