@extends('admin_program.layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    {{-- Header Section --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="w-8 h-[2px] bg-red-600"></span>
                <span class="text-[10px] font-black text-red-600 uppercase tracking-[0.3em]">Management Suite</span>
            </div>
            <h1 class="text-4xl font-black text-slate-900 uppercase italic tracking-tighter leading-none">
                Dashboard <span class="text-slate-400 font-light">Admin</span>
            </h1>
            <p class="mt-3 text-xs font-bold text-slate-400 italic">
                Pantau progres kelas, ujian, dan seleksi Fase 2 secara real-time.
            </p>
        </div>
        
        <div class="flex items-center gap-2">
            <div class="text-right hidden sm:block">
                <p class="text-[10px] font-black text-slate-900 uppercase">Status Sistem</p>
                <p class="text-[9px] font-bold text-green-500 uppercase flex items-center justify-end gap-1">
                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span> Optimal
                </p>
            </div>
        </div>
    </div>

    <div class="space-y-8">
        {{-- Hero Status Card --}}
        <div class="relative bg-white border border-slate-100 rounded-[2.5rem] p-10 shadow-xl shadow-slate-200/50 overflow-hidden group">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div class="max-w-md">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-red-50 rounded-full mb-4">
                        <i class="fa-solid fa-circle-dot text-[8px] text-red-600"></i>
                        <span class="text-[9px] font-black text-red-600 uppercase tracking-widest">Live Phase</span>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 uppercase tracking-tight italic leading-tight">
                        Seleksi Fase 2 <br><span class="text-blue-600">Sedang Berlangsung</span>
                    </h3>
                    <p class="mt-4 text-xs font-bold text-slate-500 leading-relaxed">
                        Sebanyak 1,402 peserta sedang dalam tahap verifikasi dokumen dan ujian teori. Pantau log aktivitas untuk melihat progres terbaru.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <button class="bg-slate-900 text-white text-[10px] font-black px-6 py-4 rounded-2xl shadow-lg shadow-slate-900/20 hover:bg-red-600 transition-all active:scale-95 uppercase tracking-widest">
                            Data Peserta <i class="fa-solid fa-arrow-right ml-2"></i>
                        </button>
                        <button class="bg-white border border-slate-200 text-slate-600 text-[10px] font-black px-6 py-4 rounded-2xl hover:bg-slate-50 transition-all uppercase tracking-widest">
                            Log Ujian
                        </button>
                    </div>
                </div>

                <div class="hidden lg:block relative">
                    <div class="w-48 h-48 bg-slate-50 rounded-[3rem] rotate-12 absolute -inset-4 -z-10 group-hover:rotate-45 transition-transform duration-700"></div>
                    <i class="fa-solid fa-rocket text-8xl text-slate-100 rotate-12 group-hover:-translate-y-4 transition-transform duration-500"></i>
                </div>
            </div>
        </div>

        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            {{-- Stat 1 --}}
            <div class="bg-white p-8 rounded-[2rem] border border-slate-50 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-red-600 mb-6">
                    <i class="fa-solid fa-users text-lg"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Pendaftar</p>
                    <div class="flex items-baseline gap-2">
                        <p class="text-3xl font-black text-slate-900 tracking-tighter">1,402</p>
                        <span class="text-[10px] font-bold text-green-500">+12%</span>
                    </div>
                </div>
            </div>

            {{-- Stat 2 --}}
            <div class="bg-white p-8 rounded-[2rem] border border-slate-50 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 mb-6">
                    <i class="fa-solid fa-book-bookmark text-lg"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kelas Aktif</p>
                    <p class="text-3xl font-black text-slate-900 tracking-tighter">12</p>
                </div>
            </div>

            {{-- Stat 3 --}}
            <div class="bg-white p-8 rounded-[2rem] border border-slate-50 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-yellow-50 rounded-2xl flex items-center justify-center text-yellow-600 mb-6">
                    <i class="fa-solid fa-clipboard-check text-lg"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Verifikasi</p>
                    <p class="text-3xl font-black text-slate-900 tracking-tighter">842</p>
                </div>
            </div>

            {{-- Stat 4 --}}
            <div class="bg-white p-8 rounded-[2rem] border border-slate-50 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-900 mb-6">
                    <i class="fa-solid fa-graduation-cap text-lg"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Lulus Seleksi</p>
                    <p class="text-3xl font-black text-slate-400 tracking-tighter">--</p>
                </div>
            </div>
        </div>

        {{-- Agenda Section --}}
        <div class="mt-12">
            <div class="flex items-center justify-between px-2 mb-6">
                <h4 class="text-[11px] font-black text-slate-900 uppercase tracking-[0.3em]">Agenda Terdekat</h4>
                <a href="#" class="text-[9px] font-black text-red-600 uppercase hover:underline">Lihat Kalender</a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Agenda Item --}}
                <div class="group bg-white p-6 rounded-[1.5rem] border border-slate-50 flex items-center gap-6 shadow-sm hover:border-red-600/20 transition-all cursor-pointer">
                    <div class="w-14 h-14 bg-slate-900 rounded-2xl flex flex-col items-center justify-center text-white group-hover:bg-red-600 transition-colors">
                        <span class="text-lg font-black leading-none italic">24</span>
                        <span class="text-[8px] font-black uppercase tracking-tighter mt-1">Mar</span>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-black text-slate-900 uppercase tracking-tight">Ujian Teori Seleksi Fase 2</p>
                        <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase italic tracking-widest flex items-center gap-2">
                            <i class="fa-regular fa-clock text-[9px]"></i> 09:00 - 11:00 WIB
                        </p>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 group-hover:bg-red-50 group-hover:text-red-600 transition-all">
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </div>
                </div>

                {{-- Agenda Item 2 --}}
                <div class="group bg-white p-6 rounded-[1.5rem] border border-slate-50 flex items-center gap-6 shadow-sm hover:border-red-600/20 transition-all cursor-pointer">
                    <div class="w-14 h-14 bg-slate-900 rounded-2xl flex flex-col items-center justify-center text-white group-hover:bg-red-600 transition-colors">
                        <span class="text-lg font-black leading-none italic">28</span>
                        <span class="text-[8px] font-black uppercase tracking-tighter mt-1">Mar</span>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs font-black text-slate-900 uppercase tracking-tight">Wawancara Peserta Terbaik</p>
                        <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase italic tracking-widest flex items-center gap-2">
                            <i class="fa-regular fa-clock text-[9px]"></i> Zoom Meeting
                        </p>
                    </div>
                    <div class="w-8 h-8 rounded-full bg-slate-50 flex items-center justify-center text-slate-300 group-hover:bg-red-50 group-hover:text-red-600 transition-all">
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection