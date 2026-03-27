@extends('user.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    {{-- Header --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <h1 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                My <span class="text-red-600">Assignments</span>
            </h1>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-[0.2em] mt-2 italic">
                Lengkapi dokumen TOR sesuai jadwal yang ditentukan.
            </p>
        </div>
        <div class="flex items-center gap-2 bg-slate-50 px-4 py-2 rounded-xl border border-slate-100">
            <div class="w-2 h-2 bg-green-500 rounded-full animate-ping"></div>
            <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest">Sesi Aktif 2026</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($availableTors as $tor)
            @php
                $isOpen = now()->between($tor->start_at, $tor->end_at);
                $isExpired = now()->gt($tor->end_at);
                $userProgress = $tor->progress->first();
                $status = $userProgress?->status ?? 'not_started';

                $canEdit = $isOpen && in_array($status, ['not_started', 'revision_required', 're-opened']);
            @endphp

            <div class="group bg-white border border-slate-200 rounded-[2rem] p-6 shadow-xl shadow-slate-200/40 hover:border-red-600/30 transition-all flex flex-col justify-between relative overflow-hidden">
                {{-- Decorative Element --}}
                <div class="absolute -top-6 -right-6 w-20 h-20 bg-slate-50 rounded-full group-hover:bg-red-50 transition-colors"></div>

                <div>
                    {{-- Badge Status Bar --}}
                    <div class="flex justify-between items-center mb-6 relative z-10">
                        <span class="text-[9px] font-black px-3 py-1 rounded-lg uppercase tracking-wider
                            {{ $isOpen ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            {{ $isOpen ? '● Open' : 'Expired' }}
                        </span>
                        
                        <span class="text-[9px] font-black px-3 py-1 rounded-lg uppercase tracking-wider
                            {{ $status == 'approved' ? 'bg-blue-100 text-blue-600' : ($status == 'revision_required' ? 'bg-orange-100 text-orange-600' : 'bg-slate-100 text-slate-400') }}">
                            {{ str_replace('_', ' ', $status) }}
                        </span>
                    </div>

                    <h3 class="text-xl font-black text-slate-900 leading-tight mb-2 group-hover:text-red-600 transition-colors">
                        {{ $tor->title }}
                    </h3>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tight mb-6">
                        {{ $tor->program->nama_program }}
                    </p>

                    {{-- Info Box --}}
                    <div class="bg-slate-50 rounded-2xl p-4 mb-6 border border-slate-100">
                        <div class="flex justify-between items-end">
                            <div>
                                <p class="text-[8px] font-black uppercase text-slate-400 tracking-widest">Deadline</p>
                                <p class="text-xs font-black text-slate-700">{{ $tor->end_at->format('d M Y') }}</p>
                            </div>
                            <div class="text-right">
                                @if($isOpen)
                                    <p class="text-[9px] font-black text-red-600 animate-pulse">
                                        {{ now()->diffForHumans($tor->end_at, true) }} left
                                    </p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Admin Note --}}
                    @if($status == 'revision_required' && $userProgress->admin_note)
                        <div class="mb-6 p-3 bg-orange-50/50 border-l-4 border-orange-500 rounded-r-xl">
                            <p class="text-[9px] font-black text-orange-600 uppercase mb-1">Catatan Revisi:</p>
                            <p class="text-[11px] font-bold text-slate-600 italic">"{{ $userProgress->admin_note }}"</p>
                        </div>
                    @endif
                </div>

                {{-- Action Buttons --}}
                <div class="space-y-2 mt-4 relative z-10">
                    @if($canEdit)
                        <a href="{{ route('user.fase2.tor.show', $tor->id) }}" 
                           class="w-full flex items-center justify-center gap-2 py-4 bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-xl hover:bg-red-700 shadow-lg shadow-slate-200 transition-all active:scale-95">
                            @if($status == 'revision_required')
                                <i class="fa-solid fa-pen-to-square"></i> Perbaiki TOR
                            @else
                                <i class="fa-solid fa-paper-plane"></i> Mulai Pengisian
                            @endif
                        </a>
                    @else
                        @if($status == 'pending')
                            <div class="w-full py-4 bg-blue-50 text-blue-600 text-center text-[10px] font-black uppercase tracking-[0.2em] rounded-xl border border-blue-100">
                                <i class="fa-solid fa-hourglass-half mr-2"></i> In Review
                            </div>
                        @elseif($status == 'approved')
                            <div class="w-full py-4 bg-green-50 text-green-600 text-center text-[10px] font-black uppercase tracking-[0.2em] rounded-xl border border-green-100">
                                <i class="fa-solid fa-check-double mr-2"></i> Completed
                            </div>
                        @else
                            <div class="w-full py-4 bg-slate-50 text-slate-300 text-center text-[10px] font-black uppercase tracking-[0.2em] rounded-xl border border-slate-100 italic">
                                <i class="fa-solid fa-lock mr-2"></i> Locked
                            </div>
                        @endif
                    @endif

                    @if($status != 'not_started')
                        <a href="{{ route('user.fase2.tor.pdf', $tor->id) }}" target="_blank"
                           class="w-full flex items-center justify-center gap-2 py-3 bg-white text-slate-400 hover:text-red-600 text-[9px] font-black uppercase tracking-widest rounded-xl border border-slate-100 hover:border-red-100 transition-all">
                            <i class="fa-solid fa-file-pdf"></i> Preview PDF
                        </a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection