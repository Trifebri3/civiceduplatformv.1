<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fase2ReportTemplate;
use App\Models\Fase2ReportSubmission;
use App\Models\Fase2FinanceTerm; // Pastikan diimport
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminReportController extends Controller
{
public function index()
{
    // Ambil data yang diperlukan
    $templates = \App\Models\Fase2ReportTemplate::all();
    $reports = \App\Models\Fase2ReportSubmission::with(['user', 'financeSubmission.term'])->get();

    // PASTI-KAN INI SESUAI DENGAN FOLDER KAMU
    // Jika folder kamu: resources/views/Admin/Fase2/report/index.blade.php
    // Maka kodenya:
    return view('Admin.Fase2.report.index', compact('templates', 'reports'));
}

    public function updateConfig(Request $request, $id)
    {
        $template = Fase2ReportTemplate::findOrFail($id);

        // Tambahkan validasi minimal
        $request->validate([
            'report_type' => 'required',
            'description' => 'nullable|string'
        ]);

        $template->update([
            'is_form_required' => $request->has('is_form_required'),
            'is_file_required' => $request->has('is_file_required'),
            'is_link_required' => $request->has('is_link_required'),
            'description'      => $request->description,
            'report_type'      => $request->report_type,
        ]);

        return back()->with('success', 'Konfigurasi Fitur Laporan Berhasil Diperbarui!');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input lebih ketat
        $request->validate([
            'term_id'     => 'required|exists:fase2_finance_terms,id',
            'title'       => 'required|string|max:255',
            'report_type' => 'required|string',
            'description' => 'nullable|string',
        ]);

        // 2. Susun Struktur Form Dinamis
        $formStructure = [];
        if ($request->has('field_labels')) {
            foreach ($request->field_labels as $key => $label) {
                if (!empty($label)) {
                    $formStructure[] = [
                        'label' => $label,
                        'type'  => $request->field_types[$key] ?? 'text',
                        // Gunakan helper Str::slug untuk name agar konsisten
                        'name'  => Str::slug($label, '_') 
                    ];
                }
            }
        }

        // 3. Simpan (Pakai Eloquent agar casts di model jalan)
        $newTemplate = new Fase2ReportTemplate();
        $newTemplate->term_id          = $request->term_id;
        $newTemplate->title            = $request->title;
        $newTemplate->report_type      = $request->report_type;
        $newTemplate->description      = $request->description;
        $newTemplate->is_form_required = $request->has('is_form_required');
        $newTemplate->is_file_required = $request->has('is_file_required');
        $newTemplate->is_link_required = $request->has('is_link_required');
        $newTemplate->form_structure   = $formStructure; // Pastikan model sudah casting ke array
        $newTemplate->save();

        return redirect()->route('admin.fase2.report.index')
                         ->with('success', 'Template Laporan Berhasil Dibuat!');
    }

    public function create()
    {
        $terms = Fase2FinanceTerm::all();
        return view('admin.fase2.report.template.create', compact('terms'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,revision_required,rejected',
            'admin_feedback' => 'required|string|min:5',
        ]);

        $report = Fase2ReportSubmission::findOrFail($id);
        
        $report->update([
            'status' => $request->status,
            'admin_feedback' => $request->admin_feedback,
        ]);
        
        return redirect()->route('admin.fase2.report.index')
            ->with('success', 'Feedback berhasil dikirim.');
    }

    public function editTemplate($id)
    {
        $template = Fase2ReportTemplate::findOrFail($id);
        $terms = Fase2FinanceTerm::all();
        return view('admin.fase2.report.template.edit', compact('template', 'terms'));
    }
}