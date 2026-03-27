<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PertanyaanAwal extends Model
{
    protected $table = 'pertanyaan_awal';

    protected $fillable = [
        'judul_pertanyaan', 
        'tipe_input',       // Baru: 'text', 'radio', atau 'checkbox'
        'dengan_text_box',  // Baru: boolean (munculkan textarea atau tidak)
        'storytelling', 
        'gambar', 
        'contoh_jawaban', 
        'is_active', 
        'urutan'
    ];

    /**
     * Relasi ke opsi jawaban (Pilihan Ganda/Checkbox)
     */
    public function opsi(): HasMany
    {
        return $this->hasMany(OpsiPertanyaan::class, 'pertanyaan_id')->orderBy('id', 'asc');
    }

    /**
     * Relasi ke semua jawaban yang masuk
     */
    public function jawaban(): HasMany
    {
        return $this->hasMany(JawabanAwal::class, 'pertanyaan_id');
    }
}