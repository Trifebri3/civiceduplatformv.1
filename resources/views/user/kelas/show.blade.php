@extends('user.layouts.app')

@section('content')
<div class="py-12 max-w-7xl mx-auto px-6">
    <div class="mb-12">
        <nav class="flex mb-4 text-[10px] font-black uppercase tracking-widest text-slate-400">
            <a href="{{ route('user.my-program.index') }}" class="hover:text-indigo-600">My Journey</a>
            <span class="mx-2">/</span>
            <a href="{{ route('user.my-program.show', $kelas->subProgram->program_utama_id) }}" class="hover:text-indigo-600">{{ $kelas->subProgram->nama_sub }}</a>
        </nav>
        <h2 class="text-5xl font-black text-slate-900 uppercase tracking-tighter italic leading-tight">
            {{ $kelas->nama_kelas }}
        </h2>
        <div class="flex flex-wrap items-center gap-6 mt-4">
            <div class="flex items-center gap-2 text-sm font-bold text-indigo-600 uppercase tracking-widest">
                <i class="fa-solid fa-user-tie"></i> {{ $kelas->narasumber ?? 'Internal Trainer' }}
            </div>
            <div class="flex items-center gap-2 text-sm font-bold text-slate-400 uppercase tracking-widest">
                <i class="fa-solid fa-calendar-day"></i> {{ \Carbon\Carbon::parse($kelas->waktu_mulai)->format('d M Y, H:i') }}
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-1 space-y-8">
            @foreach($kelas->presensi as $pres)
@php
    $now = \Carbon\Carbon::now();
    $batasWaktu = \Carbon\Carbon::parse($pres->batas_waktu);
    // Asumsi: Presensi dibuka sejak kelas dibuat sampai batas_waktu
    $isClosed = $now->gt($batasWaktu);
    
    // Cek apakah user sudah absen (Pastikan relasi 'presensis' ada di Model User)
    $isAttended = Auth::user()->presensis->contains($pres->id);
@endphp

<div class="bg-white rounded-[3rem] p-8 border border-slate-100 shadow-xl shadow-slate-200/50 mb-6 overflow-hidden relative" 
     x-data="countdown('{{ $pres->batas_waktu }}')">
    
    @if($isAttended)
        <div class="absolute top-0 right-0 px-6 py-2 bg-emerald-500 text-white text-[9px] font-black uppercase tracking-widest rounded-bl-3xl">
            <i class="fa-solid fa-check"></i> Hadir
        </div>
    @endif

    <div class="flex items-center gap-4 mb-6">
        <div class="w-12 h-12 {{ $isClosed ? 'bg-slate-100 text-slate-400' : 'bg-indigo-50 text-indigo-600' }} rounded-2xl flex items-center justify-center text-xl">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <div>
            <h5 class="text-sm font-black text-slate-900 uppercase tracking-tighter">
                Presensi {{ ucfirst($pres->jenis) }}
            </h5>
            <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">
                Deadline: {{ $batasWaktu->format('H:i') }} WIB
            </p>
        </div>
    </div>

    @if($isAttended)
        <div class="p-4 bg-emerald-50 rounded-2xl border border-emerald-100 text-center">
            <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest leading-relaxed">
                Terima kasih! Presensi Anda telah tercatat pada {{ Auth::user()->presensis->find($pres->id)->pivot->created_at->format('H:i') }}
            </p>
        </div>
    @elseif($isClosed)
        <div class="p-4 bg-red-50 rounded-2xl border border-red-100 text-center">
            <p class="text-[10px] font-black text-red-600 uppercase tracking-widest">
                Waktu Habis! Presensi Ditutup.
            </p>
        </div>
        <button disabled class="w-full mt-3 py-4 bg-slate-100 text-slate-300 rounded-2xl font-black uppercase text-[10px] tracking-widest cursor-not-allowed">
            Closed
        </button>
    @else
        <form action="{{ route('user.class.attendance', $kelas->id) }}" method="POST">
            @csrf
            <input type="hidden" name="presensi_id" value="{{ $pres->id }}">
            <div class="flex flex-col gap-3">
                <div class="relative">
                    <input type="text" name="token" placeholder="INPUT TOKEN" 
                           class="w-full bg-slate-50 border-none rounded-2xl p-4 text-center font-black uppercase tracking-[0.3em] text-slate-900 placeholder:text-slate-300 focus:ring-2 focus:ring-indigo-500">
                    
                    <div class="mt-2 text-center">
                        <span class="text-[9px] font-black text-indigo-600 uppercase tracking-widest bg-indigo-50 px-3 py-1 rounded-full">
                            Berakhir Dalam: <span x-text="timer">--:--:--</span>
                        </span>
                    </div>
                </div>

                <button type="submit" class="w-full py-5 bg-slate-900 text-white rounded-2xl font-black uppercase text-[10px] tracking-[0.2em] hover:bg-indigo-600 transition-all shadow-xl shadow-indigo-900/20 group">
                    Submit Presence <i class="fa-solid fa-paper-plane ml-2 group-hover:translate-x-1 transition-transform"></i>
                </button>
            </div>
        </form>
    @endif
</div>
@endforeach

<script>
function countdown(expiry) {
    return {
        expiry: new Date(expiry).getTime(),
        timer: '',
        init() {
            let interval = setInterval(() => {
                let now = new Date().getTime();
                let distance = this.expiry - now;

                if (distance < 0) {
                    this.timer = "EXPIRED";
                    clearInterval(interval);
                    location.reload(); // Refresh otomatis kalau waktu habis biar tombol jadi disabled
                    return;
                }

                let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                let seconds = Math.floor((distance % (1000 * 60)) / 1000);

                this.timer = `${hours}h ${minutes}m ${seconds}s`;
            }, 1000);
        }
    }
}
</script>
            @if($kelas->metode == 'synchronous' && $kelas->link_kelas)
            <div class="bg-indigo-600 rounded-[3rem] p-10 text-white shadow-2xl shadow-indigo-900/30">
                <h5 class="text-xl font-black uppercase tracking-tighter mb-4">Live Session</h5>
                <p class="text-xs font-bold opacity-80 mb-8 leading-relaxed italic">Klik tombol di bawah untuk bergabung ke ruang pertemuan virtual sekarang.</p>
                <a href="{{ $kelas->link_kelas }}" target="_blank" class="w-full py-5 bg-white text-indigo-600 rounded-2xl flex items-center justify-center gap-3 font-black uppercase text-[10px] tracking-widest hover:scale-105 transition-all">
                    <i class="fa-solid fa-video"></i> Join Meeting
                </a>
            </div>
            @endif
        </div>

        <div class="lg:col-span-2">
            <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.4em] mb-10 flex items-center gap-4">
                <span class="w-12 h-[1px] bg-slate-200"></span> 
                Learning Path & Materials
            </h4>

            <div class="space-y-4 relative">
                <div class="absolute left-10 top-0 bottom-0 w-[2px] bg-slate-50"></div>

                @forelse($kelas->modules as $index => $rel)
                @php $mod = $rel->module; @endphp
                <div class="relative pl-24 group">
                    <div class="absolute left-8 top-1/2 -translate-y-1/2 w-4 h-4 bg-white border-4 border-slate-200 rounded-full group-hover:border-indigo-600 transition-all z-10"></div>
                    
                    <div class="bg-white rounded-[2.5rem] p-8 border border-slate-100 shadow-sm hover:shadow-xl hover:border-indigo-100 transition-all flex flex-col md:flex-row items-center gap-8">
                        <div class="w-16 h-16 flex-shrink-0 bg-slate-50 rounded-2xl flex items-center justify-center text-2xl text-slate-400 group-hover:bg-indigo-50 group-hover:text-indigo-600 transition-all">
                            @if($mod->type == 'material') <i class="fa-solid fa-file-lines"></i>
                            @elseif($mod->type == 'assignment') <i class="fa-solid fa-tasks"></i>
                            @elseif($mod->type == 'exam') <i class="fa-solid fa-pen-to-square"></i>
                            @else <i class="fa-solid fa-circle-info"></i>
                            @endif
                        </div>

                        <div class="flex-grow text-center md:text-left">
                            <h5 class="text-xl font-black text-slate-900 uppercase tracking-tighter group-hover:text-indigo-600 transition-colors">{{ $mod->title }}</h5>
                            <div class="flex items-center justify-center md:justify-start gap-4 mt-2">
                                <span class="px-3 py-1 bg-slate-100 text-[8px] font-black uppercase text-slate-500 rounded-full">{{ $mod->type }}</span>
                                @if($mod->duration_minutes)
                                <span class="text-[10px] font-bold text-slate-300 uppercase italic"><i class="fa-regular fa-clock mr-1"></i> {{ $mod->duration_minutes }} Mins</span>
                                @endif
                            </div>
                        </div>

                        <div class="flex-shrink-0">
                            <a href="{{ route('user.class.module', [$kelas->id, $mod->id]) }}" class="px-8 py-4 bg-slate-50 text-slate-900 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all">
                                Open Module
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-20 bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200 italic font-bold text-slate-400 uppercase tracking-widest">
                    Belum ada materi yang ditempel di kelas ini.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection