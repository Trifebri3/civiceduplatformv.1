@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">
    {{-- Header --}}
    <div class="mb-8">
        <a href="{{ route('admin.fase2.report.index') }}" class="text-[10px] font-black uppercase text-slate-400 hover:text-slate-900 transition-all">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Monitoring
        </a>
        <h1 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter mt-2">
            Create <span class="text-blue-600">New Report Template</span>
        </h1>
    </div>

    {{-- --- FORM UTAMA DIMULAI DI SINI --- --}}
<form action="{{ route('admin.fase2.report.template.store') }}" method="POST" id="form-template">
    @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- KOLOM KIRI (Info & Form Builder) --}}
            <div class="lg:col-span-2 space-y-8">
                
                {{-- 1. Informasi Dasar --}}
                <div class="bg-white border-4 border-slate-900 p-8 shadow-[10px_10px_0px_0px_rgba(15,23,42,1)]">
                    <h2 class="text-xs font-black uppercase mb-6 border-b-2 border-slate-100 pb-2 italic text-slate-500">01. Konfigurasi Utama</h2>
                    
                    <div class="space-y-6">
                        <div>
                            <label class="block text-[10px] font-black uppercase mb-2 italic">Pilih Termin Keuangan</label>
                            <select name="term_id" required class="w-full border-2 border-slate-900 p-3 font-bold text-xs outline-none focus:bg-blue-50">
                                <option value="" disabled selected>-- Pilih Termin --</option>
                                @foreach($terms as $term)
                                    <option value="{{ $term->id }}">{{ $term->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase mb-2 italic">Nama Laporan</label>
                            <input type="text" name="title" required class="w-full border-2 border-slate-900 p-3 text-xs font-bold outline-none focus:bg-blue-50" placeholder="Contoh: Laporan Kemajuan Tahap 1">
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase mb-2 italic">Jenis Laporan</label>
                            <select name="report_type" required class="w-full border-2 border-slate-900 p-3 text-xs font-bold uppercase outline-none focus:bg-blue-50">
                                <option value="bulanan">Laporan Bulanan</option>
                                <option value="termin">Laporan Per Termin</option>
                                <option value="akhir">Laporan Akhir (Final)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black uppercase mb-2 italic">Instruksi Khusus (Deskripsi)</label>
                            <textarea name="description" rows="4" class="w-full border-2 border-slate-900 p-3 text-xs font-medium outline-none focus:bg-yellow-50" placeholder="Tulis instruksi pengisian untuk user..."></textarea>
                        </div>
                    </div>
                </div>

                {{-- 2. Dynamic Form Builder --}}
                <div class="p-8 bg-white border-4 border-slate-900 shadow-[10px_10px_0px_0px_rgba(15,23,42,1)]">
                    <div class="flex justify-between items-center mb-6 border-b-2 border-slate-100 pb-2">
                        <h2 class="text-xs font-black uppercase italic text-slate-500">02. Custom Form Fields (Dinamis)</h2>
                        <button type="button" onclick="addField()" class="bg-blue-600 text-white px-4 py-1 text-[9px] font-black uppercase border-2 border-slate-900 shadow-[3px_3px_0px_0px_rgba(0,0,0,1)] hover:translate-y-[1px] hover:shadow-none transition-all">
                            + Tambah Input
                        </button>
                    </div>

                    <div id="form-builder-container" class="space-y-4">
                        {{-- Field Pertama (Default) --}}
                        <div class="flex gap-2 items-center field-row group">
                            <div class="flex-1">
                                <input type="text" name="field_labels[]" placeholder="Label Input (Misal: Kendala Utama)" class="w-full border-2 border-slate-900 p-2 text-[10px] font-bold outline-none focus:border-blue-500">
                            </div>
                            <div class="w-40">
                                <select name="field_types[]" class="w-full border-2 border-slate-900 p-2 text-[10px] font-bold">
                                    <option value="text">Teks Pendek</option>
                                    <option value="textarea">Teks Panjang</option>
                                    <option value="number">Angka / Nominal</option>
                                </select>
                            </div>
                            <button type="button" onclick="this.parentElement.remove()" class="text-slate-300 hover:text-red-600 p-2 transition-colors">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN (Saklar & Action) --}}
            <div class="space-y-6">
                <div class="p-6 bg-slate-900 text-white border-4 border-slate-900 shadow-[10px_10px_0px_0px_rgba(59,130,246,1)] sticky top-6">
                    <h3 class="text-[10px] font-black uppercase mb-6 text-blue-400 italic border-b border-slate-700 pb-2">03. Modul Aktif</h3>
                    
                    <div class="space-y-5">
                        <label class="flex items-center gap-4 cursor-pointer group">
                            <input type="checkbox" name="is_form_required" checked class="w-6 h-6 accent-blue-500 border-none">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black uppercase leading-none">Formulir Teks</span>
                                <span class="text-[8px] text-slate-400 font-bold uppercase mt-1 italic">Aktifkan builder dinamis</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-4 cursor-pointer group">
                            <input type="checkbox" name="is_file_required" class="w-6 h-6 accent-blue-500 border-none">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black uppercase leading-none">Upload File</span>
                                <span class="text-[8px] text-slate-400 font-bold uppercase mt-1 italic">Wajib lampirkan dokumen</span>
                            </div>
                        </label>

                        <label class="flex items-center gap-4 cursor-pointer group">
                            <input type="checkbox" name="is_link_required" class="w-6 h-6 accent-blue-500 border-none">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-black uppercase leading-none">Link Eksternal</span>
                                <span class="text-[8px] text-slate-400 font-bold uppercase mt-1 italic">Link Drive / Sosmed</span>
                            </div>
                        </label>
                    </div>

                    {{-- TOMBOL SUBMIT (HARUS DI DALAM FORM) --}}
                    <button type="submit" class="w-full mt-10 py-4 bg-blue-600 text-white font-black uppercase text-xs border-2 border-white shadow-[5px_5px_0px_0px_rgba(255,255,255,1)] hover:translate-y-[1px] hover:shadow-none active:bg-blue-700 transition-all">
                        Simpan Template <i class="fa-solid fa-save ml-2"></i>
                    </button>
                </div>
            </div>

        </div>
    </form>
    {{-- --- FORM SELESAI --- --}}
</div>

<script>
    function addField() {
        const container = document.getElementById('form-builder-container');
        const row = document.createElement('div');
        row.className = 'flex gap-2 items-center field-row animate-in fade-in slide-in-from-top-1 duration-200';
        row.innerHTML = `
            <div class="flex-1">
                <input type="text" name="field_labels[]" placeholder="Label Input" class="w-full border-2 border-slate-900 p-2 text-[10px] font-bold outline-none focus:border-blue-500">
            </div>
            <div class="w-40">
                <select name="field_types[]" class="w-full border-2 border-slate-900 p-2 text-[10px] font-bold">
                    <option value="text">Teks Pendek</option>
                    <option value="textarea">Teks Panjang</option>
                    <option value="number">Angka / Nominal</option>
                </select>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-red-600 p-2 transition-colors">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        `;
        container.appendChild(row);
    }
</script>
@endsection