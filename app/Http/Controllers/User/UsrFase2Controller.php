<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ProgramInvitation;
use App\Models\Fase2TorTemplate; // Pastikan model ini di-import
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class UsrFase2Controller extends Controller
{
    /**
     * Menampilkan Dashboard Utama Fase 2 User
     */
    public function dashboard()
    {
        $userId = Auth::id();

        // Ambil TOR yang sudah di-"accept" undangannya oleh user ini
        // Asumsi: Ada relasi antara Invitation dan TorTemplate
        $availableTors = Fase2TorTemplate::whereHas('invitations', function($q) use ($userId) {
            $q->where('user_id', $userId)->where('status', 'accepted');
        })
        ->where('is_active', true)
        ->get();

        return view('user.fase2.dashboard', compact('availableTors'));
    }

    /**
     * Proses User menerima undangan Fase 2 (Buka Gembok)
     */
    public function acceptInvitation($id)
    {
        $invitation = ProgramInvitation::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($invitation->status === 'accepted') {
            return redirect()->route('user.fase2.dashboard')->with('info', 'Akses sudah aktif.');
        }

        try {
            $invitation->update([
                'status' => 'accepted',
                'opened_at' => Carbon::now(),
            ]);

            return redirect()->route('user.fase2.dashboard')
                ->with('success', 'Gembok Fase 2 terbuka! Silahkan mulai pengisian.');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal membuka akses.');
        }
    }
}