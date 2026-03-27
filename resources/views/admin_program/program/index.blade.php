@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    
    {{-- Header Section --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-16">
        <div>
            <h1 class="text-5xl font-black text-slate-900 uppercase tracking-tighter leading-[0.85]">
                Program <span class="text-red-900">Vault</span>
            </h1>
            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-[0.3em] mt-5 flex items-center gap-3">
                <span class="w-12 h-[1px] bg-red-900"></span>
                Registry & Access Management System
            </p>
        </div>
        
        <a href="{{ route('admin.program.create') }}" class="inline-flex items-center bg-slate-900 text-white px-10 py-5 rounded-[2rem] text-[10px] font-black uppercase tracking-[0.2em] hover:bg-red-900 shadow-2xl shadow-slate-200 transition-all active:scale-95 group">
            <i class="fa-solid fa-plus mr-3 text-[8px] group-hover:rotate-90 transition-transform"></i> Initialize New Program
        </a>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 group hover:border-red-900/20 transition-all">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-900 group-hover:bg-red-900 group-hover:text-white transition-all">
                    <i class="fa-solid fa-layer-group text-sm"></i>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Database</span>
            </div>
            <div class="text-4xl font-black text-slate-900 leading-none tracking-tighter">{{ $programs->count() }}</div>
            <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-2 italic">Total Registered Instances</div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-red-50 flex items-center justify-center text-red-900">
                    <i class="fa-solid fa-unlock-keyhole text-sm"></i>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Public</span>
            </div>
            <div class="text-4xl font-black text-slate-900 leading-none tracking-tighter">{{ $programs->where('jenis_akses', 'terbuka')->count() }}</div>
            <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-2 italic">Open Access Protocols</div>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 group">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-2xl bg-slate-900 flex items-center justify-center text-white">
                    <i class="fa-solid fa-shield-halved text-sm"></i>
                </div>
                <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Encrypted</span>
            </div>
            <div class="text-4xl font-black text-slate-900 leading-none tracking-tighter">{{ $programs->where('jenis_akses', 'token')->count() }}</div>
            <div class="text-[9px] font-black text-slate-400 uppercase tracking-widest mt-2 italic">Token Restricted Nodes</div>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="bg-white rounded-[3rem] border border-slate-100 shadow-2xl shadow-slate-200/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-0">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-10 py-7 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100">Program Identity</th>
                        <th class="px-10 py-7 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100 text-center">Time Window</th>
                        <th class="px-10 py-7 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100 text-center">Access Level</th>
                        <th class="px-10 py-7 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100 text-center">Operations</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($programs as $program)
                    <tr class="group hover:bg-slate-50/30 transition-all duration-300">
                        <td class="px-10 py-8">
                            <div class="flex items-center gap-6">
                                <div class="relative">
                                    @if($program->thumbnail)
                                        <img src="{{ asset('storage/' . $program->thumbnail) }}" class="w-16 h-16 rounded-[1.25rem] object-cover shadow-lg grayscale group-hover:grayscale-0 transition-all duration-700">
                                    @else
                                        <div class="w-16 h-16 rounded-[1.25rem] bg-slate-100 flex items-center justify-center text-slate-300">
                                            <i class="fa-solid fa-microchip text-lg"></i>
                                        </div>
                                    @endif
                                    <div class="absolute -top-2 -right-2 w-5 h-5 {{ $program->is_active ? 'bg-red-900' : 'bg-slate-300' }} border-4 border-white rounded-full"></div>
                                </div>
                                <div>
                                    <h4 class="text-sm font-black text-slate-900 uppercase tracking-tight">{{ $program->nama_program }}</h4>
                                    <p class="text-[10px] text-slate-400 mt-1.5 line-clamp-1 max-w-[240px] font-medium italic">/ {{ $program->deskripsi }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-10 py-8">
                            <div class="flex flex-col items-center gap-2">
                                <div class="px-4 py-2 bg-slate-50 rounded-xl flex items-center gap-4 border border-slate-100">
                                    <div class="text-center">
                                        <span class="block text-[8px] font-black text-slate-300 uppercase tracking-widest mb-0.5">Start</span>
                                        <span class="text-[10px] font-black text-slate-700">{{ $program->pendaftaran_buka ? $program->pendaftaran_buka->format('d.m.y') : '--' }}</span>
                                    </div>
                                    <div class="w-[1px] h-4 bg-slate-200"></div>
                                    <div class="text-center">
                                        <span class="block text-[8px] font-black text-slate-300 uppercase tracking-widest mb-0.5">End</span>
                                        <span class="text-[10px] font-black text-slate-700 text-red-900">{{ $program->pendaftaran_tutup ? $program->pendaftaran_tutup->format('d.m.y') : '--' }}</span>
                                    </div>
                                </div>

                                @php
                                    $now = now();
                                    $is_open = $program->pendaftaran_buka <= $now && $program->pendaftaran_tutup >= $now;
                                    $not_started = $program->pendaftaran_buka > $now;
                                @endphp
                                
                                @if($is_open)
                                    <span class="text-[8px] font-black uppercase tracking-[0.3em] text-red-900 flex items-center gap-2">
                                        <span class="w-1 h-1 bg-red-900 rounded-full animate-ping"></span> Live Now
                                    </span>
                                @elseif($not_started)
                                    <span class="text-[8px] font-black uppercase tracking-[0.3em] text-blue-500">Scheduled</span>
                                @else
                                    <span class="text-[8px] font-black uppercase tracking-[0.3em] text-slate-300">Archived</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-10 py-8 text-center">
                            <div class="inline-flex flex-col items-center">
                                @if($program->jenis_akses == 'terbuka')
                                    <span class="px-4 py-1.5 bg-red-50 text-red-900 text-[9px] font-black uppercase tracking-[0.2em] rounded-full border border-red-100">Open Access</span>
                                @else
                                    <span class="px-4 py-1.5 bg-slate-900 text-white text-[9px] font-black uppercase tracking-[0.2em] rounded-full shadow-lg shadow-slate-200">Token Secured</span>
                                    <code class="text-[10px] font-mono font-bold text-slate-300 mt-2 tracking-widest">{{ $program->token }}</code>
                                @endif
                            </div>
                        </td>
                        <td class="px-10 py-8">
                            <div class="flex justify-center items-center gap-3">
                                <a href="{{ route('admin.program.pendaftar', $program->id) }}" class="w-11 h-11 flex items-center justify-center rounded-2xl bg-white border border-slate-100 text-slate-400 hover:text-white hover:bg-slate-900 hover:border-slate-900 transition-all shadow-sm group/btn" title="View Applicants">
                                    <i class="fa-solid fa-users-rays text-xs group-hover/btn:scale-110 transition-transform"></i>
                                </a>
                                <a href="{{ route('admin.program.edit', $program->id) }}" class="w-11 h-11 flex items-center justify-center rounded-2xl bg-white border border-slate-100 text-slate-400 hover:text-white hover:bg-red-900 hover:border-red-900 transition-all shadow-sm group/btn" title="Edit Configuration">
                                    <i class="fa-solid fa-sliders text-xs group-hover/btn:scale-110 transition-transform"></i>
                                </a>
                                <form action="{{ route('admin.program.destroy', $program->id) }}" method="POST" onsubmit="return confirm('Wipe this program data from the vault?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-11 h-11 flex items-center justify-center rounded-2xl bg-white border border-slate-100 text-slate-400 hover:text-red-600 hover:border-red-100 transition-all shadow-sm group/btn">
                                        <i class="fa-solid fa-trash-can text-xs group-hover/btn:scale-110 transition-transform"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-10 py-32 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mb-6 border border-slate-100">
                                    <i class="fa-solid fa-ghost text-3xl text-slate-200"></i>
                                </div>
                                <p class="text-[11px] text-slate-400 font-black uppercase tracking-[0.4em]">Null Pointer: No Programs Found</p>
                                <a href="{{ route('admin.program.create') }}" class="mt-6 text-[10px] font-black text-red-900 uppercase underline tracking-widest hover:text-slate-900 transition-colors">Initialize First Node</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    body { background-color: #F8F9FB; }
    /* Smooth line clamp for descriptions */
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection