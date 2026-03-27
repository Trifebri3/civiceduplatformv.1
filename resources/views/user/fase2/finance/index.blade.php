@extends('user.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    {{-- Header Ringkas --}}
    <div class="mb-8 border-b-2 border-slate-100 pb-4 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                Finance <span class="text-red-600">Disbursement</span>
            </h1>
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Monitoring Arus Kas & Fase Program</p>
        </div>
        <div class="flex gap-4 text-[9px] font-black uppercase tracking-tighter">
            <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span> Revisi</div>
            <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-green-500"></span> Cair</div>
            <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-slate-300"></span> Locked</div>
        </div>
    </div>

    {{-- Grid List (Lebih Hemat Ruang) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($terms as $index => $term)
            @php
                $submission = $userSubmissions->get($term->id);
                $prevTerm = $terms[$index - 1] ?? null;
                $isLocked = false;

                if ($prevTerm) {
                    $prevSub = $userSubmissions->get($prevTerm->id);
                    if (!$prevSub || $prevSub->status !== 'approved' || !$prevSub->report || $prevSub->report->status !== 'approved') {
                        $isLocked = true;
                    }
                }
            @endphp

            <div class="relative group">
                <div class="h-full border border-slate-200 p-4 rounded-xl transition-all 
                    {{ $isLocked ? 'bg-slate-50 opacity-60' : 'bg-white hover:border-slate-900 hover:shadow-lg' }}">
                    
                    {{-- Badge & Order --}}
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-[10px] font-black text-slate-400">#0{{ $term->order }}</span>
                        @if($submission)
                            <span class="text-[8px] font-black uppercase px-2 py-0.5 rounded-full border
                                {{ $submission->status == 'approved' ? 'bg-green-50 text-green-600 border-green-200' : '' }}
                                {{ $submission->status == 'revision_required' ? 'bg-orange-50 text-orange-600 border-orange-200 animate-pulse' : '' }}
                                {{ $submission->status == 'pending' ? 'bg-slate-100 text-slate-500 border-slate-200' : '' }}">
                                {{ str_replace('_', ' ', $submission->status) }}
                            </span>
                        @endif
                    </div>

                    <h3 class="text-sm font-black uppercase text-slate-900 truncate mb-1">{{ $term->title }}</h3>
                    <p class="text-[9px] font-bold text-slate-400 mb-4 tracking-tight italic">Deadline: {{ $term->end_at->format('d/m/y') }}</p>

                    {{-- Actions (Condensed) --}}
                    <div class="space-y-1.5">
                        @if($isLocked)
                            <div class="py-2 text-center border border-dashed border-slate-300 rounded-lg">
                                <i class="fa-solid fa-lock text-slate-300 text-xs"></i>
                            </div>
                        @else
                            @if(!$submission)
                                <a href="{{ route('user.fase2.finance.create', $term->id) }}" 
                                   class="block text-center py-2 bg-slate-900 text-white font-black uppercase text-[9px] tracking-widest rounded-lg hover:bg-red-600 transition-all">
                                    Ajukan Dana <i class="fa-solid fa-arrow-right ml-1"></i>
                                </a>
                            @else
                                <a href="{{ route('user.fase2.finance.show', $submission->id) }}" 
                                   class="block text-center py-2 border border-slate-900 text-slate-900 font-black uppercase text-[9px] rounded-lg hover:bg-slate-900 hover:text-white transition-all">
                                    Detail Data
                                </a>

                                @if($submission->status == 'revision_required')
                                    <a href="{{ route('user.fase2.finance.create', $term->id) }}" 
                                       class="block text-center py-2 bg-orange-500 text-white font-black uppercase text-[9px] rounded-lg shadow-sm">
                                        Perbaiki RAB
                                    </a>
                                @endif

                                @if($submission->status == 'approved')
                                    @if(!$submission->report)
                                        <a href="{{ route('user.fase2.report.create', ['finance_id' => $submission->id]) }}" 
                                           class="block text-center py-2 bg-red-600 text-white font-black uppercase text-[9px] rounded-lg shadow-md">
                                            Kirim LPJ
                                        </a>
                                    @else
                                        <div class="flex items-center justify-center gap-2 py-2 bg-slate-50 rounded-lg text-[8px] font-black uppercase {{ $submission->report->status == 'approved' ? 'text-green-600' : 'text-blue-500' }}">
                                            <i class="fa-solid {{ $submission->report->status == 'approved' ? 'fa-check-double' : 'fa-hourglass-half' }}"></i>
                                            LPJ {{ $submission->report->status }}
                                        </div>
                                    @endif
                                @endif
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Footer Info (Simple) --}}
    <div class="mt-8 flex items-start gap-3 opacity-60">
        <i class="fa-solid fa-circle-info text-slate-400 mt-0.5"></i>
        <p class="text-[9px] font-bold text-slate-500 uppercase tracking-tight leading-normal max-w-2xl">
            Dana termin hanya dapat diajukan jika laporan (LPJ) termin sebelumnya telah disetujui Admin. 
            Segera perbaiki data jika muncul indikator <span class="text-orange-600">Revision Required</span>.
        </p>
    </div>
</div>
@endsection