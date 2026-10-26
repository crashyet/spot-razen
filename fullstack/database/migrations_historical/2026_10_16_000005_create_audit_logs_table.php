<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel audit_logs untuk pencatatan log aktivitas penting AK-02.
     */
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('user_name', 100)->nullable();
            $table->string('user_role', 30)->nullable();
            $table->string('action', 50)->index();
            $table->string('auditable_type', 100)->nullable()->index();
            $table->unsignedBigInteger('auditable_id')->nullable()->index();
            $table->text('description')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->nullable()->index();
        });
    }

    /**
     * Menghapus tabel audit_logs.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
