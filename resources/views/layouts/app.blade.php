<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name', 'RobStore') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        @livewireStyles
    </head>
    <body class="min-h-full flex flex-col bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] antialiased">
        {{-- Navigation Header --}}
        <header class="border-b border-[#e3e3e0] dark:border-[#3E3E3A] bg-white/80 dark:bg-[#161615]/80 backdrop-blur-md sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#f53003] text-white font-bold text-base shadow-sm group-hover:scale-105 transition-transform">
                        R
                    </span>
                    <span class="font-bold text-lg tracking-tight text-[#1b1b18] dark:text-white">
                        Rob<span class="text-[#f53003] dark:text-[#FF4433]">Store</span>
                    </span>
                </a>

                <nav class="flex items-center gap-3">
                    @auth
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-medium text-[#1b1b18] dark:text-[#EDEDEC]">
                                {{ auth()->user()->name }}
                            </span>
                            <span class="text-[11px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-full border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#fdfdfc] dark:bg-[#161615] text-[#706f6c] dark:text-[#A1A09A]">
                                {{ auth()->user()->role }}
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs font-medium px-3 py-1.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#1b1b18] hover:text-white dark:hover:bg-[#eeeeec] dark:hover:text-[#1C1C1A] transition-colors">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="text-xs font-medium px-3.5 py-1.5 rounded-lg text-[#1b1b18] dark:text-[#EDEDEC] hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40 transition-colors">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="text-xs font-medium px-3.5 py-1.5 rounded-lg bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] hover:bg-black dark:hover:bg-white transition-colors">
                                Daftar
                            </a>
                        </div>
                    @endauth
                </nav>
            </div>
        </header>

        {{-- Main Content --}}
        <main class="flex-1 flex flex-col justify-center py-10 px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="border-t border-[#e3e3e0] dark:border-[#3E3E3A] py-6 text-center text-xs text-[#706f6c] dark:text-[#A1A09A]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p>&copy; {{ date('Y') }} RobStore. Hak cipta dilindungi.</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                    <a href="https://laravel.com" target="_blank" rel="noopener" class="hover:underline">Laravel {{ app()->version() }}</a>
                </div>
            </div>
        </footer>

        @livewireScripts
    </body>
</html>
