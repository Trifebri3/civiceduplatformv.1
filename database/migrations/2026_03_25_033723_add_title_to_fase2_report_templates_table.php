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
    Schema::table('fase2_report_templates', function (Blueprint $table) {
        // Tambahkan kolom title setelah term_id
        $table->string('title')->after('term_id')->nullable(); 
    });
}

public function down(): void
{
    Schema::table('fase2_report_templates', function (Blueprint $table) {
        $table->dropColumn('title');
    });
}
};
