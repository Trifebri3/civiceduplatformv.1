@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12">
    
    {{-- Header Profile Card --}}
    <div class="bg-white rounded-[3rem] p-10 shadow-xl shadow-slate-200/50 border border-slate-50 mb-12 relative overflow-hidden group">
        {{-- Decorative Element --}}
        <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-bl-[5rem] -mr-10 -mt-10 transition-transform group-hover:scale-110 duration-700"></div>
        
        <div class="relative z-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <span class="px-4 py-1.5 bg-slate-900 text-white text-[9px] font-black uppercase tracking-[0.2em] rounded-full italic">
                            Official Result
                        </span>
                        <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    </div>
                    <h1 class="text-4xl font-black text-slate-900 leading-none uppercase italic tracking-tighter">{{ $user->name }}</h1>
                    <div class="flex items-center gap-3 mt-4 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                        <span>{{ $user->nomor_induk }}</span>
                        <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                        <span class="lowercase tracking-normal italic">{{ $user->email }}</span>
                    </div>
                </div>

                <div class="shrink-0">
                    <a href="{{ route('admin.pertanyaan.download_pdf', $user->id) }}" 
                       class="inline-flex items-center justify-center bg-white border-2 border-slate-900 text-slate-900 px-8 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-red-600 hover:border-red-600 hover:text-white shadow-lg shadow-slate-200 transition-all active:scale-95 group/btn">
                        <i class="fa-solid fa-file-pdf mr-3 text-sm group-hover/btn:rotate-12 transition-transform"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Answers List --}}
    <div class="space-y-12 relative">
        {{-- Vertical Timeline Line --}}
        <div class="absolute left-0 md:left-[-2.5rem] top-0 bottom-0 w-px bg-slate-100 hidden md:block"></div>

        @foreach($jawabans as $item)
        <div class="relative group">
            {{-- Index Indicator --}}
            <div class="absolute -left-[3.25rem] top-0 hidden md:flex items-center justify-center w-6 h-6 rounded-full bg-white border-2 border-slate-100 text-[9px] font-black text-slate-300 group-hover:border-red-600 group-hover:text-red-600 transition-all z-10">
                {{ $loop->iteration }}
            </div>

            <div class="bg-white p-8 md:p-10 rounded-[2.5rem] border border-slate-50 shadow-sm group-hover:shadow-xl group-hover:shadow-slate-200/50 transition-all duration-500">
                <div class="flex items-center justify-between mb-6">
                    <span class="text-[9px] font-black text-red-600 uppercase tracking-[0.3em] px-3 py-1 bg-red-50 rounded-lg italic">
                        Question Section {{ $loop->iteration }}
                    </span>
                </div>
                
                <h2 class="text-xl font-black text-slate-900 leading-tight mb-6 uppercase tracking-tight italic">
                    {{ $item->pertanyaan->judul_pertanyaan }}
                </h2>

                {{-- Question Context/Storytelling --}}
                <div class="bg-slate-50 p-6 rounded-[1.5rem] text-slate-500 text-[11px] font-medium leading-relaxed italic border-l-4 border-slate-200 mb-8">
                    {!! $item->pertanyaan->storytelling !!}
                </div>

                <div class="space-y-6">
                    {{-- Multiple Choice Result --}}
                    @if($item->opsi_id)
                        <div class="pt-2">
                            <label class="text-[9px] font-black text-slate-300 uppercase tracking-[0.2em] block mb-4">Selected Response</label>
                            <div class="flex flex-wrap gap-3">
                                @php
                                    $selectedOptions = \App\Models\OpsiPertanyaan::whereIn('id', (array)$item->opsi_id)->pluck('label');
                                @endphp
                                @foreach($selectedOptions as $label)
                                    <div class="flex items-center gap-3 px-5 py-3 bg-slate-900 text-white rounded-xl shadow-md group-hover:bg-red-600 transition-colors">
                                        <i class="fa-solid fa-circle-check text-[10px] text-red-500 group-hover:text-white"></i>
                                        <span class="text-[11px] font-black uppercase tracking-wider">{{ $label }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Essay Result --}}
                    @if($item->jawaban)
                        <div class="pt-4">
                            <label class="text-[9px] font-black text-slate-300 uppercase tracking-[0.2em] block mb-4">Detailed Narrative</label>
                            <div class="p-8 bg-slate-50 rounded-[2rem] text-slate-700 text-xs font-bold leading-loose whitespace-pre-line border border-slate-100 shadow-inner italic">
                                "{{ $item->jawaban }}"
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Footer Actions --}}
    <div class="mt-20 flex flex-col items-center">
        <a href="{{ route('admin.pertanyaan.list_peserta') }}" class="group flex flex-col items-center gap-4">
            <div class="w-16 h-16 flex items-center justify-center rounded-[1.5rem] bg-white border border-slate-100 text-slate-300 group-hover:text-red-600 group-hover:border-red-100 group-hover:rotate-[-10deg] transition-all shadow-sm">
                <i class="fa-solid fa-arrow-left-long text-xl"></i>
            </div>
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.4em] group-hover:text-slate-900 transition-all">Back to List</span>
        </a>
    </div>
</div>

<style>
    body { background-color: #fdfdfd; }
    /* Memperhalus tampilan teks narrative */
    .italic-narrative {
        font-feature-settings: "salt" on;
    }
</style>
@endsection