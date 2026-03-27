<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class AdmProgramController extends Controller
{
    public function index()
    {
        $programs = Program::latest()->get();
        return view('admin_program.program.index', compact('programs'));
    }

    public function create()
    {
        return view('admin_program.program.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_program'      => 'required|string|max:255',
            'deskripsi'         => 'required',
            'jenis_akses'       => 'required|in:terbuka,token',
            'token'             => 'required_if:jenis_akses,token|nullable|string',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pendaftaran_buka'  => 'required|date',
            'pendaftaran_tutup' => 'required|date|after:pendaftaran_buka',
        ]);

        $data = $request->all();

        // --- Logika Timeline Custom ---
        $timeline = [];
        if ($request->has('timeline_label')) {
            foreach ($request->timeline_label as $key => $label) {
                if (!empty($label)) {
                    $timeline[] = [
                        'label' => $label,
                        'date'  => $request->timeline_date[$key] ?? null,
                    ];
                }
            }
        }
        $data['timeline'] = $timeline; // Disimpan sebagai JSON (pastikan di Model sudah di-cast array)

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('program-thumbnails', 'public');
        }

        Program::create($data);

        return redirect()->route('admin.program.index')->with('success', 'Program dan Timeline berhasil dibuat!');
    }

    public function edit(Program $program)
    {
        return view('admin_program.program.edit', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $request->validate([
            'nama_program'      => 'required|string|max:255',
            'deskripsi'         => 'required',
            'jenis_akses'       => 'required|in:terbuka,token',
            'token'             => 'required_if:jenis_akses,token|nullable|string',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'pendaftaran_buka'  => 'required|date',
            'pendaftaran_tutup' => 'required|date|after:pendaftaran_buka',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->nama_program);

        // --- Logika Timeline Custom Update ---
        $timeline = [];
        if ($request->has('timeline_label')) {
            foreach ($request->timeline_label as $key => $label) {
                if (!empty($label)) {
                    $timeline[] = [
                        'label' => $label,
                        'date'  => $request->timeline_date[$key] ?? null,
                    ];
                }
            }
        }
        $data['timeline'] = $timeline;

        if ($request->hasFile('thumbnail')) {
            if ($program->thumbnail) {
                Storage::disk('public')->delete($program->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('program-thumbnails', 'public');
        }

        $program->update($data);

        return redirect()->route('admin.program.index')->with('success', 'Data program berhasil diperbarui!');
    }

    public function destroy(Program $program)
    {
        if ($program->thumbnail) {
            Storage::disk('public')->delete($program->thumbnail);
        }
        
        $program->delete();

        return redirect()->route('admin.program.index')->with('success', 'Program berhasil dihapus!');
    }

    public function pendaftar($id)
    {
        $program = Program::with('registrations.user')->findOrFail($id);
        return view('admin_program.program.pendaftar', compact('program'));
    }

    public function exportPdf($id)
    {
        $program = Program::with('registrations.user')->findOrFail($id);
        $pdf = Pdf::loadView('admin_program.program.pdf_pendaftar', compact('program'))
                  ->setPaper('a4', 'portrait');

        return $pdf->download('Laporan_Pendaftar_' . $program->slug . '.pdf');
    }
}