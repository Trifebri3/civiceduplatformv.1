@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-6 py-10">
    
    {{-- Header Navigation --}}
    <div class="flex items-center justify-between mb-10">
        <a href="{{ route('admin.pertanyaan.index') }}" class="group flex items-center gap-2 text-slate-400 hover:text-red-600 transition-all">
            <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center group-hover:bg-red-50">
                <i class="fa-solid fa-chevron-left text-xs"></i>
            </div>
            <span class="text-[10px] font-black uppercase tracking-widest">Kembali</span>
        </a>
        <div class="text-right">
            <h2 class="text-xl font-black text-slate-900 uppercase italic tracking-tighter">New <span class="text-red-600">Question</span></h2>
            <p class="text-[8px] font-bold text-slate-400 uppercase tracking-[0.2em]">Onboarding System v1.0</p>
        </div>
    </div>

    <form action="{{ route('admin.pertanyaan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        {{-- Main Card --}}
        <div class="bg-white rounded-[2.5rem] border border-slate-100 p-8 shadow-xl shadow-slate-200/40 space-y-8">
            
            {{-- Row 1: Judul & Urutan --}}
            <div class="grid grid-cols-4 gap-6">
                <div class="col-span-3">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block">Judul Pertanyaan</label>
                    <input type="text" name="judul_pertanyaan" value="{{ old('judul_pertanyaan') }}" required 
                        class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-red-500/10 transition-all placeholder:text-slate-300"
                        placeholder="Contoh: Motivasi Bergabung...">
                </div>
                <div class="col-span-1">
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block text-center">Urutan</label>
                    <input type="number" name="urutan" value="{{ old('urutan', 1) }}" required 
                        class="w-full bg-slate-50 border-none rounded-2xl px-2 py-4 text-xs font-black text-slate-700 focus:ring-2 focus:ring-red-500/10 transition-all text-center">
                </div>
            </div>

            {{-- Row 2: Tipe & Konfigurasi --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block text-blue-600">Tipe Input Jawaban</label>
                    <div class="relative">
                        <select name="tipe_input" id="tipe_input" onchange="toggleOptions()"
                            class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-red-500/10 transition-all appearance-none cursor-pointer">
                            <option value="text">Essay (Hanya Teks)</option>
                            <option value="radio">Radio (Pilihan Tunggal)</option>
                            <option value="checkbox">Checklist (Pilihan Banyak)</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-[10px] text-slate-300 pointer-events-none"></i>
                    </div>
                </div>
                <div>
                    <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block">Input Teks Tambahan</label>
                    <div class="relative">
                        <select name="dengan_text_box" 
                            class="w-full bg-slate-50 border-none rounded-2xl px-5 py-4 text-xs font-bold text-slate-700 focus:ring-2 focus:ring-red-500/10 transition-all appearance-none cursor-pointer">
                            <option value="0">Tidak Aktif</option>
                            <option value="1">Aktifkan Kolom Teks</option>
                        </select>
                        <i class="fa-solid fa-chevron-down absolute right-5 top-1/2 -translate-y-1/2 text-[10px] text-slate-300 pointer-events-none"></i>
                    </div>
                </div>
            </div>

            {{-- Dynamic Options Section --}}
            <div id="options-container" class="hidden space-y-4 pt-4 border-t border-slate-50">
                <div class="flex items-center justify-between px-1">
                    <label class="text-[9px] font-black text-red-600 uppercase tracking-[0.2em]">Opsi Pilihan Ganda</label>
                    <button type="button" onclick="addOption()" class="text-[9px] font-black text-slate-400 hover:text-red-600 transition-colors uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-circle-plus"></i> Tambah Opsi
                    </button>
                </div>
                <div id="options-list" class="space-y-3">
                    {{-- JS Injected --}}
                </div>
            </div>

            {{-- Visual Upload --}}
            <div class="pt-4">
                <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block">Asset Visual (Opsional)</label>
                <div class="relative group">
                    <input type="file" name="gambar" onchange="previewImage(event)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    <div class="w-full py-10 border-2 border-dashed border-slate-100 rounded-[2rem] flex flex-col items-center justify-center group-hover:bg-slate-50 group-hover:border-red-600/20 transition-all">
                        <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center text-slate-300 group-hover:text-red-600 transition-all mb-3">
                            <i class="fa-solid fa-cloud-arrow-up text-xl"></i>
                        </div>
                        <span id="file-label" class="text-[10px] text-slate-400 font-black uppercase tracking-widest">Drop Image or Click</span>
                    </div>
                    <img id="output" class="hidden mt-4 w-full max-h-52 object-cover rounded-3xl border border-slate-100 shadow-lg shadow-slate-200/50">
                </div>
            </div>

            {{-- Narrative/Storytelling --}}
            <div class="pt-4">
                <label class="text-[9px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1 mb-2 block">Narasi / Deskripsi Pertanyaan</label>
                <div class="mt-1 overflow-hidden rounded-[2rem] border border-slate-100 shadow-inner p-1">
                    <textarea id="storytelling" name="storytelling">{{ old('storytelling') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Submission Button --}}
        <div class="fixed bottom-0 left-0 right-0 p-6 bg-white/90 backdrop-blur-xl border-t border-slate-50 sm:relative sm:bg-transparent sm:border-none sm:p-0">
            <button type="submit" class="w-full bg-slate-900 text-white py-5 rounded-2xl font-black text-[10px] uppercase tracking-[0.3em] shadow-2xl shadow-slate-400 hover:bg-red-600 active:scale-[0.98] transition-all">
                Publish Question <i class="fa-solid fa-paper-plane ml-2"></i>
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
        div.className = 'option-item flex items-center gap-3 animate-fade-in group';
        div.innerHTML = `
            <div class="w-2 h-8 bg-slate-100 group-hover:bg-red-600 rounded-full transition-all"></div>
            <input type="text" name="opsi[]" class="flex-1 bg-slate-50 border-none rounded-xl px-4 py-3 text-[11px] font-bold text-slate-600 focus:ring-1 focus:ring-red-500/20" placeholder="Label pilihan...">
            <button type="button" onclick="this.parentElement.remove()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-200 hover:text-red-500 hover:bg-red-50 transition-all">
                <i class="fa-solid fa-xmark text-xs"></i>
            </button>
        `;
        wrapper.appendChild(div);
    }

    function previewImage(event) {
        const reader = new FileReader();
        const output = document.getElementById('output');
        const label = document.getElementById('file-label');
        
        reader.onload = function() {
            output.src = reader.result;
            output.classList.remove('hidden');
            label.innerText = event.target.files[0].name;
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
    
    /* CKEditor Custom Styling */
    .cke_chrome { border: none !important; border-radius: 1.5rem !important; overflow: hidden; background: #f8fafc !important; }
    .cke_top { background: #f8fafc !important; border-bottom: 1px solid #f1f5f9 !important; padding: 10px !important; }
    .cke_bottom { display: none !important; }
</style>
@endsection