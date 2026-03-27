<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_program');
            $table->string('slug')->unique(); // Untuk URL yang rapi
            $table->text('deskripsi');
            $table->string('thumbnail')->nullable();
            $table->enum('jenis_akses', ['terbuka', 'token'])->default('terbuka');
            $table->string('token')->nullable(); // Diisi hanya jika jenis_akses adalah token
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};