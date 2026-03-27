<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fase2TorProgress extends Model
{
    protected $table = 'fase2_tor_progress';
    
    protected $fillable = [
        'user_id', 
        'template_id', 
        'attempt_count', 
        'status', 
        'admin_note', 
        'submitted_at', 
        'reviewed_at'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function template() {
        return $this->belongsTo(Fase2TorTemplate::class, 'template_id');
    }
}