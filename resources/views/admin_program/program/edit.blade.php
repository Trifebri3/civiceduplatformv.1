@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12" x-data="{ 
    jenis_akses: '{{ old('jenis_akses', $program->jenis_akses) }}',
    {{-- Memparsing timeline dari DB ke array Alpine, pastikan format JSON valid --}}
    timeline_rows: {{ $program->timeline ? json_encode($program->timeline) : '[{label: \'\', date: \'\'}]' }}
}">
    
    <div class="mb-10">
        <a href="{{ route('admin.program.index') }}" class="inline-flex items-center text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 hover:text-red-900 transition-all group">
            <i class="fa-solid fa-arrow-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Back to Archive
        </a>
    </div>

    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-slate-100 pb-10">
        <div>
            <h1 class="text-5xl font-black text-slate-900 uppercase tracking-tighter leading-[0.85]">
                Modify <span class="text-red-900">Program</span>
            </h1>
            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-[0.3em] mt-4 flex items-center gap-2">
                <span class="w-8 h-[1px] bg-red-900"></span> 
                Update Configuration for ID: #{{ str_pad($program->id, 4, '0', STR_PAD_LEFT) }}
            </p>
        </div>
        <div class="text-right">
            <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest block mb-1">System Health</span>
            <div class="px-4 py-2 {{ $program->is_active ? 'bg-red-900' : 'bg-slate-200' }} rounded-full inline-block">
                <span class="text-[9px] font-black text-white uppercase tracking-widest">
                    {{ $program->is_active ? 'Active Instance' : 'Inactive' }}
                </span>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.program.update', $program->id) }}" method="POST" enctype="multipart/form-data" class="space-y-10">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            {{-- Left Sidebar: Media & Status --}}
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white p-8 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] block mb-6 text-center">Program Cover</label>
                    <div class="relative group">
                        <div class="w-full aspect-[4/5] bg-slate-50 rounded-[2rem] border-2 border-dashed border-slate-200 flex flex-col items-center justify-center overflow-hidden transition-all group-hover:border-red-900 group-hover:bg-red-50/30">
                            @if($program->thumbnail)
                                <img src="{{ asset('storage/' . $program->thumbnail) }}" class="absolute inset-0 w-full h-full object-cover opacity-60 group-hover:opacity-20 transition-opacity">
                            @endif
                            
                            <div class="relative z-10 flex flex-col items-center justify-center transition-all duration-300">
                                <i class="fa-solid fa-camera-rotate text-3xl text-slate-400 mb-4 group-hover:text-red-900 transition-colors"></i>
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest group-hover:text-red-900 text-center px-4">Change Thumbnail</span>
                            </div>
                            <input type="file" name="thumbnail" class="absolute inset-0 opacity-0 cursor-pointer">
                        </div>
                    </div>
                </div>

                <div class="bg-slate-900 p-8 rounded-[2.5rem] shadow-2xl shadow-slate-400/20 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Deployment Status</span>
                        <span class="text-[12px] font-bold text-white uppercase tracking-tighter italic">Live in Production</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ $program->is_active ? 'checked' : '' }}>
                        <div class="w-12 h-6 bg-slate-700 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-900"></div>
                    </label>
                </div>
            </div>

            {{-- Right Main Form --}}
            <div class="lg:col-span-8 space-y-8">
                
                {{-- Data Inti --}}
                <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50 space-y-8">
                    <div class="group">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-4 ml-1 group-focus-within:text-red-900 transition-colors">Program Name</label>
                        <input type="text" name="nama_program" value="{{ old('nama_program', $program->nama_program) }}" required
                               class="w-full bg-slate-50 border-none rounded-2xl p-5 text-base font-black text-slate-800 focus:ring-2 focus:ring-red-900/10 transition-all">
                    </div>

                    <div class="group">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-4 ml-1 group-focus-within:text-red-900 transition-colors">Brief Description</label>
                        <textarea name="deskripsi" rows="4" required 
                                  class="w-full bg-slate-50 border-none rounded-3xl p-5 text-sm font-medium text-slate-600 focus:ring-2 focus:ring-red-900/10 transition-all no-scrollbar">{{ old('deskripsi', $program->deskripsi) }}</textarea>
                    </div>
                </div>

                {{-- Registration Control --}}
                <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50 border-l-[12px] border-l-red-900">
                    <div class="flex items-center gap-3 mb-8">
                        <i class="fa-solid fa-calendar-check text-red-900"></i>
                        <label class="text-[11px] font-black text-slate-900 uppercase tracking-[0.2em]">Registration Window</label>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-3">
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Opening Timestamp</span>
                            <input type="datetime-local" name="pendaftaran_buka" required
                                   value="{{ $program->pendaftaran_buka ? $program->pendaftaran_buka->format('Y-m-d\TH:i') : '' }}"
                                   class="w-full bg-slate-50 border-none rounded-2xl p-4 text-xs font-black text-slate-800 focus:ring-2 focus:ring-red-900/10">
                        </div>
                        <div class="space-y-3">
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-1">Closing Timestamp</span>
                            <input type="datetime-local" name="pendaftaran_tutup" required
                                   value="{{ $program->pendaftaran_tutup ? $program->pendaftaran_tutup->format('Y-m-d\TH:i') : '' }}"
                                   class="w-full bg-slate-50 border-none rounded-2xl p-4 text-xs font-black text-slate-800 focus:ring-2 focus:ring-red-900/10">
                        </div>
                    </div>
                </div>

                {{-- Dynamic Timeline --}}
                <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50">
                    <div class="flex items-center justify-between mb-8">
                        <label class="text-[11px] font-black text-slate-900 uppercase tracking-[0.2em]">Operational Timeline</label>
                        <button type="button" @click="timeline_rows.push({label: '', date: ''})" 
                                class="bg-red-900 text-white px-5 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-black hover:shadow-lg transition-all active:scale-95">
                            + Add Event
                        </button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(row, index) in timeline_rows" :key="index">
                            <div class="flex flex-wrap md:flex-nowrap items-center gap-4 bg-slate-50 p-4 rounded-3xl group border border-transparent hover:border-red-900/20 transition-all">
                                <div class="flex-1">
                                    <input type="text" name="timeline_label[]" x-model="row.label" placeholder="Event Label" 
                                           class="w-full bg-white border-none rounded-xl p-3 text-xs font-black text-slate-800 shadow-sm focus:ring-2 focus:ring-red-900/10">
                                </div>
                                
                                <input type="date" name="timeline_date[]" x-model="row.date" 
                                       class="w-full md:w-auto bg-white border-none rounded-xl p-3 text-xs font-black text-slate-800 shadow-sm focus:ring-2 focus:ring-red-900/10">
                                
                                <button type="button" @click="timeline_rows.length > 1 ? timeline_rows.splice(index, 1) : timeline_rows = [{label: '', date: ''}]" 
                                        class="w-12 h-12 flex items-center justify-center text-slate-300 hover:text-red-900 transition-colors">
                                    <i class="fa-solid fa-trash-can text-lg"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- Security Section --}}
                <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-xl shadow-slate-200/50">
                    <label class="text-[11px] font-black text-slate-900 uppercase tracking-[0.2em] block mb-8">Access Protocol</label>
                    <div class="grid grid-cols-2 gap-6">
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="jenis_akses" value="terbuka" x-model="jenis_akses" class="peer hidden">
                            <div class="p-6 rounded-[2rem] border-2 border-slate-50 bg-slate-50 text-center peer-checked:border-red-900 peer-checked:bg-white transition-all shadow-sm peer-checked:shadow-xl peer-checked:shadow-red-900/5">
                                <i class="fa-solid fa-lock-open block mb-3 text-xl" :class="jenis_akses == 'terbuka' ? 'text-red-900' : 'text-slate-300'"></i>
                                <span class="text-[10px] font-black uppercase tracking-widest block" :class="jenis_akses == 'terbuka' ? 'text-red-900' : 'text-slate-400'">Public</span>
                            </div>
                        </label>
                        <label class="relative cursor-pointer group">
                            <input type="radio" name="jenis_akses" value="token" x-model="jenis_akses" class="peer hidden">
                            <div class="p-6 rounded-[2rem] border-2 border-slate-50 bg-slate-50 text-center peer-checked:border-red-900 peer-checked:bg-white transition-all shadow-sm peer-checked:shadow-xl peer-checked:shadow-red-900/5">
                                <i class="fa-solid fa-shield-halved block mb-3 text-xl" :class="jenis_akses == 'token' ? 'text-red-900' : 'text-slate-300'"></i>
                                <span class="text-[10px] font-black uppercase tracking-widest block" :class="jenis_akses == 'token' ? 'text-red-900' : 'text-slate-400'">Token Required</span>
                            </div>
                        </label>
                    </div>

                    <div x-show="jenis_akses == 'token'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform -translate-y-4" class="mt-8 relative group">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-4 ml-1">Access Token</label>
                        <input type="text" name="token" x-bind:required="jenis_akses == 'token'"
                               value="{{ old('token', $program->token) }}"
                               class="w-full bg-red-900 border-none rounded-2xl p-5 text-sm font-mono font-black text-white focus:ring-0 uppercase placeholder:text-red-700">
                        <i class="fa-solid fa-key absolute right-6 bottom-5 text-red-800 text-lg"></i>
                    </div>
                </div>

                {{-- Action --}}
                <div class="pt-6">
                    <button type="submit" class="w-full bg-red-900 text-white py-6 rounded-[2.5rem] text-[12px] font-black uppercase tracking-[0.4em] hover:bg-black shadow-2xl shadow-red-900/40 transition-all active:scale-[0.97]">
                        Push Updates to Production
                    </button>
                    
                    <div class="flex items-center justify-center gap-4 mt-8 opacity-40">
                        <span class="h-[1px] w-12 bg-slate-300"></span>
                        <p class="text-[9px] text-slate-500 font-black uppercase tracking-widest italic">
                            Modified {{ $program->updated_at->diffForHumans() }}
                        </p>
                        <span class="h-[1px] w-12 bg-slate-300"></span>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<style>
    body { background-color: #F8F9FB; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    /* Menyelaraskan warna ikon kalender dengan tema Deep Red */
    input[type="datetime-local"]::-webkit-calendar-picker-indicator,
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(14%) sepia(85%) saturate(4784%) hue-rotate(355deg) brightness(88%) contrast(110%);
        cursor: pointer;
    }
</style>
@endsection