<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fase2ReportTemplate extends Model
{
    /**
     * Update fillable untuk mendukung fitur "Saklar" (Toggles)
     */
    protected $fillable = [
        'term_id', 
        'report_type', 
        'title',
        'is_file_required',  // Tambahan baru
        'is_link_required',  // Tambahan baru
        'is_form_required',  // Tambahan baru
        'description',        // Tambahan baru
        'form_structure', 
        'deadline_at'
    ];

    /**
     * Casting boolean agar Laravel otomatis mengubah 1/0 dari DB menjadi true/false di PHP
     */
    protected $casts = [
        'is_file_required' => 'boolean',
        'is_link_required' => 'boolean',
        'is_form_required' => 'boolean',
        'form_structure' => 'array',
        'deadline_at' => 'datetime',
    ];

    /**
     * Relasi ke Termin Keuangan
     */
    public function term(): BelongsTo
    {
        return $this->belongsTo(Fase2FinanceTerm::class, 'term_id');
    }
    
    /**
     * Relasi ke Submission (Laporan yang masuk)
     */
    public function submissions()
    {
        return $this->hasMany(Fase2ReportSubmission::class, 'report_template_id');
    }
}