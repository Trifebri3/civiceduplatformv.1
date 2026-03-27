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
    Schema::table('programs', function (Blueprint $table) {

        if (!Schema::hasColumn('programs', 'pendaftaran_buka')) {
            $table->dateTime('pendaftaran_buka')->nullable();
        }

        if (!Schema::hasColumn('programs', 'pendaftaran_tutup')) {
            $table->dateTime('pendaftaran_tutup')->nullable();
        }

        if (!Schema::hasColumn('programs', 'timeline')) {
            $table->json('timeline')->nullable();
        }

    });
}

    /**
     * Reverse the migrations.
     */
public function down(): void
{
    Schema::table('programs', function (Blueprint $table) {

        if (Schema::hasColumn('programs', 'pendaftaran_buka')) {
            $table->dropColumn('pendaftaran_buka');
        }

        if (Schema::hasColumn('programs', 'pendaftaran_tutup')) {
            $table->dropColumn('pendaftaran_tutup');
        }

        if (Schema::hasColumn('programs', 'timeline')) {
            $table->dropColumn('timeline');
        }

    });
}
};
