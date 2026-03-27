@extends('user.layouts.app')

@section('content')
<div class="min-h-screen bg-white">
    <div class="max-w-7xl mx-auto px-6 pt-12">
        <div class="flex items-center gap-4 mb-2">
            <div class="h-[1px] w-12 bg-red-600"></div>
            <span class="text-[10px] font-black uppercase tracking-[0.4em] text-red-600 italic">Exclusive Access</span>
        </div>
        <h1 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter">Member <span class="text-slate-400">Dashboard</span></h1>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-10">
        
        @if(session('success'))
            <div class="mb-8 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 text-[11px] font-bold uppercase tracking-widest">
                <i class="fa-solid fa-circle-check mr-2"></i> {{ session('success') }}
            </div>
        @endif

        @if($invitation)
            @if($invitation->status === 'pending')
                <div class="py-10 animate-fade-in">
                    @include('user.components.fase2-invite-card', ['invitation' => $invitation])
                </div>
            @else
                @if($identity)
                    <div class="animate-fade-in">
                        @include('user.components.fase2-main-display', ['identity' => $identity])
                    </div>
                @else
                    <div class="p-20 text-center border-2 border-slate-100">
                        <i class="fa-solid fa-hourglass-half text-slate-200 text-4xl mb-4"></i>
                        <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest">
                            Menunggu Admin melengkapi data modul...
                        </p>
                    </div>
                @endif
            @endif
        @else
            <div class="p-20 text-center border-2 border-dashed border-slate-100">
                <div class="max-w-sm mx-auto opacity-30">
                    <i class="fa-solid fa-lock text-5xl mb-6 text-slate-200"></i>
                    <p class="text-[10px] font-black uppercase text-slate-400 tracking-[0.2em] italic">
                        Fase 2 belum tersedia untuk akun Anda. Silakan selesaikan tugas Fase 1 terlebih dahulu.
                    </p>
                </div>
            </div>
        @endif

    </div>
</div>

<style>
    .animate-fade-in {
        animation: fadeIn 0.8s ease-out forwards;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection