@props(['identity'])

<div class="space-y-10 animate-fade-in max-w-6xl mx-auto">
    
    <div class="relative w-full aspect-[21/9] md:aspect-[3/1] overflow-hidden rounded-[2.5rem] shadow-2xl shadow-slate-200 group">
        <img src="{{ asset('storage/' . $identity->banner_path) }}" 
             class="w-full h-full object-cover transition-all duration-1000 group-hover:scale-105">
        
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent"></div>
        
        <div class="absolute bottom-6 left-6 right-6 md:bottom-10 md:left-10 md:right-10 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="space-y-2">
                <span class="px-4 py-1.5 bg-red-600 text-white text-[9px] font-black uppercase tracking-[0.2em] rounded-full shadow-lg shadow-red-900/20">
                    <i class="fa-solid fa-unlock-keyhole mr-1"></i> Phase 2 Active
                </span>
                <h1 class="text-white text-3xl md:text-5xl font-black uppercase tracking-tighter leading-none italic">
                    {{ $identity->judul_fase }}
                </h1>
                <p class="text-slate-300 text-[10px] font-bold uppercase tracking-[0.3em]">
                    Program: {{ $identity->program->nama_program }}
                </p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('user.fase2.finance.index', $identity->id) }}" 
                   class="px-6 py-3 bg-white text-slate-900 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all shadow-xl">
                    <i class="fa-solid fa-coins mr-2"></i> Finance
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-8 bg-white border border-slate-100 rounded-[2.5rem] p-8 md:p-10 shadow-sm">
            <div class="flex items-center gap-4 mb-10">
                <h2 class="text-[11px] font-black uppercase tracking-[0.4em] text-slate-900 italic">Execution Roadmap</h2>
                <div class="h-[1px] bg-slate-100 flex-1"></div>
            </div>

            <div class="space-y-2">
                @foreach($identity->timeline_data as $tm)
                <div class="flex gap-6 group relative">
                    <div class="w-24 md:w-32 shrink-0 pt-1 text-right">
                        <span class="block text-[8px] font-black text-slate-300 uppercase tracking-widest">Date</span>
                        <span class="block text-[11px] font-bold text-slate-900">
                            {{ \Carbon\Carbon::parse($tm['start'])->format('d M Y') }}
                        </span>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="w-3 h-3 rounded-full border-2 border-white bg-slate-200 group-hover:bg-red-600 z-10 transition-colors shadow-sm"></div>
                        <div class="w-[2px] h-full bg-slate-50 group-last:bg-transparent -mt-1"></div>
                    </div>

                    <div class="flex-1 pb-10 pl-2">
                        <h4 class="text-xs font-black uppercase tracking-tight text-slate-900 group-hover:text-red-600 transition-colors">
                            {{ $tm['event'] }}
                        </h4>
                        <p class="text-[11px] text-slate-400 font-medium mt-1 leading-relaxed">{{ $tm['desc'] }}</p>
                        
                        @if($tm['end'])
                        <div class="mt-3 inline-flex items-center gap-2 px-3 py-1 bg-slate-50 rounded-lg text-[9px] font-bold text-slate-400 uppercase tracking-tighter">
                            <i class="fa-regular fa-calendar-check text-red-400"></i> Ends: {{ \Carbon\Carbon::parse($tm['end'])->format('d M Y') }}
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-4 space-y-6">
            <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-xl">
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-red-600/20 rounded-full blur-3xl"></div>
                
                <h3 class="text-[10px] font-black uppercase tracking-widest text-red-500 mb-6 italic underline decoration-red-500/30 underline-offset-8">Target Utama</h3>
                <ul class="space-y-4">
                    @foreach($identity->agenda_penting as $agenda)
                    <li class="flex items-start gap-3 group">
                        <div class="w-5 h-5 bg-white/10 rounded-lg flex items-center justify-center shrink-0 group-hover:bg-red-600 transition-colors">
                            <i class="fa-solid fa-check text-[9px] text-white"></i>
                        </div>
                        <span class="text-[11px] font-bold text-slate-300 uppercase leading-tight group-hover:text-white transition-colors">{{ $agenda }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            @if($identity->catatan_pelaksanaan)
            <div class="p-8 bg-white border border-slate-100 rounded-[2.5rem] shadow-sm">
                <div class="flex items-center gap-2 mb-4">
                    <i class="fa-solid fa-pen-nib text-slate-300 text-xs"></i>
                    <h3 class="text-[9px] font-black uppercase tracking-widest text-slate-400 italic">Technical Notes</h3>
                </div>
                <div class="text-[11px] font-medium text-slate-500 italic whitespace-pre-line leading-relaxed">
                    {{ $identity->catatan_pelaksanaan }}
                </div>
            </div>
            @endif

            <a href="{{ route('user.fase2.tor.show', $identity->id) }}" 
               class="flex items-center justify-between p-6 bg-white border border-slate-100 rounded-[2rem] hover:border-red-600 group transition-all shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-red-600 transition-colors">
                        <i class="fa-solid fa-file-invoice text-lg"></i>
                    </div>
                    <div>
                        <span class="block text-[10px] font-black uppercase tracking-widest">Document TOR</span>
                        <span class="block text-[8px] text-slate-400 uppercase font-bold">Review Detailed Specs</span>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-slate-200 group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
    </div>
</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>