<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('fase2_tor_submissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('section_id')->constrained('fase2_tor_sections')->onDelete('cascade');
        $table->longText('content'); // Disimpan sebagai JSON atau string (tergantung type)
        $table->string('file_path')->nullable(); // Jika inputan berupa FOTO/DOC
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fase2_tor_submissions');
    }
};
