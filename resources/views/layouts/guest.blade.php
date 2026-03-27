<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name') }} | Institut Hijau Indonesia</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <style>
            [x-cloak] { display: none !important; }
            body {
                background: #FFFFFF;
                background-image: radial-gradient(#F1F5F9 1.5px, transparent 1.5px);
                background-size: 24px 24px;
            }
        </style>
    </head>
    <body class="font-sans text-slate-900 antialiased h-full flex flex-col items-center justify-center p-6 relative">

        <div class="absolute inset-0 overflow-hidden -z-10 pointer-events-none">
            <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-red-50/50 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-slate-100/60 rounded-full blur-[100px]"></div>
        </div>

        <header class="mb-10 text-center animate-in fade-in slide-in-from-bottom-4 duration-1000">
            <a href="/" class="inline-block group">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-14 w-auto mx-auto drop-shadow-sm group-hover:scale-105 transition-transform">
            </a>
        </header>

        <main class="w-full max-w-[420px] bg-white/70 backdrop-blur-xl border border-slate-100 p-10 rounded-[2.5rem] shadow-[0_20px_50px_-12px_rgba(0,0,0,0.05)] animate-in fade-in zoom-in-95 duration-700 delay-200">
            {{ $slot }}
        </main>

        <footer class="mt-12 text-center space-y-4 animate-in fade-in duration-1000 delay-500">
            <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest leading-loose">
                &copy; {{ date('Y') }} Institut Hijau Indonesia | Civic Education <br>
                <span class="text-slate-200 font-medium italic">Empowering youth for a sustainable future</span>
            </p>
            <nav class="flex items-center justify-center gap-5">
                <a href="#" class="text-[9px] font-bold text-slate-400 hover:text-red-600 uppercase tracking-widest transition-colors">Bantuan</a>
                <div class="w-1 h-1 bg-slate-200 rounded-full"></div>
                <a href="#" class="text-[9px] font-bold text-slate-400 hover:text-red-600 uppercase tracking-widest transition-colors">Keamanan</a>
            </nav>
        </footer>

    </body>
</html>
