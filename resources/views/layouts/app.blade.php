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
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        @if (file_exists(public_path('icons/robstore-icon.png')))
                            <img src="{{ asset('icons/robstore-icon.png') }}" alt="RobStore Logo" class="w-8 h-8 rounded-lg object-contain group-hover:scale-105 transition-transform">
                        @else
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#f53003] text-white font-bold text-base shadow-sm group-hover:scale-105 transition-transform">
                                R
                            </span>
                        @endif
                        <span class="font-bold text-lg tracking-tight text-[#1b1b18] dark:text-white">
                            Rob<span class="text-[#f53003] dark:text-[#FF4433]">Store</span>
                        </span>
                    </a>

                    @auth
                        <nav class="hidden sm:flex items-center gap-1.5">
                            <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ request()->routeIs('home') ? 'bg-[#1b1b18] text-white dark:bg-[#eeeeec] dark:text-[#1C1C1A]' : 'text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40' }} transition-colors">
                                Beranda
                            </a>
                            <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ request()->routeIs('dashboard') ? 'bg-[#1b1b18] text-white dark:bg-[#eeeeec] dark:text-[#1C1C1A]' : 'text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40' }} transition-colors">
                                Dashboard
                            </a>
                            <a href="{{ route('orders.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-medium {{ request()->routeIs('orders.*') ? 'bg-[#1b1b18] text-white dark:bg-[#eeeeec] dark:text-[#1C1C1A]' : 'text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40' }} transition-colors">
                                Pesanan
                            </a>
                        </nav>
                    @endauth
                </div>

                <nav class="flex items-center gap-3">
                    @auth
                        <div class="flex items-center gap-3">
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 group">
                                <span class="w-8 h-8 rounded-full bg-[#1b1b18] text-white dark:bg-[#eeeeec] dark:text-[#1C1C1A] text-xs font-bold inline-flex items-center justify-center shadow-sm">
                                    {{ auth()->user()->initials() }}
                                </span>
                                <div class="hidden sm:block text-left">
                                    <div class="text-xs font-semibold text-[#1b1b18] dark:text-[#EDEDEC] group-hover:text-[#f53003] dark:group-hover:text-[#FF4433] transition-colors leading-tight">
                                        {{ auth()->user()->name }}
                                    </div>
                                    <div class="text-[10px] text-[#706f6c] dark:text-[#A1A09A] leading-tight">
                                        {{ ucfirst(auth()->user()->role) }}
                                    </div>
                                </div>
                            </a>

                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-xs font-medium px-3 py-1.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#1b1b18] hover:text-white dark:hover:bg-[#eeeeec] dark:hover:text-[#1C1C1A] transition-colors cursor-pointer">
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
        <main class="flex-1 flex flex-col py-8 px-4 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="border-t border-[#e3e3e0] dark:border-[#3E3E3A] py-6 text-center text-xs text-[#706f6c] dark:text-[#A1A09A]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p>&copy; {{ date('Y') }} RobStore. Hak cipta dilindungi.</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                        <a href="{{ route('orders.index') }}" class="hover:underline">Pesanan</a>
                    @endauth
                    <a href="https://laravel.com" target="_blank" rel="noopener" class="hover:underline">Laravel {{ app()->version() }}</a>
                </div>
            </div>
        </footer>

        @livewireScripts
    </body>
</html>
