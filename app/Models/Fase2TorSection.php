<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fase2TorSection extends Model
{
    protected $fillable = [
        'template_id', 
        'title', 
        'type', 
        'instruction', 
        'example', 
        'order', 
        'config', 
        'is_required'
    ];

    /**
     * CRITICAL: Cast 'config' ke array.
     * Ini digunakan untuk menyimpan struktur tabel (misal: jumlah kolom/header tabel)
     */
    protected $casts = [
        'config' => 'array',
        'is_required' => 'boolean',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(Fase2TorTemplate::class, 'template_id');
    }

    /**
     * Mengambil jawaban (submission) dari semua user untuk section ini
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Fase2TorSubmission::class, 'section_id');
    }
}