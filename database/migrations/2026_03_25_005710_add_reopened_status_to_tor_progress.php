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
    Schema::table('fase2_tor_progress', function (Blueprint $table) {
        // Tambahkan 're-opened' ke dalam daftar enum
        $table->enum('status', ['pending', 'approved', 'revision_required', 're-opened'])
              ->default('pending')
              ->change();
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
