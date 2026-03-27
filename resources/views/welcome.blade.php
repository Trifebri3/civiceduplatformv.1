<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Civic Education</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

    {{-- Vite Assets --}}

        @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --brand-dark: #0f172a;
            --brand-muted: #94a3b8;
            --brand-light: #f1f5f9;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #FFFFFF;
            -webkit-font-smoothing: antialiased;
        }

        .hero-title {
            font-size: clamp(2.5rem, 8vw, 4rem);
            line-height: 0.9;
            font-weight: 800;
            letter-spacing: -0.05em;
            text-transform: uppercase;
        }

        .app-card {
            background: white;
            border-radius: 2.5rem;
            border: 1px solid var(--brand-light);
            padding: 2.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.02);
            position: relative;
            overflow: hidden;
        }

        .feature-box {
            padding: 1.25rem;
            border: 1px solid var(--brand-light);
            border-radius: 1.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            display: inline-block;
            padding: 1rem 2.5rem;
            background-color: var(--brand-dark);
            color: white !important;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            text-decoration: none;
            transition: transform 0.2s ease;
        }

        .btn-primary:hover { transform: translateY(-2px); opacity: 0.9; }

        @keyframes custom-ping { 0% { transform: scale(1); opacity: 1; } 75%, 100% { transform: scale(3); opacity: 0; } }
        .animate-ping-slow { animation: custom-ping 2s cubic-bezier(0, 0, 0.2, 1) infinite; }

        @keyframes custom-pulse { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
        .animate-pulse-soft { animation: custom-pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
    </style>
</head>

<body class="text-slate-900 antialiased">

    <main class="min-h-screen flex flex-col items-center justify-center px-6 py-12">

        <div class="w-full max-w-[400px] lg:max-w-6xl flex flex-col lg:flex-row lg:items-center lg:gap-24">

            {{-- Section Kiri: Branding & CTA --}}
            <section class="w-full lg:w-5/12 flex flex-col items-center lg:items-start text-center lg:text-left">
                <div class="mb-12">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto">
                </div>

                <h1 class="hero-title mb-6">
                    CIVIC<br>
                    <span class="text-slate-300">EDUCATION</span>
                </h1>

                <p class="text-[11px] font-black uppercase tracking-[0.5em] text-slate-400 mb-12">
                    Modern Civic Learning Ecosystem
                </p>

                <div>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-primary">Buka Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary">Masuk Aplikasi</a>
                        @endauth
                    @endif
                </div>
            </section>

            {{-- Section Kanan: Preview Card --}}
            <section class="w-full lg:w-7/12 mt-16 lg:mt-0">


                {{-- Fitur Kecil --}}

            </section>

        </div>

        {{-- Footer Bawah --}}
        <footer class="mt-24">
            <p class="text-[10px] uppercase tracking-[0.6em] text-slate-300 font-bold">
                &copy; {{ date('Y') }} Civic Education Platform
            </p>
        </footer>
    </main>

</body>
</html>
