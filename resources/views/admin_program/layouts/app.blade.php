<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Civic Education - IHI Admin</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Efek App: Mematikan bounce scroll & sembunyikan scrollbar */
        body { overscroll-behavior-y: none; }
        .no-scrollbar::-webkit-scrollbar { display: none; }

        /* Smooth transition saat pindah layar */
        .page-transition { transition: all 0.3s ease; }
    </style>
</head>
<body class="flex h-full font-sans antialiased text-gray-900 overflow-hidden bg-gray-50">

    @include('admin_program.layouts.navbar')

    <div class="flex flex-col flex-1 h-full md:ml-64 transition-all duration-300">

        @include('admin_program.layouts.header')

        <main class="flex-1 overflow-y-auto no-scrollbar pb-24 md:pb-8 page-transition">
            <div class="px-4 py-6 md:px-8 max-w-7xl mx-auto">
                @yield('content')
            </div>

            @include('admin_program.layouts.footer')
        </main>
    </div>

</body>
</html>
