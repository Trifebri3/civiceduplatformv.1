<x-guest-layout>
    <div class="mb-8 group">
        <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform duration-500 shadow-sm">
            <i class="fa-solid fa-lock-open text-red-600 text-xl"></i>
        </div>
        <h3 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">Buat Sandi <span class="text-slate-400">Baru</span></h3>
        <p class="mt-2 text-[11px] leading-relaxed text-slate-400 font-medium uppercase tracking-widest">
            {{ __('Langkah terakhir. Silakan tentukan kata sandi baru yang kuat untuk keamanan akun Anda.') }}
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="space-y-2 group">
            <label for="email" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1 group-focus-within:text-red-600 transition-colors">
                Konfirmasi Email
            </label>
            <div class="relative">
                <i class="fa-regular fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-red-500 transition-colors text-sm"></i>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email', $request->email) }}" 
                       required autofocus 
                       class="w-full pl-12 pr-5 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-900 placeholder:text-slate-300 focus:ring-4 focus:ring-red-50 transition-all">
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1 ml-1 text-[10px] font-bold uppercase tracking-tight text-red-500" />
        </div>

        <div class="space-y-2 group">
            <label for="password" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1 group-focus-within:text-red-600 transition-colors">
                Kata Sandi Baru
            </label>
            <div class="relative">
                <i class="fa-solid fa-key absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-red-500 transition-colors text-sm"></i>
                <input id="password" 
                       type="password" 
                       name="password" 
                       required 
                       placeholder="••••••••"
                       class="w-full pl-12 pr-5 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-900 placeholder:text-slate-300 focus:ring-4 focus:ring-red-50 transition-all">
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1 ml-1 text-[10px] font-bold uppercase tracking-tight text-red-500" />
        </div>

        <div class="space-y-2 group">
            <label for="password_confirmation" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1 group-focus-within:text-red-600 transition-colors">
                Ulangi Kata Sandi
            </label>
            <div class="relative">
                <i class="fa-solid fa-check-double absolute left-5 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-red-500 transition-colors text-sm"></i>
                <input id="password_confirmation" 
                       type="password" 
                       name="password_confirmation" 
                       required 
                       placeholder="••••••••"
                       class="w-full pl-12 pr-5 py-4 bg-slate-50 border-none rounded-2xl text-sm font-bold text-slate-900 placeholder:text-slate-300 focus:ring-4 focus:ring-red-50 transition-all">
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 ml-1 text-[10px] font-bold uppercase tracking-tight text-red-500" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full group relative flex items-center justify-center gap-3 px-8 py-4 bg-slate-900 text-white rounded-[1.5rem] transition-all hover:bg-[#8B0000] active:scale-[0.98] shadow-xl shadow-slate-200">
                <span class="text-[11px] font-black uppercase tracking-[0.3em]">Perbarui Sandi</span>
                <i class="fa-solid fa-shield-check text-[10px] group-hover:scale-125 transition-transform"></i>
            </button>
        </div>
    </form>
</x-guest-layout>