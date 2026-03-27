@extends('user.layouts.app')

@section('content')
<div class="py-6 space-y-8 animate-fade-in max-w-5xl mx-auto">
    
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="space-y-1 text-center md:text-left">
            <span class="text-[10px] font-black tracking-[0.4em] text-red-700 uppercase">Civic Intelligence</span>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tighter text-slate-900">
                Halo, <span class="text-slate-400 font-light">{{ explode(' ', auth()->user()->name)[0] }}</span>
            </h1>
        </div>
        
        <div class="inline-flex items-center self-center gap-3 bg-white border border-slate-100 px-4 py-2 rounded-2xl shadow-sm">
            <div class="relative flex h-2 w-2">
                <span class="animate-ping absolute h-full w-full rounded-full {{ auth()->user()->is_active ? 'bg-emerald-400' : 'bg-amber-400' }} opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 {{ auth()->user()->is_active ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
            </div>
            <span class="text-[9px] font-bold uppercase tracking-widest text-slate-500">
                {{ auth()->user()->is_active ? 'Verified Account' : 'Limited Access' }}
            </span>
        </div>
    </div>

    {{-- Stats & Progress Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="md:col-span-2 bg-slate-900 rounded-[2.5rem] p-8 relative overflow-hidden group min-h-[200px] flex flex-col justify-between shadow-2xl shadow-slate-200">
            <div class="relative z-10">
                <div class="flex justify-between items-start">
                    <h3 class="text-white text-xl font-bold tracking-tight">Learning Path</h3>
                    <span class="text-white/60 text-[10px] font-black uppercase tracking-widest">65%</span>
                </div>
                <p class="text-slate-400 text-xs font-light mt-1">Selesaikan modul untuk sertifikasi IHI.</p>
            </div>
            
            <div class="relative z-10 space-y-4">
                <div class="w-full h-1 bg-white/10 rounded-full overflow-hidden">
                    <div class="h-full bg-white w-[65%] rounded-full shadow-[0_0_15px_rgba(255,255,255,0.6)] transition-all duration-1000"></div>
                </div>
                <button class="text-white text-[10px] font-black uppercase tracking-[0.2em] flex items-center gap-2 hover:gap-4 transition-all group">
                    Lanjutkan <i class="fa-solid fa-arrow-right text-xs text-red-500 group-hover:translate-x-1 transition-transform"></i>
                </button>
            </div>
            <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-600 rounded-full blur-[80px] opacity-20 group-hover:opacity-30 transition-opacity"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-1 gap-4">
            <div class="bg-white border border-slate-100 rounded-[2rem] p-6 flex flex-col justify-center shadow-sm hover:border-slate-300 transition-colors">
                <span class="text-2xl font-black text-slate-900 leading-none">12</span>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter mt-1">Modules Done</p>
            </div>
            <div class="bg-white border border-slate-100 rounded-[2rem] p-6 flex flex-col justify-center shadow-sm hover:border-emerald-100 transition-colors">
                <span class="text-2xl font-black text-emerald-700 leading-none">24</span>
                <p class="text-[9px] font-bold text-slate-400 uppercase tracking-tighter mt-1">Assets Collected</p>
            </div>
        </div>
    </div>

    {{-- WhatsApp Group Section (Optimized Visual) --}}
    <section class="w-full">
        <div class="relative bg-white rounded-[3rem] border-2 border-emerald-50 p-8 md:p-10 shadow-xl shadow-emerald-900/5 flex flex-col md:flex-row items-center gap-10 overflow-hidden group">
            <div class="flex-shrink-0 relative">
                <div class="absolute inset-0 bg-[#25D366]/20 rounded-[2.5rem] blur-2xl group-hover:scale-110 transition-transform"></div>
                <div class="w-20 h-20 md:w-24 md:h-24 bg-[#F0FDF4] rounded-[2rem] flex items-center justify-center border border-[#DCFCE7] relative z-10">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-10 h-10 fill-[#25D366]">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.89 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.743-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                </div>
            </div>

            <div class="flex-1 text-center md:text-left relative z-10">
                <span class="text-[9px] font-black text-emerald-600 uppercase tracking-[0.3em] mb-2 block">Coordination Hub</span>
                <h2 class="text-2xl font-black text-slate-900 mb-3 uppercase tracking-tighter leading-none">
                    Bergabung ke Grup Peserta
                </h2>
                <p class="text-slate-500 text-xs md:text-sm font-medium leading-relaxed mb-6 max-w-lg">
                    Langkah wajib untuk seluruh pendaftar <span class="text-slate-900 font-bold">SPEAK JUSTICE</span>. Semua instruksi seleksi akan dibagikan melalui WhatsApp.
                </p>
                
                <a href="https://chat.whatsapp.com/K54h2nLroX58kpTW3dVKVP" target="_blank"
                   class="inline-flex items-center justify-center px-8 py-3.5 bg-[#128C7E] hover:bg-[#075E54] text-white rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all duration-300 shadow-xl shadow-emerald-900/20 active:scale-95">
                    Gabung Grup WhatsApp Sekarang
                </a>
            </div>
        </div>
    </section>

    {{-- Announcements Section --}}
    <div class="space-y-4">
        <h3 class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Special Announcements</h3>
        
        @php
            $invitation = Auth::user()->invitations()->where('status', '!=', 'rejected')->first();
        @endphp

        @if($invitation)
            <div class="bg-white border border-slate-100 rounded-[2.5rem] overflow-hidden shadow-sm hover:shadow-md transition-shadow">
                @if($invitation->status === 'pending')
                    @include('user.components.fase2-invite-card', ['invitation' => $invitation])
                @else
                    @php $identity = \App\Models\Fase2Identity::where('program_id', $invitation->program_id)->first(); @endphp
                    @if($identity && $identity->is_active)
                        @include('user.components.fase2-main-display', ['identity' => $identity])
                    @endif
                @endif
            </div>
        @else
            <div class="p-12 text-center border-2 border-dashed border-slate-100 rounded-[2.5rem] bg-slate-50/30 group">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm border border-slate-50 text-slate-300 group-hover:text-red-500 transition-colors">
                    <i class="fa-solid fa-bullhorn text-sm"></i>
                </div>
                <span class="uppercase font-bold text-slate-400 tracking-widest text-[9px] block">
                    Belum ada pengumuman tahap berikutnya
                </span>
            </div>
        @endif
    </div>

    {{-- Activity Section --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Recent Activity</h3>
            <button class="text-[9px] font-bold text-slate-900 uppercase hover:underline">View All</button>
        </div>
        
        <div class="bg-white border border-slate-100 rounded-[2rem] shadow-sm overflow-hidden divide-y divide-slate-50">
            {{-- Activity Item 1 --}}
            <div class="p-5 flex items-center justify-between hover:bg-slate-50/50 transition-colors cursor-pointer group">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-sm group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <p class="text-xs font-black text-slate-900 leading-tight">Screening Awal Selesai</p>
                        <p class="text-[9px] text-slate-400 mt-0.5 font-bold uppercase tracking-tighter">Verified by System • Level 1</p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-slate-200 text-[10px] group-hover:text-slate-900 transition-colors"></i>
            </div>
            
            {{-- Activity Item 2 --}}
            <div class="p-5 flex items-center justify-between opacity-50 bg-slate-50/20 grayscale">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center text-sm">
                        <i class="fa-solid fa-lock"></i>
                    </div>
                    <div>
                        <p class="text-xs font-black text-slate-900 leading-tight">Modul: Peradaban Hijau</p>
                        <p class="text-[9px] text-slate-400 mt-0.5 uppercase tracking-widest">Locked by system</p>
                    </div>
                </div>
                <span class="text-[8px] font-black bg-slate-100 px-2 py-1 rounded-md text-slate-400 uppercase">Restricted</span>
            </div>
        </div>
    </div>

</div>

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { 
        animation: fade-in 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; 
    }
</style>
@endsection