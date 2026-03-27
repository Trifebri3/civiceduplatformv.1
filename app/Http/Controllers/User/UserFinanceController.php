<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Fase2FinanceTerm;
use App\Models\Fase2FinanceSubmission;
use App\Models\Fase2ReportSubmission;
use App\Models\Fase2TorProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserFinanceController extends Controller
{
    /**
     * Menampilkan daftar termin yang tersedia untuk user
     */
    public function index($torId)
    {
        $userId = Auth::id();
        
        // 1. Cek apakah TOR sudah di-approve
        $torStatus = Fase2TorProgress::where('user_id', $userId)
            ->where('template_id', $torId)
            ->first();

        if (!$torStatus || $torStatus->status !== 'approved') {
            return redirect()->route('user.fase2.tor.index')
                ->with('error', 'Anda harus menyelesaikan TOR dan mendapatkan persetujuan sebelum mengajukan dana.');
        }

        $terms = Fase2FinanceTerm::where('tor_template_id', $torId)
            ->where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();

        // Ambil semua pengajuan user untuk termin-termin ini
        $userSubmissions = Fase2FinanceSubmission::where('user_id', $userId)
            ->whereIn('term_id', $terms->pluck('id'))
            ->get()
            ->keyBy('term_id');

        return view('user.fase2.finance.index', compact('terms', 'userSubmissions', 'torId'));
    }

    /**
     * Form Pengajuan Dana
     */
    public function create($termId)
    {
        $userId = Auth::id();
        $term = Fase2FinanceTerm::findOrFail($termId);

        // 2. Cek urutan termin (Sequential Lock)
        if ($term->order > 1) {
            $prevTerm = Fase2FinanceTerm::where('tor_template_id', $term->tor_template_id)
                ->where('order', $term->order - 1)
                ->first();

            if ($prevTerm) {
                $reportApproved = Fase2ReportSubmission::where('user_id', $userId)
                    ->whereHas('financeSubmission', function($q) use ($prevTerm) {
                        $q->where('term_id', $prevTerm->id);
                    })
                    ->where('status', 'approved')
                    ->exists();

                if (!$reportApproved) {
                    return back()->with('error', 'Selesaikan dan pastikan Laporan ' . $prevTerm->title . ' disetujui sebelum lanjut.');
                }
            }
        }

        // Cek jika sudah ada pengajuan (Redirect ke edit jika masih draft/revisi)
        $existing = Fase2FinanceSubmission::where('user_id', $userId)->where('term_id', $termId)->first();
        if ($existing && $existing->status !== 'revision_required') {
             return redirect()->route('user.fase2.finance.show', $existing->id);
        }

        return view('user.fase2.finance.create', compact('term'));
    }

    /**
     * Simpan Pengajuan Dana dengan Validasi JSON
     */
 public function store(Request $request, $termId)
{
    $term = Fase2FinanceTerm::findOrFail($termId);
    $userId = Auth::id();

    // 1. Validasi Dasar
    $request->validate([
        'rab' => 'required|array',
        'rab.*.item' => 'required|string',
        'rab.*.qty' => 'required|integer|min:1',
        'rab.*.amount' => 'required|numeric|min:0',
    ]);

    $finalRab = [];
    $totalRequested = 0;

    // 2. Logika Penentuan Sumber Data
    // Jika Admin setting rab_config, kita pakai itu sebagai acuan.
    // Jika NULL/Kosong, kita bebaskan User (Custom Mode).
    $isCustomMode = empty($term->rab_config);

    if (!$isCustomMode) {
        // --- MODE KONFIGURASI (Strict) ---
        foreach ($term->rab_config as $index => $config) {
            $userInput = $request->rab[$index] ?? null;

            if (!$userInput) continue;

            $userQty = $userInput['qty'];
            $userAmount = $userInput['amount'];

            // Cek Limit Qty & Harga dari Admin
            if ($config['max_qty'] && $userQty > $config['max_qty']) {
                return back()->withErrors(["rab.$index.qty" => "Maksimal {$config['item']} adalah {$config['max_qty']}"]);
            }
            if ($config['max_amount'] && $userAmount > $config['max_amount']) {
                return back()->withErrors(["rab.$index.amount" => "Maksimal harga {$config['item']} adalah Rp" . number_format($config['max_amount'])]);
            }

            $subtotal = $userQty * $userAmount;
            $totalRequested += $subtotal;

            $finalRab[] = [
                'item' => $config['item'],
                'qty' => $userQty,
                'amount' => $userAmount,
                'subtotal' => $subtotal,
                'note' => $userInput['note'] ?? '-'
            ];
        }
    } else {
        // --- MODE CUSTOM (Bebas) ---
        foreach ($request->rab as $index => $row) {
            $subtotal = $row['qty'] * $row['amount'];
            $totalRequested += $subtotal;

            $finalRab[] = [
                'item' => $row['item'],
                'qty' => $row['qty'],
                'amount' => $row['amount'],
                'subtotal' => $subtotal,
                'note' => $row['note'] ?? '-'
            ];
        }
    }

    // 3. VALIDASI TOTAL ANGGARAN (PENTING)
    // Pastikan Admin punya kolom 'max_total_budget' di tabel fase2_finance_terms
    if ($term->max_total_budget && $totalRequested > $term->max_total_budget) {
        return back()->with('error', 'Total pengajuan (Rp ' . number_format($totalRequested) . ') melebihi batas maksimal termin ini (Rp ' . number_format($term->max_total_budget) . ')');
    }

    // 4. Simpan
    Fase2FinanceSubmission::updateOrCreate(
        ['user_id' => $userId, 'term_id' => $termId],
        [
            'rab_data' => $finalRab,
            'total_requested' => $totalRequested,
            'status' => 'pending',
            'submitted_at' => now()
        ]
    );

    return redirect()->route('user.fase2.finance.index', $term->tor_template_id)
        ->with('success', 'Pengajuan dana berhasil dikirim.');
}
/**
 * Menampilkan detail pengajuan dana dan catatan admin
 */
public function show($id)
{
    $userId = Auth::id();
    
    // Cari submission milik user ini, muat juga relasi term dan report-nya
    $submission = Fase2FinanceSubmission::with(['term.torTemplate', 'report'])
        ->where('user_id', $userId)
        ->findOrFail($id);

    return view('user.fase2.finance.show', compact('submission'));
}



}