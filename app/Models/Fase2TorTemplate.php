<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fase2TorTemplate extends Model
{
    protected $fillable = [
        'program_id', 
        'title', 
        'description', 
        'start_at',      // Tambahkan ini
    'end_at',        // Tambahkan ini
    'max_attempts',  // Tambahkan ini
    'allow_revision',// Tambahkan ini
    'is_active'      // Tambahkan ini
    ];
    protected $casts = [
    'start_at' => 'datetime',
    'end_at' => 'datetime',
    'is_active' => 'boolean',
    'allow_revision' => 'boolean',
];

    /**
     * Relasi ke Program Utama
     */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /**
     * Relasi ke Section (Komponen pengisi Dokumen)
     * Kita urutkan berdasarkan kolom 'order' agar PDF tersusun rapi
     */
    public function sections(): HasMany
    {
        return $this->hasMany(Fase2TorSection::class, 'template_id')->orderBy('order', 'asc');
    }
    // Helper untuk cek apakah periode masih buka
public function getIsOpenedAttribute()
{
    $now = now();
    if (!$this->start_at || !$this->end_at) return true; // Jika tidak di-set, anggap buka terus
    return $now->between($this->start_at, $this->end_at);
}

// app/Models/Fase2TorTemplate.php

public function progress()
{
    // Sesuaikan dengan nama model tabel progress kamu (misal: Fase2TorProgress)
    return $this->hasMany(Fase2TorProgress::class, 'template_id');
}

public function invitations(): HasMany
{
    // Ganti 'tor_template_id' dengan nama kolom yang BENAR di tabel program_invitations
    // Cek di database kamu, apakah namanya 'program_id'?
    return $this->hasMany(ProgramInvitation::class, 'program_id'); 
}
}