@php
    // Ambil data undangan user untuk program ini secara langsung agar aman
    $invitation = auth()->user()->invitations()->where('program_id', $program->id)->first();
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-8 animate-fade-in">
    
    <div class="group p-8 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-slate-100 transition-all duration-500 flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-red-600 transition-colors">
                    <i class="fa-solid fa-book-bookmark text-sm"></i>
                </div>
                <h3 class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 italic">Foundation</h3>
            </div>
            <h4 class="text-xl font-black text-slate-900 uppercase tracking-tight mb-3 italic">Modul Dasar</h4>
            <p class="text-[11px] text-slate-500 font-medium leading-relaxed mb-8">
                Pelajari fundamental program dan kerangka kerja awal sebelum melanjutkan ke fase implementasi nyata.
            </p>
        </div>

        <button class="w-full py-4 border border-slate-100 rounded-2xl text-[9px] font-black uppercase tracking-widest text-slate-400 hover:bg-slate-900 hover:text-white transition-all shadow-sm">
            Mulai Belajar
        </button>
    </div>

    <div class="relative min-h-[300px]">
        @if(!$invitation || $invitation->status == 'pending')
            <div class="h-full p-8 bg-slate-50 rounded-[2.5rem] border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-center overflow-hidden group">
                <i class="fa-solid fa-lock text-6xl text-slate-100 absolute -bottom-4 -right-4 -rotate-12 transition-transform group-hover:rotate-0"></i>
                
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center shadow-sm mb-6 mx-auto border border-slate-100">
                        <i class="fa-solid fa-shield-halved text-slate-300"></i>
                    </div>
                    
                    @if($invitation && $invitation->status == 'pending')
                        <span class="px-3 py-1 bg-red-100 text-red-600 text-[8px] font-black uppercase tracking-widest rounded-full mb-3 inline-block">Invitation Ready</span>
                        <h4 class="text-lg font-black uppercase tracking-tighter text-slate-800">Buka Akses Fase 2</h4>
                        <p class="text-[10px] text-slate-400 mt-2 mb-6 font-medium italic">Anda telah terpilih untuk tahap ini!</p>
                        
                        <form action="{{ route('user.fase2.accept', $invitation->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-8 py-3.5 bg-red-600 text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] hover:bg-slate-900 transition-all shadow-xl shadow-red-200 active:scale-95">
                                Unlock Now
                            </button>
                        </form>
                    @else
                        <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 italic">Advanced Access</h4>
                        <p class="text-[11px] text-slate-300 mt-2 font-bold uppercase tracking-widest leading-relaxed">
                            Selesaikan modul dasar & <br> tunggu undangan khusus.
                        </p>
                    @endif
                </div>
            </div>
        @else
            <div class="h-full p-8 bg-slate-900 rounded-[2.5rem] text-white shadow-[0_30px_60px_-15px_rgba(15,23,42,0.3)] relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-red-600/20 rounded-full blur-3xl opacity-50 group-hover:scale-150 transition-transform duration-1000"></div>

                <div class="relative z-10 flex flex-col h-full justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-8">
                            <span class="px-4 py-1 bg-red-600 text-white text-[9px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-red-900/40 italic">
                                Phase 2 Active
                            </span>
                            <i class="fa-solid fa-unlock-keyhole text-red-500 animate-pulse"></i>
                        </div>
                        
                        <h4 class="text-2xl font-black uppercase tracking-tighter italic mb-6">Exclusive <span class="text-red-500">Privileges</span></h4>
                        
                        <ul class="space-y-4">
                            <li class="flex items-center gap-4 group/item">
                                <div class="w-6 h-6 bg-white/10 rounded-lg flex items-center justify-center group-hover/item:bg-red-600 transition-colors">
                                    <i class="fa-solid fa-check text-[9px] text-red-500 group-hover/item:text-white"></i>
                                </div>
                                <span class="text-[11px] font-bold uppercase tracking-widest text-slate-300">Presensi Digital Lanjutan</span>
                            </li>
                            <li class="flex items-center gap-4 group/item">
                                <div class="w-6 h-6 bg-white/10 rounded-lg flex items-center justify-center group-hover/item:bg-red-600 transition-colors">
                                    <i class="fa-solid fa-check text-[9px] text-red-500 group-hover/item:text-white"></i>
                                </div>
                                <span class="text-[11px] font-bold uppercase tracking-widest text-slate-300">Modul Implementasi Lapangan</span>
                            </li>
                            <li class="flex items-center gap-4 group/item">
                                <div class="w-6 h-6 bg-white/10 rounded-lg flex items-center justify-center group-hover/item:bg-red-600 transition-colors">
                                    <i class="fa-solid fa-check text-[9px] text-red-500 group-hover/item:text-white"></i>
                                </div>
                                <span class="text-[11px] font-bold uppercase tracking-widest text-slate-300">E-Certificate Premium</span>
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('user.fase2.dashboard') }}" class="mt-8 flex items-center justify-center gap-2 w-full py-4 bg-white text-slate-900 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all">
                        Masuk Dashboard Fase 2
                        <i class="fa-solid fa-arrow-right-long"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.8s ease-out forwards; }
</style>