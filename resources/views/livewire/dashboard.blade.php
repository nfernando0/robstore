<div class="max-w-7xl mx-auto w-full space-y-8">
    {{-- Flash Notifications --}}
    @if (session()->has('status'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-700 dark:text-emerald-400 p-4 rounded-xl text-sm flex items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('status') }}</span>
            </div>
            <button type="button" wire:click="$refresh" class="text-xs hover:underline opacity-80 cursor-pointer">Tutup</button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 p-4 rounded-xl text-sm flex items-center justify-between gap-3 shadow-sm">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" wire:click="$refresh" class="text-xs hover:underline opacity-80 cursor-pointer">Tutup</button>
        </div>
    @endif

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
        <div class="flex flex-wrap items-center gap-2.5">
            <button
                type="button"
                wire:click="openTopUpModal"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#f53003] hover:bg-[#d42a02] text-white text-xs sm:text-sm font-semibold tracking-wide shadow-sm hover:shadow transition-all cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                <span>Top Up Saldo</span>
            </button>

            <button
                type="button"
                wire:click="openWithdrawalModal"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40 text-[#1b1b18] dark:text-[#EDEDEC] text-xs sm:text-sm font-semibold transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4 text-[#706f6c] dark:text-[#A1A09A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
                <span>Tarik Saldo</span>
            </button>

            <a
                href="{{ route('home') }}"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40 text-[#1b1b18] dark:text-[#EDEDEC] text-xs sm:text-sm font-semibold transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4 text-[#706f6c] dark:text-[#A1A09A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span>Katalog</span>
            </a>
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
                <button
                    type="button"
                    wire:click="openTopUpModal"
                    class="text-[11px] font-semibold text-[#f53003] dark:text-[#FF4433] hover:underline cursor-pointer"
                >
                    + Isi Saldo
                </button>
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
                <button
                    type="button"
                    wire:click="setTab('orders')"
                    class="text-[11px] font-semibold text-[#f53003] dark:text-[#FF4433] hover:underline cursor-pointer"
                >
                    Lihat
                </button>
            </div>
            <div class="mt-4">
                <div class="text-2xl font-bold tracking-tight text-[#1b1b18] dark:text-white">
                    {{ $activeOrdersCount }}
                </div>
                <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1">
                    Menunggu proses & konfirmasi
                </p>
            </div>
        </div>

        {{-- Card 3: Pesanan Selesai --}}
        <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                    Pesanan Selesai
                </span>
                <div class="w-7 h-7 rounded-lg bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/50 flex items-center justify-center text-[#1b1b18] dark:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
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

        {{-- Card 4: Status Keanggotaan & Role --}}
        <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                    Keanggotaan
                </span>
                <button
                    type="button"
                    wire:click="setTab('profile')"
                    class="text-[11px] font-semibold text-[#f53003] dark:text-[#FF4433] hover:underline cursor-pointer"
                >
                    Pengaturan
                </button>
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
            wire:click="setTab('wallet')"
            class="px-4 py-2.5 text-xs sm:text-sm font-semibold rounded-t-lg transition-colors border-b-2 cursor-pointer flex items-center gap-2 shrink-0 {{ $activeTab === 'wallet' ? 'border-[#f53003] text-[#f53003] dark:border-[#FF4433] dark:text-[#FF4433] bg-[#fdfdfc] dark:bg-[#161615]' : 'border-transparent text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white' }}"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
            <span>Dompet & Mutasi</span>
        </button>

        <button
            type="button"
            wire:click="setTab('profile')"
            class="px-4 py-2.5 text-xs sm:text-sm font-semibold rounded-t-lg transition-colors border-b-2 cursor-pointer flex items-center gap-2 shrink-0 {{ $activeTab === 'profile' ? 'border-[#f53003] text-[#f53003] dark:border-[#FF4433] dark:text-[#FF4433] bg-[#fdfdfc] dark:bg-[#161615]' : 'border-transparent text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white' }}"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Profil & Keamanan</span>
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
                            class="text-xs font-semibold text-[#f53003] dark:text-[#FF4433] hover:underline cursor-pointer"
                        >
                            Kelola Pesanan &rarr;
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
                                Anda belum memiliki riwayat pembelian produk atau akun di RobStore.
                            </p>
                            <div class="pt-2">
                                <a
                                    href="{{ route('home') }}"
                                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#1b1b18] dark:bg-[#eeeeec] text-white dark:text-[#1C1C1A] text-xs font-medium hover:bg-black dark:hover:bg-white transition-colors"
                                >
                                    <span>Mulai Belanja</span>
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
                                        <th class="py-3.5 px-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                                    @foreach ($recentOrders as $order)
                                        <tr class="hover:bg-[#dbdbd7]/10 dark:hover:bg-[#3E3E3A]/20 transition-colors">
                                            <td class="py-3.5 px-4 font-mono font-medium text-[#1b1b18] dark:text-white">
                                                #{{ $order->order_number }}
                                            </td>
                                            <td class="py-3.5 px-4 text-[#706f6c] dark:text-[#A1A09A]">
                                                {{ $order->created_at ? $order->created_at->format('d M Y H:i') : '-' }}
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
                                            <td class="py-3.5 px-4 text-center">
                                                <button
                                                    type="button"
                                                    wire:click="viewOrderDetail({{ $order->id }})"
                                                    class="text-xs font-semibold text-[#f53003] dark:text-[#FF4433] hover:underline cursor-pointer"
                                                >
                                                    Detail
                                                </button>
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
                                            {{ $order->created_at ? $order->created_at->format('d M Y H:i') : '-' }}
                                        </span>
                                        <div class="flex items-center gap-3">
                                            <span class="font-bold text-[#1b1b18] dark:text-white">
                                                Rp {{ number_format($order->total, 0, ',', '.') }}
                                            </span>
                                            <button
                                                type="button"
                                                wire:click="viewOrderDetail({{ $order->id }})"
                                                class="text-xs font-semibold text-[#f53003] dark:text-[#FF4433] underline"
                                            >
                                                Lihat
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: Wallet Info & Shortcuts (col-span-1) --}}
            <div class="space-y-6">
                {{-- Quick Wallet Card --}}
                <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                            Dompet RobStore
                        </span>
                        <button
                            type="button"
                            wire:click="setTab('wallet')"
                            class="text-xs font-semibold text-[#f53003] dark:text-[#FF4433] hover:underline cursor-pointer"
                        >
                            Mutasi &rarr;
                        </button>
                    </div>

                    <div>
                        <div class="text-3xl font-extrabold tracking-tight text-[#1b1b18] dark:text-white">
                            Rp {{ number_format($walletBalance, 0, ',', '.') }}
                        </div>
                        <div class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1">
                            Saldo Tertahan: <span class="font-medium text-[#1b1b18] dark:text-[#EDEDEC]">Rp {{ number_format($pendingBalance, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 pt-2">
                        <button
                            type="button"
                            wire:click="openTopUpModal"
                            class="py-2.5 px-3 rounded-xl bg-[#f53003] hover:bg-[#d42a02] text-white text-xs font-semibold text-center transition-colors shadow-sm cursor-pointer"
                        >
                            + Top Up
                        </button>
                        <button
                            type="button"
                            wire:click="openWithdrawalModal"
                            class="py-2.5 px-3 rounded-xl border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40 text-[#1b1b18] dark:text-[#EDEDEC] text-xs font-semibold text-center transition-colors cursor-pointer"
                        >
                            Tarik Saldo
                        </button>
                    </div>
                </div>

                {{-- Escrow Info Box --}}
                <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm space-y-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="text-sm font-bold text-[#1b1b18] dark:text-white">
                            Garansi Rekber RobStore
                        </h3>
                    </div>
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] leading-relaxed">
                        Dana pembelian ditahan di rekening bersama hingga akun atau item game Anda terima dan konfirmasi.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- TAB 2: ORDERS MANAGEMENT --}}
    @if ($activeTab === 'orders')
        <div class="space-y-6">
            {{-- Status Filter Pills --}}
            <div class="flex flex-wrap items-center gap-2 pb-2">
                @php
                    $filters = [
                        'all' => 'Semua Pesanan',
                        'pending' => 'Pending',
                        'paid' => 'Dibayar',
                        'delivered' => 'Terkirim',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ];
                @endphp

                @foreach ($filters as $statusKey => $label)
                    <button
                        type="button"
                        wire:click="setOrderFilter('{{ $statusKey }}')"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer {{ $orderStatusFilter === $statusKey ? 'bg-[#1b1b18] text-white dark:bg-[#eeeeec] dark:text-[#1C1C1A]' : 'border border-[#e3e3e0] dark:border-[#3E3E3A] text-[#706f6c] dark:text-[#A1A09A] hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40' }}"
                    >
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            {{-- Orders List Container --}}
            <div class="bg-white dark:bg-[#161615] rounded-2xl border border-[#e3e3e0] dark:border-[#3E3E3A] overflow-hidden shadow-sm">
                @if ($filteredOrders->isEmpty())
                    <div class="p-16 text-center space-y-3">
                        <div class="w-16 h-16 rounded-full bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/40 text-[#706f6c] dark:text-[#A1A09A] flex items-center justify-center mx-auto">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-[#1b1b18] dark:text-white">
                            Tidak Ada Pesanan
                        </h3>
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] max-w-sm mx-auto">
                            Tidak ditemukan pesanan dengan filter status "<span class="capitalize">{{ $orderStatusFilter }}</span>".
                        </p>
                    </div>
                @else
                    {{-- Desktop Table --}}
                    <div class="hidden sm:block overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-[#e3e3e0] dark:border-[#3E3E3A] bg-[#fdfdfc] dark:bg-[#161615] text-[#706f6c] dark:text-[#A1A09A] font-semibold uppercase tracking-wider">
                                <tr>
                                    <th class="py-3.5 px-6">No. Pesanan</th>
                                    <th class="py-3.5 px-6">Tanggal</th>
                                    <th class="py-3.5 px-6">Status</th>
                                    <th class="py-3.5 px-6 text-right">Total</th>
                                    <th class="py-3.5 px-6 text-center">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                                @foreach ($filteredOrders as $order)
                                    <tr class="hover:bg-[#dbdbd7]/10 dark:hover:bg-[#3E3E3A]/20 transition-colors">
                                        <td class="py-4 px-6 font-mono font-semibold text-[#1b1b18] dark:text-white">
                                            #{{ $order->order_number }}
                                        </td>
                                        <td class="py-4 px-6 text-[#706f6c] dark:text-[#A1A09A]">
                                            {{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '-' }}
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
                                        <td class="py-4 px-6 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <button
                                                    type="button"
                                                    wire:click="viewOrderDetail({{ $order->id }})"
                                                    class="px-2.5 py-1 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40 text-xs font-semibold text-[#1b1b18] dark:text-white cursor-pointer"
                                                >
                                                    Detail
                                                </button>

                                                @if (in_array($order->status, ['delivered', 'paid', 'pending'], true))
                                                    <button
                                                        type="button"
                                                        wire:click="completeOrder({{ $order->id }})"
                                                        wire:confirm="Konfirmasi bahwa akun/item telah Anda terima dengan baik? Dana akan diteruskan ke penjual."
                                                        class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer"
                                                    >
                                                        Selesaikan
                                                    </button>
                                                @endif

                                                @if ($order->status === 'pending')
                                                    <button
                                                        type="button"
                                                        wire:click="cancelOrder({{ $order->id }})"
                                                        wire:confirm="Yakin ingin membatalkan pesanan ini?"
                                                        class="px-2.5 py-1 rounded-lg border border-red-500/30 text-red-600 dark:text-red-400 hover:bg-red-500/10 text-xs font-semibold cursor-pointer"
                                                    >
                                                        Batalkan
                                                    </button>
                                                @endif

                                                @if ($order->status === 'completed')
                                                    <button
                                                        type="button"
                                                        wire:click="openReviewModal({{ $order->id }})"
                                                        class="px-2.5 py-1 rounded-lg border border-[#f53003]/30 text-[#f53003] dark:text-[#FF4433] hover:bg-[#f53003]/10 text-xs font-semibold cursor-pointer"
                                                    >
                                                        {{ $order->review ? 'Edit Ulasan' : 'Beri Ulasan' }}
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Mobile View --}}
                    <div class="sm:hidden divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                        @foreach ($filteredOrders as $order)
                            <div class="p-4 space-y-3">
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
                                <div class="flex items-center justify-between text-xs">
                                    <span class="text-[#706f6c] dark:text-[#A1A09A]">
                                        {{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '-' }}
                                    </span>
                                    <span class="text-sm font-bold text-[#1b1b18] dark:text-white">
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-2 pt-1 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                                    <button
                                        type="button"
                                        wire:click="viewOrderDetail({{ $order->id }})"
                                        class="flex-1 py-1.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs font-semibold text-center"
                                    >
                                        Detail
                                    </button>
                                    @if (in_array($order->status, ['delivered', 'paid', 'pending'], true))
                                        <button
                                            type="button"
                                            wire:click="completeOrder({{ $order->id }})"
                                            wire:confirm="Konfirmasi selesai?"
                                            class="flex-1 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold text-center"
                                        >
                                            Selesaikan
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- TAB 3: WALLET & MUTASI --}}
    @if ($activeTab === 'wallet')
        <div class="space-y-8">
            {{-- Wallet Summary Card --}}
            <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 sm:p-8 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                        Total Saldo Anda
                    </span>
                    <div class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#1b1b18] dark:text-white mt-1">
                        Rp {{ number_format($walletBalance, 0, ',', '.') }}
                    </div>
                    <div class="text-xs text-[#706f6c] dark:text-[#A1A09A] mt-1.5">
                        Saldo Ditahan (Escrow/Pending): <strong class="text-[#1b1b18] dark:text-white">Rp {{ number_format($pendingBalance, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        wire:click="openTopUpModal"
                        class="px-5 py-2.5 rounded-xl bg-[#f53003] hover:bg-[#d42a02] text-white text-xs sm:text-sm font-semibold tracking-wide shadow-sm transition-all cursor-pointer"
                    >
                        + Top Up Saldo
                    </button>
                    <button
                        type="button"
                        wire:click="openWithdrawalModal"
                        class="px-5 py-2.5 rounded-xl border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40 text-[#1b1b18] dark:text-[#EDEDEC] text-xs sm:text-sm font-semibold transition-colors cursor-pointer"
                    >
                        Tarik ke Rekening
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Riwayat Mutasi Saldo --}}
                <div class="space-y-4">
                    <h3 class="text-base font-bold text-[#1b1b18] dark:text-white">
                        Riwayat Mutasi Saldo
                    </h3>
                    <div class="bg-white dark:bg-[#161615] rounded-2xl border border-[#e3e3e0] dark:border-[#3E3E3A] overflow-hidden shadow-sm">
                        @if ($walletTransactions->isEmpty())
                            <div class="p-8 text-center text-xs text-[#706f6c] dark:text-[#A1A09A]">
                                Belum ada riwayat mutasi transaksi dompet.
                            </div>
                        @else
                            <div class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                                @foreach ($walletTransactions as $tx)
                                    <div class="p-4 flex items-center justify-between text-xs">
                                        <div class="space-y-0.5">
                                            <div class="font-medium text-[#1b1b18] dark:text-white">
                                                {{ $tx->description ?? ucfirst($tx->type) }}
                                            </div>
                                            <div class="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                                                {{ $tx->created_at ? $tx->created_at->format('d M Y, H:i') : '-' }} &bull; <span class="uppercase font-mono">{{ $tx->type }}</span>
                                            </div>
                                        </div>
                                        <div class="font-bold text-sm {{ in_array($tx->type, ['credit', 'release']) ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400' }}">
                                            {{ in_array($tx->type, ['credit', 'release']) ? '+' : '-' }}Rp {{ number_format($tx->amount, 0, ',', '.') }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Riwayat Penarikan Dana (Withdrawals) --}}
                <div class="space-y-4">
                    <h3 class="text-base font-bold text-[#1b1b18] dark:text-white">
                        Riwayat Penarikan Dana
                    </h3>
                    <div class="bg-white dark:bg-[#161615] rounded-2xl border border-[#e3e3e0] dark:border-[#3E3E3A] overflow-hidden shadow-sm">
                        @if ($withdrawals->isEmpty())
                            <div class="p-8 text-center text-xs text-[#706f6c] dark:text-[#A1A09A]">
                                Belum ada pengajuan penarikan dana.
                            </div>
                        @else
                            <div class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                                @foreach ($withdrawals as $wd)
                                    <div class="p-4 flex items-center justify-between text-xs">
                                        <div class="space-y-0.5">
                                            <div class="font-medium text-[#1b1b18] dark:text-white">
                                                {{ $wd->bank_name }} - {{ $wd->account_number }}
                                            </div>
                                            <div class="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                                                a.n {{ $wd->account_holder }} &bull; {{ $wd->created_at ? $wd->created_at->format('d M Y H:i') : '-' }}
                                            </div>
                                        </div>
                                        <div class="text-right space-y-0.5">
                                            <div class="font-bold text-sm text-[#1b1b18] dark:text-white">
                                                Rp {{ number_format($wd->amount, 0, ',', '.') }}
                                            </div>
                                            <span class="inline-block text-[10px] uppercase font-semibold px-2 py-0.5 rounded border {{ match($wd->status) {
                                                'paid', 'approved' => 'bg-emerald-500/10 text-emerald-600 border-emerald-500/20',
                                                'pending' => 'bg-amber-500/10 text-amber-600 border-amber-500/20',
                                                default => 'bg-red-500/10 text-red-600 border-red-500/20'
                                            } }}">
                                                {{ $wd->status }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- TAB 4: PROFILE & SECURITY SETTINGS --}}
    @if ($activeTab === 'profile')
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {{-- Edit Profile Form --}}
            <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 sm:p-8 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                        Ubah Data Profil
                    </h2>
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        Perbarui nama lengkap, username, atau kontak WhatsApp Anda.
                    </p>
                </div>

                <form wire:submit="updateProfile" class="space-y-4">
                    <div>
                        <label for="profileName" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                            Nama Lengkap
                        </label>
                        <input
                            wire:model="profileName"
                            id="profileName"
                            type="text"
                            required
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                        @error('profileName')
                            <p class="mt-1.5 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="profileUsername" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                            Username
                        </label>
                        <input
                            wire:model="profileUsername"
                            id="profileUsername"
                            type="text"
                            required
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                        @error('profileUsername')
                            <p class="mt-1.5 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="profilePhone" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                            Nomor WhatsApp / HP
                        </label>
                        <input
                            wire:model="profilePhone"
                            id="profilePhone"
                            type="tel"
                            placeholder="08xxxxxxxxxx"
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                        @error('profilePhone')
                            <p class="mt-1.5 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="px-5 py-2.5 rounded-xl bg-[#f53003] hover:bg-[#d42a02] text-white text-xs sm:text-sm font-semibold tracking-wide shadow-sm transition-all cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="updateProfile">Simpan Perubahan</span>
                            <span wire:loading wire:target="updateProfile">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Change Password Form --}}
            <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 sm:p-8 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                        Ubah Kata Sandi
                    </h2>
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        Amankan akun Anda dengan menggunakan kata sandi yang kuat.
                    </p>
                </div>

                <form wire:submit="updatePassword" class="space-y-4">
                    <div>
                        <label for="currentPassword" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                            Kata Sandi Saat Ini
                        </label>
                        <input
                            wire:model="currentPassword"
                            id="currentPassword"
                            type="password"
                            required
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                        @error('currentPassword')
                            <p class="mt-1.5 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="newPassword" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                            Kata Sandi Baru (Min. 8 karakter)
                        </label>
                        <input
                            wire:model="newPassword"
                            id="newPassword"
                            type="password"
                            required
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                        @error('newPassword')
                            <p class="mt-1.5 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="newPasswordConfirmation" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                            Konfirmasi Kata Sandi Baru
                        </label>
                        <input
                            wire:model="newPasswordConfirmation"
                            id="newPasswordConfirmation"
                            type="password"
                            required
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="px-5 py-2.5 rounded-xl bg-[#1b1b18] hover:bg-black text-white dark:bg-[#eeeeec] dark:text-[#1C1C1A] dark:hover:bg-white text-xs sm:text-sm font-semibold tracking-wide shadow-sm transition-all cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="updatePassword">Ubah Kata Sandi</span>
                            <span wire:loading wire:target="updatePassword">Menyimpan...</span>
                        </button>
                    </div>
                </form>

                {{-- Seller Verification Status Card --}}
                <div class="pt-4 border-t border-[#e3e3e0] dark:border-[#3E3E3A] flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-bold text-[#1b1b18] dark:text-white">
                            Status Penjual (Seller)
                        </div>
                        <div class="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                            {{ $user->is_verified_seller ? 'Terverifikasi sebagai penjual resmi RobStore' : 'Tingkatkan status akun untuk berjualan produk' }}
                        </div>
                    </div>
                    <button
                        type="button"
                        wire:click="toggleSellerVerification"
                        class="px-3 py-1.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs font-semibold text-[#1b1b18] dark:text-white hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40 transition-colors cursor-pointer"
                    >
                        {{ $user->is_verified_seller ? 'Nonaktifkan' : 'Aktifkan Penjual' }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL 1: TOP UP SALDO --}}
    @if ($showTopUpModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-[#161615] rounded-2xl max-w-md w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-[#e3e3e0] dark:border-[#3E3E3A]">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                        Top Up Saldo Dompet
                    </h3>
                    <button type="button" wire:click="closeTopUpModal" class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white text-xl cursor-pointer">&times;</button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-2">
                            Pilih Nominal Instan
                        </label>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach ([25000, 50000, 100000, 250000, 500000, 1000000] as $preset)
                                <button
                                    type="button"
                                    wire:click="selectTopUpNominal({{ $preset }})"
                                    class="py-2 px-1 text-center text-xs font-semibold rounded-lg border transition-colors cursor-pointer {{ $topUpAmount === (float)$preset ? 'border-[#f53003] text-[#f53003] dark:border-[#FF4433] dark:text-[#FF4433] bg-[#f53003]/5' : 'border-[#e3e3e0] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC] hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40' }}"
                                >
                                    {{ number_format($preset / 1000, 0) }}k
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="topUpAmount" class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                            Nominal (Rp)
                        </label>
                        <input
                            wire:model="topUpAmount"
                            id="topUpAmount"
                            type="number"
                            min="10000"
                            step="5000"
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                        @error('topUpAmount')
                            <p class="mt-1 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="p-3 rounded-xl bg-[#dbdbd7]/20 dark:bg-[#3E3E3A]/30 text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        Saldo akan ditambahkan secara instan ke dompet RobStore Anda dan langsung dapat digunakan untuk berbelanja produk game.
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button
                        type="button"
                        wire:click="closeTopUpModal"
                        class="px-4 py-2 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs font-semibold text-[#1b1b18] dark:text-white cursor-pointer"
                    >
                        Batal
                    </button>
                    <button
                        type="button"
                        wire:click="processTopUp"
                        class="px-5 py-2 rounded-lg bg-[#f53003] hover:bg-[#d42a02] text-white text-xs font-semibold cursor-pointer"
                    >
                        Konfirmasi Top Up
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL 2: WITHDRAWAL --}}
    @if ($showWithdrawalModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-[#161615] rounded-2xl max-w-md w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-[#e3e3e0] dark:border-[#3E3E3A]">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                        Tarik Saldo Dompet
                    </h3>
                    <button type="button" wire:click="closeWithdrawalModal" class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white text-xl cursor-pointer">&times;</button>
                </div>

                <form wire:submit="processWithdrawal" class="space-y-4">
                    <div class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                        Saldo tersedia: <strong class="text-[#1b1b18] dark:text-white">Rp {{ number_format($walletBalance, 0, ',', '.') }}</strong>
                    </div>

                    <div>
                        <label for="withdrawalAmount" class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                            Nominal Penarikan (Min. Rp 20.000)
                        </label>
                        <input
                            wire:model="withdrawalAmount"
                            id="withdrawalAmount"
                            type="number"
                            min="20000"
                            step="1000"
                            required
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                        @error('withdrawalAmount')
                            <p class="mt-1 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="withdrawalBankName" class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                            Bank / E-Wallet Tujuan
                        </label>
                        <select
                            wire:model="withdrawalBankName"
                            id="withdrawalBankName"
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                            <option value="BCA">BCA (Bank Central Asia)</option>
                            <option value="Mandiri">Bank Mandiri</option>
                            <option value="BRI">BRI (Bank Rakyat Indonesia)</option>
                            <option value="BNI">BNI (Bank Negara Indonesia)</option>
                            <option value="Dana">DANA</option>
                            <option value="GoPay">GoPay</option>
                            <option value="OVO">OVO</option>
                            <option value="ShopeePay">ShopeePay</option>
                        </select>
                    </div>

                    <div>
                        <label for="withdrawalAccountNumber" class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                            Nomor Rekening / No. HP E-Wallet
                        </label>
                        <input
                            wire:model="withdrawalAccountNumber"
                            id="withdrawalAccountNumber"
                            type="text"
                            required
                            placeholder="Contoh: 1234567890"
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                        @error('withdrawalAccountNumber')
                            <p class="mt-1 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="withdrawalAccountHolder" class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                            Nama Pemilik Rekening
                        </label>
                        <input
                            wire:model="withdrawalAccountHolder"
                            id="withdrawalAccountHolder"
                            type="text"
                            required
                            placeholder="Sesuai buku tabungan / e-wallet"
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                        @error('withdrawalAccountHolder')
                            <p class="mt-1 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                        <button
                            type="button"
                            wire:click="closeWithdrawalModal"
                            class="px-4 py-2 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs font-semibold text-[#1b1b18] dark:text-white cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2 rounded-lg bg-[#f53003] hover:bg-[#d42a02] text-white text-xs font-semibold cursor-pointer"
                        >
                            Ajukan Penarikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL 3: ORDER DETAIL --}}
    @if ($showOrderDetailModal && $selectedOrder)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-[#161615] rounded-2xl max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-[#e3e3e0] dark:border-[#3E3E3A]">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#1b1b18] dark:text-white font-mono">
                            #{{ $selectedOrder->order_number }}
                        </h3>
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                            {{ $selectedOrder->created_at ? $selectedOrder->created_at->format('d M Y, H:i') : '-' }}
                        </p>
                    </div>
                    <button type="button" wire:click="closeOrderDetailModal" class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white text-xl cursor-pointer">&times;</button>
                </div>

                {{-- Status & Items --}}
                <div class="space-y-4">
                    <div class="flex items-center justify-between text-xs pb-3 border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
                        <span class="text-[#706f6c] dark:text-[#A1A09A]">Status Pesanan:</span>
                        <span class="font-bold uppercase tracking-wider px-2 py-0.5 rounded border {{ match($selectedOrder->status) {
                            'completed' => 'bg-emerald-500/10 text-emerald-600 border-emerald-500/20',
                            'pending' => 'bg-amber-500/10 text-amber-600 border-amber-500/20',
                            'paid', 'delivered' => 'bg-blue-500/10 text-blue-600 border-blue-500/20',
                            default => 'bg-red-500/10 text-red-600 border-red-500/20'
                        } }}">
                            {{ $selectedOrder->status }}
                        </span>
                    </div>

                    <div class="space-y-2">
                        <div class="text-xs font-semibold text-[#706f6c] dark:text-[#A1A09A] uppercase tracking-wider">
                            Item yang Dibeli:
                        </div>
                        <div class="divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                            @foreach ($selectedOrder->items as $item)
                                <div class="py-2.5 flex items-center justify-between text-xs">
                                    <div>
                                        <div class="font-semibold text-[#1b1b18] dark:text-white">
                                            {{ $item->product_title_snapshot }}
                                        </div>
                                        <div class="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                                            Qty: {{ $item->quantity }}x &bull; Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </div>
                                        @if ($item->delivery_note)
                                            <div class="mt-1 p-2 rounded bg-[#dbdbd7]/20 dark:bg-[#3E3E3A]/30 text-[11px] text-[#1b1b18] dark:text-[#EDEDEC]">
                                                Catatan/Data: {{ $item->delivery_note }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="font-bold text-sm text-[#1b1b18] dark:text-white">
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Cost Summary --}}
                    <div class="pt-3 border-t border-[#e3e3e0] dark:border-[#3E3E3A] space-y-1.5 text-xs">
                        <div class="flex items-center justify-between text-[#706f6c] dark:text-[#A1A09A]">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($selectedOrder->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[#706f6c] dark:text-[#A1A09A]">
                            <span>Biaya Layanan Admin:</span>
                            <span>Rp {{ number_format($selectedOrder->admin_fee, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between font-bold text-sm text-[#1b1b18] dark:text-white pt-1 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                            <span>Total Pembayaran:</span>
                            <span>Rp {{ number_format($selectedOrder->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    @if (in_array($selectedOrder->status, ['delivered', 'paid', 'pending'], true))
                        <button
                            type="button"
                            wire:click="completeOrder({{ $selectedOrder->id }})"
                            wire:confirm="Konfirmasi selesai?"
                            class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold cursor-pointer"
                        >
                            Konfirmasi Selesai
                        </button>
                    @endif

                    @if ($selectedOrder->status === 'pending')
                        <button
                            type="button"
                            wire:click="cancelOrder({{ $selectedOrder->id }})"
                            wire:confirm="Batalkan pesanan ini?"
                            class="px-4 py-2 rounded-lg border border-red-500/30 text-red-600 dark:text-red-400 hover:bg-red-500/10 text-xs font-semibold cursor-pointer"
                        >
                            Batalkan Pesanan
                        </button>
                    @endif

                    <button
                        type="button"
                        wire:click="closeOrderDetailModal"
                        class="px-4 py-2 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs font-semibold text-[#1b1b18] dark:text-white cursor-pointer"
                    >
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL 4: REVIEW / ULASAN --}}
    @if ($showReviewModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-[#161615] rounded-2xl max-w-md w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-[#e3e3e0] dark:border-[#3E3E3A]">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                        Beri Ulasan Pesanan
                    </h3>
                    <button type="button" wire:click="closeReviewModal" class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white text-xl cursor-pointer">&times;</button>
                </div>

                <form wire:submit="submitReview" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-2">
                            Rating Bintang (1 - 5)
                        </label>
                        <div class="flex items-center gap-3">
                            @foreach ([1, 2, 3, 4, 5] as $star)
                                <button
                                    type="button"
                                    wire:click="$set('reviewRating', {{ $star }})"
                                    class="w-10 h-10 rounded-xl flex items-center justify-center text-lg font-bold border transition-colors cursor-pointer {{ $reviewRating >= $star ? 'bg-[#f53003] text-white border-[#f53003]' : 'border-[#e3e3e0] dark:border-[#3E3E3A] text-[#706f6c] dark:text-[#A1A09A]' }}"
                                >
                                    ★
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="reviewComment" class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                            Komentar / Pengalaman Transaksi
                        </label>
                        <textarea
                            wire:model="reviewComment"
                            id="reviewComment"
                            rows="3"
                            placeholder="Ceritakan pengalaman berbelanja Anda dengan penjual ini..."
                            class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        ></textarea>
                        @error('reviewComment')
                            <p class="mt-1 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-3 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                        <button
                            type="button"
                            wire:click="closeReviewModal"
                            class="px-4 py-2 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs font-semibold text-[#1b1b18] dark:text-white cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2 rounded-lg bg-[#f53003] hover:bg-[#d42a02] text-white text-xs font-semibold cursor-pointer"
                        >
                            Kirim Ulasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
