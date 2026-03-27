@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10" x-data="{ openAdd: false, type: 'textarea' }">
    <div class="mb-8">
        <a href="{{ route('admin.fase2.tor.index') }}" class="text-[10px] font-black uppercase text-slate-400 hover:text-slate-900 tracking-widest">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to Templates
        </a>
        <h2 class="text-2xl font-black text-slate-900 uppercase italic mt-2">Form Design: <span class="text-red-600">{{ $template->title }}</span></h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <div class="lg:col-span-1">
            <div class="bg-slate-900 p-6 text-white sticky top-10">
                <h3 class="text-[11px] font-black uppercase tracking-[0.2em] text-red-500 mb-6 italic">Add Component</h3>
                
                <form action="{{ route('admin.fase2.tor.sections.store', $template->id) }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="text-[9px] font-black uppercase text-slate-500">Judul / Section Name</label>
                            <input type="text" name="title" required class="w-full bg-slate-800 border-none text-xs p-3 focus:ring-2 focus:ring-red-600 text-white" placeholder="Contoh: Latar Belakang">
                        </div>

                        <div>
                            <label class="text-[9px] font-black uppercase text-slate-500">Tipe Input</label>
                            <select name="type" x-model="type" class="w-full bg-slate-800 border-none text-xs p-3 focus:ring-2 focus:ring-red-600 text-white">
                                <option value="textarea">Textarea (Paragraf)</option>
                                <option value="text">Text (Singkat)</option>
                                <option value="image">Image Upload</option>
                                <option value="table">Dynamic Table</option>
                            </select>
                        </div>

                        <div x-show="type === 'table'" x-transition class="p-3 bg-red-900/20 border border-red-900/30">
                            <label class="text-[9px] font-black uppercase text-red-400">Nama Kolom Tabel (Pisahkan Koma)</label>
                            <input type="text" name="columns" class="w-full bg-slate-800 border-none text-[10px] p-2 mt-1 text-white" placeholder="No, Nama Alat, Jumlah">
                        </div>

                        <div>
                            <label class="text-[9px] font-black uppercase text-slate-500">Instruksi Pengerjaan</label>
                            <textarea name="instruction" required class="w-full bg-slate-800 border-none text-xs p-3 h-20 text-white" placeholder="Jelaskan apa yang harus diisi user..."></textarea>
                        </div>

                        <div>
                            <label class="text-[9px] font-black uppercase text-slate-500">Contoh Jawaban (Opsional)</label>
                            <textarea name="example" class="w-full bg-slate-800 border-none text-xs p-3 h-20 text-white" placeholder="Beri contoh agar user tidak salah..."></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[9px] font-black uppercase text-slate-500">Urutan (Order)</label>
                                <input type="number" name="order" value="0" class="w-full bg-slate-800 border-none text-xs p-3 text-white">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-4 bg-red-600 text-white text-[10px] font-black uppercase tracking-widest hover:bg-white hover:text-slate-900 transition-all">
                            Add to Form
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="space-y-4">
                @forelse($template->sections as $sec)
                <div class="bg-white border-2 border-slate-100 p-5 flex items-start gap-4 group hover:border-slate-900 transition-all">
                    <div class="w-8 h-8 bg-slate-900 text-white flex items-center justify-center text-[10px] font-black italic">
                        {{ $sec->order }}
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-3">
                            <h4 class="text-xs font-black uppercase text-slate-900">{{ $sec->title }}</h4>
                            <span class="text-[8px] px-2 py-0.5 bg-slate-100 font-black uppercase text-slate-400">{{ $sec->type }}</span>
                        </div>
                        <p class="text-[10px] text-slate-500 mt-1 italic leading-relaxed">Instruksi: {{ $sec->instruction }}</p>
                        
                        @if($sec->type == 'table')
                        <div class="mt-3 flex gap-1">
                            @foreach($sec->config['columns'] as $col)
                            <span class="text-[8px] bg-red-50 text-red-600 px-2 py-1 font-bold border border-red-100 uppercase italic">{{ $col }}</span>
                            @endforeach
                        </div>
                        @endif
                    </div>
{{-- Baris 87: Mengirim array [ID_TEMPLATE, ID_SECTION] --}}
<form action="/admin/fase2/tor-builder/section/force-delete/{{ $sec->id }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit" class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition-all">
        <i class="fa-solid fa-trash-can"></i> Hapus
    </button>
</form>
                </div>
                @empty
                <div class="p-20 text-center border-4 border-dashed border-slate-50">
                    <p class="text-[10px] font-black uppercase text-slate-300 tracking-widest italic">Form masih kosong. Silakan tambah komponen di samping.</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection