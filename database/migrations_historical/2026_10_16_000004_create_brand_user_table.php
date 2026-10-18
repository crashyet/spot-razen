<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pivot brand_user untuk relasi many-to-many pengguna dan brand.
     */
    public function up(): void
    {
        Schema::create('brand_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->timestamps();

            // Mencegah duplikasi asosiasi antara pengguna dan brand
            $table->unique(['user_id', 'brand_id']);
        });
    }

    /**
     * Menghapus tabel pivot brand_user.
     */
    public function down(): void
    {
        Schema::dropIfExists('brand_user');
    }
};
