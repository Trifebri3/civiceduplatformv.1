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
    Schema::table('fase2_tor_templates', function (Blueprint $table) {
        $table->dateTime('start_at')->nullable(); // Waktu Buka
        $table->dateTime('end_at')->nullable();   // Waktu Tutup
        $table->integer('max_attempts')->default(1); // Maksimal kirim (1 = Sekali kirim, >1 = Bisa revisi)
        $table->boolean('allow_revision')->default(false); // Flag apakah admin izinkan tombol revisi muncul
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fase2_tor_templates', function (Blueprint $table) {
            //
        });
    }
};
