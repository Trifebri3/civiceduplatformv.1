<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpsiPertanyaan extends Model
{
    protected $table = 'opsi_pertanyaan';

    protected $fillable = [
        'pertanyaan_id', 
        'label'
    ];

    /**
     * Kembali ke pertanyaan induk
     */
    public function pertanyaan(): BelongsTo
    {
        return $this->belongsTo(PertanyaanAwal::class, 'pertanyaan_id');
    }
}