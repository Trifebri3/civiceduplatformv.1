<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramRegistration extends Model
{
protected $fillable = [
    'user_id', 
    'program_id', 
    'nomor_induk', 
    'status', 
    'registered_at'
];

    // Casting agar registered_at diperlakukan sebagai tanggal/waktu
    protected $casts = [
        'registered_at' => 'datetime',
    ];

    // Relasi: Pendaftaran ini milik siapa (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Pendaftaran ini untuk program apa
    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}