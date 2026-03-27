@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    
    {{-- Header & Logic Control --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-8 border-b border-slate-100 pb-8">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <span class="w-8 h-[2px] bg-red-900"></span>
                <p class="text-[9px] font-black text-red-900 uppercase tracking-[0.3em]">System: Finance Watch</p>
            </div>
            <h1 class="text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Monitoring <span class="text-slate-300 italic">Keuangan</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-3 italic">
                Centralized Submission Audit Node
            </p>
        </div>

        {{-- Filter Status: Minimalist Pill --}}
        <div class="flex flex-wrap gap-2">
            @foreach(['pending', 'approved', 'revision_required'] as $status)
                <a href="?status={{ $status }}" 
                   class="px-4 py-2 text-[9px] font-black uppercase tracking-widest transition-all border 
                   {{ request('status') == $status ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-400 border-slate-100 hover:border-red-900 hover:text-red-900' }}">
                    {{ str_replace('_', ' ', $status) }}
                </a>
            @endforeach
            @if(request('status'))
                <a href="{{ request()->url() }}" class="px-4 py-2 text-[9px] font-black uppercase tracking-widest text-red-900 border border-red-900 hover:bg-red-900 hover:text-white transition-all">
                    Reset
                </a>
            @endif
        </div>
    </div>

    {{-- Data Grid: High Density Table --}}
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="text-left border-b-2 border-slate-900">
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic w-1/4">User / Program Node</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic text-center">Protocol Term</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic text-right">Value (IDR)</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic text-center">Status Index</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic text-right">Operation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50 text-slate-900">
                @forelse($submissions as $s)
                <tr class="group hover:bg-slate-50 transition-all">
                    <td class="py-6">
                        <p class="text-[11px] font-black uppercase tracking-tight group-hover:text-red-900 transition-colors">{{ $s->user->name }}</p>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest mt-0.5 truncate max-w-xs">{{ $s->term->torTemplate->title ?? 'N/A' }}</p>
                    </td>
                    <td class="py-6 text-center">
                        <span class="text-[10px] font-mono font-black text-slate-300 group-hover:text-slate-900 uppercase">
                            {{ $s->term->title }}
                        </span>
                    </td>
                    <td class="py-6 text-right">
                        <p class="text-xs font-black tracking-tight italic">{{ number_format($s->total_requested) }}</p>
                    </td>
                    <td class="py-6 text-center">
                        @php
                            $colors = [
                                'pending' => 'text-amber-500',
                                'approved' => 'text-green-600',
                                'revision_required' => 'text-red-900',
                                'rejected' => 'text-slate-900',
                            ];
                        @endphp
                        <span class="text-[9px] font-black uppercase tracking-widest {{ $colors[$s->status] ?? 'text-slate-400' }}">
                            {{ str_replace('_', ' ', $s->status) }}
                        </span>
                    </td>
                    <td class="py-6 text-right">
                        <a href="{{ route('admin.fase2.finance.show', $s->id) }}" 
                           class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-900 border-b-2 border-slate-900 pb-0.5 hover:text-red-900 hover:border-red-900 transition-all">
                            Review <i class="fa-solid fa-arrow-right-long ml-2 text-[8px]"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-24 text-center">
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.4em] italic">No pending submissions in current node</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination: Simple Style --}}
    <div class="mt-12 pt-8 border-t border-slate-50">
        {{ $submissions->links('pagination::simple-tailwind') }}
    </div>

</div>

<style>
    body { background-color: #ffffff; }
    /* Simple custom scrollbar for overflow tables */
    ::-webkit-scrollbar { width: 4px; height: 4px; }
    ::-webkit-scrollbar-thumb { background: #0F172A; }
</style>
@endsection