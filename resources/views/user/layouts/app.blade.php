<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Civic Education</title>

    <link rel="stylesheet" href="{{ asset('build/assets/app-DGxBJKN2.css') }}">
<script src="{{ asset('build/assets/app-C1osHiSz.js') }}" defer></script>


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap');
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            -webkit-font-smoothing: antialiased; 
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
    </style>
</head>
<body class="flex flex-col h-full text-slate-900 bg-[#FCFCFC] overflow-hidden">

    @include('user.layouts.header')

    <main class="flex-1 overflow-y-auto no-scrollbar pb-32 pt-4">
        <div class="max-w-5xl mx-auto px-6">
            @yield('content')
            
            @include('user.layouts.footer')
        </div>
    </main>

    @include('user.layouts.mobile-nav')

</body>
</html>