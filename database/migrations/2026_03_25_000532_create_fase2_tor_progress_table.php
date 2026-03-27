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
    Schema::create('fase2_tor_progress', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('template_id')->constrained('fase2_tor_templates')->onDelete('cascade');
        
        $table->integer('attempt_count')->default(0);
        $table->enum('status', ['not_started', 'draft', 'pending', 'approved', 'revision_required'])->default('not_started');
        $table->text('admin_note')->nullable(); // Catatan revisi dari admin
        $table->timestamp('submitted_at')->nullable();
        $table->timestamp('reviewed_at')->nullable();
        $table->timestamps();

        // Unique constraint agar 1 user hanya punya 1 baris progress per template
        $table->unique(['user_id', 'template_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fase2_tor_progress');
    }
};
