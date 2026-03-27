<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Fase2TorTemplate;
use App\Models\Fase2TorSubmission; // Asumsi nama model jawaban
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Fase2TorProgress; // <--- TAMBAHKAN INI


class AdmTorMonitoringController extends Controller
{
    // 1. Menampilkan daftar peserta yang mengikuti TOR tertentu
    public function index($templateId)
    {
        $template = Fase2TorTemplate::with('program')->findOrFail($templateId);

        // Mengambil user yang memiliki setidaknya satu submission di template ini
        // Kita grouping berdasarkan User agar muncul sebagai daftar nama peserta
        $participants = User::whereHas('torSubmissions', function($q) use ($templateId) {
            $q->whereHas('section', function($sq) use ($templateId) {
                $sq->where('template_id', $templateId);
            });
        })
        ->withCount(['torSubmissions as total_answered' => function($q) use ($templateId) {
            $q->whereHas('section', function($sq) use ($templateId) {
                $sq->where('template_id', $templateId);
            });
        }])
        ->get();

        return view('admin.fase2.tor.monitoring.index', compact('template', 'participants'));
    }

    // 2. Melihat detail jawaban per User
public function show($templateId, $userId)
{
    $template = Fase2TorTemplate::with('sections')->findOrFail($templateId);
    $user = User::findOrFail($userId);

    // AMBIL DATA PROGRESS USER (Penyebab Error Jika Tidak Ada)
    $progress = Fase2TorProgress::where('template_id', $templateId)
                ->where('user_id', $userId)
                ->first(); // Jangan pakai firstOrFail agar tidak error 404 jika user belum submit sama sekali

    $submissions = Fase2TorSubmission::where('user_id', $userId)
                ->whereIn('section_id', $template->sections->pluck('id'))
                ->get()
                ->keyBy('section_id');

    // Pastikan $progress masuk ke compact
    return view('admin.fase2.tor.monitoring.show', compact('template', 'user', 'submissions', 'progress'));
}





    // Update Status (Approve / Revision)
public function updateStatus(Request $request, $templateId, $userId)
{
    $progress = Fase2TorProgress::where('template_id', $templateId)
                ->where('user_id', $userId)
                ->firstOrFail();

    $progress->update([
        'status' => $request->status, // 'approved' atau 'revision_required'
        'admin_note' => $request->admin_note,
        'updated_at' => now()
    ]);

    return redirect()->back()->with('success', 'Status berhasil diperbarui!');
}

// Reset / Re-Open agar User bisa edit lagi
public function resetAttempt($templateId, $userId)
{
    $progress = Fase2TorProgress::where('template_id', $templateId)
                ->where('user_id', $userId)
                ->firstOrFail();

    $progress->update([
        'status' => 're-opened', // Status baru
        'attempt_count' => 0,    // Reset hitungan agar user bisa kirim ulang
    ]);

    return redirect()->back()->with('success', 'Akses user telah dibuka kembali!');
}





    public function generatePDF($templateId, $userId, Request $request)
{
    $user = User::findOrFail($userId);
    $template = Fase2TorTemplate::with(['sections', 'program'])->findOrFail($templateId);
    $submissions = Fase2TorSubmission::where('user_id', $userId)
        ->whereIn('section_id', $template->sections->pluck('id'))
        ->get()
        ->keyBy('section_id');

    $pdf = Pdf::loadView('admin.fase2.tor.monitoring.pdf_template', compact('user', 'template', 'submissions'));

    // Jika ada parameter ?download=1, maka file akan didownload
    if ($request->has('download')) {
        return $pdf->download("TOR_{$user->name}_{$template->title}.pdf");
    }

    // Default adalah Preview (Stream di browser)
    return $pdf->stream();
}
}