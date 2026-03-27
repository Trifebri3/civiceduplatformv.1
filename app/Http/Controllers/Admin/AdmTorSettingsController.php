<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fase2TorTemplate;
use Illuminate\Http\Request;

class AdmTorSettingsController extends Controller
{
    /**
     * Update Timeline dan Access Control secara spesifik
     */
    public function updateTimeline(Request $request, $id)
    {
        $template = Fase2TorTemplate::findOrFail($id);

        $request->validate([
            'start_at' => 'nullable|date',
            'end_at' => 'nullable|date|after_or_equal:start_at',
            'max_attempts' => 'required|integer|min:1',
        ]);

        // Logic Checkbox: Jika tidak dicentang, request tidak mengirim data, maka kita set 0
        $template->update([
            'start_at' => $request->start_at,
            'end_at' => $request->end_at,
            'max_attempts' => $request->max_attempts,
            'allow_revision' => $request->has('allow_revision') ? true : false,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return back()->with('success', 'Konfigurasi Timeline Berhasil Diperbarui!');
    }

    /**
     * Shortcut untuk Mengaktifkan/Nonaktifkan TOR dengan satu klik
     */
    public function toggleStatus($id)
    {
        $template = Fase2TorTemplate::findOrFail($id);
        $template->update(['is_active' => !$template->is_active]);

        $status = $template->is_active ? 'Diaktifkan' : 'Dinonaktifkan';
        return back()->with('success', "TOR berhasil $status!");
    }
}