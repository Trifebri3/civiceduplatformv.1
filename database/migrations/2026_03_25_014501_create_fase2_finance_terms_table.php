<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('fase2_finance_terms', function (Blueprint $table) {
        $table->id();
        $table->foreignId('tor_template_id')->constrained('fase2_tor_templates')->onDelete('cascade');
        $table->string('title'); // Contoh: Termin 1 (Awal 70%)
        $table->integer('order')->default(1); // Urutan Termin 1, 2, dst
        
        // Konfigurasi RAB dari Admin (JSON)
        // Format: [{"item": "Konsumsi", "max_qty": 5, "max_amount": 50000, "is_locked": true}]
        $table->json('rab_config')->nullable(); 
        
        $table->datetime('start_at');
        $table->datetime('end_at');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fase2_finance_terms');
    }
};
