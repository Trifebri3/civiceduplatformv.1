@extends('admin_program.layouts.app') {{-- Sesuaikan dengan layout admin kamu --}}

@section('content')
<div class="p-6">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black uppercase text-slate-900">Buat Template Laporan Baru</h1>
            <p class="text-sm text-slate-500 italic">Tambahkan parameter kewajiban laporan untuk termin tertentu.</p>
        </div>
        <a href="{{ route('admin.fase2.report.index') }}" class="border-4 border-slate-900 bg-white px-4 py-2 text-xs font-black uppercase shadow-[4px_4px_0px_0px_rgba(15,23,42,1)] transition-all hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-none">
            Kembali
        </a>
    </div>

    <div class="max-w-2xl border-4 border-slate-900 bg-white p-8 shadow-[8px_8px_0px_0px_rgba(15,23,42,1)]">
        <form action="{{ route('admin.fase2.report.template.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="mb-2 block text-xs font-black uppercase text-slate-900">Pilih Termin (Finance Term)</label>
                <select name="fase2_finance_term_id" class="w-full border-4 border-slate-900 p-3 text-sm font-bold focus:outline-none focus:ring-0" required>
                    <option value="">-- Pilih Termin --</option>
                    @foreach($terms as $term)
                        <option value="{{ $term->id }}">{{ $term->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-xs font-black uppercase text-slate-900">Judul Template</label>
                <input type="text" name="title" placeholder="Contoh: Laporan Akhir Tahap 1" class="w-full border-4 border-slate-900 p-3 text-sm font-bold placeholder:italic focus:outline-none focus:ring-0" required>
            </div>

            <div class="mb-8 space-y-4">
                <label class="mb-2 block text-xs font-black uppercase text-slate-900 text-blue-600">Konfigurasi Kewajiban User</label>
                
                <label class="flex cursor-pointer items-center justify-between border-4 border-slate-100 p-4 transition-all hover:border-slate-900">
                    <span class="text-sm font-black uppercase">Wajib Isi Form Teks</span>
                    <input type="checkbox" name="is_form_required" value="1" class="h-5 w-5 border-4 border-slate-900 accent-slate-900">
                </label>

                <label class="flex cursor-pointer items-center justify-between border-4 border-slate-100 p-4 transition-all hover:border-slate-900">
                    <span class="text-sm font-black uppercase">Wajib Upload File (PDF/Docs)</span>
                    <input type="checkbox" name="is_file_required" value="1" class="h-5 w-5 border-4 border-slate-900 accent-slate-900">
                </label>

                <label class="flex cursor-pointer items-center justify-between border-4 border-slate-100 p-4 transition-all hover:border-slate-900">
                    <span class="text-sm font-black uppercase">Wajib Sertakan Link Eksternal</span>
                    <input type="checkbox" name="is_link_required" value="1" class="h-5 w-5 border-4 border-slate-900 accent-slate-900">
                </label>
            </div>

            <button type="submit" class="w-full border-4 border-slate-900 bg-slate-900 py-4 text-sm font-black uppercase text-white shadow-[6px_6px_0px_0px_rgba(59,130,246,1)] transition-all hover:translate-x-[3px] hover:translate-y-[3px] hover:shadow-none">
                Simpan Template Baru
            </button>
        </form>
    </div>
</div>
@endsection