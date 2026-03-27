<x-guest-layout>
    <div class="mb-8 group">
        <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-500">
            <i class="fa-solid fa-key text-slate-300 group-hover:text-red-600 transition-colors"></i>
        </div>
        <h3 class="text-xl font-black text-slate-900 uppercase tracking-tighter italic">Reset <span class="text-red-600">Password</span></h3>
        <p class="mt-2 text-[11px] leading-relaxed text-slate-400 font-medium uppercase tracking-widest">
            {{ __('Jangan khawatir. Masukkan email Anda dan kami akan mengirimkan link untuk mengatur ulang kata sandi.') }}
        </p>
    </div>

    <x-auth-session-status class="mb-6 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl text-[10px] font-black text-emerald-600 uppercase tracking-[0.2em] shadow-sm animate-pulse" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <div class="space-y-2 group">
            <label for="email" class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 ml-1 group-focus-within:text-red-600 transition-colors">
                Alamat Email Terdaftar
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
            <x-input-error :messages="$errors->get('email')" class="mt-1 ml-1 text-[10px] font-bold uppercase tracking-tight text-red-500" />
        </div>

        <div class="pt-2">
            <button type="submit" class="w-full group relative flex items-center justify-center gap-3 px-8 py-4 bg-slate-900 text-white rounded-[1.5rem] transition-all hover:bg-red-700 active:scale-[0.98] shadow-xl shadow-slate-200">
                <span class="text-[10px] font-black uppercase tracking-[0.3em]">Kirim Link Reset</span>
                <i class="fa-solid fa-paper-plane text-[10px] group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform"></i>
            </button>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('login') }}" class="text-[9px] font-black text-slate-400 hover:text-red-600 uppercase tracking-[0.2em] transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-left-long"></i>
                Kembali ke Halaman Masuk
            </a>
        </div>
    </form>
</x-guest-layout>