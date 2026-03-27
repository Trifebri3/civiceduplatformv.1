<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProgramInvitation;
use App\Models\Fase2Identity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Fase2UserController extends Controller
{
    /**
     * Menampilkan Dashboard Khusus Fase 2
     */
    public function index()
    {
        $isEligible = ProgramInvitation::where('user_id', auth()->id())
        ->whereIn('status', ['pending', 'accepted'])
        ->exists();

    if (!$isEligible) {
        // Jika bukan peserta, lempar ke halaman 403 atau balikkan ke dashboard utama
        abort(403, 'Maaf, Anda tidak memiliki akses ke Fase 2.');
    }
        $user = Auth::user();

        // 1. Cari undangan Fase 2 yang ditujukan untuk user ini
        // Kita ambil yang statusnya 'pending' atau 'accepted'
        $invitation = ProgramInvitation::with('program')
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'accepted'])
            ->first();

        // 2. Jika tidak ada undangan sama sekali, redirect atau tampilkan pesan kosong
        if (!$invitation) {
            return view('user.fase2.dashboard', ['invitation' => null]);
        }

        // 3. Ambil data Identitas Master (Banner, Timeline, dll) berdasarkan program_id
        $identity = Fase2Identity::where('program_id', $invitation->program_id)
            ->where('is_active', true) // Hanya yang sudah dipublish admin
            ->first();

        return view('user.fase2.dashboard', compact('invitation', 'identity'));
    }

    /**
     * Aksi klik tombol "Terima Undangan"
     */
    public function acceptInvitation($id)
    {
        $invitation = ProgramInvitation::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->findOrFail($id);

        $invitation->update([
            'status' => 'accepted',
            'opened_at' => now(), // Mencatat kapan user pertama kali buka dashboard
        ]);

        return back()->with('success', 'Selamat! Akses Fase 2 Anda telah diaktifkan secara resmi.');
    }
    
}