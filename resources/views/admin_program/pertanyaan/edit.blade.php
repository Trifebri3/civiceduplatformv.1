@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-10">
    
    {{-- Header Navigation --}}
    <div class="flex items-center justify-between mb-10">
        <a href="{{ route('admin.pertanyaan.index') }}" class="group flex items-center gap-2 text-slate-400 hover:text-red-600 transition-all">
            <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center group-hover:bg-red-50">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </div>
            <span class="text-[10px] font-black uppercase tracking-widest">Batal & Kembali</span>
        </a>
        <div class="text-right">
            <h2 class="text-xl font-black text-slate-900 uppercase italic tracking-tighter">Edit <span class="text-red-600">Question</span></h2>
            <p class="text-[8px] font-bold text-slate-400 uppercase tracking-[0.2em]">ID: #{{ $pertanyaan->id }}</p>
        </div>
    </div>

    <form action="{{ route('admin.pertanyaan.update', $pertanyaan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf
        @method('PUT')

        {{-- Main Form Card --}}
        <div class="bg-white rounded-[2.5rem] border border-slate-100 p-8 shadow-xl shadow-slate-200/40 space-y-8">
            
            {{-- Row 1: Judul & Urutan --}}
            <div class="grid grid-cols-4 gap-6">
                <div class="col-span-3">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block">Judul Pertanyaan</label>
                    <input type="text" name="judul_pertanyaan" value="{{ old('judul_pertanyaan', $pertanyaan->judul_pertanyaan) }}" required 
                        class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-red-500/10 transition-all placeholder:text-slate-300">
                </div>
                <div class="col-span-1">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block text-center">Urutan</label>
                    <input type="number" name="urutan" value="{{ old('urutan', $pertanyaan->urutan) }}" required 
                        class="w-full bg-slate-50 border-none rounded-2xl px-2 py-4 text-xs font-black text-slate-700 focus:ring-2 focus:ring-red-500/10 transition-all text-center">
                </div>
            </div>

            {{-- Row 2: Tipe & Konfigurasi --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block text-blue-600">Tipe Input Jawaban</label>
                    <div class="relative">
                        <select name="tipe_input" id="tipe_input" onchange="toggleOptions()"
                            class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-red-500/10 appearance-none cursor-pointer">
                            <option value="text" {{ $pertanyaan->tipe_input == 'text' ? 'selected' : '' }}>Essay (Hanya Teks)</option>
                            <option value="radio" {{ $pertanyaan->tipe_input == 'radio' ? 'selected' : '' }}>Radio (Pilihan Tunggal)</option>
                            <option value="checkbox" {{ $pertanyaan->tipe_input == 'checkbox' ? 'selected' : '' }}>Checklist (Pilihan Banyak)</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-[10px] text-slate-300 pointer-events-none"></i>
                    </div>
                </div>
                <div>
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block">Kolom Teks Tambahan</label>
                    <div class="relative">
                        <select name="dengan_text_box" 
                            class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-red-500/10 appearance-none cursor-pointer">
                            <option value="0" {{ !$pertanyaan->dengan_text_box ? 'selected' : '' }}>Tidak Aktif</option>
                            <option value="1" {{ $pertanyaan->dengan_text_box ? 'selected' : '' }}>Aktifkan Kolom Teks</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-[10px] text-slate-300 pointer-events-none"></i>
                    </div>
                </div>
            </div>

            {{-- Dynamic Options Section --}}
            <div id="options-container" class="{{ $pertanyaan->tipe_input == 'text' ? 'hidden' : '' }} space-y-4 pt-4 border-t border-slate-50">
                <div class="flex items-center justify-between px-1">
                    <label class="text-[9px] font-black text-red-600 uppercase tracking-[0.2em]">Opsi Pilihan Ganda</label>
                    <button type="button" onclick="addOption()" class="text-[9px] font-black text-slate-400 hover:text-red-600 transition-colors uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-circle-plus"></i> Tambah Opsi
                    </button>
                </div>
                <div id="options-list" class="space-y-3">
                    @foreach($pertanyaan->opsi as $opsi)
                    <div class="option-item flex items-center gap-3 group animate-fade-in">
                        <div class="w-2 h-8 bg-slate-100 group-hover:bg-red-600 rounded-full transition-all"></div>
                        <input type="text" name="opsi[]" value="{{ $opsi->label }}" 
                            class="flex-1 bg-slate-50 border-none rounded-xl px-4 py-3 text-[11px] font-bold text-slate-600 focus:ring-1 focus:ring-red-500/20 shadow-inner">
                        <button type="button" onclick="this.parentElement.remove()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-200 hover:text-red-500 hover:bg-red-50 transition-all">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Visual Upload Section --}}
            <div class="pt-4">
                <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block">Asset Visual</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="relative group">
                        <input type="file" name="gambar" onchange="previewImage(event)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full h-full py-8 border-2 border-dashed border-slate-100 rounded-[2rem] flex flex-col items-center justify-center group-hover:bg-slate-50 group-hover:border-red-600/20 transition-all">
                            <i class="fa-solid fa-cloud-arrow-up text-xl text-slate-200 mb-2"></i>
                            <span id="file-label" class="text-[9px] text-slate-400 font-black uppercase tracking-widest">Update Image</span>
                        </div>
                    </div>
                    <div class="relative">
                        <img id="output" src="{{ $pertanyaan->gambar ? asset('storage/'.$pertanyaan->gambar) : '#' }}" 
                            class="{{ $pertanyaan->gambar ? '' : 'hidden' }} w-full h-32 object-cover rounded-[2rem] border border-slate-100 shadow-md">
                        @if($pertanyaan->gambar)
                            <div class="absolute top-2 right-2 px-2 py-1 bg-black/50 backdrop-blur-sm rounded-lg text-[8px] text-white font-bold uppercase">Current Image</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Narration --}}
            <div class="pt-4">
                <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block">Narasi / Storytelling</label>
                <div class="mt-1 overflow-hidden rounded-[2rem] border border-slate-100 shadow-inner p-1">
                    <textarea id="storytelling" name="storytelling">{{ old('storytelling', $pertanyaan->storytelling) }}</textarea>
                </div>
            </div>

            {{-- Guide/Example --}}
            <div class="pt-4">
                <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block">Panduan Jawaban (Contoh)</label>
                <textarea name="contoh_jawaban" rows="3" 
                    class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-[11px] font-bold text-slate-600 focus:ring-2 focus:ring-red-500/10 placeholder:text-slate-300 italic"
                    placeholder="Masukkan instruksi khusus untuk pendaftar...">{{ old('contoh_jawaban', $pertanyaan->contoh_jawaban) }}</textarea>
            </div>
        </div>

        {{-- Submission Button --}}
        <div class="fixed bottom-0 left-0 right-0 p-6 bg-white/90 backdrop-blur-xl border-t border-slate-50 sm:relative sm:bg-transparent sm:border-none sm:p-0">
            <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-[10px] uppercase tracking-[0.3em] shadow-2xl shadow-slate-400 hover:bg-red-600 active:scale-[0.98] transition-all">
                Update Perubahan <i class="fa-solid fa-save ml-2"></i>
            </button>
        </div>
        <div class="h-24 sm:hidden"></div> 
    </form>
</div>

<script src="https://cdn.ckeditor.com/4.22.1/basic/ckeditor.js"></script>
<script>
    CKEDITOR.replace('storytelling', {
        height: 180,
        removeButtons: 'About,Maximize,Source,Image,Table,HorizontalRule,Anchor'
    });

    function toggleOptions() {
        const type = document.getElementById('tipe_input').value;
        const container = document.getElementById('options-container');
        if (type === 'radio' || type === 'checkbox') {
            container.classList.remove('hidden');
            if (document.querySelectorAll('.option-item').length === 0) addOption();
        } else {
            container.classList.add('hidden');
        }
    }

    function addOption() {
        const wrapper = document.getElementById('options-list');
        const div = document.createElement('div');
        div.className = 'option-item flex items-center gap-3 group animate-fade-in';
        div.innerHTML = `
            <div class="w-2 h-8 bg-slate-100 group-hover:bg-red-600 rounded-full transition-all"></div>
            <input type="text" name="opsi[]" class="flex-1 bg-slate-50 border-none rounded-xl px-4 py-3 text-[11px] font-bold text-slate-600 focus:ring-1 focus:ring-red-500/20" placeholder="Label baru...">
            <button type="button" onclick="this.parentElement.remove()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-200 hover:text-red-500 hover:bg-red-50 transition-all">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        `;
        wrapper.appendChild(div);
    }

    function previewImage(event) {
        const output = document.getElementById('output');
        const label = document.getElementById('file-label');
        const reader = new FileReader();
        reader.onload = function() {
            output.src = reader.result;
            output.classList.remove('hidden');
            label.innerText = "New Image Loaded";
            label.classList.add('text-red-600');
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateX(-10px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .animate-fade-in { animation: fade-in 0.4s cubic-bezier(0.16, 1, 0.3, 1); }
    .cke_chrome { border: none !important; border-radius: 1.5rem !important; overflow: hidden; background: #f8fafc !important; }
    .cke_top { background: #f8fafc !important; border-bottom: 1px solid #f1f5f9 !important; padding: 10px !important; }
    .cke_bottom { display: none !important; }
</style>
@endsection