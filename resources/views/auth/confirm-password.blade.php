<x-guest-layout>
    <div class="mb-8 group">
        <div class="w-14 h-14 bg-red-50 rounded-[1.5rem] flex items-center justify-center mb-5 group-hover:rotate-[10deg] transition-all duration-500 shadow-sm">
            <i class="fa-solid fa-user-shield text-red-600 text-xl"></i>
        </div>
        <h3 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">Konfirmasi <span class="text-slate-400">Akses</span></h3>
        <p class="mt-2 text-[11px] leading-relaxed text-slate-400 font-medium uppercase tracking-widest">
            {{ __('Ini adalah area aman. Silakan masukkan kata sandi Anda untuk melanjutkan proses verifikasi.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-6">
        @csrf

        <div class="space-y-2 group">
            <label for="password" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1 group-focus-within:text-red-600 transition-colors">
                Kata Sandi Anda
            </label>
            <div class="relative">
                <i class="fa-solid fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-red-500 transition-colors text-sm"></i>
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full pl-12 pr-5 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-900 placeholder:text-slate-300 focus:ring-4 focus:ring-red-50 transition-all">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1 ml-1 text-[10px] font-bold uppercase tracking-tight text-red-500" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full group relative flex items-center justify-center gap-3 px-8 py-4 bg-slate-900 text-white rounded-[1.5rem] transition-all hover:bg-red-700 active:scale-[0.98] shadow-xl shadow-slate-200">
                <span class="text-[11px] font-black uppercase tracking-[0.3em]">Konfirmasi</span>
                <i class="fa-solid fa-circle-check text-[10px] group-hover:scale-125 transition-transform"></i>
                
                <div class="absolute inset-0 bg-gradient-to-r from-red-600/0 via-white/5 to-red-600/0 -translate-x-full group-hover:animate-[shimmer_2s_infinite]"></div>
            </button>
        </div>

        <div class="text-center mt-6">
            <button type="button" onclick="window.history.back()" class="text-[9px] font-black text-slate-300 hover:text-slate-900 uppercase tracking-[0.2em] transition-all">
                Batal & Kembali
            </button>
        </div>
    </form>

    <style>
        @keyframes shimmer {
            100% { transform: translateX(100%); }
        }
    </style>
</x-guest-layout>