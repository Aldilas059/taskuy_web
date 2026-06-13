<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Taskuy - Kelola Tugasmu</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gray-50 text-gray-900 selection:bg-cyan-500 selection:text-white">
        <div class="min-h-screen flex flex-col justify-center items-center">
            
            <div class="mb-8">
                <img src="{{ asset('Taskuy.png') }}" alt="Taskuy Logo" class="w-40 h-40 object-cover rounded-full shadow-xl border-4 border-white">
            </div>

            <h1 class="text-5xl font-extrabold mb-4 tracking-tight" style="color: #018592;">
                Taskuy
            </h1>
            <p class="text-lg text-gray-500 mb-10 text-center max-w-md px-4">
                Kelola jadwal kuliah dan tugas-tugasmu dengan lebih mudah, rapi, dan terstruktur.
            </p>

            @if (Route::has('login'))
                <div class="flex space-x-4">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-8 py-3 text-white font-bold rounded-full shadow-lg hover:opacity-90 transition transform hover:-translate-y-1" style="background-color: #018592;">
                            Pergi ke Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-8 py-3 text-white font-bold rounded-full shadow-lg hover:opacity-90 transition transform hover:-translate-y-1" style="background-color: #018592;">
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-8 py-3 bg-white border-2 font-bold rounded-full shadow hover:bg-gray-50 transition transform hover:-translate-y-1" style="color: #018592; border-color: #018592;">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
            
            <div class="mt-16 text-sm text-gray-400">
                &copy; {{ date('Y') }} Taskuy App. All rights reserved.
            </div>
            
        </div>
    </body>
</html>