<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Program;
use App\Models\ProgramInvitation;
use App\Mail\ProgramRegistrationfase2Mail; // Import Mail Class Baru
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail; // Import Facade Mail

class AdmFase2Controller extends Controller
{
    /**
     * Menampilkan halaman pemilihan user untuk Fase 2
     */
public function index($programId)
{
    $program = Program::findOrFail($programId);

    // Kiri: Calon yang bisa diundang (Paginated 10 orang)
    $eligibleUsers = User::whereHas('registrations', function($q) use ($programId) {
        $q->where('program_id', $programId)->where('status', 'aktif');
    })
    ->whereDoesntHave('invitations', function($q) use ($programId) {
        $q->where('program_id', $programId);
    })
    ->orderBy('name', 'asc')
    ->paginate(10, ['*'], 'eligible_page'); // Nama parameter page agar tidak tabrakan

    // Kanan: Yang sudah diundang (Paginated 10 orang)
    $invitedUsers = ProgramInvitation::with('user')
        ->where('program_id', $programId)
        ->orderBy('created_at', 'desc')
        ->paginate(10, ['*'], 'invited_page');

    return view('admin.fase2.index', compact('program', 'eligibleUsers', 'invitedUsers'));
}

    /**
     * Proses mengirim undangan ke banyak user sekaligus (Bulk) + Email
     */
    public function sendInvitation(Request $request, $programId)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $program = Program::findOrFail($programId);

        try {
            DB::beginTransaction();

            foreach ($request->user_ids as $userId) {
                $user = User::find($userId);

                // 1. Simpan data undangan ke Database
                ProgramInvitation::create([
                    'user_id'    => $userId,
                    'program_id' => $programId,
                    'status'     => 'pending', // Default gembok terkunci
                    'invited_at' => now(),
                ]);

                // 2. Kirim Email Otomatis
                // Karena Mail Class kita implements ShouldQueue, ini akan masuk antrean (Background)
                Mail::to($user->email)->send(new ProgramRegistrationfase2Mail($user, $program));
            }

            DB::commit();
            return back()->with('success', count($request->user_ids) . ' User berhasil diundang dan email notifikasi telah dikirim.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses: ' . $e->getMessage());
        }
    }

    /**
     * Batalkan undangan jika salah pilih
     */
    public function revokeInvitation($id)
    {
        $invitation = ProgramInvitation::findOrFail($id);
        $invitation->delete();

        return back()->with('success', 'Akses undangan berhasil ditarik kembali.');
    }

    /**
 * Admin membuka gembok secara paksa (One Klik)
 */
public function unlockAccess($id)
{
    $invitation = ProgramInvitation::findOrFail($id);
    
    $invitation->update([
        'status' => 'accepted',
        'opened_at' => now(), // Catat waktu dibuka oleh admin
    ]);

    return back()->with('success', 'Akses Fase 2 untuk ' . $invitation->user->name . ' telah dibuka secara manual.');
}


}