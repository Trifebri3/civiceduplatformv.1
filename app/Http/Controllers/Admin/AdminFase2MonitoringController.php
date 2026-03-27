<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fase2FinanceSubmission;
use App\Models\Fase2FinanceTerm;        // Model Termin sesuai gambar
use App\Models\Fase2ReportSubmission;
use App\Models\Fase2ReportTemplate;    // Model Template sesuai gambar
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminFase2MonitoringController extends Controller
{
    /**
     * DASHBOARD UTAMA MONITORING LAPORAN
     * Menampilkan Card Aturan & Tabel Antrean Laporan
     */
    public function reportIndex()
    {
        // Ambil data template (Eager Load 'term' agar tidak error di Blade)
        $templates = Fase2ReportTemplate::with('term')->get();

        // Ambil data kiriman laporan dari user
        $reports = Fase2ReportSubmission::with(['user', 'template', 'financeSubmission.term'])
            ->latest()
            ->paginate(20);
            
        return view('Admin.Fase2.report.index', compact('templates', 'reports'));
    }

    /**
     * UPDATE CEPAT ATURAN (Toggle Checkbox di Card)
     */
    public function updateConfig(Request $request, $id)
    {
        $template = Fase2ReportTemplate::findOrFail($id);

        $template->update([
            'is_form_required' => $request->has('is_form_required'),
            'is_file_required' => $request->has('is_file_required'),
            'is_link_required' => $request->has('is_link_required'),
        ]);

        return back()->with('success', 'Aturan laporan berhasil diperbarui!');
    }

    /**
     * FORM BUAT TEMPLATE BARU
     */
    public function templateCreate()
    {
        $terms = Fase2FinanceTerm::all(); 
        return view('Admin.Fase2.report.create', compact('terms'));
    }

    /**
     * FORM EDIT TEMPLATE
     */
    public function templateEdit($id)
    {
        $template = Fase2ReportTemplate::findOrFail($id);
        $terms = Fase2FinanceTerm::all();
        return view('Admin.Fase2.report.edit', compact('template', 'terms'));
    }

    /**
     * VERIFIKASI/REVIEW LAPORAN (ACC DARI MODAL)
     */
    public function reportVerify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,revision_required,rejected',
            'admin_feedback' => 'nullable|string'
        ]);

        $report = Fase2ReportSubmission::findOrFail($id);
        
        $report->update([
            'status' => $request->status,
            'admin_feedback' => $request->admin_feedback,
            'verified_at' => now(),
            'verified_by' => auth()->id(),
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui!');
    }

    /**
     * MONITORING KEUANGAN (FINANCE)
     */
    public function financeIndex()
    {
        $submissions = Fase2FinanceSubmission::with(['user', 'term'])
            ->latest()
            ->paginate(20);
            
        return view('Admin.Fase2.finance.index', compact('submissions'));
    }

    public function financeShow($id)
    {
        $submission = Fase2FinanceSubmission::with(['user', 'term'])->findOrFail($id);
        return view('Admin.Fase2.finance.show', compact('submission'));
    }

    public function financeUpdate(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,revision_required,rejected',
            'amount_approved' => 'required_if:status,approved|numeric|min:0',
            'admin_note' => 'required_if:status,revision_required,rejected|nullable|string'
        ]);

        $submission = Fase2FinanceSubmission::findOrFail($id);
        $submission->update([
            'status' => $request->status,
            'amount_approved' => $request->status === 'approved' ? $request->amount_approved : $submission->amount_approved,
            'admin_note' => $request->admin_note,
            'processed_at' => now(),
            'processed_by' => auth()->id()
        ]);

        return redirect()->back()->with('success', 'Status Keuangan diperbarui!');
    }
}