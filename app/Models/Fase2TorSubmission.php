<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fase2TorSubmission extends Model
{
    protected $fillable = [
        'user_id', 
        'section_id', 
        'content', 
        'file_path'
    ];

    /**
     * CRITICAL: Cast 'content' ke array.
     * Jika admin membuat tipe 'TABEL', isian user akan disimpan sebagai JSON
     * dan otomatis menjadi Array saat dipanggil di Controller/PDF.
     */
    protected $casts = [
        'content' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Fase2TorSection::class, 'section_id');
    }
}