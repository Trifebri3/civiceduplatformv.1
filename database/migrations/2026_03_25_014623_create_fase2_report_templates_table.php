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
    Schema::create('fase2_report_templates', function (Blueprint $table) {
        $table->id();
        $table->foreignId('term_id')->constrained('fase2_finance_terms')->onDelete('cascade');
        
        // Tipe Laporan: 'form' (mirip TOR), 'link' (Drive), 'file' (PDF)
        $table->string('report_type')->default('form'); 
        
        // Jika type 'form', simpan struktur input di sini (JSON)
        $table->json('form_structure')->nullable(); 
        
        $table->datetime('deadline_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fase2_report_templates');
    }
};
