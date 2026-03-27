<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JawabanAwal extends Model
{
    protected $table = 'jawaban_awal';

    protected $fillable = [
        'user_id', 
        'pertanyaan_id', 
        'opsi_id',  // Baru: Menyimpan ID dari tabel opsi_pertanyaan
        'jawaban'   // Tetap ada untuk jawaban essay/teks
    ];

    /**
     * Casting kolom opsi_id agar otomatis menjadi Array
     */
    protected $casts = [
        'opsi_id' => 'array', 
    ];

    public function pertanyaan(): BelongsTo
    {
        return $this->belongsTo(PertanyaanAwal::class, 'pertanyaan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}