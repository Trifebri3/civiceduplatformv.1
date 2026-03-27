@extends('user.layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12 animate-fade-in">
    
    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-2">
            <span class="text-[10px] font-black tracking-[0.4em] text-red-600 uppercase italic">Your Progress</span>
            <h1 class="text-4xl font-black text-slate-900 uppercase tracking-tighter">
                Program <span class="text-slate-400 font-light">Saya</span>
            </h1>
            <p class="text-[11px] text-slate-400 font-medium uppercase tracking-[0.1em] italic">
                Pantau riwayat pendaftaran dan status aktivitas pengembangan dirimu.
            </p>
        </div>
        
        <a href="{{ route('user.program.index') }}" 
           class="group flex items-center gap-3 bg-white border border-slate-100 px-6 py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all shadow-sm hover:shadow-xl hover:shadow-slate-200">
            <i class="fa-solid fa-magnifying-glass text-slate-300 group-hover:text-red-500 transition-colors"></i>
            Eksplor Program
        </a>
    </div>

    <div class="space-y-5">
        @forelse($registrations as $reg)
            <div class="group bg-white rounded-[2rem] border border-slate-100 p-5 md:p-6 flex flex-col md:flex-row items-center gap-6 transition-all duration-500 hover:shadow-2xl hover:shadow-slate-200/50 relative overflow-hidden">
                
                <div class="absolute top-0 left-0 w-full h-1 md:hidden {{ $reg->status == 'accepted' ? 'bg-emerald-500' : ($reg->status == 'pending' ? 'bg-amber-500' : 'bg-red-500') }}"></div>

                <div class="w-20 h-20 md:w-24 md:h-24 rounded-[1.5rem] overflow-hidden bg-slate-50 shrink-0 shadow-inner">
                    @if($reg->program->thumbnail)
                        <img src="{{ asset('storage/' . $reg->program->thumbnail) }}" 
                             class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-110">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-200">
                            <i class="fa-solid fa-layer-group text-2xl"></i>
                        </div>
                    @endif
                </div>

                <div class="flex-1 text-center md:text-left space-y-2">
                    <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-4">
                        <h4 class="text-lg font-black text-slate-900 uppercase tracking-tight group-hover:text-red-600 transition-colors">
                            {{ $reg->program->nama_program }}
                        </h4>
                        <span class="hidden md:block h-4 w-[1px] bg-slate-100"></span>
                        <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest bg-slate-50 px-2 py-0.5 rounded">
                            ID: #{{ str_pad($reg->id, 5, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>
                    
                    <div class="flex flex-wrap justify-center md:justify-start items-center gap-x-6 gap-y-2 text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                        <div class="flex items-center gap-2">
                            <i class="fa-regular fa-calendar-check text-red-500"></i>
                            <span>Daftar: {{ $reg->registered_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-shield-halved text-slate-300"></i>
                            <span>Akses: {{ $reg->program->jenis_akses }}</span>
                        </div>
                    </div>
                </div>

                <div class="shrink-0">
                    @if($reg->status == 'pending')
                        <div class="flex flex-col items-center md:items-end gap-1">
                            <span class="px-5 py-2.5 bg-amber-50 text-amber-600 text-[9px] font-black uppercase tracking-[0.2em] rounded-full border border-amber-100 shadow-sm animate-pulse">
                                <i class="fa-solid fa-hourglass-half mr-2"></i> Verifikasi
                            </span>
                            <span class="text-[8px] font-bold text-slate-300 uppercase italic">Mohon Tunggu</span>
                        </div>
                    @elseif($reg->status == 'accepted')
                        <div class="flex flex-col items-center md:items-end gap-1">
                            <span class="px-5 py-2.5 bg-emerald-50 text-emerald-600 text-[9px] font-black uppercase tracking-[0.2em] rounded-full border border-emerald-100 shadow-sm">
                                <i class="fa-solid fa-circle-check mr-2"></i> Terdaftar
                            </span>
                            <span class="text-[8px] font-bold text-emerald-400 uppercase italic">Akses Terbuka</span>
                        </div>
                    @else
                        <div class="flex flex-col items-center md:items-end gap-1">
                            <span class="px-5 py-2.5 bg-red-50 text-red-600 text-[9px] font-black uppercase tracking-[0.2em] rounded-full border border-red-100">

                            </span>
                        </div>
                    @endif
                </div>

                <div class="hidden md:block pl-6 border-l border-slate-50">
                    <a href="{{ route('user.program.show', $reg->program->slug) }}" 
                       class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-300 group-hover:bg-slate-900 group-hover:text-white group-hover:rotate-12 transition-all duration-300">
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-[3rem] py-24 text-center border border-slate-100 shadow-sm">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 relative">
                    <i class="fa-solid fa-clipboard-list text-3xl text-slate-200"></i>
                    <div class="absolute -top-1 -right-1 w-6 h-6 bg-red-100 rounded-full border-4 border-white flex items-center justify-center">
                        <span class="text-[10px] text-red-500 font-black">0</span>
                    </div>
                </div>
                <h3 class="text-xs font-black text-slate-400 uppercase tracking-[0.4em] mb-3">Belum Ada Jejak</h3>
                <p class="text-[10px] text-slate-300 font-bold uppercase tracking-widest italic max-w-xs mx-auto leading-relaxed">
                    Mulai petualangan belajarmu dengan mendaftar pada program yang tersedia.
                </p>
                <a href="{{ route('user.program.index') }}" class="mt-8 inline-block text-[10px] font-black text-red-600 uppercase tracking-widest border-b-2 border-red-100 hover:border-red-600 transition-all">
                    Cari Program Sekarang →
                </a>
            </div>
        @endforelse
    </div>
</div>

<style>
    body { background-color: #FFFFFF; }
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>
@endsection