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
    Schema::create('fase2_report_submissions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('report_template_id')->constrained('fase2_report_templates')->onDelete('cascade');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('finance_submission_id')->constrained('fase2_finance_submissions')->onDelete('cascade');
        
        $table->json('content_data')->nullable(); // Jika isi form
        $table->string('external_link')->nullable(); // Jika isi link drive
        $table->string('file_path')->nullable(); // Jika upload PDF
        
        $table->enum('status', ['pending', 'approved', 'revision_required'])->default('pending');
        $table->text('admin_feedback')->nullable();
        $table->datetime('submitted_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fase2_report_submissions');
    }
};
