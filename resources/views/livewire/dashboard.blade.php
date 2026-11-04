<div class="max-w-7xl mx-auto w-full space-y-8">
    {{-- User Profile & Welcome Header Card --}}
    <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 sm:p-8 shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-start sm:items-center gap-4 sm:gap-5">
            {{-- User Avatar / Initials --}}
            <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-[#1b1b18] text-white dark:bg-[#eeeeec] dark:text-[#1C1C1A] text-2xl sm:text-3xl font-bold flex items-center justify-center shadow-sm shrink-0">
                {{ $user->initials() }}
            </div>

            <div class="space-y-1.5">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-[#1b1b18] dark:text-white">
                        {{ $user->name }}
                    </h1>

                    {{-- Role Badge --}}
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider border border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#fdfdfc] dark:bg-[#161615] text-[#706f6c] dark:text-[#A1A09A]">
                        {{ $user->role }}
                    </span>

                    {{-- Verified Seller Badge --}}
                    @if ($user->is_verified_seller)
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#f53003]/10 text-[#f53003] dark:text-[#FF4433] border border-[#f53003]/20">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Verified Seller
                        </span>
                    @endif
                </div>

                <p class="text-xs sm:text-sm text-[#706f6c] dark:text-[#A1A09A]">
                    <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">&#64;{{ $user->username }}</span> &bull; {{ $user->email }}
                </p>

                <div class="flex items-center gap-2 text-xs text-[#706f6c] dark:text-[#A1A09A] pt-0.5">
                    <span class="inline-block w-2 h-2 rounded-full {{ $user->isActive() ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                    <span>Status Akun: <strong class="text-[#1b1b18] dark:text-white capitalize">{{ $user->status }}</strong></span>
                    <span>&bull;</span>
                    <span>Bergabung {{ $user->created_at ? $user->created_at->format('M Y') : 'Baru' }}</span>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-wrap items-center gap-3">
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#f53003] hover:bg-[#d42a02] text-white text-xs sm:text-sm font-semibold tracking-wide shadow-sm hover:shadow transition-all cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span>Jelajahi Katalog</span>
            </a>

            <button
                type="button"
                wire:click="setTab('orders')"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40 text-[#1b1b18] dark:text-[#EDEDEC] text-xs sm:text-sm font-semibold transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4 text-[#706f6c] dark:text-[#A1A09A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span>Pesanan Saya</span>
            </button>
        </div>
    </div>

    {{-- 4 Stat Metric Cards (Responsive Grid) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        {{-- Card 1: Saldo Dompet --}}
        <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                    Saldo Dompet
                </span>
                <div class="w-9 h-9 rounded-xl bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/50 flex items-center justify-center text-[#1b1b18] dark:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold tracking-tight text-[#1b1b18] dark:text-white">
                    Rp {{ number_format($walletBalance, 0, ',', '.') }}
                </div>
                <div class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1 flex items-center gap-1">
                    <span>Tertahan:</span>
                    <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Rp {{ number_format($pendingBalance, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Card 2: Pesanan Aktif --}}
        <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                    Pesanan Aktif
                </span>
                <div class="w-9 h-9 rounded-xl bg-[#f53003]/10 flex items-center justify-center text-[#f53003] dark:text-[#FF4433]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold tracking-tight text-[#1b1b18] dark:text-white">
                    {{ $activeOrdersCount }}
                </div>
                <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1">
                    Menunggu proses & pengiriman
                </p>
            </div>
        </div>

        {{-- Card 3: Pesanan Selesai --}}
        <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                    Pesanan Selesai
                </span>
                <div class="w-9 h-9 rounded-xl bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/50 flex items-center justify-center text-[#1b1b18] dark:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold tracking-tight text-[#1b1b18] dark:text-white">
                    {{ $completedOrdersCount }}
                </div>
                <div class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1 flex items-center gap-1">
                    <span>Total belanja:</span>
                    <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Rp {{ number_format($totalSpent, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Card 4: Status Keanggotaan / Penjual --}}
        <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                    Keanggotaan
                </span>
                <div class="w-9 h-9 rounded-xl bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/50 flex items-center justify-center text-[#1b1b18] dark:text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold tracking-tight text-[#1b1b18] dark:text-white capitalize">
                    {{ $user->role }}
                </div>
                <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1 flex items-center gap-1.5">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Proteksi Escrow Aktif</span>
                </p>
            </div>
        </div>
    </div>

    {{-- Seller Stats Row (Visible if seller or admin) --}}
    @if ($user->isSeller() || $user->isAdmin())
        <div class="bg-[#dbdbd7]/20 dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#f53003] text-white flex items-center justify-center font-bold">
                    S
                </div>
                <div>
                    <h3 class="text-sm font-bold text-[#1b1b18] dark:text-white">
                        Panel Penjual
                    </h3>
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        Anda memiliki total <strong class="text-[#1b1b18] dark:text-white">{{ $sellerProductsCount }}</strong> produk (<strong class="text-emerald-600 dark:text-emerald-400">{{ $sellerActiveProductsCount }} aktif</strong> untuk dijual).
                    </p>
                </div>
            </div>
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#f53003] dark:text-[#FF4433] hover:underline"
            >
                <span>Kelola Toko & Produk</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        </div>
    @endif

    {{-- Interactive Tabs Navigation --}}
    <div class="border-b border-[#e3e3e0] dark:border-[#3E3E3A] flex items-center gap-2 overflow-x-auto pb-px">
        <button
            type="button"
            wire:click="setTab('overview')"
            class="px-4 py-2.5 text-xs sm:text-sm font-semibold rounded-t-lg transition-colors border-b-2 cursor-pointer flex items-center gap-2 shrink-0 {{ $activeTab === 'overview' ? 'border-[#f53003] text-[#f53003] dark:border-[#FF4433] dark:text-[#FF4433] bg-[#fdfdfc] dark:bg-[#161615]' : 'border-transparent text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white' }}"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span>Ringkasan</span>
        </button>

        <button
            type="button"
            wire:click="setTab('orders')"
            class="px-4 py-2.5 text-xs sm:text-sm font-semibold rounded-t-lg transition-colors border-b-2 cursor-pointer flex items-center gap-2 shrink-0 {{ $activeTab === 'orders' ? 'border-[#f53003] text-[#f53003] dark:border-[#FF4433] dark:text-[#FF4433] bg-[#fdfdfc] dark:bg-[#161615]' : 'border-transparent text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white' }}"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
            </svg>
            <span>Pesanan Saya</span>
            @if ($activeOrdersCount > 0)
                <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-[#f53003] text-white">
                    {{ $activeOrdersCount }}
                </span>
            @endif
        </button>

        <button
            type="button"
            wire:click="setTab('profile')"
            class="px-4 py-2.5 text-xs sm:text-sm font-semibold rounded-t-lg transition-colors border-b-2 cursor-pointer flex items-center gap-2 shrink-0 {{ $activeTab === 'profile' ? 'border-[#f53003] text-[#f53003] dark:border-[#FF4433] dark:text-[#FF4433] bg-[#fdfdfc] dark:bg-[#161615]' : 'border-transparent text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white' }}"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Profil Akun</span>
        </button>
    </div>

    {{-- TAB 1: OVERVIEW --}}
    @if ($activeTab === 'overview')
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Left Column: Recent Orders (col-span-2) --}}
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#1b1b18] dark:text-white flex items-center gap-2">
                        <span>Pesanan Terbaru</span>
                        <span class="text-xs font-normal text-[#706f6c] dark:text-[#A1A09A]">(5 Terakhir)</span>
                    </h2>
                    @if ($recentOrders->isNotEmpty())
                        <button
                            type="button"
                            wire:click="setTab('orders')"
                            class="text-xs font-semibold text-[#f53003] dark:text-[#FF4433] hover:underline"
                        >
                            Lihat Semua
                        </button>
                    @endif
                </div>

                <div class="bg-white dark:bg-[#161615] rounded-2xl border border-[#e3e3e0] dark:border-[#3E3E3A] overflow-hidden shadow-sm">
                    @if ($recentOrders->isEmpty())
                        <div class="p-12 text-center space-y-3">
                            <div class="w-12 h-12 rounded-full bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/40 text-[#706f6c] dark:text-[#A1A09A] flex items-center justify-center mx-auto">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-semibold text-[#1b1b18] dark:text-white">
                                Belum ada pesanan terbaru
                            </h3>
                            <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] max-w-sm mx-auto">
                                Anda belum memiliki riwayat transaksi atau pembelian akun/item game di RobStore.
                            </p>
                            <div class="pt-2">
                                <a
                                    href="{{ route('home') }}"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] text-xs font-medium hover:bg-black dark:hover:bg-white transition-colors"
                                >
                                    <span>Mulai Belanja</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @else
                        {{-- Desktop Table --}}
                        <div class="hidden sm:block overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="border-b border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#fdfdfc] dark:bg-[#161615] text-[#706f6c] dark:text-[#A1A09A] font-semibold uppercase tracking-wider">
                                    <tr>
                                        <th class="py-3.5 px-4">No. Pesanan</th>
                                        <th class="py-3.5 px-4">Tanggal</th>
                                        <th class="py-3.5 px-4">Status</th>
                                        <th class="py-3.5 px-4 text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                                    @foreach ($recentOrders as $order)
                                        <tr class="hover:bg-[#dbdbd7]/10 dark:hover:bg-[#3E3E3A]/20 transition-colors">
                                            <td class="py-3.5 px-4 font-mono font-medium text-[#1b1b18] dark:text-white">
                                                #{{ $order->order_number }}
                                            </td>
                                            <td class="py-3.5 px-4 text-[#706f6c] dark:text-[#A1A09A]">
                                                {{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d M Y H:i') }}
                                            </td>
                                            <td class="py-3.5 px-4">
                                                @php
                                                    $statusClasses = match($order->status) {
                                                        'completed' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20',
                                                        'pending' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20',
                                                        'paid', 'delivered' => 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20',
                                                        'cancelled', 'refunded' => 'bg-red-500/10 text-red-600 dark:text-red-400 border-red-500/20',
                                                        default => 'bg-gray-500/10 text-gray-600 dark:text-gray-400 border-gray-500/20'
                                                    };
                                                @endphp
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold uppercase tracking-wider border {{ $statusClasses }}">
                                                    {{ $order->status }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 text-right font-semibold text-[#1b1b18] dark:text-white">
                                                Rp {{ number_format($order->total, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Mobile Card List --}}
                        <div class="sm:hidden divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                            @foreach ($recentOrders as $order)
                                <div class="p-4 space-y-2">
                                    <div class="flex items-center justify-between">
                                        <span class="font-mono text-xs font-semibold text-[#1b1b18] dark:text-white">
                                            #{{ $order->order_number }}
                                        </span>
                                        <span class="text-[11px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded border {{ match($order->status) {
                                            'completed' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20',
                                            'pending' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20',
                                            'paid', 'delivered' => 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20',
                                            default => 'bg-red-500/10 text-red-600 dark:text-red-400 border-red-500/20'
                                        } }}">
                                            {{ $order->status }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-[#706f6c] dark:text-[#A1A09A]">
                                            {{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d M Y H:i') }}
                                        </span>
                                        <span class="font-bold text-[#1b1b18] dark:text-white">
                                            Rp {{ number_format($order->total, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: Wallet Info & Shortcuts (col-span-1) --}}
            <div class="space-y-6">
                {{-- Escrow & Security Info Box --}}
                <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#f53003]/10 text-[#f53003] dark:text-[#FF4433] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[#1b1b18] dark:text-white">
                                Garansi RobStore Safe
                            </h3>
                            <p class="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                                Sistem Rekening Bersama (Escrow)
                            </p>
                        </div>
                    </div>

                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                        Dana pembelian ditahan dengan aman oleh sistem sampai akun atau item game berhasil Anda terima dan konfirmasi.
                    </p>

                    <div class="pt-2 border-t border-[#e3e3e0] dark:border-[#3E3E3A] flex items-center justify-between text-xs">
                        <span class="text-[#706f6c] dark:text-[#A1A09A]">Saldo Siap Pakai:</span>
                        <span class="font-bold text-[#1b1b18] dark:text-white">Rp {{ number_format($walletBalance, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Quick Shortcuts --}}
                <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm space-y-3">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-2">
                        Pintasan Cepat
                    </h3>

                    <button
                        type="button"
                        wire:click="setTab('profile')"
                        class="w-full flex items-center justify-between p-3 rounded-xl border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#dbdbd7]/20 dark:hover:bg-[#3E3E3A]/30 text-left transition-colors cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-[#706f6c] dark:text-[#A1A09A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-xs font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">Detail Profil & Keamanan</span>
                        </div>
                        <svg class="w-4 h-4 text-[#706f6c] dark:text-[#A1A09A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <a
                        href="{{ route('home') }}"
                        class="w-full flex items-center justify-between p-3 rounded-xl border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#dbdbd7]/20 dark:hover:bg-[#3E3E3A]/30 text-left transition-colors cursor-pointer"
                    >
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-[#706f6c] dark:text-[#A1A09A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span class="text-xs font-semibold text-[#1b1b18] dark:text-[#EDEDEC]">Halaman Utama RobStore</span>
                        </div>
                        <svg class="w-4 h-4 text-[#706f6c] dark:text-[#A1A09A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- TAB 2: ORDERS LIST --}}
    @if ($activeTab === 'orders')
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                        Daftar Semua Pesanan
                    </h2>
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        Riwayat seluruh transaksi dan pembelian Anda di RobStore.
                    </p>
                </div>
            </div>

            <div class="bg-white dark:bg-[#161615] rounded-2xl border border-[#e3e3e0] dark:border-[#3E3E3A] overflow-hidden shadow-sm">
                @if ($allOrders->isEmpty())
                    <div class="p-16 text-center space-y-3">
                        <div class="w-16 h-16 rounded-full bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/40 text-[#706f6c] dark:text-[#A1A09A] flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-[#1b1b18] dark:text-white">
                            Belum Ada Riwayat Pesanan
                        </h3>
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] max-w-sm mx-auto">
                            Semua pesanan yang Anda buat akan tercatat di sini secara transparan dan terlindungi.
                        </p>
                        <div class="pt-4">
                            <a
                                href="{{ route('home') }}"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#f53003] hover:bg-[#d42a02] text-white text-xs font-semibold tracking-wide shadow-sm transition-all"
                            >
                                <span>Cari Produk Sekarang</span>
                            </a>
                        </div>
                    </div>
                @else
                    {{-- Desktop Table --}}
                    <div class="hidden sm:block overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#fdfdfc] dark:bg-[#161615] text-[#706f6c] dark:text-[#A1A09A] font-semibold uppercase tracking-wider">
                                <tr>
                                    <th class="py-3.5 px-6">No. Pesanan</th>
                                    <th class="py-3.5 px-6">Tanggal</th>
                                    <th class="py-3.5 px-6">Subtotal</th>
                                    <th class="py-3.5 px-6">Biaya Admin</th>
                                    <th class="py-3.5 px-6">Status</th>
                                    <th class="py-3.5 px-6 text-right">Total Akhir</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                                @foreach ($allOrders as $order)
                                    <tr class="hover:bg-[#dbdbd7]/10 dark:hover:bg-[#3E3E3A]/20 transition-colors">
                                        <td class="py-4 px-6 font-mono font-semibold text-[#1b1b18] dark:text-white">
                                            #{{ $order->order_number }}
                                        </td>
                                        <td class="py-4 px-6 text-[#706f6c] dark:text-[#A1A09A]">
                                            {{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d M Y, H:i') }}
                                        </td>
                                        <td class="py-4 px-6 text-[#706f6c] dark:text-[#A1A09A]">
                                            Rp {{ number_format($order->subtotal, 0, ',', '.') }}
                                        </td>
                                        <td class="py-4 px-6 text-[#706f6c] dark:text-[#A1A09A]">
                                            Rp {{ number_format($order->admin_fee, 0, ',', '.') }}
                                        </td>
                                        <td class="py-4 px-6">
                                            @php
                                                $statusClasses = match($order->status) {
                                                    'completed' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20',
                                                    'pending' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20',
                                                    'paid', 'delivered' => 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20',
                                                    'cancelled', 'refunded' => 'bg-red-500/10 text-red-600 dark:text-red-400 border-red-500/20',
                                                    default => 'bg-gray-500/10 text-gray-600 dark:text-gray-400 border-gray-500/20'
                                                };
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[11px] font-semibold uppercase tracking-wider border {{ $statusClasses }}">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-right font-bold text-sm text-[#1b1b18] dark:text-white">
                                            Rp {{ number_format($order->total, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile View --}}
                    <div class="sm:hidden divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                        @foreach ($allOrders as $order)
                            <div class="p-4 space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-xs font-bold text-[#1b1b18] dark:text-white">
                                        #{{ $order->order_number }}
                                    </span>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded border {{ match($order->status) {
                                        'completed' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20',
                                        'pending' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20',
                                        'paid', 'delivered' => 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20',
                                        default => 'bg-red-500/10 text-red-600 dark:text-red-400 border-red-500/20'
                                    } }}">
                                        {{ $order->status }}
                                    </span>
                                </div>
                                <div class="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                                    {{ \Illuminate\Support\Carbon::parse($order->created_at)->format('d M Y, H:i') }}
                                </div>
                                <div class="flex items-center justify-between pt-1 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                                    <span class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Total Biaya:</span>
                                    <span class="text-sm font-bold text-[#1b1b18] dark:text-white">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- TAB 3: PROFILE & ACCOUNT DETAILS --}}
    @if ($activeTab === 'profile')
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="md:col-span-2 bg-white dark:bg-[#161615] rounded-2xl p-6 sm:p-8 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                        Informasi Akun Anda
                    </h2>
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        Data profil akun yang tersimpan pada sistem RobStore.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-4 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1">
                            Nama Lengkap
                        </span>
                        <div class="text-sm font-medium text-[#1b1b18] dark:text-white">
                            {{ $user->name }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1">
                            Username
                        </span>
                        <div class="text-sm font-medium text-[#1b1b18] dark:text-white">
                            &#64;{{ $user->username }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1">
                            Alamat Email
                        </span>
                        <div class="text-sm font-medium text-[#1b1b18] dark:text-white">
                            {{ $user->email }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1">
                            Nomor WhatsApp / HP
                        </span>
                        <div class="text-sm font-medium text-[#1b1b18] dark:text-white">
                            {{ $user->phone ?? 'Belum ditambahkan' }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1">
                            Peran Akun (Role)
                        </span>
                        <div class="text-sm font-medium text-[#1b1b18] dark:text-white capitalize">
                            {{ $user->role }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1">
                            Status Akun
                        </span>
                        <div class="text-sm font-medium text-emerald-600 dark:text-emerald-400 capitalize flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            {{ $user->status }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1">
                            Verifikasi Penjual
                        </span>
                        <div class="text-sm font-medium text-[#1b1b18] dark:text-white">
                            {{ $user->is_verified_seller ? 'Terverifikasi' : 'Belum Terverifikasi' }}
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1">
                            Terdaftar Sejak
                        </span>
                        <div class="text-sm font-medium text-[#1b1b18] dark:text-white">
                            {{ $user->created_at ? $user->created_at->format('d F Y') : '-' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Security Tips Box --}}
            <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm space-y-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/40 flex items-center justify-center text-[#1b1b18] dark:text-white">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-[#1b1b18] dark:text-white">
                        Keamanan Akun
                    </h3>
                </div>

                <ul class="text-xs text-[#706f6c] dark:text-[#A1A09A] space-y-2.5 list-disc list-inside">
                    <li>Jangan pernah membagikan kata sandi atau kode OTP kepada siapapun.</li>
                    <li>Admin RobStore tidak akan pernah meminta kata sandi Anda.</li>
                    <li>Pastikan selalu bertransaksi lewat sistem resmi RobStore agar tercover garansi perlindungan transaksi.</li>
                </ul>
            </div>
        </div>
    @endif
</div>
