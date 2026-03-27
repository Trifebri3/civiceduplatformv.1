<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PertanyaanAwal;
use App\Models\JawabanAwal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ScreeningController extends Controller
{
    /**
     * Menampilkan daftar pertanyaan screening
     */
    public function index()
    {
        // Pastikan user belum pernah menjawab
        if (Auth::user()->has_answered_screening) {
            return redirect()->route('dashboard');
        }

        // Ambil pertanyaan aktif beserta opsinya (Eager Loading)
        $pertanyaans = PertanyaanAwal::with('opsi')
                        ->where('is_active', true)
                        ->orderBy('urutan', 'asc')
                        ->get();

        return view('user.screening.index', compact('pertanyaans'));
    }

    /**
     * Menyimpan jawaban user
     */
    public function store(Request $request)
    {
        // Validasi dasar
        $request->validate([
            'jawaban' => 'nullable|array', // Untuk input teks
            'opsi'    => 'nullable|array',  // Untuk input radio/checkbox
        ]);

        try {
            DB::beginTransaction();

            $user = Auth::user();
            
            // Ambil semua ID pertanyaan yang aktif untuk loop
            $pertanyaanIds = PertanyaanAwal::where('is_active', true)->pluck('id');

            foreach ($pertanyaanIds as $id) {
                // Ambil jawaban teks jika ada
                $textAnswer = isset($request->jawaban[$id]) ? $request->jawaban[$id] : null;
                
                // Ambil opsi_id (bisa berupa ID tunggal atau Array ID)
                $optionAnswer = isset($request->opsi[$id]) ? $request->opsi[$id] : null;

                // Jika tidak ada jawaban sama sekali untuk ID ini, lewati (atau beri validasi required)
                if (!$textAnswer && !$optionAnswer) continue;

                // Simpan ke database
                JawabanAwal::create([
                    'user_id'       => $user->id,
                    'pertanyaan_id' => $id,
                    'opsi_id'       => $optionAnswer, // Model akan otomatis handle array ke JSON
                    'jawaban'       => $textAnswer,
                ]);
            }

            // Tandai user sudah menjawab
            $user->update([
                'has_answered_screening' => true
            ]);

            DB::commit();
            
            return redirect()->route('dashboard')->with('success', 'Terima kasih, data screening Anda telah tersimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
}