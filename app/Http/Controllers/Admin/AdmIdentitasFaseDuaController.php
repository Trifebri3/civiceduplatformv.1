<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Fase2Identity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdmIdentitasFaseDuaController extends Controller
{
    /**
     * READ: Menampilkan daftar program yang sudah memiliki Identitas Fase 2
     */
public function index() // Hapus $programId dari sini
{
    // Kita ambil semua identitas yang sudah terdaftar
    $identities = Fase2Identity::with('program')->latest()->paginate(10);
    return view('admin_program.fase2manage.index', compact('identities'));
}

    /**
     * CREATE: Pilih program yang BELUM punya Identitas Fase 2
     */
    public function create()
    {
        // Ambil program yang belum terdaftar di tabel fase2_identities
        $availablePrograms = Program::whereDoesntHave('fase2Identity')->get();
        return view('admin_program.fase2manage.create', compact('availablePrograms'));
    }

    /**
     * STORE: Inisialisasi data Identitas Fase 2 pertama kali
     */
    public function store(Request $request)
    {
        $request->validate([
            'program_id' => 'required|exists:programs,id|unique:fase2_identities,program_id',
            'judul_fase' => 'required|string|max:255',
        ]);

        $identity = Fase2Identity::create([
            'program_id' => $request->program_id,
            'judul_fase' => $request->judul_fase,
            'timeline_data' => [],
            'agenda_penting' => [],
            'is_active' => false
        ]);

        return redirect()->route('admin.fase2.edit', $identity->id)
                         ->with('success', 'Identitas Induk berhasil dibuat. Silakan lengkapi detailnya.');
    }

    /**
     * EDIT: Form lengkap untuk update visual (Banner, Timeline, Agenda)
     */
    public function edit($id)
    {
        $identity = Fase2Identity::with('program')->findOrFail($id);
        return view('admin_program.fase2manage.edit', compact('identity'));
    }

    /**
     * UPDATE: Proses update data identitas
     */
 // app/Http/Controllers/Admin/AdmIdentitasFaseDuaController.php

// app/Http/Controllers/Admin/AdmIdentitasFaseDuaController.php

public function update(Request $request, $id)
{
    $identity = Fase2Identity::findOrFail($id);

    $request->validate([
        'banner' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'judul_fase' => 'required|string|max:255',
    ]);

    // Ambil semua input kecuali field dinamis (akan kita olah manual)
    $data = $request->except(['banner', 't_start', 't_end', 't_event', 't_desc', 'agenda_item']);

    // Handle Banner
    if ($request->hasFile('banner')) {
        if ($identity->banner_path) {
            Storage::delete('public/' . $identity->banner_path);
        }
        $data['banner_path'] = $request->file('banner')->store('fase2/banners', 'public');
    }

    // LOGIKA TIMELINE BARU (Rentang Waktu + Deskripsi)
    $timeline = [];
    if ($request->has('t_event')) {
        foreach ($request->t_event as $key => $val) {
            if ($val) { // Simpan jika nama event ada
                $timeline[] = [
                    'start' => $request->t_start[$key] ?? null,
                    'end'   => $request->t_end[$key] ?? null,
                    'event' => $val,
                    'desc'  => $request->t_desc[$key] ?? '',
                ];
            }
        }
    }
    $data['timeline_data'] = $timeline;

    // Agenda JSON Logic (Sederhana: List Item)
    $agenda = [];
    if ($request->has('agenda_item')) {
        $agenda = array_values(array_filter($request->agenda_item));
    }
    $data['agenda_penting'] = $agenda;

    $identity->update($data);

    return back()->with('success', 'Data Identitas Induk berhasil diperbarui.');
}

    /**
     * DELETE: Hapus total data identitas master
     */
    public function destroy($id)
    {
        $identity = Fase2Identity::findOrFail($id);
        
        if ($identity->banner_path) {
            Storage::delete('public/' . $identity->banner_path);
        }

        $identity->delete();

        return redirect()->route('admin.fase2.index')->with('success', 'Data Master berhasil dihapus.');
    }

    /**
     * TOGGLE: Switch status aktif (visibilitas)
     */
    public function toggleStatus($id)
    {
        $identity = Fase2Identity::findOrFail($id);
        $identity->update(['is_active' => !$identity->is_active]);

        return back()->with('success', 'Status visibilitas dashboard berhasil diubah.');
    }
}