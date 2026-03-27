@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">
    <div class="flex items-center justify-between mb-10 pb-6 border-b-2 border-slate-900">
        <div>
            <a href="{{ route('admin.fase2.tor.index') }}" class="text-[10px] font-black uppercase text-slate-400 hover:text-red-600 transition-all tracking-[0.2em]">
                <i class="fa-solid fa-arrow-left mr-2"></i> Back to Dashboard
            </a>
            <h1 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter mt-2">
                Configure <span class="text-red-600">TOR Template</span>
            </h1>
        </div>
        
        <form action="{{ route('admin.fase2.tor.settings.toggle', $template->id) }}" method="POST">
            @csrf @method('PATCH')
            <button type="submit" class="px-6 py-3 {{ $template->is_active ? 'bg-green-600' : 'bg-slate-400' }} text-white text-[10px] font-black uppercase tracking-widest shadow-[4px_4px_0px_0px_rgba(15,23,42,1)] hover:translate-y-1 hover:shadow-none transition-all flex items-center gap-3">
                <div class="w-2 h-2 rounded-full bg-white {{ $template->is_active ? 'animate-pulse' : 'opacity-50' }}"></div>
                Status: {{ $template->is_active ? 'ACTIVE' : 'INACTIVE' }}
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border-2 border-slate-900 p-8 shadow-[8px_8px_0px_0px_rgba(15,23,42,1)]">
                <h3 class="text-[11px] font-black uppercase tracking-[0.2em] text-red-600 mb-6 italic italic">
                    <i class="fa-solid fa-pen-nib mr-2"></i> Basic Information
                </h3>
                
                <form action="{{ route('admin.fase2.tor.update', $template->id) }}" method="POST">
                    @csrf @method('PUT')
                    
                    {{-- Hidden fields agar status & timeline tidak hilang saat update basic info --}}
                    <input type="hidden" name="is_active" value="{{ $template->is_active }}">
                    <input type="hidden" name="allow_revision" value="{{ $template->allow_revision }}">

                    <div class="space-y-6">
                        <div>
                            <label class="text-[9px] font-black uppercase text-slate-500 mb-2 block italic tracking-widest">Template Title</label>
                            <input type="text" name="title" value="{{ old('title', $template->title) }}" required
                                   class="w-full bg-slate-50 border-2 border-slate-100 p-4 text-xs font-bold focus:border-red-600 focus:ring-0 outline-none transition-all placeholder:text-slate-300">
                        </div>

                        <div>
                            <label class="text-[9px] font-black uppercase text-slate-500 mb-2 block italic tracking-widest">Target Program</label>
                            <select name="program_id" required class="w-full bg-slate-50 border-2 border-slate-100 p-4 text-xs font-bold focus:border-red-600 focus:ring-0 outline-none transition-all">
                                @foreach($programs as $prog)
                                    <option value="{{ $prog->id }}" {{ $template->program_id == $prog->id ? 'selected' : '' }}>
                                        {{ strtoupper($prog->nama_program) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="text-[9px] font-black uppercase text-slate-500 mb-2 block italic tracking-widest">Description / Internal Note</label>
                            <textarea name="description" rows="4" 
                                      class="w-full bg-slate-50 border-2 border-slate-100 p-4 text-xs font-bold focus:border-red-600 focus:ring-0 outline-none transition-all placeholder:text-slate-300"
                                      placeholder="Tambahkan catatan internal mengenai template ini...">{{ old('description', $template->description) }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-4 bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.3em] hover:bg-red-600 transition-all shadow-[4px_4px_0px_0px_rgba(220,38,38,1)] active:translate-y-1 active:shadow-none">
                            Update Basic Info
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-red-600 p-8 flex items-center justify-between text-white group cursor-pointer transition-all hover:bg-slate-900 shadow-[8px_8px_0px_0px_rgba(224,224,224,1)] hover:shadow-none" 
                 onclick="window.location='{{ route('admin.fase2.tor.sections.index', $template->id) }}'">
                <div>
                    <h3 class="text-xl font-black uppercase italic italic tracking-tighter">Design Form Components</h3>
                    <p class="text-[10px] font-bold uppercase opacity-80 mt-1 tracking-widest">Kelola pertanyaan, tabel dinamis, dan upload gambar</p>
                </div>
                <div class="w-14 h-14 bg-white/10 flex items-center justify-center group-hover:bg-white group-hover:text-slate-900 transition-all">
                    <i class="fa-solid fa-layer-group fa-xl"></i>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <form action="{{ route('admin.fase2.tor.settings.update_timeline', $template->id) }}" method="POST">
                @csrf @method('PUT')
                
                <div class="sticky top-10 space-y-6">
                    {{-- Component Timeline --}}
                    @include('Admin.components.admin-period-settings', ['template' => $template])
                    
                    <button type="submit" class="w-full py-4 bg-red-600 text-white text-[10px] font-black uppercase tracking-[0.3em] hover:bg-slate-900 transition-all shadow-[6px_6px_0px_0px_rgba(15,23,42,1)] active:translate-y-1 active:shadow-none">
                        Save Timeline Changes
                    </button>

                    <div class="p-5 bg-slate-50 border-2 border-slate-900 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-slate-900/5 rotate-45 translate-x-8 -translate-y-8"></div>
                        <h4 class="text-[10px] font-black uppercase text-slate-900 flex items-center gap-2 relative z-10">
                            <i class="fa-solid fa-shield-halved text-red-600"></i> Automation Note
                        </h4>
                        <p class="text-[9px] font-bold text-slate-500 mt-3 leading-relaxed uppercase relative z-10 italic">
                            Sistem akan memantau waktu secara otomatis. Jika melewati deadline, akses pengisian akan langsung dialihkan ke mode <span class="text-slate-900 font-black">View-Only</span> bagi peserta.
                        </p>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection