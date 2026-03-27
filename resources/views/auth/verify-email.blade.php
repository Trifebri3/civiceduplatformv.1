<x-guest-layout>
    <div class="mb-8 group">
        <div class="w-16 h-16 bg-red-50 rounded-[2rem] flex items-center justify-center mb-6 group-hover:rotate-6 transition-all duration-500 shadow-sm border border-red-100/50">
            <i class="fa-solid fa-paper-plane-bubble text-red-600 text-2xl"></i>
        </div>
        <h3 class="text-2xl font-black text-slate-900 uppercase tracking-tighter italic">Cek <span class="text-red-600 font-light">Inbox Anda</span></h3>
        <p class="mt-3 text-[11px] leading-relaxed text-slate-400 font-medium uppercase tracking-[0.1em]">
            {{ __('Terima kasih telah bergabung! Silakan verifikasi email Anda melalui link yang baru saja kami kirimkan. Belum menerima email? Kami akan mengirim ulang dengan senang hati.') }}
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-start gap-3 animate-in fade-in slide-in-from-top-2">
            <i class="fa-solid fa-circle-check text-emerald-500 mt-0.5"></i>
            <p class="text-[10px] font-black text-emerald-700 uppercase tracking-widest leading-relaxed">
                {{ __('Link verifikasi baru telah dikirimkan ke alamat email yang Anda daftarkan.') }}
            </p>
        </div>
    @endif

    <div class="space-y-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="w-full group relative flex items-center justify-center gap-3 px-8 py-4 bg-slate-900 text-white rounded-[1.5rem] transition-all hover:bg-red-700 active:scale-[0.98] shadow-xl shadow-slate-200">
                <span class="text-[10px] font-black uppercase tracking-[0.3em]">Kirim Ulang Email</span>
                <i class="fa-solid fa-rotate-right text-[10px] group-hover:rotate-180 transition-transform duration-700"></i>
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-[9px] font-black text-slate-300 hover:text-red-600 uppercase tracking-[0.2em] transition-all inline-flex items-center gap-2 py-2">
                <i class="fa-solid fa-power-off"></i>
                {{ __('Keluar Sementara') }}
            </button>
        </form>
    </div>

    <div class="mt-10 pt-6 border-t border-slate-50 flex flex-col items-center">
        <span class="text-[8px] font-bold text-slate-300 uppercase tracking-[0.3em] mb-2 text-center">Butuh Bantuan?</span>
        <div class="flex gap-4">
            <a href="#" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 hover:bg-red-50 hover:text-red-600 transition-all">
                <i class="fa-brands fa-whatsapp text-sm"></i>
            </a>
            <a href="#" class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 hover:bg-red-50 hover:text-red-600 transition-all">
                <i class="fa-regular fa-envelope text-sm"></i>
            </a>
        </div>
    </div>
</x-guest-layout>