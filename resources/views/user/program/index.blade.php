@extends('user.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-12 animate-fade-in">
    
    <div class="mb-16 text-center space-y-3">
        <span class="text-[10px] font-black tracking-[0.4em] text-red-600 uppercase">Open Enrollment</span>
        <h1 class="text-4xl md:text-5xl font-black text-slate-900 uppercase tracking-tighter">
            Program <span class="text-slate-400 font-light">Eksklusif</span>
        </h1>
        <p class="text-[11px] text-slate-400 font-medium uppercase tracking-[0.2em] max-w-sm mx-auto leading-relaxed">
            Pilih jalur pengembangan dirimu dan jadilah bagian dari ekosistem inovasi YOTA.
        </p>
    </div>

    <div class="max-w-md mx-auto mb-10">
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl text-[10px] font-black uppercase tracking-widest text-center shadow-sm">
                <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-50 border border-red-100 text-red-600 rounded-2xl text-[10px] font-black uppercase tracking-widest text-center shadow-sm">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($programs as $program)
            @php
                $now = now();
                $is_open = $program->pendaftaran_buka <= $now && $program->pendaftaran_tutup >= $now;
                $not_started = $program->pendaftaran_buka > $now;
                $is_registered = $program->registrations()->where('user_id', auth()->id())->exists();
            @endphp

            <div class="group bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-2xl hover:shadow-slate-200/50 transition-all duration-500 flex flex-col overflow-hidden">
                
                <div class="relative h-52 overflow-hidden">
                    @if($program->thumbnail)
                        <img src="{{ asset('storage/' . $program->thumbnail) }}" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110 grayscale group-hover:grayscale-0">
                    @else
                        <div class="w-full h-full bg-slate-50 flex items-center justify-center text-slate-200">
                            <i class="fa-solid fa-shapes text-4xl"></i>
                        </div>
                    @endif
                    
                    <div class="absolute top-6 left-6">
                        <span class="px-4 py-1.5 bg-white/80 backdrop-blur-md border border-white/20 text-[9px] font-black uppercase tracking-widest {{ $program->jenis_akses == 'terbuka' ? 'text-emerald-600' : 'text-amber-600' }} rounded-full shadow-sm">
                            <i class="fa-solid {{ $program->jenis_akses == 'terbuka' ? 'fa-unlock' : 'fa-key' }} mr-1.5"></i> 
                            {{ $program->jenis_akses == 'terbuka' ? 'Public' : 'Token Required' }}
                        </span>
                    </div>
                </div>

                <div class="p-8 flex-1 flex flex-col">
                    <h3 class="text-xl font-black text-slate-900 uppercase tracking-tight mb-3 group-hover:text-red-600 transition-colors">
                        {{ $program->nama_program }}
                    </h3>
                    
                    <p class="text-xs text-slate-400 font-medium leading-relaxed line-clamp-3 mb-8 italic">
                        "{{ $program->deskripsi }}"
                    </p>

                    @if($program->timeline)
                    <div class="mb-8 space-y-3 border-t border-slate-50 pt-6">
                        @foreach(array_slice($program->timeline, 0, 2) as $event)
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-tighter">{{ $event['label'] }}</span>
                                <span class="text-[9px] font-black text-slate-900 uppercase bg-slate-50 px-2 py-0.5 rounded">{{ \Carbon\Carbon::parse($event['date'])->format('d M') }}</span>
                            </div>
                        @endforeach
                    </div>
                    @endif

                    <div class="mt-auto">
                        @if($is_registered)
                            <button disabled class="w-full bg-emerald-50 text-emerald-600 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] border border-emerald-100">
                                <i class="fa-solid fa-circle-check mr-2"></i> Enrolled
                            </button>
                        @elseif($not_started)
                            <button disabled class="w-full bg-slate-50 text-slate-400 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em]">
                                <i class="fa-regular fa-calendar-plus mr-2"></i> Starts {{ $program->pendaftaran_buka->format('d M') }}
                            </button>
                        @elseif($is_open)
                            <div x-data="{ showForm: false }" class="relative">
                                <button @click="showForm = true" x-show="!showForm" 
                                        class="w-full bg-slate-900 text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-red-700 transition-all shadow-xl shadow-slate-200 active:scale-95">
                                    Daftar Sekarang
                                </button>

                                <div x-show="showForm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" class="space-y-4">
                                    <form action="{{ route('user.program.register', $program->id) }}" method="POST" class="bg-slate-50 p-4 rounded-[1.5rem] border border-slate-100">
                                        @csrf
                                        @if($program->jenis_akses == 'token')
                                            <input type="text" name="token" required placeholder="INPUT TOKEN" 
                                                   class="w-full bg-white border border-slate-200 rounded-xl p-3 text-xs font-black text-center mb-3 focus:ring-2 focus:ring-red-500/20 focus:border-red-500 outline-none transition-all uppercase tracking-[0.2em]">
                                        @endif
                                        <div class="flex gap-2">
                                            <button type="button" @click="showForm = false" class="px-4 bg-white text-slate-400 rounded-xl hover:text-slate-900 border border-slate-200 transition-all">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                            <button type="submit" class="flex-1 bg-red-600 text-white py-3 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-red-700 shadow-lg shadow-red-200">
                                                Confirm
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @else
                            <button disabled class="w-full bg-slate-100 text-slate-300 py-4 rounded-2xl text-[10px] font-black uppercase tracking-[0.2em]">
                                Registration Closed
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-32 text-center">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fa-solid fa- wind text-2xl text-slate-200"></i>
                </div>
                <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.4em]">No Active Programs</p>
            </div>
        @endforelse
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    body { background-color: #FFFFFF; }
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.8s ease-out forwards; }
</style>
@endsection