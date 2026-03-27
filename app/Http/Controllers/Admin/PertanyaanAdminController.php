<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PertanyaanAwal;
use App\Models\OpsiPertanyaan; // Import Model Baru
use App\Models\User;
use App\Models\JawabanAwal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PertanyaanAdminController extends Controller
{
    public function index()
    {
        // Load dengan 'opsi' agar tidak N+1 query
        $pertanyaans = PertanyaanAwal::with('opsi')->orderBy('urutan', 'asc')->get();
        return view('admin_program.pertanyaan.index', compact('pertanyaans'));
    }

    public function create()
    {
        return view('admin_program.pertanyaan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_pertanyaan' => 'required|string|max:255',
            'tipe_input'       => 'required|in:text,radio,checkbox',
            'dengan_text_box'  => 'required|boolean',
            'storytelling'     => 'required',
            'gambar'           => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'urutan'           => 'required|integer',
            'opsi'             => 'nullable|array', // Array untuk label opsi
            'opsi.*'           => 'required|string'
        ]);

        try {
            DB::beginTransaction();

            $data = $request->except('opsi');

            if ($request->hasFile('gambar')) {
                $data['gambar'] = $request->file('gambar')->store('pertanyaan', 'public');
            }

            $pertanyaan = PertanyaanAwal::create($data);

            // Simpan Opsi jika tipe bukan 'text' dan ada input opsi
            if ($request->tipe_input !== 'text' && $request->has('opsi')) {
                foreach ($request->opsi as $label) {
                    if (!empty($label)) {
                        OpsiPertanyaan::create([
                            'pertanyaan_id' => $pertanyaan->id,
                            'label' => $label
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('admin.pertanyaan.index')->with('success', 'Pertanyaan & Opsi berhasil dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $pertanyaan = PertanyaanAwal::with('opsi')->findOrFail($id);
        return view('admin_program.pertanyaan.edit', compact('pertanyaan'));
    }

    public function update(Request $request, $id)
    {
        $pertanyaan = PertanyaanAwal::findOrFail($id);
        
        $request->validate([
            'judul_pertanyaan' => 'required',
            'tipe_input'       => 'required|in:text,radio,checkbox',
            'dengan_text_box'  => 'required|boolean',
            'storytelling'     => 'required',
            'gambar'           => 'nullable|image|max:2048',
            'opsi'             => 'nullable|array',
        ]);

        try {
            DB::beginTransaction();

            $data = $request->except('opsi');

            if ($request->hasFile('gambar')) {
                if ($pertanyaan->gambar) {
                    Storage::disk('public')->delete($pertanyaan->gambar);
                }
                $data['gambar'] = $request->file('gambar')->store('pertanyaan', 'public');
            }

            $pertanyaan->update($data);

            // Update Opsi: Hapus yang lama, ganti yang baru
            // (Atau bisa dikembangkan dengan ID jika ingin lebih kompleks)
            $pertanyaan->opsi()->delete(); 

            if ($request->tipe_input !== 'text' && $request->has('opsi')) {
                foreach ($request->opsi as $label) {
                    if (!empty($label)) {
                        $pertanyaan->opsi()->create(['label' => $label]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('admin.pertanyaan.index')->with('success', 'Pertanyaan berhasil diupdate!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $pertanyaan = PertanyaanAwal::findOrFail($id);
        if ($pertanyaan->gambar) {
            Storage::disk('public')->delete($pertanyaan->gambar);
        }
        $pertanyaan->delete(); // Opsi akan terhapus otomatis karena 'onDelete cascade' di migration

        return redirect()->back()->with('success', 'Pertanyaan dihapus.');
    }

    // --- Fungsi Download PDF & List (Masih sama dengan sebelumnya namun support opsi) ---

    public function downloadPDF($user_id)
    {
        $user = User::findOrFail($user_id);
        $jawabans = JawabanAwal::with(['pertanyaan', 'pertanyaan.opsi'])
                    ->where('user_id', $user_id)
                    ->get();

        $data = [
            'title' => 'Laporan Hasil Screening User',
            'date' => date('d/m/Y'),
            'user' => $user,
            'jawabans' => $jawabans
        ];

        $pdf = Pdf::loadView('admin_program.pertanyaan.pdf_report', $data);
        return $pdf->download('Screening_'.$user->nomor_induk.'_'.$user->name.'.pdf');
    }

    public function listJawaban()
    {
        $users = User::where('role', 4)
                     ->where('has_answered_screening', true)
                     ->orderBy('updated_at', 'desc')
                     ->get();

        return view('admin_program.pertanyaan.list_peserta', compact('users'));
    }

    public function detailJawaban($id)
    {
        $user = User::findOrFail($id);
        $jawabans = JawabanAwal::with(['pertanyaan', 'pertanyaan.opsi'])
                    ->where('user_id', $id)
                    ->get();

        return view('admin_program.pertanyaan.detail_user', compact('user', 'jawabans'));
    }
}