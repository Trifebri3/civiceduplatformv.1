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
    // Gunakan string agar lebih fleksibel dibanding ENUM jika sering tambah status
    Schema::table('fase2_tor_progress', function (Blueprint $table) {
        $table->string('status')->default('pending')->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tor_progress', function (Blueprint $table) {
            //
        });
    }
};
