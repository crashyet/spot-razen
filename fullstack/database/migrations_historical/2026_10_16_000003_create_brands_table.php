<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel brands untuk identitas multi-brand MP-07.
     */
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique()->index();
            $table->string('company_name', 150)->nullable();
            $table->string('logo_path', 255)->nullable();
            $table->string('primary_color', 20)->default('#1D2F8C');
            $table->string('whatsapp_number', 30)->nullable();
            $table->string('sender_email', 100)->nullable();
            $table->string('domain', 100)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel brands.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
