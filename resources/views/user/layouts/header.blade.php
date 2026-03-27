<header class="sticky top-0 z-50 w-full h-20 bg-white/80 backdrop-blur-xl border-b border-slate-50 flex items-center justify-between px-6 md:px-12 shrink-0">
    
    <div class="flex items-center gap-3">
        <a href="{{ url('/') }}" class="flex items-center gap-3 group">
            <div class="transition-transform duration-500 group-hover:rotate-12">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-9 w-auto object-contain">
            </div>
            <div class="flex flex-col leading-none border-l border-slate-200 pl-3">
                <span class="text-[10px] font-black tracking-[0.3em] text-[#8B0000] uppercase">Civic</span>
                <span class="text-sm font-light tracking-tight text-slate-900 uppercase">Education</span>
            </div>
        </a>
    </div>

    <nav class="hidden lg:flex items-center gap-8">
        <a href="{{ url('/dashboard') }}" 
           class="text-[10px] font-black uppercase tracking-[0.2em] {{ request()->is('dashboard') ? 'text-[#8B0000]' : 'text-slate-400 hover:text-slate-900' }} transition-colors relative py-1">
            Home
            @if(request()->is('dashboard'))
                <span class="absolute bottom-0 left-0 w-full h-[1.5px] bg-[#8B0000]"></span>
            @endif
        </a>

        <a href="{{ route('user.program.index') }}" 
           class="text-[10px] font-black uppercase tracking-[0.2em] {{ request()->routeIs('user.program.index') ? 'text-[#8B0000]' : 'text-slate-400 hover:text-slate-900' }} transition-colors">
            Learning
        </a>

        <a href="{{ route('user.program.my') }}" 
           class="text-[10px] font-black uppercase tracking-[0.2em] {{ request()->routeIs('user.program.my') ? 'text-[#8B0000]' : 'text-slate-400 hover:text-slate-900' }} transition-colors text-nowrap">
            My Journey
        </a>

        @php
            $isFase2Participant = \App\Models\ProgramInvitation::where('user_id', auth()->id())
                ->whereIn('status', ['pending', 'accepted'])
                ->exists();
        @endphp

        @if($isFase2Participant)
            <a href="{{ route('user.fase2.dashboard') }}" 
               class="ml-4 flex items-center gap-2 px-4 py-2 bg-slate-900 rounded-full transition-all hover:bg-red-700 group shadow-lg shadow-slate-200">
                <i class="fa-solid fa-rocket text-[10px] text-white animate-pulse"></i>
                <span class="text-[9px] font-black text-white uppercase tracking-widest text-nowrap">Fase 2 Project</span>
            </a>
        @endif
    </nav>

    <div class="flex items-center gap-5">
        <button class="text-slate-300 hover:text-slate-900 transition-colors hidden sm:block px-2">
            <i class="fa-solid fa-magnifying-glass text-sm"></i>
        </button>

        <div class="h-8 w-[1px] bg-slate-100 hidden sm:block"></div>

        <div x-data="{ open: false }" @click.away="open = false" class="relative">
            <button @click="open = !open" class="group flex items-center gap-3 cursor-pointer outline-none">
                <div class="flex flex-col items-end leading-none hidden md:flex">
                    <span class="text-[10px] font-black text-slate-900 uppercase tracking-tighter">{{ explode(' ', auth()->user()->name)[0] }}</span>
                    <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-1">Student</span>
                </div>
                <div :class="open ? 'border-red-600 ring-4 ring-red-50' : 'border-slate-100'" class="w-10 h-10 rounded-xl bg-slate-50 border p-0.5 overflow-hidden shadow-sm transition-all duration-300">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=f8fafc&color=0f172a&bold=true" 
                         class="w-full h-full rounded-[10px] object-cover grayscale group-hover:grayscale-0 transition-all">
                </div>
            </button>

            <div x-show="open" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                 class="absolute right-0 mt-3 w-56 bg-white border border-slate-100 rounded-2xl shadow-2xl shadow-slate-200/50 p-2 z-[60]"
                 x-cloak>
                
                <div class="px-4 py-3 border-b border-slate-50 mb-1">
                    <p class="text-[8px] font-black text-slate-300 uppercase tracking-[0.2em]">Signed in as</p>
                    <p class="text-[10px] font-bold text-slate-900 truncate">{{ auth()->user()->email }}</p>
                </div>

                <a href="#" class="flex items-center gap-3 px-4 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:bg-slate-50 hover:text-slate-900 rounded-xl transition-all">
                    <i class="fa-regular fa-circle-user text-sm"></i>
                    Profile
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:bg-slate-50 hover:text-slate-900 rounded-xl transition-all">
                    <i class="fa-regular fa-gem text-sm"></i>
                    Settings
                </a>

                <div class="h-[1px] bg-slate-50 my-1"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-[10px] font-black text-red-400 uppercase tracking-widest hover:bg-red-50 hover:text-red-600 rounded-xl transition-all">
                        <i class="fa-solid fa-arrow-right-from-bracket text-sm"></i>
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>

<style>
    [x-cloak] { display: none !important; }
</style>