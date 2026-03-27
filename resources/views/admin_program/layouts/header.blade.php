<header class="h-16 bg-white/80 backdrop-blur-md border-b border-slate-50 flex items-center justify-between px-6 shrink-0 sticky top-0 z-40 transition-all">
    <div class="flex items-center gap-3">

        
        <div class="hidden sm:flex flex-col border-l border-slate-100 pl-3">
            <h1 class="text-slate-900 font-black text-xs tracking-tighter uppercase leading-none italic">
                <span class="text-white-600"></span>
            </h1>
            <span class="text-[7px] font-black text-slate-300 uppercase tracking-[0.3em] mt-0.5"></span>
        </div>
    </div>

    <div class="flex items-center gap-5">
        <form method="POST" action="{{ route('logout') }}" class="md:hidden">
            @csrf
            <button type="submit" class="text-slate-300 hover:text-red-600 p-2 transition-colors active:scale-90">
                <i class="fa-solid fa-power-off text-base"></i>
            </button>
        </form>

        <div class="flex items-center gap-3 group cursor-pointer border-l border-slate-100 pl-5">
            <div class="text-right hidden sm:block">
                <p class="text-[9px] font-black text-slate-900 uppercase tracking-widest leading-none">Administrator</p>
                <p class="text-[8px] font-bold text-slate-400 mt-1 uppercase italic leading-none">Super Admin</p>
            </div>
            
            <div class="relative">
                <div class="w-9 h-9 rounded-xl border-2 border-slate-100 overflow-hidden shadow-sm group-hover:border-red-600/20 transition-all">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=f8fafc&color=0f172a&bold=true" 
                         alt="Profile" 
                         class="w-full h-full object-cover">
                </div>
                <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></div>
            </div>
        </div>
    </div>
</header>