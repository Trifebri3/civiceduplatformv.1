<x-guest-layout>
    <x-auth-session-status class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl text-[10px] font-bold text-emerald-600 uppercase tracking-widest" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div class="space-y-2 group">
            <label for="email" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1 group-focus-within:text-red-600 transition-colors">
                Alamat Email
            </label>
            <div class="relative">
                <i class="fa-regular fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-red-500 transition-colors text-sm"></i>
                <input id="email" 
                       type="email" 
                       name="email" 
                       :value="old('email')" 
                       required autofocus 
                       placeholder="nama@email.com"
                       class="w-full pl-12 pr-5 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-900 placeholder:text-slate-300 focus:ring-4 focus:ring-red-50 transition-all">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1 ml-1 text-[10px] font-bold uppercase tracking-tight" />
        </div>

        <div class="space-y-2 group">
            <div class="flex items-center justify-between ml-1">
                <label for="password" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 group-focus-within:text-red-600 transition-colors">
                    Kata Sandi
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-[9px] font-black text-slate-300 hover:text-red-600 uppercase tracking-widest transition-colors">
                        Lupa?
                    </a>
                @endif
            </div>
            <div class="relative">
                <i class="fa-solid fa-shield-halved absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-red-500 transition-colors text-sm"></i>
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       placeholder="••••••••"
                       class="w-full pl-12 pr-5 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-900 placeholder:text-slate-300 focus:ring-4 focus:ring-red-50 transition-all">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1 ml-1 text-[10px] font-bold uppercase tracking-tight" />
        </div>

        <div class="flex items-center justify-between py-2">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <div class="relative flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="w-5 h-5 rounded-lg border-slate-200 text-red-600 focus:ring-red-50 transition-all">
                </div>
                <span class="ms-3 text-[10px] font-black text-slate-400 uppercase tracking-widest group-hover:text-slate-600 transition-colors">Ingat Saya</span>
            </label>
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full group relative flex items-center justify-center gap-3 px-8 py-4 bg-slate-900 text-white rounded-[1.5rem] overflow-hidden transition-all hover:bg-[#8B0000] active:scale-[0.98] shadow-xl shadow-slate-200 hover:shadow-red-200">
                <span class="text-[11px] font-black uppercase tracking-[0.3em] relative z-10">Masuk Sekarang</span>
                <i class="fa-solid fa-arrow-right-long text-xs relative z-10 group-hover:translate-x-2 transition-transform"></i>
                
                <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:animate-shimmer"></div>
            </button>
        </div>


    </form>

    <style>
        @keyframes shimmer {
            100% { transform: translateX(100%); }
        }
        .animate-shimmer { animation: shimmer 1.5s infinite; }
    </style>
</x-guest-layout>