@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    
    {{-- Top Navigation & Header --}}
    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-8">
        <div class="space-y-4">
            <a href="{{ route('admin.program.index') }}" class="group inline-flex items-center text-[10px] font-black uppercase tracking-[0.4em] text-slate-400 hover:text-red-900 transition-all">
                <i class="fa-solid fa-chevron-left mr-3 group-hover:-translate-x-1 transition-transform"></i> Return to Registry
            </a>
            <h1 class="text-4xl font-black text-slate-900 uppercase tracking-tighter leading-none">
                Participant <span class="text-red-900">Manifest</span>
            </h1>
            <div class="flex items-center gap-3">
                <span class="px-3 py-1 bg-slate-900 text-white text-[9px] font-black uppercase tracking-widest rounded-md">
                    Node: {{ $program->nama_program }}
                </span>
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                    / {{ $program->registrations->count() }} Encrypted Records Found
                </span>
            </div>
        </div>

        <a href="{{ route('admin.program.pdf', $program->id) }}" 
           class="inline-flex items-center bg-white border-2 border-slate-900 text-slate-900 px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-slate-900 hover:text-white transition-all shadow-2xl shadow-slate-200 active:scale-95 group">
            <i class="fa-solid fa-file-export mr-3 text-red-900 group-hover:text-white"></i> Export System Report (PDF)
        </a>
    </div>

    {{-- Main Data Terminal --}}
    <div class="bg-white rounded-[3rem] border border-slate-100 shadow-2xl shadow-slate-200/60 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-0">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-10 py-7 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100">User Identity</th>
                        <th class="px-10 py-7 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100 text-center">Identification Number</th>
                        <th class="px-10 py-7 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100 text-center">Timestamp</th>
                        <th class="px-10 py-7 text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 border-b border-slate-100 text-center">Verification</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($program->registrations as $reg)
                    <tr class="group hover:bg-slate-50/40 transition-all duration-300">
                        <td class="px-10 py-8">
                            <div class="flex items-center gap-6">
                                <div class="relative">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-900 flex items-center justify-center text-white text-xs font-black shadow-xl shadow-slate-200 group-hover:bg-red-900 transition-colors duration-500">
                                        {{ strtoupper(substr($reg->user->name, 0, 2)) }}
                                    </div>
                                    <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></div>
                                </div>
                                <div>
                                    <div class="text-sm font-black text-slate-900 uppercase tracking-tight group-hover:text-red-900 transition-colors">{{ $reg->user->name }}</div>
                                    <div class="text-[10px] text-slate-400 font-bold tracking-widest mt-1 uppercase italic">{{ $reg->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-10 py-8 text-center">
                            <span class="px-5 py-2.5 bg-slate-50 border border-slate-100 rounded-xl text-[11px] font-mono font-black text-slate-700 tracking-tighter group-hover:border-red-200 transition-colors">
                                {{ $reg->nomor_induk }}
                            </span>
                        </td>
                        <td class="px-10 py-8 text-center">
                            <div class="inline-block text-left">
                                <div class="text-[11px] text-slate-900 font-black uppercase tracking-tighter">{{ $reg->registered_at->format('d M, Y') }}</div>
                                <div class="text-[9px] text-slate-400 font-bold uppercase tracking-[0.2em] mt-1 flex items-center">
                                    <i class="fa-regular fa-clock mr-1.5 text-red-900"></i> {{ $reg->registered_at->format('H:i') }} <span class="ml-1 opacity-50">WIB</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-10 py-8 text-center">
                            @if($reg->status == 'aktif')
                                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-red-50 rounded-full border border-red-100 group-hover:bg-red-900 group-hover:text-white transition-all duration-500">
                                    <i class="fa-solid fa-certificate text-[8px]"></i>
                                    <span class="text-[9px] font-black uppercase tracking-[0.2em]">Verified</span>
                                </div>
                            @else
                                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-slate-50 rounded-full border border-slate-100">
                                    <span class="text-[9px] font-black uppercase tracking-[0.2em] text-slate-400">{{ $reg->status }}</span>
                                </div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-10 py-32 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mb-6 border border-slate-100">
                                    <i class="fa-solid fa-database text-3xl text-slate-100"></i>
                                </div>
                                <p class="text-[11px] text-slate-300 font-black uppercase tracking-[0.4em]">Error: Zero Participants Detected</p>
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
    
    @media print {
        .bg-white { box-shadow: none !important; border: 1px solid #000 !important; }
        button, a, .no-print { display: none !important; }
        body { background: white !important; }
        .text-red-900 { color: #000 !important; }
    }
</style>
@endsection