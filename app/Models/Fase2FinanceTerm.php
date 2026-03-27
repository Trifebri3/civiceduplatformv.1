<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fase2FinanceTerm extends Model
{
    protected $fillable = [
        'tor_template_id', 'title', 'order', 'rab_config', 
        'start_at', 'end_at', 'is_active'
    ];

    protected $casts = [
        'rab_config' => 'array', // Otomatis jadi Array
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function torTemplate(): BelongsTo
    {
        return $this->belongsTo(Fase2TorTemplate::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Fase2FinanceSubmission::class, 'term_id');
    }
}