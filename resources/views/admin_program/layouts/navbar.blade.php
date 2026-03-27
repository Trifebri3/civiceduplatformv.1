<aside class="hidden md:flex fixed left-0 top-0 h-full w-64 bg-white flex-col z-50 border-r border-slate-100" x-data="{ openOnboarding: false, openProgram: false }">
    <div class="p-8">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-8 w-auto object-contain">
            <div class="flex flex-col">
                <span class="text-slate-900 font-black text-sm tracking-tighter leading-none italic uppercase">Civic<span class="text-red-600">Edu</span></span>
                <span class="text-[8px] font-bold text-slate-400 uppercase tracking-widest mt-1">Admin Panel</span>
            </div>
        </div>
    </div>

    <nav class="flex-1 px-4 space-y-1 mt-2 overflow-y-auto no-scrollbar">
        <p class="text-[9px] font-black text-slate-300 uppercase tracking-[0.2em] ml-4 mb-4">Master Menu</p>
        
        <a href="#" class="flex items-center gap-4 px-4 py-3 text-slate-500 hover:text-red-600 transition-colors group">
            <i class="fa-solid fa-house-chimney text-sm"></i>
            <span class="text-xs font-black uppercase tracking-widest">Beranda</span>
        </a>

        <div class="relative">
            <button @click="openOnboarding = !openOnboarding" 
                    class="w-full flex items-center justify-between px-4 py-3 text-slate-500 hover:text-red-600 transition-all group">
                <div class="flex items-center gap-4">
                    <i class="fa-solid fa-rocket text-sm" :class="openOnboarding ? 'text-red-600' : ''"></i>
                    <span class="text-xs font-black uppercase tracking-widest">Onboarding</span>
                </div>
                <i class="fa-solid fa-chevron-right text-[8px] transition-transform duration-300" :class="openOnboarding ? 'rotate-90 text-red-600' : ''"></i>
            </button>

            <div x-show="openOnboarding" x-cloak x-collapse class="ml-9 space-y-1 border-l border-slate-100">
                <a href="{{ route('admin.pertanyaan.index') }}" 
                   class="block text-[11px] font-bold py-2 px-4 transition-all {{ request()->routeIs('admin.pertanyaan.*') ? 'text-red-600 border-l-2 border-red-600 -ml-[1px]' : 'text-slate-400 hover:text-slate-900' }}">
                    Manajemen Pertanyaan
                </a>
            </div>
        </div>

        <div class="relative">
            <button @click="openProgram = !openProgram" 
                    class="w-full flex items-center justify-between px-4 py-3 text-slate-500 hover:text-red-600 transition-all group">
                <div class="flex items-center gap-4">
                    <i class="fa-solid fa-layer-group text-sm" :class="openProgram ? 'text-red-600' : ''"></i>
                    <span class="text-xs font-black uppercase tracking-widest">Program</span>
                </div>
                <i class="fa-solid fa-chevron-right text-[8px] transition-transform duration-300" :class="openProgram ? 'rotate-90 text-red-600' : ''"></i>
            </button>

            <div x-show="openProgram" x-cloak x-collapse class="ml-9 space-y-1 border-l border-slate-100">
                <a href="{{ route('admin.program.index') }}" 
                   class="block text-[11px] font-bold py-2 px-4 transition-all {{ request()->routeIs('admin.program.*') ? 'text-red-600 border-l-2 border-red-600 -ml-[1px]' : 'text-slate-400 hover:text-slate-900' }}">
                    Master Program
                </a>
                <a href="{{ route('admin.fase2.index') }}" 
                   class="block text-[11px] font-bold py-2 px-4 transition-all {{ request()->routeIs('admin.fase2.*') ? 'text-red-600 border-l-2 border-red-600 -ml-[1px]' : 'text-slate-400 hover:text-slate-900' }}">
                    Undangan Tahap 2
                </a>
                <a href="{{ route('admin.fase2.tor.index') }}" 
                   class="block text-[11px] font-bold py-2 px-4 transition-all {{ request()->routeIs('admin.fase2.tor.*') ? 'text-red-600 border-l-2 border-red-600 -ml-[1px]' : 'text-slate-400 hover:text-slate-900' }}">
                    TOR Builder
                </a>
            </div>
        </div>
    </nav>

    <div class="p-6 border-t border-slate-50">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-4 px-4 py-3 text-slate-400 hover:text-red-600 transition-all group">
                <i class="fa-solid fa-power-off text-sm"></i>
                <span class="text-[10px] font-black uppercase tracking-[0.2em]">Logout System</span>
            </button>
        </form>
    </div>
</aside>

<nav class="fixed bottom-0 left-0 z-50 w-full h-16 bg-white/90 backdrop-blur-xl border-t border-slate-100 flex md:hidden items-center justify-around px-2" x-data="{ mobileMenu: false }">
    <a href="#" class="flex flex-col items-center justify-center py-2 text-red-600">
        <i class="fa-solid fa-house-chimney text-lg"></i>
        <span class="text-[8px] font-black mt-1 uppercase tracking-tighter">Beranda</span>
    </a>

    <button @click="mobileMenu = !mobileMenu" class="flex flex-col items-center justify-center py-2 text-slate-400 transition-colors" :class="mobileMenu ? 'text-red-600' : ''">
        <i class="fa-solid fa-grid-2 text-lg"></i>
        <span class="text-[8px] font-black mt-1 uppercase tracking-tighter">Menu</span>
    </button>

    <div class="relative -mt-8">
        <button class="w-12 h-12 bg-red-600 text-white rounded-2xl shadow-lg shadow-red-200 flex items-center justify-center active:scale-90 transition-transform border-4 border-white">
            <i class="fa-solid fa-plus"></i>
        </button>
    </div>

    <a href="#" class="flex flex-col items-center justify-center py-2 text-slate-400">
        <i class="fa-solid fa-user text-lg"></i>
        <span class="text-[8px] font-black mt-1 uppercase tracking-tighter">Profil</span>
    </a>

    <div x-show="mobileMenu" 
         x-transition:enter="transition ease-out duration-300" 
         x-transition:enter-start="translate-y-full" 
         x-transition:enter-end="translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="translate-y-0"
         x-transition:leave-end="translate-y-full"
         class="absolute bottom-20 left-4 right-4 bg-white rounded-[2rem] shadow-2xl border border-slate-100 p-6 z-[60]" @click.away="mobileMenu = false">
        
        <div class="flex items-center justify-between mb-6">
            <p class="text-[10px] font-black text-slate-900 uppercase tracking-widest">Quick Navigation</p>
            <button @click="mobileMenu = false" class="text-slate-300 text-xl font-light">&times;</button>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('admin.program.index') }}" class="flex flex-col gap-2 p-4 bg-slate-50 rounded-2xl border border-slate-100 active:bg-red-50 transition-colors">
                <i class="fa-solid fa-layer-group text-red-600"></i>
                <span class="text-[10px] font-black uppercase tracking-tighter text-slate-700">Program</span>
            </a>
            <a href="{{ route('admin.pertanyaan.index') }}" class="flex flex-col gap-2 p-4 bg-slate-50 rounded-2xl border border-slate-100 active:bg-red-50 transition-colors">
                <i class="fa-solid fa-clipboard-list text-red-600"></i>
                <span class="text-[10px] font-black uppercase tracking-tighter text-slate-700">Pertanyaan</span>
            </a>
        </div>
    </div>
</nav>