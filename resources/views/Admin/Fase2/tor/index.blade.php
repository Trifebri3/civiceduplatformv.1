@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">
    <div class="flex items-center justify-between mb-10 pb-6 border-b-2 border-slate-900">
        <div>
            <h1 class="text-3xl font-black text-slate-900 uppercase italic tracking-tighter">
                TOR <span class="text-red-600">Builder</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Master Template & Timeline Management</p>
        </div>
        <a href="{{ route('admin.fase2.tor.create') }}" class="px-6 py-3 bg-slate-900 text-white text-[10px] font-black uppercase tracking-widest hover:bg-red-600 transition-all shadow-[4px_4px_0px_0px_rgba(220,38,38,1)]">
            + Create New Template
        </a>
    </div>

    <div class="grid grid-cols-1 gap-6">
        @foreach($templates as $tmpl)
        <div class="group bg-white border-2 {{ $tmpl->is_active ? 'border-slate-100' : 'border-dashed border-slate-200 opacity-70' }} p-6 hover:border-slate-900 transition-all flex flex-col md:flex-row md:items-center justify-between gap-4">
            
            <div class="flex items-center gap-6">
                <div class="w-14 h-14 {{ $tmpl->is_active ? 'bg-slate-50 text-slate-400' : 'bg-slate-100 text-slate-300' }} flex items-center justify-center group-hover:bg-red-50 group-hover:text-red-600 transition-colors border border-transparent group-hover:border-red-100">
                    <i class="fa-solid fa-calendar-check fa-lg"></i>
                </div>
                <div>
                    <div class="flex items-center gap-3">
                        <h3 class="text-sm font-black uppercase text-slate-900">{{ $tmpl->title }}</h3>
                        @if($tmpl->is_active)
                            <span class="text-[8px] bg-green-100 text-green-700 px-2 py-0.5 font-black uppercase tracking-tighter">Active</span>
                        @else
                            <span class="text-[8px] bg-slate-100 text-slate-500 px-2 py-0.5 font-black uppercase tracking-tighter">Inactive</span>
                        @endif
                    </div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter mt-0.5">{{ $tmpl->program->nama_program }}</p>
                    
                    <div class="mt-2 flex items-center gap-4 text-[9px] font-bold uppercase tracking-widest">
                        <span class="text-slate-500"><i class="fa-solid fa-clock mr-1"></i> Start: {{ $tmpl->start_at ? $tmpl->start_at->format('d M Y H:i') : 'NOT SET' }}</span>
                        <span class="text-red-500"><i class="fa-solid fa-hourglass-end mr-1"></i> End: {{ $tmpl->end_at ? $tmpl->end_at->format('d M Y H:i') : 'NOT SET' }}</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap md:flex-nowrap">
                <a href="{{ route('admin.fase2.monitoring.index', $tmpl->id) }}" class="px-4 py-2 bg-red-50 text-red-600 text-[9px] font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all border border-red-100">
                    <i class="fa-solid fa-users-viewfinder mr-1"></i> Submissions
                </a>

                <a href="{{ route('admin.fase2.tor.sections.index', $tmpl->id) }}" class="px-4 py-2 bg-slate-100 text-slate-600 text-[9px] font-black uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all border border-slate-200">
                    <i class="fa-solid fa-layer-group mr-1"></i> Design Form
                </a>

                <div class="flex items-center gap-1 ml-2 border-l border-slate-200 pl-3">
                    <a href="{{ route('admin.fase2.tor.edit', $tmpl->id) }}" class="p-2 text-slate-300 hover:text-slate-900 transition-colors">
                        <i class="fa-solid fa-gear"></i>
                    </a>
                    <form action="{{ route('admin.fase2.tor.destroy', $tmpl->id) }}" method="POST" onsubmit="return confirm('Hapus seluruh template & data terkait?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="p-2 text-slate-300 hover:text-red-600 transition-colors">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($templates->isEmpty())
    <div class="py-20 text-center border-4 border-dashed border-slate-100">
        <p class="text-[10px] font-black uppercase text-slate-300 tracking-[0.3em]">No templates found. Start by creating one.</p>
    </div>
    @endif
</div>
@endsection