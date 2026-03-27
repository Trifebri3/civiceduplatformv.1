<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fase2Identity extends Model
{
    protected $fillable = [
        'program_id', 'banner_path', 'judul_fase', 'deskripsi_fase', 
        'tgl_mulai', 'tgl_selesai', 'catatan_pelaksanaan', 
        'timeline_data', 'agenda_penting', 'custom_attributes', 'is_active'
    ];

    // CRITICAL: Supaya data JSON bisa dibaca sebagai Array di PHP
    protected $casts = [
        'timeline_data' => 'array',
        'agenda_penting' => 'array',
        'custom_attributes' => 'array',
        'tgl_mulai' => 'date',
        'tgl_selesai' => 'date',
    ];


    // app/Models/Fase2Identity.php

public function program()
{
    return $this->belongsTo(Program::class, 'program_id');
}
}