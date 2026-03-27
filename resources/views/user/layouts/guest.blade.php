<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Civic Education') }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        [x-cloak] { display: none !important; }
        
        /* Hide scrollbar but allow scrolling */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Custom Selection Color */
        ::selection {
            background: #f1f5f9;
            color: #0f172a;
        }
    </style>
</head>
<body class="bg-[#FCFCFC] text-slate-900 antialiased min-h-screen flex flex-col overflow-x-hidden">

    <header class="sticky top-0 z-[60] w-full h-20 bg-white/80 backdrop-blur-xl border-b border-slate-100/50 px-6 md:px-12 flex items-center justify-between transition-all duration-300">
        
        <div class="flex items-center gap-4 group cursor-pointer">
            <div class="w-10 h-10 bg-slate-900 rounded-2xl flex items-center justify-center transform rotate-3 group-hover:rotate-0 transition-all duration-500 shadow-xl shadow-slate-200">
                <span class="text-white font-black text-xs">C</span>
            </div>
            <div class="flex flex-col leading-none">
                <span class="text-[10px] font-black tracking-[0.4em] uppercase text-[#8B0000]">IHI</span>
                <span class="text-sm font-light tracking-tight text-slate-800 uppercase hidden sm:block">Education</span>
            </div>
        </div>

        <div class="flex items-center gap-2 md:gap-6">
            <button class="w-10 h-10 rounded-full flex items-center justify-center text-slate-400 hover:text-slate-900 hover:bg-slate-50 transition-all">
                <i class="fa-light fa-magnifying-glass text-lg"></i>
            </button>
            
            <div class="h-6 w-[1px] bg-slate-100 mx-2"></div>
            
            <div class="flex items-center gap-3 pl-2">
                <div class="text-right hidden md:block">
                    <p class="text-[10px] font-black text-slate-900 uppercase tracking-widest leading-none">
                        {{ Auth::user()->name ?? 'Guest User' }}
                    </p>
                    <span class="text-[9px] font-medium text-slate-400 uppercase tracking-tighter italic">Premium Scholar</span>
                </div>
                
                <div class="relative group">
                    <div class="w-11 h-11 rounded-2xl bg-white border border-slate-100 p-0.5 shadow-sm transition-transform duration-500 group-hover:scale-105">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=f8fafc&color=0f172a&bold=true" 
                             class="w-full h-full rounded-[14px] object-cover" 
                             alt="User Avatar">
                    </div>
                    <span class="absolute -bottom-1 -right-1 w-4 h-4 bg-[#14532d] border-2 border-white rounded-full"></span>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full flex flex-col relative">
        @yield('content')
    </main>

    <div class="md:hidden fixed bottom-8 left-0 w-full px-8 z-[70] animate-bounce-in">
        <nav class="w-full h-18 bg-slate-900/95 shadow-[0_25px_50px_-12px_rgba(0,0,0,0.5)] backdrop-blur-lg rounded-[2.5rem] border border-white/10 flex items-center justify-around px-2 py-3">
            
            <a href="#" class="flex flex-col items-center gap-1.5 text-white flex-1 transition-all active:scale-90">
                <i class="fa-solid fa-house-chimney text-base"></i>
                <span class="text-[8px] font-black uppercase tracking-widest">Home</span>
            </a>

            <a href="#" class="flex flex-col items-center gap-1.5 text-slate-500 flex-1 transition-all active:scale-90">
                <i class="fa-solid fa-compass text-base"></i>
                <span class="text-[8px] font-black uppercase tracking-widest">Explore</span>
            </a>

            <div class="relative -mt-14">
                <button class="w-14 h-14 bg-white text-slate-900 rounded-full shadow-[0_15px_30px_rgba(255,255,255,0.2)] flex items-center justify-center active:scale-75 transition-all duration-300">
                    <i class="fa-solid fa-plus text-lg"></i>
                </button>
            </div>

            <a href="#" class="flex flex-col items-center gap-1.5 text-slate-500 flex-1 transition-all active:scale-90">
                <i class="fa-solid fa-book-open text-base"></i>
                <span class="text-[8px] font-black uppercase tracking-widest">Learn</span>
            </a>

            <a href="#" class="flex flex-col items-center gap-1.5 text-slate-500 flex-1 transition-all active:scale-90">
                <i class="fa-solid fa-circle-user text-base"></i>
                <span class="text-[8px] font-black uppercase tracking-widest">Profile</span>
            </a>
            
        </nav>
    </div>

    <div class="fixed top-0 left-0 w-full h-full pointer-events-none -z-10 overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-slate-50 rounded-full blur-[120px] opacity-50"></div>
        <div class="absolute bottom-[-5%] right-[-5%] w-[30%] h-[30%] bg-slate-100 rounded-full blur-[100px] opacity-40"></div>
    </div>

</body>
</html>