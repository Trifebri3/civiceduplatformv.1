<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fase2_identities', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Program Utama (Setiap Program punya 1 Identitas Fase 2)
            $table->foreignId('program_id')->constrained()->onDelete('cascade');

            // --- IDENTITAS VISUAL ---
            $table->string('banner_path')->nullable(); // Foto Banner Fase 2
            $table->string('judul_fase')->default('FASE 2: PENGEMBANGAN LANJUTAN');
            $table->text('deskripsi_fase')->nullable(); // Keterangan/Pengantar

            // --- JADWAL & PELAKSANAAN ---
            $table->date('tgl_mulai')->nullable();
            $table->date('tgl_selesai')->nullable();
            $table->text('catatan_pelaksanaan')->nullable(); // Info tempat/teknis

            // --- TIMELINE & AGENDA (JSON format agar fleksibel/customize) ---
            // Kita pakai JSON supaya Admin bisa tambah 'Timeline' sebanyak apapun tanpa ubah struktur tabel
            $table->json('timeline_data')->nullable(); 
            // Isinya bisa: [{"date": "2026-04-01", "event": "Kick Off"}, {"date": "2026-04-05", "event": "Submit TOR"}]
            
            $table->json('agenda_penting')->nullable();
            // Isinya bisa: ["Deadline Dana", "Rapat Koordinasi", "Evaluasi Akhir"]

            // --- CUSTOMIZE IDENTITIES ---
            $table->json('custom_attributes')->nullable(); 
            // Buat nyimpen data aneh-aneh yang request-nya mendadak (Warna tema, Link eksternal, dll)

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fase2_identities');
    }
};