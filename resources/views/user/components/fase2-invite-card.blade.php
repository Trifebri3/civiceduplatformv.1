@props(['invitation'])

<div class="relative overflow-hidden bg-white border border-slate-100 rounded-[2rem] p-8 shadow-xl shadow-slate-200/50 group animate-fade-in">
    <div class="absolute -top-12 -right-12 w-40 h-40 bg-red-50 rounded-full blur-3xl opacity-50 transition-all group-hover:bg-red-100"></div>
    
    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-8">
        <div class="flex items-start gap-6">
            <div class="w-14 h-14 bg-slate-900 rounded-2xl flex items-center justify-center shrink-0 shadow-lg shadow-slate-200 rotate-3 group-hover:rotate-0 transition-transform duration-500">
                <i class="fa-solid fa-envelope-open-text text-white text-xl"></i>
            </div>
            
            <div class="space-y-2">
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 bg-red-600 text-white text-[8px] font-black uppercase tracking-[0.2em] rounded-full">New Invitation</span>
                    <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">{{ $invitation->program->nama_program }}</span>
                </div>
                
                <h3 class="text-2xl md:text-3xl font-extrabold tracking-tighter text-slate-900 leading-tight">
                    Terpilih untuk <span class="text-red-600 italic">Tahap 2</span>
                </h3>
                
                <p class="text-slate-500 text-xs md:text-sm font-medium leading-relaxed max-w-md">
                    Selamat! Anda terpilih untuk fase pengembangan lanjutan. Konfirmasi sekarang untuk membuka akses modul eksklusif.
                </p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-4">
            <form action="{{ route('user.user.fase2.accept', $invitation->id) }}" method="POST" class="w-full sm:w-auto">
                @csrf
                <button type="submit" class="w-full sm:w-auto px-10 py-4 bg-slate-900 text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-red-700 transition-all shadow-lg shadow-slate-200 active:scale-95">
                    Terima & Buka Akses
                </button>
            </form>
            
            <p class="text-[9px] font-bold text-slate-300 uppercase tracking-tighter italic whitespace-nowrap">
                *Limited Time Offer
            </p>
        </div>
    </div>

    <div class="absolute bottom-0 left-0 h-1.5 bg-red-600/10 w-full">
        <div class="h-full bg-red-600 w-1/3 group-hover:w-full transition-all duration-1000"></div>
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.8s ease-out; }
</style>