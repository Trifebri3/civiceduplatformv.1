<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Civic Education') }} | Institut Hijau Indonesia</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:300,400,600,800,900&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <link rel="stylesheet" href="{{ asset('build/assets/app-DGxBJKN2.css') }}">
<script src="{{ asset('build/assets/app-C1osHiSz.js') }}" defer></script>

        
        <style>
            [x-cloak] { display: none !important; }
            body { 
                background: radial-gradient(circle at top right, #fdf2f2, #ffffff);
                min-height: 100vh;
            }
            .glass-card {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.5);
            }
        </style>
    </head>
    <body class="font-sans text-slate-900 antialiased selection:bg-red-100 selection:text-red-700">
        
        <div class="min-h-screen flex flex-col items-center justify-center p-6 sm:p-0">
            
            <div class="mb-10 animate-fade-in-down">
                <a href="/" class="flex flex-col items-center group">
                    <div class="relative">
                        <div class="absolute -inset-4 bg-red-100/30 rounded-full blur-2xl group-hover:bg-red-200/40 transition-all duration-700"></div>
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="relative h-16 w-auto object-contain transition-transform duration-500 group-hover:scale-110">
                    </div>
                    
                    <div class="mt-6 flex flex-col items-center leading-none">
                        <span class="text-[10px] font-black tracking-[0.4em] text-[#8B0000] uppercase italic">Institut Hijau Indonesia</span>
                        <h2 class="mt-2 text-2xl font-black text-slate-900 uppercase tracking-tighter">Civic <span class="text-slate-400 font-light">Education</span></h2>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md animate-fade-in-up">
                <div class="glass-card px-8 py-10 shadow-2xl shadow-slate-200/60 rounded-[2.5rem] relative overflow-hidden">
                    
                    <div class="absolute -top-12 -right-12 w-32 h-32 bg-red-50 rounded-full opacity-50"></div>
                    
                    <div class="relative z-10">
                        {{ $slot }}
                    </div>
                </div>

                <div class="mt-8 text-center space-y-4">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                        &copy; {{ date('Y') }} Platform Pembelajaran Digital
                    </p>
                    <div class="flex items-center justify-center gap-6">
                        <a href="#" class="text-[9px] font-black text-slate-400 hover:text-red-600 transition-colors uppercase tracking-widest">Bantuan</a>
                        <span class="w-1 h-1 bg-slate-200 rounded-full"></span>
                        <a href="#" class="text-[9px] font-black text-slate-400 hover:text-red-600 transition-colors uppercase tracking-widest">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>

        <style>
            @keyframes fade-in-down {
                from { opacity: 0; transform: translateY(-20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            @keyframes fade-in-up {
                from { opacity: 0; transform: translateY(20px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-in-down { animation: fade-in-down 0.8s ease-out forwards; }
            .animate-fade-in-up { animation: fade-in-up 0.8s 0.2s ease-out forwards; opacity: 0; }
        </style>
    </body>
</html>