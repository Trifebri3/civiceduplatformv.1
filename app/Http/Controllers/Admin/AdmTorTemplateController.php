<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Fase2TorTemplate;
use Illuminate\Http\Request;

class AdmTorTemplateController extends Controller
{
    public function index()
    {
        $templates = Fase2TorTemplate::with('program')->latest()->get();
        return view('admin.fase2.tor.index', compact('templates'));
    }

    public function create()
    {
        $programs = Program::all();
        return view('admin.fase2.tor.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'program_id'    => 'required|exists:programs,id',
            'title'         => 'required|string|max:255',
            'start_at'      => 'nullable|date',
            'end_at'        => 'nullable|date|after_or_equal:start_at',
            'max_attempts'  => 'required|integer|min:1',
        ]);

        $data = $request->all();
        // Handle checkbox manual
        $data['allow_revision'] = $request->has('allow_revision') ? 1 : 0;
        $data['is_active']      = $request->has('is_active') ? 1 : 0;

        Fase2TorTemplate::create($data);

        return redirect()->route('admin.fase2.tor.index')->with('success', 'Template TOR & Timeline berhasil dibuat!');
    }

    public function edit($id)
    {
        $template = Fase2TorTemplate::findOrFail($id);
        $programs = Program::all();
        return view('admin.fase2.tor.edit', compact('template', 'programs'));
    }

    public function update(Request $request, $id)
    {
        $template = Fase2TorTemplate::findOrFail($id);

        $request->validate([
            'program_id'    => 'required|exists:programs,id',
            'title'         => 'required|string|max:255',
            'start_at'      => 'nullable|date',
            'end_at'        => 'nullable|date|after_or_equal:start_at',
            'max_attempts'  => 'required|integer|min:1',
        ]);

        $data = $request->all();
        // Handle checkbox manual agar tidak tertinggal saat update
        $data['allow_revision'] = $request->has('allow_revision') ? 1 : 0;
        $data['is_active']      = $request->has('is_active') ? 1 : 0;

        $template->update($data);

        return redirect()->route('admin.fase2.tor.index')->with('success', 'Template & Konfigurasi Timeline diperbarui!');
    }

    public function destroy($id)
    {
        // Menghapus template otomatis menghapus section di dalamnya (jika pakai cascade on delete)
        Fase2TorTemplate::findOrFail($id)->delete();
        return back()->with('success', 'Template dihapus!');
    }
}