<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\ProgramRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UsrProgramController extends Controller
{
    /**
     * Menampilkan daftar program yang tersedia untuk User
     */
    public function index()
    {
        $programs = Program::where('is_active', true)
            ->orderBy('pendaftaran_buka', 'desc')
            ->get();

        return view('user.program.index', compact('programs'));
    }

    /**
     * Proses pendaftaran program
     */
    public function register(Request $request, $id)
    {
        $program = Program::findOrFail($id);
        $user = Auth::user();
        $now = Carbon::now();

        // 1. Validasi: Apakah program aktif?
        if (!$program->is_active) {
            return back()->with('error', 'Maaf, program ini sedang tidak aktif.');
        }

        // 2. Validasi: Apakah periode pendaftaran sudah buka?
        if ($now->lt($program->pendaftaran_buka)) {
            return back()->with('info', 'Pendaftaran belum dibuka. Silahkan cek kembali pada ' . $program->pendaftaran_buka->format('d M Y H:i'));
        }

        // 3. Validasi: Apakah periode pendaftaran sudah tutup?
        if ($now->gt($program->pendaftaran_tutup)) {
            return back()->with('error', 'Maaf, periode pendaftaran untuk program ini telah berakhir.');
        }

        // 4. Validasi: Apakah user sudah terdaftar di program ini?
        $alreadyRegistered = ProgramRegistration::where('user_id', $user->id)
            ->where('program_id', $program->id)
            ->exists();

        if ($alreadyRegistered) {
            return back()->with('warning', 'Anda sudah terdaftar dalam program ini.');
        }

        // 5. Validasi: Token (Jika jenis akses adalah token)
        if ($program->jenis_akses === 'token') {
            $request->validate([
                'token' => 'required|string',
            ], [
                'token.required' => 'Program ini memerlukan token pendaftaran.'
            ]);

            if ($request->token !== $program->token) {
                return back()->with('error', 'Token yang Anda masukkan tidak valid.');
            }
        }

        // 6. Eksekusi Pendaftaran
        try {
ProgramRegistration::create([
    'user_id'       => $user->id,
    'program_id'    => $program->id,
    'nomor_induk'   => $user->nomor_induk ?? 'REG-' . time(), // Beri fallback jika null
    'status'        => 'aktif',
    'registered_at' => now(),
]);

            return redirect()->route('user.program.index')
                ->with('success', 'Selamat! Anda berhasil mendaftar di program ' . $program->nama_program);

} catch (\Exception $e) {
    // Kembalikan error asli agar kita tahu kolom mana yang bermasalah
    return back()->with('error', ' ada kesalah pada sistem ');
}
    }




public function myPrograms()
{
    $registrations = ProgramRegistration::with('program')
        ->where('user_id', auth()->id())
        ->orderBy('registered_at', 'desc')
        ->get();

    return view('user.program.my_programs', compact('registrations'));
}
}