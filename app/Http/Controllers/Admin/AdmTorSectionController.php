<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fase2TorTemplate;
use App\Models\Fase2TorSection;
use Illuminate\Http\Request;

class AdmTorSectionController extends Controller
{
    // List semua section dalam satu template
    public function index($templateId)
    {
        $template = Fase2TorTemplate::with('sections')->findOrFail($templateId);
        return view('admin.fase2.tor.sections.index', compact('template'));
    }

    public function store(Request $request, $templateId)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required|in:text,textarea,image,table,list',
            'instruction' => 'required',
        ]);

        Fase2TorSection::create([
            'template_id' => $templateId,
            'title' => $request->title,
            'type' => $request->type,
            'instruction' => $request->instruction,
            'example' => $request->example,
            'order' => $request->order ?? 0,
            // Jika tipe tabel, kita bisa simpan nama kolom di config
            'config' => $request->type == 'table' ? ['columns' => explode(',', $request->columns)] : null,
        ]);

        return back()->with('success', 'Komponen Form berhasil ditambahkan!');
    }

public function destroy($id)
{
    $section = Fase2TorSection::findOrFail($id);
    $section->delete();

    return back()->with('success', 'Komponen berhasil dihapus!');
}
}