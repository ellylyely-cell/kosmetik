<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bento-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0,0,0,0.05);
        }
        .bento-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1);
        }
    </style>
</head>
<body class="bg-[#F8F9FA] dark:bg-[#0F0F0F] text-[#1A1A1A] dark:text-[#F5F5F5] min-h-screen flex flex-col">

    <header class="p-6 flex justify-between items-center max-w-7xl mx-auto w-full">
        <div class="font-bold text-xl tracking-tighter">
            <span class="text-[#FF2D20]">Laravel</span>.App
        </div>
        @if (Route::has('login'))
            <nav class="flex gap-2">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-black text-white dark:bg-white dark:text-black rounded-full text-sm font-medium">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 hover:bg-gray-200 dark:hover:bg-zinc-800 rounded-full text-sm transition">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-[#FF2D20] text-white rounded-full text-sm font-medium shadow-lg shadow-red-500/20">Sign Up</a>
                    @endif
                @endauth
            </nav>
        @endif
    </header>

    <main class="flex-1 max-w-7xl mx-auto w-full p-6 grid grid-cols-1 md:grid-cols-3 gap-4 auto-rows-[200px]">
        
        <div class="md:col-span-2 md:row-span-2 bento-card bg-white dark:bg-[#161615] p-10 rounded-[2rem] flex flex-col justify-end overflow-hidden relative">
            <div class="absolute top-[-10%] right-[-10%] w-64 h-64 bg-red-500/10 blur-[100px] rounded-full"></div>
            <h1 class="text-4xl md:text-5xl font-bold mb-4 leading-tight">Bangun sesuatu yang <br><span class="text-[#FF2D20]">luar biasa.</span></h1>
            <p class="text-gray-500 dark:text-gray-400 max-w-md">Selamat datang di aplikasi Laravel baru Anda. Ekosistem ini dirancang untuk membantu Anda beralih dari ide ke produksi dalam waktu singkat.</p>
        </div>

        <a href="https://laravel.com/docs" class="bento-card bg-[#FF2D20] p-8 rounded-[2rem] flex flex-col justify-between text-white group">
            <div class="flex justify-between items-start">
                <span class="p-3 bg-white/20 rounded-2xl">📖</span>
                <span class="opacity-0 group-hover:opacity-100 transition-opacity">→</span>
            </div>
            <h2 class="font-bold text-xl">Documentation</h2>
        </a>

        <a href="https://laracasts.com" class="bento-card bg-white dark:bg-[#161615] p-8 rounded-[2rem] flex flex-col justify-between border border-gray-100 dark:border-zinc-800 group">
            <div class="flex justify-between items-start">
                <span class="p-3 bg-blue-500/10 rounded-2xl text-blue-500">🎬</span>
                <span class="text-gray-400 group-hover:text-black dark:group-hover:text-white">→</span>
            </div>
            <div>
                <h2 class="font-bold text-xl">Laracasts</h2>
                <p class="text-xs text-gray-400">Belajar dari ahlinya.</p>
            </div>
        </a>

        <a href="https://laravel-news.com" class="md:col-span-1 bento-card bg-zinc-900 text-white p-8 rounded-[2rem] flex items-center justify-between group">
            <h2 class="font-medium text-lg">Laravel News</h2>
            <div class="w-10 h-10 rounded-full border border-zinc-700 flex items-center justify-center group-hover:bg-white group-hover:text-black transition">
                🚀
            </div>
        </a>

        <div class="md:col-span-2 bento-card bg-white dark:bg-[#161615] p-8 rounded-[2rem] flex items-center gap-8 overflow-hidden">
            <div class="flex -space-x-4">
                <div class="w-12 h-12 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center border-4 border-white dark:border-[#161615]">V</div>
                <div class="w-12 h-12 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center border-4 border-white dark:border-[#161615]">L</div>
                <div class="w-12 h-12 rounded-full bg-yellow-100 dark:bg-yellow-900/30 flex items-center justify-center border-4 border-white dark:border-[#161615]">P</div>
            </div>
            <div>
                <h2 class="font-bold">The Ecosystem</h2>
                <p class="text-sm text-gray-500">Vapor, Forge, and Pulse.</p>
            </div>
        </div>

    </main>

    <footer class="p-8 text-center text-xs text-gray-400">
        Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
    </footer>
</body>
</html>