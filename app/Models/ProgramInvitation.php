<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'program_id',
        'status',
        'invited_at',
        'opened_at'
    ];
    // TAMBAHKAN INI:
    protected $casts = [
        'invited_at' => 'datetime',
        'opened_at' => 'datetime',
    ];

    /**
     * Relasi Balik ke User
     * Ini yang dibutuhkan oleh ::with('user')
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Program
     */
    public function program()
    {
        return $this->belongsTo(Program::class);
    }
    public function torTemplate(): BelongsTo
    {
        return $this->belongsTo(Fase2TorTemplate::class, 'tor_template_id');
    }
}