<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fase2FinanceTerm;
use App\Models\Fase2TorTemplate;
use Illuminate\Http\Request;

class AdmFinanceTermController extends Controller
{
    /**
     * Menampilkan daftar termin untuk satu TOR Template tertentu.
     */
    public function index($torId)
    {
        $template = Fase2TorTemplate::findOrFail($torId);
        $terms = Fase2FinanceTerm::where('tor_template_id', $torId)
                ->orderBy('order', 'asc')
                ->get();

        return view('admin.fase2.finance.term.index', compact('template', 'terms'));
    }

    /**
     * Menampilkan form untuk membuat termin baru.
     */
    public function create($torId)
    {
        $template = Fase2TorTemplate::findOrFail($torId);
        return view('admin.fase2.finance.term.create', compact('template'));
    }

    /**
     * Menyimpan data termin baru beserta konfigurasi RAB-nya.
     */
    public function store(Request $request, $torId)
    {
        $request->validate([
            'title'      => 'required|string|max:255',
            'order'      => 'required|integer',
            'start_at'   => 'required|date',
            'end_at'     => 'required|date|after:start_at',
            'items'      => 'nullable|array',
            'items.*.item'       => 'required|string',
            'items.*.max_qty'    => 'nullable|integer|min:0',
            'items.*.max_amount' => 'nullable|numeric|min:0',
        ]);

        $rabConfig = $this->mapRabConfig($request->items);

        Fase2FinanceTerm::create([
            'tor_template_id' => $torId,
            'title'           => $request->title,
            'order'           => $request->order,
            'start_at'        => $request->start_at,
            'end_at'          => $request->end_at,
            'rab_config'      => $rabConfig,
            'is_active'       => $request->has('is_active') ?: true,
        ]);

        return redirect()->route('admin.fase2.finance.term.index', $torId)
            ->with('success', 'Termin Pendanaan Berhasil Dibuat.');
    }

    /**
     * Menampilkan form edit untuk termin yang sudah ada.
     */
    public function edit($id)
    {
        $term = Fase2FinanceTerm::with('torTemplate')->findOrFail($id);
        return view('admin.fase2.finance.term.edit', compact('term'));
    }

    /**
     * Memperbarui data termin dan aturan RAB.
     */
    public function update(Request $request, $id)
    {
        $term = Fase2FinanceTerm::findOrFail($id);

        $request->validate([
            'title'      => 'required|string|max:255',
            'start_at'   => 'required|date',
            'end_at'     => 'required|date|after:start_at',
            'items'      => 'nullable|array',
            'items.*.item'       => 'required|string',
            'items.*.max_qty'    => 'nullable|integer|min:0',
            'items.*.max_amount' => 'nullable|numeric|min:0',
        ]);

        $rabConfig = $this->mapRabConfig($request->items);

        $term->update([
            'title'      => $request->title,
            'start_at'   => $request->start_at,
            'end_at'     => $request->end_at,
            'rab_config' => $rabConfig,
            'is_active'  => $request->has('is_active'),
        ]);

        return redirect()->route('admin.fase2.finance.term.index', $term->tor_template_id)
            ->with('success', 'Konfigurasi Termin Berhasil Diperbarui.');
    }

    /**
     * Menghapus termin secara permanen.
     */
    public function destroy($id)
    {
        $term = Fase2FinanceTerm::findOrFail($id);
        $torId = $term->tor_template_id;
        $term->delete();

        return redirect()->route('admin.fase2.finance.term.index', $torId)
            ->with('success', 'Termin berhasil dihapus.');
    }

    /**
     * Toggle status aktif/non-aktif termin.
     */
    public function toggleStatus($id)
    {
        $term = Fase2FinanceTerm::findOrFail($id);
        $term->is_active = !$term->is_active;
        $term->save();

        return back()->with('success', 'Status termin "' . $term->title . '" diperbarui.');
    }

    /**
     * Helper Function: Mapping data input menjadi format JSON yang konsisten.
     */
    private function mapRabConfig($items)
    {
        $config = [];
        if ($items) {
            foreach ($items as $item) {
                $config[] = [
                    'item'       => $item['item'],
                    'max_qty'    => $item['max_qty'] !== null ? (int) $item['max_qty'] : null,
                    'max_amount' => $item['max_amount'] !== null ? (float) $item['max_amount'] : null,
                    'is_locked'  => isset($item['is_locked']) && $item['is_locked'] == 1 ? true : false,
                ];
            }
        }
        return $config;
    }
}