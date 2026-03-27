@extends('admin_program.layouts.app')

@section('content')
{{-- Warna Merah Gelap Custom: bg-red-900 (#7f1d1d) atau text-red-800 (#991b1b) --}}
<div class="max-w-5xl mx-auto px-6 py-12" x-data="{ 
    jenis_akses: 'terbuka',
    timeline_rows: [{label: '', date: ''}] 
}">
    
    <div class="mb-10">
        <a href="{{ route('admin.program.index') }}" class="inline-flex items-center text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 hover:text-red-900 transition-all group">
            <i class="fa-solid fa-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-5xl font-black text-slate-900 uppercase tracking-tighter leading-[0.85]">
                Create <span class="text-red-900">Program</span>
            </h1>
            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-[0.3em] mt-4 flex items-center gap-2">
                <span class="w-8 h-[1px] bg-red-900"></span> 
                System Configuration & Custom Timeline
            </p>
        </div>
        <div class="hidden md:block">
            <div class="px-4 py-2 bg-slate-900 rounded-full">
                <span class="text-[9px] font-black text-white uppercase tracking-widest">Admin Authorization Required</span>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.program.store') }}" method="POST" enctype="multipart/form-data" class="space-y-10">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            {{-- Sidebar --}}
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-6">Program Identity</label>
                    <div class="relative group">
                        <div class="w-full aspect-[4/5] bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-red-900 group-hover:bg-red-50/30">
                            <i class="fa-solid fa-image text-3xl text-slate-300 mb-4 group-hover:text-red-900 transition-colors"></i>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest group-hover:text-red-900">Upload Cover</span>
                            <input type="file" name="thumbnail" class="absolute inset-0 opacity-0 cursor-pointer">
                        </div>
                    </div>
                </div>

                <div class="bg-slate-900 p-8 rounded-[2.5rem] shadow-2xl shadow-slate-400/20 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Visibility</span>
                        <span class="text-[12px] font-bold text-white uppercase tracking-tighter">Status Aktif</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer" checked>
                        <div class="w-12 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-900"></div>
                    </label>
                </div>
            </div>

            {{-- Main Form --}}
            <div class="lg:col-span-8 space-y-8">
                
                {{-- Basic Info --}}
                <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50 space-y-8">
                    <div class="group">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-4 ml-1 group-focus-within:text-red-900 transition-colors">Nama Program</label>
                        <input type="text" name="nama_program" required placeholder="CIVILIANZ EXECUTIVE CLASS"
                               class="w-full bg-slate-50 border-none rounded-2xl p-5 text-base font-black text-slate-800 focus:ring-2 focus:ring-red-900/10 transition-all placeholder:text-slate-200">
                    </div>

                    <div class="group">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-4 ml-1 group-focus-within:text-red-900 transition-colors">Deskripsi Program</label>
                        <textarea name="deskripsi" rows="4" required placeholder="Input detailed program overview here..."
                                  class="w-full bg-slate-50 border-none rounded-3xl p-5 text-sm font-medium text-slate-600 focus:ring-2 focus:ring-red-900/10 transition-all no-scrollbar"></textarea>
                    </div>
                </div>

                {{-- System Schedule --}}
                <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50 border-l-[12px] border-l-red-900">
                    <div class="flex items-center gap-3 mb-8">
                        <i class="fa-solid fa-clock-rotate-left text-red-900"></i>
                        <label class="text-[11px] font-black text-slate-900 uppercase tracking-[0.2em]">Registration Window</label>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Open Date</span>
                            <input type="datetime-local" name="pendaftaran_buka" required
                                   class="w-full bg-slate-50 border-none rounded-2xl p-4 text-xs font-black text-slate-800 focus:ring-2 focus:ring-red-900/10">
                        </div>
                        <div class="space-y-3">
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Close Date</span>
                            <input type="datetime-local" name="pendaftaran_tutup" required
                                   class="w-full bg-slate-50 border-none rounded-2xl p-4 text-xs font-black text-slate-800 focus:ring-2 focus:ring-red-900/10">
                        </div>
                    </div>
                </div>

                {{-- Custom Timeline --}}
                <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50">
                    <div class="flex items-center justify-between mb-8">
                        <label class="text-[11px] font-black text-slate-900 uppercase tracking-[0.2em]">Event Timeline</label>
                        <button type="button" @click="timeline_rows.push({label: '', date: ''})" 
                                class="bg-red-900 text-white px-5 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-red-800 hover:shadow-lg hover:shadow-red-900/20 transition-all active:scale-95">
                            + Add Milestone
                        </button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(row, index) in timeline_rows" :key="index">
                            <div class="flex flex-wrap md:flex-nowrap items-center gap-4 bg-slate-50 p-4 rounded-3xl group border border-transparent hover:border-red-900/20 transition-all">
                                <div class="flex-1">
                                    <input type="text" name="timeline_label[]" x-model="row.label" placeholder="Event Name (e.g. Final Selection)" 
                                           class="w-full bg-white border-none rounded-xl p-3 text-xs font-black text-slate-800 shadow-sm placeholder:text-slate-200 focus:ring-2 focus:ring-red-900/10">
                                </div>
                                
                                <input type="date" name="timeline_date[]" x-model="row.date" 
                                       class="w-full md:w-auto bg-white border-none rounded-xl p-3 text-xs font-black text-slate-800 shadow-sm focus:ring-2 focus:ring-red-900/10">
                                
                                <button type="button" @click="timeline_rows.splice(index, 1)" 
                                        class="w-12 h-12 flex items-center justify-center text-slate-300 hover:text-red-900 transition-colors">
                                    <i class="fa-solid fa-circle-xmark text-lg"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Access Method --}}
                <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50">
                    <label class="text-[11px] font-black text-slate-900 uppercase tracking-[0.2em] block mb-8">Security & Access</label>
                    <div class="grid grid-cols-2 gap-6">
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="jenis_akses" value="terbuka" x-model="jenis_akses" class="peer hidden">
                            <div class="p-6 rounded-[2rem] border-2 border-slate-50 bg-slate-50 text-center peer-checked:border-red-900 peer-checked:bg-white transition-all shadow-sm peer-checked:shadow-xl peer-checked:shadow-red-900/5">
                                <i class="fa-solid fa-globe block mb-3 text-xl" :class="jenis_akses == 'terbuka' ? 'text-red-900' : 'text-slate-300'"></i>
                                <span class="text-[10px] font-black uppercase tracking-widest block" :class="jenis_akses == 'terbuka' ? 'text-red-900' : 'text-slate-400'">Public Access</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="jenis_akses" value="token" x-model="jenis_akses" class="peer hidden">
                            <div class="p-6 rounded-[2rem] border-2 border-slate-50 bg-slate-50 text-center peer-checked:border-red-900 peer-checked:bg-white transition-all shadow-sm peer-checked:shadow-xl peer-checked:shadow-red-900/5">
                                <i class="fa-solid fa-vault block mb-3 text-xl" :class="jenis_akses == 'token' ? 'text-red-900' : 'text-slate-300'"></i>
                                <span class="text-[10px] font-black uppercase tracking-widest block" :class="jenis_akses == 'token' ? 'text-red-900' : 'text-slate-400'">Token Protected</span>
                            </div>
                        </label>
                    </div>

                    <div x-show="jenis_akses == 'token'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-4" class="mt-8 p-8 bg-red-900 rounded-[2rem]">
                        <label class="text-[9px] font-black text-red-200 uppercase tracking-[0.3em] block mb-4 ml-1">Secret Key Required</label>
                        <input type="text" name="token" x-bind:required="jenis_akses == 'token'"
                               placeholder="ENTER_SECURITY_TOKEN"
                               class="w-full bg-red-950 border-none rounded-2xl p-5 text-sm font-mono font-black text-white focus:ring-0 uppercase placeholder:text-red-800">
                    </div>
                </div>

                {{-- Submit Section --}}
                <div class="pt-6">
                    <button type="submit" class="w-full bg-red-900 text-white py-6 rounded-[2.5rem] text-[12px] font-black uppercase tracking-[0.4em] hover:bg-black shadow-2xl shadow-red-900/30 transition-all active:scale-[0.97]">
                        Deploy Program Instance
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>

<style>
    body { background-color: #F8F9FB; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    input[type="datetime-local"]::-webkit-calendar-picker-indicator,
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(14%) sepia(85%) saturate(4784%) hue-rotate(355deg) brightness(88%) contrast(110%);
        cursor: pointer;
    }
</style>
@endsection