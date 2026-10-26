<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel prospect_interactions. */
    public function up(): void
    {
        Schema::create('prospect_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('lead_id')->constrained('leads')->restrictOnDelete()->cascadeOnUpdate();
            $table->foreignId('proposal_id')->nullable()->constrained('solution_proposals')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->enum('interaction_type', ['phone_call', 'meeting_offline', 'meeting_online', 'whatsapp_manual', 'email_manual', 'other']);
            $table->string('contact_person_name', 150)->nullable();
            $table->string('contact_person_role', 100)->nullable();
            $table->dateTime('interaction_date');
            $table->text('summary');
            $table->enum('prospect_sentiment', ['very_positive', 'positive', 'neutral', 'hesitant', 'negative'])->default('neutral');
            $table->string('next_action', 255)->nullable();
            $table->date('next_follow_up_date')->nullable();
            $table->boolean('is_completed')->default(true);
            $table->timestamps();

            // Constraint komposit isolasi brand dari lead
            $table->foreign(['lead_id', 'brand_id'], 'fk_pi_lead_brand')
                ->references(['id', 'brand_id'])->on('leads')
                ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /** Membatalkan migrasi tabel prospect_interactions. */
    public function down(): void
    {
        Schema::dropIfExists('prospect_interactions');
    }
};
