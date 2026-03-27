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
    Schema::create('fase2_finance_submissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('term_id')->constrained('fase2_finance_terms')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        
        // Hasil input user (JSON)
        // Format: [{"item": "Konsumsi", "qty": 5, "amount": 50000, "subtotal": 250000}]
        $table->json('rab_data'); 
        $table->decimal('total_requested', 15, 2);
        
        $table->enum('status', ['draft', 'pending', 'approved', 'revision_required', 'rejected'])->default('draft');
        $table->text('admin_note')->nullable();
        $table->datetime('submitted_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fase2_finance_submissions');
    }
};
