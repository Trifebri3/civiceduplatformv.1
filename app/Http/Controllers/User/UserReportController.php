<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Fase2FinanceSubmission;
use App\Models\Fase2ReportSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserReportController extends Controller
{
    public function create($finance_id)
    {
        // Pastikan finance submission tersebut milik user yang sedang login dan sudah approved
        $finance = Fase2FinanceSubmission::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->findOrFail($finance_id);

        return view('user.fase2.report.create', compact('finance'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'finance_submission_id' => 'required|exists:fase2_finance_submissions,id',
            'content_data' => 'required|string',
            'file_path' => 'required|file|mimes:pdf,jpg,png|max:5120', // Max 5MB
            'external_link' => 'nullable|url',
        ]);

        $path = $request->file('file_path')->store('reports', 'public');

        Fase2ReportSubmission::create([
            'report_template_id' => 1, // Sesuaikan dengan logic template kamu
            'user_id' => Auth::id(),
            'finance_submission_id' => $request->finance_submission_id,
            'content_data' => $request->content_data,
            'file_path' => $path,
            'external_link' => $request->external_link,
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return redirect()->route('user.fase2.finance.index', $request->tor_template_id)
            ->with('success', 'Laporan berhasil dikirim! Menunggu verifikasi admin.');
    }
}