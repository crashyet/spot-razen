<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Menjalankan migrasi tabel global_blocks untuk daftar blokir global lintas brand (SG-07). */
    public function up(): void
    {
        Schema::create('global_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->index(); // whatsapp, email, domain
            $table->string('identifier', 255)->index();
            $table->text('reason')->nullable();
            $table->string('source', 100)->default('admin_input');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['type', 'identifier']);
        });
    }

    /** Membatalkan migrasi tabel global_blocks. */
    public function down(): void
    {
        Schema::dropIfExists('global_blocks');
    }
};
