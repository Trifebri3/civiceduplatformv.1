<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fase2FinanceSubmission extends Model
{
    protected $fillable = [
        'term_id', 'user_id', 'rab_data', 
        'total_requested', 'status', 'admin_note', 'submitted_at'
    ];

    protected $casts = [
        'rab_data' => 'array', // Memudahkan manipulasi data RAB
        'submitted_at' => 'datetime',
    ];

    public function term() {
        return $this->belongsTo(Fase2FinanceTerm::class, 'term_id');
    }

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function report() {
        return $this->hasOne(Fase2ReportSubmission::class, 'finance_submission_id');
    }
}