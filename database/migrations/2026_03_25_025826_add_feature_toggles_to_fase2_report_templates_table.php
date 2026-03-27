<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fase2_report_templates', function (Blueprint $table) {

            if (!Schema::hasColumn('fase2_report_templates', 'is_file_required')) {
                $table->boolean('is_file_required')->default(true);
            }

            if (!Schema::hasColumn('fase2_report_templates', 'is_link_required')) {
                $table->boolean('is_link_required')->default(false);
            }

            if (!Schema::hasColumn('fase2_report_templates', 'is_form_required')) {
                $table->boolean('is_form_required')->default(true);
            }

            if (!Schema::hasColumn('fase2_report_templates', 'description')) {
                $table->text('description')->nullable();
            }

        });
    }

    public function down(): void
    {
        Schema::table('fase2_report_templates', function (Blueprint $table) {

            $columns = [
                'is_file_required',
                'is_link_required',
                'is_form_required',
                'description'
            ];

            foreach ($columns as $col) {
                if (Schema::hasColumn('fase2_report_templates', $col)) {
                    $table->dropColumn($col);
                }
            }

        });
    }
};