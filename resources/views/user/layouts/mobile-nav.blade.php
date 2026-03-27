@php
    // Definisikan variabel di sini agar tidak error saat dipanggil di layout manapun
    $isFase2Participant = \App\Models\ProgramInvitation::where('user_id', auth()->id())
        ->whereIn('status', ['pending', 'accepted'])
        ->exists();
@endphp

<nav class="md:hidden fixed bottom-6 left-1/2 -translate-x-1/2 w-[92%] h-16 bg-white/90 backdrop-blur-xl rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.1)] flex items-center justify-around px-4 z-[100] border border-slate-100">
    
    <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 {{ request()->is('dashboard') ? 'text-[#8B0000]' : 'text-slate-300' }} transition-colors">
        <i class="fa-solid fa-house-chimney text-sm"></i>
        <span class="text-[7px] font-black uppercase tracking-widest">Home</span>
    </a>

    <a href="{{ route('user.program.index') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('user.program.index') ? 'text-[#8B0000]' : 'text-slate-300' }} transition-colors">
        <i class="fa-solid fa-book-open text-sm"></i>
        <span class="text-[7px] font-black uppercase tracking-widest">Learn</span>
    </a>

    <div class="relative -mt-12">
        @if($isFase2Participant)
            <a href="{{ route('user.fase2.dashboard') }}" 
               class="w-15 h-15 bg-slate-900 text-white rounded-full flex items-center justify-center shadow-2xl shadow-red-200 active:scale-90 transition-transform border-[6px] border-white">
                <i class="fa-solid fa-rocket text-lg text-red-500 animate-pulse"></i>
            </a>
        @else
            <div class="w-14 h-14 bg-white text-slate-900 rounded-full flex items-center justify-center shadow-xl active:scale-95 transition-transform border-[6px] border-white ring-1 ring-slate-100/50">
                <img src="{{ asset('images/logo.png') }}" class="w-6 h-auto grayscale opacity-40" alt="Logo">
            </div>
        @endif
    </div>

    <a href="{{ route('user.program.my') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('user.program.my') ? 'text-[#8B0000]' : 'text-slate-300' }} transition-colors">
        <i class="fa-solid fa-map-location-dot text-sm"></i>
        <span class="text-[7px] font-black uppercase tracking-widest text-nowrap">Journey</span>
    </a>

    <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('profile.edit') ? 'text-[#8B0000]' : 'text-slate-300' }} transition-colors">
        <i class="fa-solid fa-circle-user text-sm"></i>
        <span class="text-[7px] font-black uppercase tracking-widest">Account</span>
    </a>
</nav>