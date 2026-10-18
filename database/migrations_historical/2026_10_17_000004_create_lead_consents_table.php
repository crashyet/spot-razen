<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel lead_consents untuk audit log bukti persetujuan per kanal (SG-06, AK-02, AK-03). */
    public function up(): void
    {
        Schema::create('lead_consents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete();
            $table->foreignId('lead_id')->constrained('leads')->restrictOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('channel', 20); // whatsapp, email
            $table->string('status', 20); // granted, revoked
            $table->string('source', 100); // explicit_form, chat_optin, unsubscribe_link, manual_request
            $table->text('evidence')->nullable();
            $table->timestamp('effective_at');
            $table->timestamps();

            // Constraint komposit di level database: menjamin lead_id dan brand_id saling konsisten
            $table->foreign(['lead_id', 'brand_id'])
                ->references(['id', 'brand_id'])
                ->on('leads')
                ->restrictOnDelete();
        });
    }

    /** Membatalkan migrasi tabel lead_consents. */
    public function down(): void
    {
        Schema::dropIfExists('lead_consents');
    }
};
