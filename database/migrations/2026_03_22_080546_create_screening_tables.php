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
    // Tabel Soal dari Admin
    Schema::create('pertanyaan_awal', function (Blueprint $table) {
        $table->id();
        $table->string('judul_pertanyaan');
        $table->text('storytelling'); // Cerita atau instruksi panjang
        $table->string('gambar')->nullable(); // Path foto/ilustrasi soal
        $table->text('contoh_jawaban')->nullable(); // Panduan user cara jawab
        $table->boolean('is_active')->default(true); // Bisa di-nonaktifkan admin
        $table->integer('urutan')->default(1); // Urutan tampil soal
        $table->timestamps();
    });

    // Tabel Jawaban dari User
    Schema::create('jawaban_awal', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('pertanyaan_id')->constrained('pertanyaan_awal')->onDelete('cascade');
        $table->text('jawaban');
        $table->timestamps();
    });

    // Tambahkan kolom penanda di tabel users agar kita tahu user sudah beres screening
    Schema::table('users', function (Blueprint $table) {
        $table->boolean('has_answered_screening')->default(false);
    });
}

public function down(): void
{
    Schema::dropIfExists('jawaban_awal');
    Schema::dropIfExists('pertanyaan_awal');
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('has_answered_screening');
    });
}
};
