<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Program extends Model
{
    protected $fillable = [
        'nama_program',
        'slug',
        'deskripsi',
        'thumbnail',
        'jenis_akses',
        'token',
        'is_active',
        'timeline',
        'pendaftaran_buka',
        'pendaftaran_tutup'
    ];

    protected $casts = [
    'pendaftaran_buka' => 'datetime',
    'pendaftaran_tutup' => 'datetime',
    'timeline' => 'array', // Otomatis jadi array saat dipanggil
    'is_active' => 'boolean',
];

    // Otomatis buat slug saat nama_program diisi
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($program) {
            $program->slug = Str::slug($program->nama_program);
        });
    }

    // Relasi: Satu program bisa punya banyak pendaftar
    public function registrations()
    {
        return $this->hasMany(ProgramRegistration::class);
    }

    // app/Models/Program.php

public function fase2Identity()
{
    // Relasi One-to-One: Satu Program punya satu Identitas Fase 2
    return $this->hasOne(Fase2Identity::class, 'program_id');
}


public function invitations(): HasMany
    {
        // Pastikan nama model 'ProgramInvitation' sudah sesuai
        return $this->hasMany(ProgramInvitation::class, 'program_id');
    }


}