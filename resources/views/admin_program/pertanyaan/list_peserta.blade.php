@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
    
    {{-- Top Navigation & Stats --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 mb-12">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <span class="w-10 h-1 bg-red-600 rounded-full"></span>
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em]">Submission Data</span>
            </div>
            <h2 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                Monitoring <span class="text-red-600">Jawaban</span>
            </h2>
            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-widest mt-3 italic">
                Review and analyze participant screening results
            </p>
        </div>
        
        <div class="flex items-center gap-4">
            <div class="bg-white px-6 py-4 rounded-[1.5rem] border border-slate-100 shadow-sm flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-red-600 shadow-inner">
                    <i class="fa-solid fa-users text-sm"></i>
                </div>
                <div>
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">Total Peserta</p>
                    <p class="text-lg font-black text-slate-800 leading-none tracking-tighter">{{ $users->count() }} <span class="text-[10px] text-slate-400 uppercase tracking-widest ml-1 font-bold">Orang</span></p>
                </div>
            </div>
        </div>
    </div>

    {{-- Table Section --}}
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40 overflow-hidden">
        <div class="overflow-x-auto no-scrollbar">
            <table class="w-full text-left border-separate border-spacing-0">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-8 py-6 text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 border-b border-slate-100">Participant Info</th>
                        <th class="px-8 py-6 text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 border-b border-slate-100">Identification</th>
                        <th class="px-8 py-6 text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 border-b border-slate-100">Completion Time</th>
                        <th class="px-8 py-6 text-[9px] font-black uppercase tracking-[0.3em] text-slate-400 border-b border-slate-100 text-center">Action Control</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($users as $user)
                    <tr class="hover:bg-slate-50/30 transition-all group">
                        <td class="px-8 py-8">
                            <div class="flex items-center gap-5">
                                <div class="relative shrink-0">
                                    <div class="w-14 h-14 rounded-2xl bg-slate-900 flex items-center justify-center text-white font-black text-sm shadow-xl shadow-slate-200 group-hover:bg-red-600 transition-colors duration-300">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 border-4 border-white rounded-full"></div>
                                </div>
                                <div>
                                    <h4 class="text-[13px] font-black text-slate-800 uppercase italic tracking-tight group-hover:text-red-600 transition-colors leading-none mb-1.5">{{ $user->name }}</h4>
                                    <p class="text-[10px] text-slate-400 font-bold lowercase tracking-tight">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        
                        <td class="px-8 py-8">
                            <div class="inline-block px-4 py-2 bg-slate-50 rounded-xl border border-slate-100">
                                <span class="text-[11px] font-black text-slate-600 tracking-widest font-mono italic">
                                    {{ $user->nomor_induk }}
                                </span>
                            </div>
                        </td>

                        <td class="px-8 py-8">
                            <div class="flex flex-col">
                                <span class="text-[11px] font-black text-slate-700 uppercase tracking-tight">{{ $user->updated_at->format('d M Y') }}</span>
                                <span class="text-[9px] text-slate-400 font-black uppercase tracking-widest mt-1 italic">
                                    <i class="fa-regular fa-clock mr-1"></i> {{ $user->updated_at->format('H:i') }} WIB
                                </span>
                            </div>
                        </td>

                        <td class="px-8 py-8">
                            <div class="flex justify-center items-center gap-3">
                                <a href="{{ route('admin.pertanyaan.detail_user', $user->id) }}" 
                                   class="group flex items-center gap-3 px-5 py-3 bg-white border border-slate-100 text-slate-500 rounded-xl hover:shadow-lg hover:border-red-600 hover:text-red-600 transition-all active:scale-95">
                                    <i class="fa-solid fa-file-signature text-[10px]"></i>
                                    <span class="text-[9px] font-black uppercase tracking-widest">Review Answer</span>
                                </a>
                                
                                <a href="{{ route('admin.pertanyaan.download_pdf', $user->id) }}" 
                                   class="w-11 h-11 flex items-center justify-center bg-white border border-slate-100 text-slate-400 hover:text-red-600 hover:border-red-100 hover:shadow-xl hover:shadow-red-50 rounded-xl transition-all"
                                   title="Export PDF">
                                    <i class="fa-solid fa-file-pdf"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-8 py-40 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center mb-6 border border-dashed border-slate-200">
                                    <i class="fa-solid fa-ghost text-3xl text-slate-200"></i>
                                </div>
                                <h3 class="text-sm font-black text-slate-400 uppercase tracking-[0.3em]">No Submissions Yet</h3>
                                <p class="text-[10px] text-slate-300 mt-2 italic uppercase">Awaiting participants to complete the screening process</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Footer Actions --}}
    <div class="mt-12 flex justify-center">
        <a href="{{ route('admin.pertanyaan.index') }}" class="group flex items-center gap-4 text-slate-300 hover:text-red-600 transition-all duration-300">
            <span class="text-[9px] font-black uppercase tracking-[0.4em]">Back to Configuration</span>
            <div class="w-10 h-10 rounded-full border border-slate-100 flex items-center justify-center group-hover:border-red-100 group-hover:bg-red-50">
                <i class="fa-solid fa-gear text-xs group-hover:rotate-90 transition-transform duration-500"></i>
            </div>
        </a>
    </div>
</div>

<style>
    body { background-color: #fcfcfc; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endsection