@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-12">

    {{-- Top Navigation & Header --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6 border-b border-slate-100 pb-8">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <span class="w-8 h-[2px] bg-red-900"></span>
                <p class="text-[9px] font-black text-red-900 uppercase tracking-[0.3em]">Finance Protocol</p>
            </div>
            <h1 class="text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Finance <span class="text-slate-300 italic">Terms</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-3">
                Target Node: <span class="text-slate-900">{{ $template->title }}</span>
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.fase2.finance.index') }}" class="px-4 py-2 text-[9px] font-black uppercase tracking-widest text-slate-400 hover:text-slate-900 transition-colors border border-slate-100">
                Monitoring Center
            </a>
            <a href="{{ route('admin.fase2.finance.term.create', $template->id) }}" 
               class="bg-slate-900 text-white px-6 py-2 text-[9px] font-black uppercase tracking-widest hover:bg-red-900 transition-all">
                Add New Term
            </a>
        </div>
    </div>

    {{-- Stats Row: Ultra Minimal --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-12">
        <div class="border-l-2 border-slate-900 pl-4">
            <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 italic">Phases</p>
            <p class="text-xl font-black text-slate-900">{{ $terms->count() }} UNITS</p>
        </div>
        <div class="border-l-2 border-slate-100 pl-4 hover:border-red-900 transition-colors">
            <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-1 italic">TOR Status</p>
            <p class="text-xl font-black text-slate-900 uppercase">Ready</p>
        </div>
    </div>

    {{-- List Termin: Table Style for Space Efficiency --}}
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="text-left border-b-2 border-slate-900">
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic w-16">Ord.</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Term Designation</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Window</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic text-center">Engine</th>
                    <th class="py-4 text-[9px] font-black uppercase tracking-widest text-slate-400 italic text-right">Operation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($terms as $term)
                    <tr class="group hover:bg-slate-50 transition-colors">
                        <td class="py-6 font-mono text-xs font-black text-slate-300 group-hover:text-red-900">
                            #{{ str_pad($term->order, 2, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="py-6">
                            <h3 class="text-xs font-black uppercase tracking-tight text-slate-900 group-hover:italic">{{ $term->title }}</h3>
                            <p class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">
                                {{ count($term->rab_config ?? []) }} Items Configured
                            </p>
                        </td>
                        <td class="py-6 font-mono text-[10px] text-slate-500 uppercase tracking-tighter">
                            {{ $term->start_at->format('d/m/y') }} — {{ $term->end_at->format('d/m/y') }}
                        </td>
                        <td class="py-6">
                            <form action="{{ route('admin.fase2.finance.term.toggle', $term->id) }}" method="POST" class="flex justify-center">
                                @csrf @method('PATCH')
                                <button type="submit" class="flex items-center gap-2 group/btn">
                                    <span class="text-[8px] font-black uppercase tracking-widest {{ $term->is_active ? 'text-green-600' : 'text-slate-300' }}">
                                        {{ $term->is_active ? 'Online' : 'Offline' }}
                                    </span>
                                    <div class="w-6 h-3 border border-slate-200 relative p-0.5">
                                        <div class="w-1.5 h-1.5 {{ $term->is_active ? 'bg-red-900 ml-auto' : 'bg-slate-200' }} transition-all"></div>
                                    </div>
                                </button>
                            </form>
                        </td>
                        <td class="py-6 text-right">
                            <div class="flex items-center justify-end gap-4">
                                <a href="{{ route('admin.fase2.finance.term.edit', $term->id) }}" class="text-[9px] font-black uppercase tracking-widest text-slate-300 hover:text-slate-900 transition-colors border-b border-transparent hover:border-slate-900">
                                    Edit
                                </a>
                                <form action="{{ route('admin.fase2.finance.term.destroy', $term->id) }}" method="POST" onsubmit="return confirm('Confirm Deletion?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-slate-200 hover:text-red-900 transition-colors">
                                        <i class="fa-solid fa-xmark text-[10px]"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-24 text-center">
                            <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.4em] italic text-center">Database Empty: No Finance Terms Found</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<style>
    body { background-color: #ffffff; }
    ::-webkit-scrollbar { width: 4px; }
    ::-webkit-scrollbar-thumb { background: #1e293b; }
</style>
@endsection