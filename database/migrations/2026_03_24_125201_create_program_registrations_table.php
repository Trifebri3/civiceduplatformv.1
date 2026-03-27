<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('program_id')->constrained('programs')->onDelete('cascade');
            
            // Menyimpan nomor_induk secara otomatis dari profil user saat mendaftar
            $table->string('nomor_induk'); 
            
            // Status pendaftaran (opsional, jika ingin ada sistem approve admin)
            $table->enum('status', ['aktif', 'selesai', 'dibatalkan'])->default('aktif');
            
            $table->timestamp('registered_at');
            $table->timestamps();
            
            // Mencegah user mendaftar di program yang sama dua kali
            $table->unique(['user_id', 'program_id']); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_registrations');
    }
};