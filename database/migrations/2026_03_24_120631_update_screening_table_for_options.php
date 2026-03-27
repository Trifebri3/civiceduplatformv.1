<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Modifikasi tabel pertanyaan_awal untuk menambah tipe
        Schema::table('pertanyaan_awal', function (Blueprint $table) {
            // Tipe: 'text' (hanya tulisan), 'radio' (pilih 1), 'checkbox' (pilih banyak)
            $table->string('tipe_input')->default('text')->after('judul_pertanyaan');
            // Menentukan apakah kolom teks essay tetap muncul meski ada opsi
            $table->boolean('dengan_text_box')->default(true)->after('tipe_input');
        });

        // 2. Buat tabel baru untuk menyimpan pilihan/opsi
        Schema::create('opsi_pertanyaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pertanyaan_id')->constrained('pertanyaan_awal')->onDelete('cascade');
            $table->string('label'); // Contoh: "Opsi A", "Sangat Setuju"
            $table->timestamps();
        });

        // 3. Modifikasi tabel jawaban_awal untuk menyimpan ID opsi yang dipilih
        Schema::table('jawaban_awal', function (Blueprint $table) {
            // Kita gunakan JSON agar bisa menyimpan banyak ID opsi jika tipenya checkbox
            $table->json('opsi_id')->nullable()->after('pertanyaan_id');
            // Jawaban teks tetap ada (nullable) sesuai permintaanmu
            $table->text('jawaban')->nullable()->change(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opsi_pertanyaan');
        
        Schema::table('pertanyaan_awal', function (Blueprint $table) {
            $table->dropColumn(['tipe_input', 'dengan_text_box']);
        });

        Schema::table('jawaban_awal', function (Blueprint $table) {
            $table->dropColumn('opsi_id');
            $table->text('jawaban')->nullable(false)->change();
        });
    }
};