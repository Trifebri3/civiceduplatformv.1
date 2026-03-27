<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fase2ReportSubmission extends Model
{
    protected $fillable = [
        'report_template_id', 'user_id', 'finance_submission_id',
        'content_data', 'external_link', 'file_path', 
        'status', 'admin_feedback', 'submitted_at'
    ];

    protected $casts = [
        'content_data' => 'array',
        'submitted_at' => 'datetime',
    ];

    public function template() {
        return $this->belongsTo(Fase2ReportTemplate::class, 'report_template_id');
    }

    public function financeSubmission() {
        return $this->belongsTo(Fase2FinanceSubmission::class, 'finance_submission_id');
    }
}