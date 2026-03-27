<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            
            // Status Undangan: 
            // 'pending' = Admin baru kirim undangan (Gembok masih terkunci)
            // 'accepted' = User sudah klik buka (Gembok terbuka)
            // 'rejected' = User menolak (Opsional)
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            
            $table->timestamp('invited_at')->nullable(); // Kapan admin ngundang
            $table->timestamp('opened_at')->nullable();  // Kapan user klik 'Buka'
            $table->timestamps();
            
            // Mencegah duplikasi undangan untuk program yang sama
            $table->unique(['user_id', 'program_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_invitations');
    }
};