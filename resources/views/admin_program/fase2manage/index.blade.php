@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    
    {{-- Top Control Bar --}}
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 mb-12">
        <div class="relative">
            <h1 class="text-5xl font-black text-slate-900 uppercase tracking-tighter leading-[0.8] mb-4">
                Phase 2 <span class="text-red-900 italic">Master</span>
            </h1>
            <div class="flex items-center gap-3">
                <span class="w-8 h-1 bg-red-900"></span>
                <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.3em]">Program Identity & Core Governance</p>
            </div>
        </div>

        <a href="{{ route('admin.fase2.create') }}" class="group relative inline-flex items-center bg-slate-900 text-white px-10 py-5 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] shadow-[8px_8px_0px_0px_rgba(127,29,29,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all">
            <i class="fa-solid fa-plus mr-3 text-[8px] group-hover:rotate-90 transition-transform"></i> Setup New Phase
        </a>
    </div>

    {{-- Main Terminal Table --}}
    <div class="bg-white border-4 border-slate-900 rounded-[2.5rem] shadow-[16px_16px_0px_0px_rgba(241,245,249,1)] overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900">
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Parent Program</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Phase Definition</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-center">Protocol Status</th>
                    <th class="p-6 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 text-right">Operational Control</th>
                </tr>
            </thead>
            <tbody class="divide-y-4 divide-slate-900">
                @foreach($identities as $idty)
                <tr class="hover:bg-slate-50 transition-colors group">
                    <td class="p-6">
                        <div class="flex flex-col">
                            <span class="text-sm font-black text-slate-900 uppercase tracking-tight group-hover:text-red-900 transition-colors">{{ $idty->program->nama_program }}</span>
                            <span class="text-[9px] font-mono font-bold text-slate-400 mt-1 italic tracking-widest">ID: //NODE_{{ $idty->program_id }}</span>
                        </div>
                    </td>
                    <td class="p-6">
                        <div class="px-4 py-2 bg-slate-100 rounded-xl border-2 border-slate-200 inline-block">
                            <span class="text-[11px] font-black text-slate-600 uppercase tracking-tighter">{{ $idty->judul_fase }}</span>
                        </div>
                    </td>
                    <td class="p-6 text-center">
                        <div class="inline-flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full {{ $idty->is_active ? 'bg-green-500 animate-pulse' : 'bg-red-500' }}"></span>
                            <span class="text-[9px] font-black uppercase tracking-widest {{ $idty->is_active ? 'text-green-600' : 'text-red-600' }}">
                                {{ $idty->is_active ? 'Active Node' : 'Suspended' }}
                            </span>
                        </div>
                    </td>
                    <td class="p-6">
                        <div class="flex items-center justify-end gap-3">
                            {{-- Action Group --}}
                            <div class="flex bg-slate-100 p-1.5 rounded-2xl border-2 border-slate-200 gap-1.5">
                                <a href="{{ route('admin.fase2.invitation.index', $idty->program_id) }}" 
                                   class="px-4 py-2 bg-white text-slate-900 text-[9px] font-black uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all rounded-xl border border-slate-200 shadow-sm flex items-center gap-2 group/btn">
                                    <i class="fa-solid fa-paper-plane text-[8px]"></i> Invite
                                </a>

                                <a href="{{ route('admin.fase2.finance.term.index', $idty->id) }}" 
                                   class="px-4 py-2 bg-white text-amber-600 text-[9px] font-black uppercase tracking-widest hover:bg-amber-500 hover:text-white transition-all rounded-xl border border-slate-200 shadow-sm flex items-center gap-2 group/fin">
                                    <i class="fa-solid fa-coins text-[8px]"></i> Finance
                                </a>

                                <a href="{{ route('admin.fase2.monitoring.index', $idty->id) }}" 
                                   class="px-4 py-2 bg-white text-slate-400 text-[9px] font-black uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all rounded-xl border border-slate-200 shadow-sm flex items-center gap-2">
                                    <i class="fa-solid fa-gauge-high text-[8px]"></i> Stats
                                </a>
                            </div>

                            {{-- Utility Group --}}
                            <div class="flex items-center gap-1 ml-4 border-l-2 border-slate-200 pl-4">
                                <a href="{{ route('admin.fase2.edit', $idty->id) }}" class="w-9 h-9 flex items-center justify-center text-slate-400 hover:text-slate-900 hover:bg-slate-100 rounded-xl transition-all" title="Edit Master">
                                    <i class="fa-solid fa-pen-nib text-xs"></i>
                                </a>
                                
                                <form action="{{ route('admin.fase2.toggle', $idty->id) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="w-9 h-9 flex items-center justify-center text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded-xl transition-all" title="Toggle Visibility">
                                        <i class="fa-solid {{ $idty->is_active ? 'fa-eye' : 'fa-eye-slash' }} text-xs"></i>
                                    </button>
                                </form>

                                <form action="{{ route('admin.fase2.destroy', $idty->id) }}" method="POST" class="inline" onsubmit="return confirm('Destructive Action: Permanent wipe identity?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-9 h-9 flex items-center justify-center text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition-all" title="Delete">
                                        <i class="fa-solid fa-trash-can text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Bottom Settings Shortcut --}}
    <div class="mt-12 grid grid-cols-1 md:grid-cols-2 gap-8">
        <a href="{{ route('admin.fase2.report.index') }}" class="group p-8 border-4 border-slate-900 bg-white rounded-[2rem] shadow-[8px_8px_0px_0px_rgba(59,130,246,1)] hover:shadow-none hover:translate-x-1 hover:translate-y-1 transition-all flex items-center justify-between">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center border-2 border-blue-100 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                    <i class="fa-solid fa-sliders text-2xl"></i>
                </div>
                <div>
                    <p class="text-[12px] font-black uppercase tracking-widest text-slate-900">System Configuration</p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase mt-1 italic">Saklar & LPJ Master Logic</p>
                </div>
            </div>
            <i class="fa-solid fa-arrow-right text-slate-300 group-hover:translate-x-2 transition-transform"></i>
        </a>
    </div>

    <div class="mt-12">
        {{ $identities->links() }}
    </div>
</div>

<style>
    body { background-color: #FAFAFA; }
    /* Pagination Overrides */
    .pagination { @apply flex gap-2; }
    .page-item .page-link { @apply border-2 border-slate-900 rounded-xl font-black text-[10px] uppercase px-4 py-2 shadow-[4px_4px_0px_0px_rgba(0,0,0,1)] hover:shadow-none transition-all; }
    .page-item.active .page-link { @apply bg-red-900 text-white border-red-900; }
</style>
@endsection