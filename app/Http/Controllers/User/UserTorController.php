<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Fase2TorTemplate;
use App\Models\Fase2TorSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Fase2TorProgress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class UserTorController extends Controller
{
/**
     * Menampilkan daftar TOR yang tersedia untuk User
     */
    public function index()
    {
        $userId = Auth::id();

        // Ambil TOR yang programnya diikuti oleh User (lewat tabel undangan/invitations)
        $availableTors = Fase2TorTemplate::whereHas('program.invitations', function($q) use ($userId) {
                $q->where('user_id', $userId)->where('status', 'accepted');
            })
            ->where('is_active', true)
            ->with(['program', 'progress' => function($q) use ($userId) {
                // Eager Load progress spesifik milik user yang login saja
                $q->where('user_id', $userId);
            }])
            ->get();

        return view('user.fase2.tor.index', compact('availableTors'));
    }

    /**
     * Menampilkan Form Pengisian (Fill/Edit/Revision)
     */
    public function show($id)
    {
        $userId = Auth::id();
        
        // Load Template beserta Section-nya urut berdasarkan order
        $template = Fase2TorTemplate::with(['sections' => function($q) {
            $q->orderBy('order', 'asc');
        }])->findOrFail($id);

        // 1. Ambil data progress user untuk cek status
        $progress = Fase2TorProgress::where('user_id', $userId)
            ->where('template_id', $id)
            ->first();

        $status = $progress?->status ?? 'not_started';

        // 2. SERVER-SIDE GUARD: Cek Waktu
        // Jika belum mulai atau sudah lewat deadline
        if (now()->lt($template->start_at) || now()->gt($template->end_at)) {
            return redirect()->route('user.fase2.tor.index')
                ->with('error', 'Maaf, periode pengisian TOR ini sudah ditutup atau belum dimulai.');
        }

        // 3. SERVER-SIDE GUARD: Cek Status (Locking)
        // Jika sudah PENDING atau APPROVED, user tidak boleh masuk ke form (kecuali admin buka lewat re-opened/revision)
        if (in_array($status, ['pending', 'approved'])) {
            return redirect()->route('user.fase2.tor.index')
                ->with('error', 'Dokumen Anda sedang direview atau sudah disetujui, akses pengeditan ditutup.');
        }

        // 4. Ambil data jawaban yang sudah pernah diisi (agar muncul saat edit/revisi)
        $submissions = Fase2TorSubmission::where('user_id', $userId)
            ->whereIn('section_id', $template->sections->pluck('id'))
            ->get()
            ->keyBy('section_id');

        // 5. Kirim semua variabel ke view 'fill'
        return view('user.fase2.tor.fill', compact('template', 'submissions', 'progress'));
    }



public function store(Request $request, $id)
{
    $userId = Auth::id();
    
    try {
        DB::beginTransaction();

        foreach ($request->answers as $sectionId => $data) {
            $submission = Fase2TorSubmission::firstOrNew([
                'user_id' => $userId,
                'section_id' => $sectionId
            ]);

            // Handle Gambar (Upload terpisah)
            if ($request->hasFile("answers.$sectionId.file")) {
                $path = $request->file("answers.$sectionId.file")->store('tor_submissions', 'public');
                $submission->file_path = $path;
            }

            // Handle Konten (Tabel atau Teks)
            if (isset($data['table'])) {
                // PAKSA CONVERT KE JSON AGAR DB TIDAK ERROR
                $submission->content = $data['table']; 
            } elseif (isset($data['content'])) {
                $submission->content = $data['content'];
            }

            $submission->save();
        }

        // Update Progress
        Fase2TorProgress::updateOrCreate(
            ['user_id' => $userId, 'template_id' => $id],
            ['status' => 'pending', 'submitted_at' => now()]
        )->increment('attempt_count');

        DB::commit();
        return redirect()->route('user.fase2.tor.index')->with('success', 'Berhasil Simpan!');

    } catch (\Exception $e) {
        DB::rollBack();
        // LOG ERROR KE FILE AGAR BISA DIBACA
        \Log::error($e->getMessage());
        return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
    }
}



public function downloadPdf($id)
{
    $userId = Auth::id();
    $template = Fase2TorTemplate::with(['sections', 'program'])->findOrFail($id);
    $user = Auth::user();

    // Ambil jawaban user
    $submissions = Fase2TorSubmission::where('user_id', $userId)
        ->whereIn('section_id', $template->sections->pluck('id'))
        ->get()
        ->keyBy('section_id');

    // Ambil progress untuk cek status (Opsional: hanya boleh download jika sudah approved/pending)
    $progress = Fase2TorProgress::where('user_id', $userId)
        ->where('template_id', $id)
        ->first();

    $pdf = Pdf::loadView('admin.fase2.tor.monitoring.pdf_template', compact('template', 'user', 'submissions', 'progress'))
              ->setPaper('a4', 'portrait');

    // stream() untuk preview di browser, download() untuk langsung unduh
    return $pdf->stream('TOR_' . $user->name . '.pdf');
}
}