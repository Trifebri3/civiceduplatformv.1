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
    Schema::create('fase2_tor_sections', function (Blueprint $table) {
        $table->id();
        $table->foreignId('template_id')->constrained('fase2_tor_templates')->onDelete('cascade');
        $table->string('title'); // Judul Form (e.g., Latar Belakang)
        $table->string('type');  // text, textarea, image, table, list
        $table->text('instruction'); // Instruksi pengerjaan
        $table->text('example')->nullable(); // Contoh pengisian
        $table->integer('order')->default(0); // Urutan section di PDF
        $table->json('config')->nullable(); // Untuk setting tabel (jumlah kolom, dll)
        $table->boolean('is_required')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fase2_tor_sections');
    }
};
