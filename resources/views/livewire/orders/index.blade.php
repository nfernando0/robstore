<div class="max-w-7xl mx-auto w-full space-y-6">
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

    {{-- Page Header Card --}}
    <div class="bg-white dark:bg-[#161615] rounded-2xl p-6 sm:p-8 shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-[#f53003] dark:text-[#FF4433] uppercase tracking-wider mb-1">
                <span>Transaksi & Pesanan</span>
                <span>&bull;</span>
                <span>Rekber Aman</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#1b1b18] dark:text-white">
                Daftar Pesanan
            </h1>
            <p class="text-xs sm:text-sm text-[#706f6c] dark:text-[#A1A09A] mt-1">
                Kelola status pembelian, kirim akun untuk pesanan toko, konfirmasi pesanan, atau ajukan bantuan.
            </p>
        </div>

        {{-- Type Selector (Purchases vs Sales) --}}
        <div class="inline-flex items-center p-1.5 rounded-xl bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/40 border border-[#e3e3e0] dark:border-[#3E3E3A]">
            <button
                type="button"
                wire:click="setType('purchases')"
                class="px-4 py-2 rounded-lg text-xs font-semibold flex items-center gap-2 transition-all cursor-pointer {{ $type === 'purchases' ? 'bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-white shadow-xs' : 'text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span>Pesanan Saya</span>
                @if ($pendingPurchasesCount > 0)
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-[#f53003] text-white">
                        {{ $pendingPurchasesCount }}
                    </span>
                @endif
            </button>

            <button
                type="button"
                wire:click="setType('sales')"
                class="px-4 py-2 rounded-lg text-xs font-semibold flex items-center gap-2 transition-all cursor-pointer {{ $type === 'sales' ? 'bg-white dark:bg-[#161615] text-[#1b1b18] dark:text-white shadow-xs' : 'text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white' }}"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span>Pesanan Toko (Penjualan)</span>
                @if ($pendingSalesCount > 0)
                    <span class="px-1.5 py-0.2 rounded-full text-[10px] font-bold bg-blue-500 text-white">
                        {{ $pendingSalesCount }}
                    </span>
                @endif
            </button>
        </div>
    </div>

    {{-- Filter, Search & Sort Toolbar --}}
    <div class="bg-white dark:bg-[#161615] rounded-2xl p-4 sm:p-5 border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm space-y-4">
        {{-- Status Filter Buttons --}}
        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0 scrollbar-none">
            @php
                $statusTabs = [
                    'all' => 'Semua',
                    'pending' => 'Menunggu Pembayaran',
                    'paid' => 'Sudah Dibayar',
                    'delivered' => 'Terkirim',
                    'completed' => 'Selesai',
                    'disputed' => 'Komplain',
                    'cancelled' => 'Dibatalkan',
                ];
            @endphp

            @foreach ($statusTabs as $statusKey => $label)
                <button
                    type="button"
                    wire:click="setStatusFilter('{{ $statusKey }}')"
                    class="px-3.5 py-1.5 rounded-xl text-xs font-medium whitespace-nowrap transition-colors cursor-pointer {{ $statusFilter === $statusKey ? 'bg-[#1b1b18] text-white dark:bg-[#eeeeec] dark:text-[#1C1C1A]' : 'bg-[#dbdbd7]/20 dark:bg-[#3E3E3A]/30 text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white border border-[#e3e3e0] dark:border-[#3E3E3A]' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Search & Sort Row --}}
        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
            {{-- Search Input --}}
            <div class="relative w-full sm:max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#706f6c] dark:text-[#A1A09A]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    wire:model.live.debounce.300ms="search"
                    type="text"
                    placeholder="Cari nomor pesanan (#ORD-...) atau judul game..."
                    class="w-full pl-9 pr-4 py-2 rounded-xl text-xs bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                >
            </div>

            {{-- Sort By & Info --}}
            <div class="flex items-center justify-between w-full sm:w-auto gap-3 text-xs text-[#706f6c] dark:text-[#A1A09A]">
                <div class="flex items-center gap-2">
                    <span>Urutan:</span>
                    <select
                        wire:model.live="sortBy"
                        class="px-2.5 py-1.5 rounded-lg bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                    >
                        <option value="latest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                    </select>
                </div>

                <div class="text-[11px]">
                    Total <strong class="text-[#1b1b18] dark:text-white">{{ $orders->total() }}</strong> pesanan
                </div>
            </div>
        </div>
    </div>

    {{-- Orders Container --}}
    <div class="space-y-4">
        @if ($orders->isEmpty())
            <div class="bg-white dark:bg-[#161615] rounded-2xl p-12 text-center border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm space-y-4">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/40 text-[#706f6c] dark:text-[#A1A09A] flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-[#1b1b18] dark:text-white">
                        Tidak Ada Pesanan Ditemukan
                    </h3>
                    <p class="text-xs text-[#706f6c] dark:text-[#A1A09A] max-w-sm mx-auto mt-1">
                        @if ($search !== '' || $statusFilter !== 'all')
                            Tidak ada pesanan yang sesuai dengan filter atau kata kunci pencarian Anda.
                        @elseif ($type === 'sales')
                            Toko Anda belum memiliki riwayat penjualan.
                        @else
                            Anda belum pernah melakukan pembelian produk apapun di RobStore.
                        @endif
                    </p>
                </div>

                @if ($search !== '' || $statusFilter !== 'all')
                    <button
                        type="button"
                        wire:click="$set('search', ''); $set('statusFilter', 'all')"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-[#1b1b18] text-white dark:bg-[#eeeeec] dark:text-[#1C1C1A] hover:bg-black dark:hover:bg-white transition-colors cursor-pointer"
                    >
                        Reset Filter
                    </button>
                @else
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold bg-[#f53003] hover:bg-[#d42a02] text-white shadow-sm transition-colors cursor-pointer"
                    >
                        Mulai Belanja Sekarang &rarr;
                    </a>
                @endif
            </div>
        @else
            {{-- Order Cards List (Responsive for desktop & mobile) --}}
            <div class="space-y-4">
                @foreach ($orders as $order)
                    @php
                        $statusBadgeClass = match($order->status) {
                            'completed' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/20',
                            'pending' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/20',
                            'paid' => 'bg-blue-500/10 text-blue-600 dark:text-blue-400 border-blue-500/20',
                            'delivered' => 'bg-cyan-500/10 text-cyan-600 dark:text-cyan-400 border-cyan-500/20',
                            'disputed' => 'bg-purple-500/10 text-purple-600 dark:text-purple-400 border-purple-500/20',
                            'cancelled', 'refunded' => 'bg-red-500/10 text-red-600 dark:text-red-400 border-red-500/20',
                            default => 'bg-gray-500/10 text-gray-600 dark:text-gray-400 border-gray-500/20'
                        };

                        $statusLabel = match($order->status) {
                            'completed' => 'Selesai',
                            'pending' => 'Menunggu Pembayaran',
                            'paid' => 'Sudah Dibayar',
                            'delivered' => 'Terkirim',
                            'disputed' => 'Komplain / Sengketa',
                            'cancelled' => 'Dibatalkan',
                            'refunded' => 'Dikembalikan',
                            default => ucfirst($order->status)
                        };
                    @endphp

                    <div class="bg-white dark:bg-[#161615] rounded-2xl border border-[#e3e3e0] dark:border-[#3E3E3A] shadow-sm hover:border-[#1b1b18]/20 dark:hover:border-white/20 transition-all overflow-hidden">
                        {{-- Card Header --}}
                        <div class="p-4 sm:p-5 bg-[#dbdbd7]/10 dark:bg-[#3E3E3A]/10 border-b border-[#e3e3e0] dark:border-[#3E3E3A] flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="flex flex-wrap items-center gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="text-[#706f6c] dark:text-[#A1A09A]">No. Pesanan:</span>
                                    <span class="font-mono font-bold text-[#1b1b18] dark:text-white">
                                        #{{ $order->order_number }}
                                    </span>
                                </div>
                                <span class="text-[#706f6c] dark:text-[#A1A09A]">&bull;</span>
                                <div class="text-[#706f6c] dark:text-[#A1A09A]">
                                    {{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '-' }} WIB
                                </div>
                                @if ($type === 'sales')
                                    <span class="text-[#706f6c] dark:text-[#A1A09A]">&bull;</span>
                                    <div class="text-[#706f6c] dark:text-[#A1A09A]">
                                        Pembeli: <strong class="text-[#1b1b18] dark:text-white">{{ $order->buyer->name ?? 'User' }}</strong>
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider border {{ $statusBadgeClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                        </div>

                        {{-- Card Body: Items List --}}
                        <div class="p-4 sm:p-5 space-y-4">
                            @foreach ($order->items as $item)
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="flex items-start gap-3.5">
                                        <div class="w-12 h-12 rounded-xl bg-[#dbdbd7]/30 dark:bg-[#3E3E3A]/40 flex items-center justify-center shrink-0 border border-[#e3e3e0] dark:border-[#3E3E3A]">
                                            @if ($item->product?->cover_image)
                                                <img src="{{ asset('storage/' . $item->product->cover_image) }}" alt="{{ $item->product_title_snapshot }}" class="w-full h-full object-cover rounded-xl">
                                            @else
                                                <svg class="w-6 h-6 text-[#706f6c] dark:text-[#A1A09A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z" />
                                                </svg>
                                            @endif
                                        </div>

                                        <div class="space-y-1">
                                            <h4 class="text-sm font-bold text-[#1b1b18] dark:text-white leading-tight">
                                                {{ $item->product_title_snapshot }}
                                            </h4>
                                            <div class="text-xs text-[#706f6c] dark:text-[#A1A09A] flex items-center gap-2">
                                                <span>{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                                @if ($item->delivery_note)
                                                    <span class="text-emerald-600 dark:text-emerald-400 font-medium">&bull; Catatan Terkirim Tersedia</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-left sm:text-right">
                                        <div class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Subtotal</div>
                                        <div class="text-sm font-extrabold text-[#1b1b18] dark:text-white">
                                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Card Footer: Action Buttons & Total --}}
                        <div class="p-4 sm:p-5 bg-[#dbdbd7]/10 dark:bg-[#3E3E3A]/10 border-t border-[#e3e3e0] dark:border-[#3E3E3A] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Total Pembayaran:</span>
                                <span class="text-base sm:text-lg font-black text-[#1b1b18] dark:text-white">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                {{-- Tombol Detail (Semua tipe & status) --}}
                                <button
                                    type="button"
                                    wire:click="viewOrder({{ $order->id }})"
                                    class="px-3.5 py-1.5 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40 text-[#1b1b18] dark:text-[#EDEDEC] text-xs font-semibold transition-colors cursor-pointer"
                                >
                                    Lihat Detail
                                </button>

                                {{-- Aksi untuk Pembeli --}}
                                @if ($type === 'purchases')
                                    {{-- Konfirmasi Selesai jika terkirim atau dibayar --}}
                                    @if (in_array($order->status, ['delivered', 'paid'], true))
                                        <button
                                            type="button"
                                            wire:click="completeOrder({{ $order->id }})"
                                            wire:confirm="Apakah Anda yakin telah menerima akun/item dan ingin menyelesaikan pesanan ini? Dana akan diteruskan ke penjual."
                                            class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                                        >
                                            Konfirmasi Selesai
                                        </button>
                                    @endif

                                    {{-- Batalkan Pesanan jika pending --}}
                                    @if ($order->status === 'pending')
                                        <button
                                            type="button"
                                            wire:click="cancelOrder({{ $order->id }})"
                                            wire:confirm="Apakah Anda yakin ingin membatalkan pesanan ini?"
                                            class="px-3.5 py-1.5 rounded-lg border border-red-500/30 text-red-600 dark:text-red-400 hover:bg-red-500/10 text-xs font-semibold transition-colors cursor-pointer"
                                        >
                                            Batalkan
                                        </button>
                                    @endif

                                    {{-- Beri / Edit Ulasan jika completed --}}
                                    @if ($order->status === 'completed')
                                        <button
                                            type="button"
                                            wire:click="openReview({{ $order->id }})"
                                            class="px-3.5 py-1.5 rounded-lg bg-[#f53003] hover:bg-[#d42a02] text-white text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                                        >
                                            {{ $order->review ? 'Edit Ulasan' : 'Beri Ulasan' }}
                                        </button>
                                    @endif

                                    {{-- Ajukan Komplain jika belum komplain dan belum dibatalkan --}}
                                    @if (! in_array($order->status, ['cancelled', 'refunded', 'disputed'], true))
                                        <button
                                            type="button"
                                            wire:click="openDispute({{ $order->id }})"
                                            class="px-3.5 py-1.5 rounded-lg border border-purple-500/30 text-purple-600 dark:text-purple-400 hover:bg-purple-500/10 text-xs font-semibold transition-colors cursor-pointer"
                                        >
                                            Ajukan Komplain
                                        </button>
                                    @endif
                                @endif

                                {{-- Aksi untuk Penjual (Toko) --}}
                                @if ($type === 'sales')
                                    @if (in_array($order->status, ['paid', 'pending'], true))
                                        <button
                                            type="button"
                                            wire:click="openDeliverModal({{ $order->id }})"
                                            class="px-3.5 py-1.5 rounded-lg bg-[#f53003] hover:bg-[#d42a02] text-white text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                                        >
                                            Kirim Data Akun / Item
                                        </button>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="pt-4">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    {{-- ========================================================================= --}}
    {{-- MODAL 1: DETAIL PESANAN LENGKAP --}}
    {{-- ========================================================================= --}}
    @if ($showDetailModal && $selectedOrder)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs overflow-y-auto">
            <div class="bg-white dark:bg-[#161615] rounded-2xl max-w-2xl w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-[#e3e3e0] dark:border-[#3E3E3A] my-8 max-h-[90vh] overflow-y-auto">
                {{-- Modal Header --}}
                <div class="flex items-center justify-between pb-4 border-b border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <div>
                        <div class="text-xs text-[#706f6c] dark:text-[#A1A09A]">Rincian Transaksi</div>
                        <h3 class="text-lg sm:text-xl font-bold font-mono text-[#1b1b18] dark:text-white">
                            #{{ $selectedOrder->order_number }}
                        </h3>
                    </div>
                    <button
                        type="button"
                        wire:click="closeDetailModal"
                        class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white text-2xl font-light cursor-pointer"
                    >
                        &times;
                    </button>
                </div>

                {{-- Status & Summary Banner --}}
                <div class="p-4 rounded-xl bg-[#dbdbd7]/20 dark:bg-[#3E3E3A]/20 border border-[#e3e3e0] dark:border-[#3E3E3A] flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="text-[11px] text-[#706f6c] dark:text-[#A1A09A] uppercase tracking-wider font-semibold">Status Transaksi</div>
                        <div class="text-sm font-bold text-[#1b1b18] dark:text-white capitalize">
                            {{ $selectedOrder->status }}
                        </div>
                    </div>
                    <div>
                        <div class="text-[11px] text-[#706f6c] dark:text-[#A1A09A] uppercase tracking-wider font-semibold text-right">Total Transaksi</div>
                        <div class="text-base font-extrabold text-[#f53003] dark:text-[#FF4433] text-right">
                            Rp {{ number_format($selectedOrder->total, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                {{-- Item List --}}
                <div class="space-y-3">
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                        Produk Dibeli
                    </h4>
                    <div class="space-y-3 divide-y divide-[#e3e3e0] dark:divide-[#3E3E3A]">
                        @foreach ($selectedOrder->items as $item)
                            <div class="pt-3 first:pt-0 space-y-2">
                                <div class="flex items-center justify-between text-xs sm:text-sm">
                                    <span class="font-bold text-[#1b1b18] dark:text-white">
                                        {{ $item->product_title_snapshot }}
                                    </span>
                                    <span class="font-semibold text-[#1b1b18] dark:text-white">
                                        Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div class="text-xs text-[#706f6c] dark:text-[#A1A09A] flex items-center justify-between">
                                    <span>Jumlah: {{ $item->quantity }} item</span>
                                    <span>Harga Satuan: Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>

                                {{-- Catatan Pengiriman Akun dari Penjual --}}
                                @if ($item->delivery_note)
                                    <div class="mt-2 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-xs">
                                        <div class="font-bold text-emerald-800 dark:text-emerald-300 flex items-center gap-1.5 mb-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                            </svg>
                                            Data Akun / Catatan Pengiriman dari Penjual:
                                        </div>
                                        <pre class="font-mono text-xs whitespace-pre-wrap break-all text-[#1b1b18] dark:text-white select-all bg-white/60 dark:bg-black/40 p-2.5 rounded-lg border border-emerald-500/20">{{ $item->delivery_note }}</pre>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Payment Details --}}
                @if ($selectedOrder->payment)
                    <div class="space-y-2 pt-2 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                            Informasi Pembayaran
                        </h4>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="text-[#706f6c] dark:text-[#A1A09A]">Metode:</div>
                            <div class="font-medium text-[#1b1b18] dark:text-white text-right capitalize">
                                {{ $selectedOrder->payment->payment_method ?? 'Saldo Dompet' }}
                            </div>
                            <div class="text-[#706f6c] dark:text-[#A1A09A]">Status Pembayaran:</div>
                            <div class="font-medium text-[#1b1b18] dark:text-white text-right capitalize">
                                {{ $selectedOrder->payment->status ?? 'Lunas' }}
                            </div>
                            @if ($selectedOrder->payment->paid_at)
                                <div class="text-[#706f6c] dark:text-[#A1A09A]">Waktu Pembayaran:</div>
                                <div class="font-medium text-[#1b1b18] dark:text-white text-right">
                                    {{ $selectedOrder->payment->paid_at->format('d M Y H:i') }} WIB
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Review info if any --}}
                @if ($selectedOrder->review)
                    <div class="space-y-2 pt-2 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                            Ulasan Pembeli
                        </h4>
                        <div class="p-3 rounded-xl bg-[#dbdbd7]/20 dark:bg-[#3E3E3A]/20 border border-[#e3e3e0] dark:border-[#3E3E3A] space-y-1">
                            <div class="flex items-center gap-1 text-amber-500">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= $selectedOrder->review->rating ? '★' : '☆' }}</span>
                                @endfor
                                <span class="text-xs font-bold text-[#1b1b18] dark:text-white ml-1">{{ $selectedOrder->review->rating }}/5</span>
                            </div>
                            <p class="text-xs text-[#1b1b18] dark:text-[#EDEDEC] italic">
                                "{{ $selectedOrder->review->comment ?? 'Tidak ada komentar tertulis.' }}"
                            </p>
                        </div>
                    </div>
                @endif

                {{-- Dispute info if any --}}
                @if ($selectedOrder->dispute)
                    <div class="space-y-2 pt-2 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-purple-600 dark:text-purple-400">
                            Status Komplain / Sengketa (#{{ $selectedOrder->dispute->id }})
                        </h4>
                        <div class="p-3 rounded-xl bg-purple-500/10 border border-purple-500/20 text-xs space-y-2">
                            <div>
                                <span class="text-[#706f6c] dark:text-[#A1A09A]">Alasan:</span>
                                <strong class="text-purple-700 dark:text-purple-300 ml-1">{{ $selectedOrder->dispute->reason }}</strong>
                            </div>
                            <div class="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                                Status sengketa: <span class="capitalize font-semibold text-[#1b1b18] dark:text-white">{{ $selectedOrder->dispute->status }}</span>
                            </div>

                            @if ($selectedOrder->dispute->messages->isNotEmpty())
                                <div class="pt-2 border-t border-purple-500/20 space-y-1.5">
                                    <div class="text-[11px] font-semibold text-[#706f6c] dark:text-[#A1A09A]">Pesan Sengketa:</div>
                                    @foreach ($selectedOrder->dispute->messages as $msg)
                                        <div class="p-2 rounded bg-white/60 dark:bg-black/30 text-xs">
                                            <div class="font-bold text-[#1b1b18] dark:text-white text-[11px]">{{ $msg->user->name ?? 'User' }}:</div>
                                            <div>{{ $msg->message }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Status Logs Timeline --}}
                @if ($selectedOrder->statusLogs->isNotEmpty())
                    <div class="space-y-2 pt-2 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A]">
                            Riwayat Status Transaksi
                        </h4>
                        <div class="space-y-2 text-xs">
                            @foreach ($selectedOrder->statusLogs as $log)
                                <div class="flex items-start gap-2.5">
                                    <span class="inline-block w-2 h-2 rounded-full bg-[#f53003] mt-1.5 shrink-0"></span>
                                    <div class="space-y-0.5">
                                        <div class="font-medium text-[#1b1b18] dark:text-white">
                                            {{ $log->note ?? 'Status diubah ke ' . $log->to_status }}
                                        </div>
                                        <div class="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">
                                            {{ $log->created_at ? $log->created_at->format('d M Y H:i') : '-' }} &bull; Oleh {{ $log->changer->name ?? 'Sistem' }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Modal Footer --}}
                <div class="flex flex-wrap items-center justify-end gap-3 pt-4 border-t border-[#e3e3e0] dark:border-[#3E3E3A]">
                    <button
                        type="button"
                        wire:click="closeDetailModal"
                        class="px-4 py-2 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs font-semibold text-[#1b1b18] dark:text-white hover:bg-[#dbdbd7]/30 dark:hover:bg-[#3E3E3A]/40 transition-colors cursor-pointer"
                    >
                        Tutup
                    </button>

                    @if ($selectedOrder->buyer_id === auth()->id())
                        @if (in_array($selectedOrder->status, ['delivered', 'paid'], true))
                            <button
                                type="button"
                                wire:click="completeOrder({{ $selectedOrder->id }})"
                                wire:confirm="Konfirmasi selesai pesanan ini? Dana akan diteruskan ke penjual."
                                class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition-colors cursor-pointer"
                            >
                                Konfirmasi Selesai
                            </button>
                        @endif

                        @if ($selectedOrder->status === 'pending')
                            <button
                                type="button"
                                wire:click="cancelOrder({{ $selectedOrder->id }})"
                                wire:confirm="Yakin ingin membatalkan pesanan ini?"
                                class="px-4 py-2 rounded-lg border border-red-500/30 text-red-600 dark:text-red-400 hover:bg-red-500/10 text-xs font-semibold transition-colors cursor-pointer"
                            >
                                Batalkan Pesanan
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    @endif

    {{-- ========================================================================= --}}
    {{-- MODAL 2: KIRIM PESANAN / DATA AKUN (FOR SELLER) --}}
    {{-- ========================================================================= --}}
    @if ($showDeliverModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-[#161615] rounded-2xl max-w-lg w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-[#e3e3e0] dark:border-[#3E3E3A]">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                            Kirim Data Akun / Item Game
                        </h3>
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                            Pesanan #{{ $selectedOrderId }}
                        </p>
                    </div>
                    <button type="button" wire:click="closeDeliverModal" class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white text-2xl font-light cursor-pointer">&times;</button>
                </div>

                <form wire:submit="deliverOrder" class="space-y-4">
                    <div>
                        <label for="deliveryNote" class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                            Data Kredensial / Instruksi Penyerahan
                        </label>
                        <textarea
                            wire:model="deliveryNote"
                            id="deliveryNote"
                            rows="5"
                            placeholder="Contoh format:&#10;Username/Email: user@example.com&#10;Password: Password123!&#10;Kode Cadangan / 2FA: 123456&#10;Catatan: Mohon segera ganti email dan sandi setelah login."
                            class="w-full px-4 py-2.5 rounded-lg text-xs font-mono bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        ></textarea>
                        @error('deliveryNote')
                            <p class="mt-1 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 text-xs text-amber-700 dark:text-amber-400">
                        Pastikan data akun sudah diperiksa kebenarannya sebelum dikirim. Data yang dikirim akan dapat dilihat langsung oleh pembeli.
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button
                            type="button"
                            wire:click="closeDeliverModal"
                            class="px-4 py-2 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs font-semibold text-[#1b1b18] dark:text-white cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2 rounded-lg bg-[#f53003] hover:bg-[#d42a02] text-white text-xs font-semibold cursor-pointer shadow-sm"
                        >
                            Kirimkan Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ========================================================================= --}}
    {{-- MODAL 3: BERI ULASAN --}}
    {{-- ========================================================================= --}}
    @if ($showReviewModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-[#161615] rounded-2xl max-w-md w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-[#e3e3e0] dark:border-[#3E3E3A]">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                            Beri Ulasan Produk & Penjual
                        </h3>
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                            Bagikan pengalaman berbelanja Anda kepada komunitas RobStore.
                        </p>
                    </div>
                    <button type="button" wire:click="closeReviewModal" class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white text-2xl font-light cursor-pointer">&times;</button>
                </div>

                <form wire:submit="submitReview" class="space-y-4">
                    {{-- Star Rating --}}
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-2">
                            Rating Bintang (1 - 5)
                        </label>
                        <div class="flex items-center gap-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <button
                                    type="button"
                                    wire:click="$set('reviewRating', {{ $i }})"
                                    class="text-2xl transition-transform hover:scale-110 cursor-pointer {{ $reviewRating >= $i ? 'text-amber-500' : 'text-[#706f6c]/40' }}"
                                >
                                    ★
                                </button>
                            @endfor
                            <span class="text-xs font-bold text-[#1b1b18] dark:text-white ml-2">
                                {{ $reviewRating }} dari 5
                            </span>
                        </div>
                        @error('reviewRating')
                            <p class="mt-1 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Review Comment --}}
                    <div>
                        <label for="reviewComment" class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                            Komentar (Opsional)
                        </label>
                        <textarea
                            wire:model="reviewComment"
                            id="reviewComment"
                            rows="3"
                            placeholder="Pelayanan cepat, akun sesuai deskripsi, mantap!"
                            class="w-full px-4 py-2.5 rounded-lg text-xs bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        ></textarea>
                        @error('reviewComment')
                            <p class="mt-1 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button
                            type="button"
                            wire:click="closeReviewModal"
                            class="px-4 py-2 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs font-semibold text-[#1b1b18] dark:text-white cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2 rounded-lg bg-[#f53003] hover:bg-[#d42a02] text-white text-xs font-semibold cursor-pointer shadow-sm"
                        >
                            Kirim Ulasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ========================================================================= --}}
    {{-- MODAL 4: AJUKAN KOMPLAIN / SENGKETA (DISPUTE) --}}
    {{-- ========================================================================= --}}
    @if ($showDisputeModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-[#161615] rounded-2xl max-w-md w-full p-6 sm:p-8 space-y-6 shadow-2xl border border-[#e3e3e0] dark:border-[#3E3E3A]">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#1b1b18] dark:text-white">
                            Ajukan Komplain Pesanan
                        </h3>
                        <p class="text-xs text-[#706f6c] dark:text-[#A1A09A]">
                            Pesanan #{{ $selectedOrderId }}
                        </p>
                    </div>
                    <button type="button" wire:click="closeDisputeModal" class="text-[#706f6c] dark:text-[#A1A09A] hover:text-[#1b1b18] dark:hover:text-white text-2xl font-light cursor-pointer">&times;</button>
                </div>

                <form wire:submit="submitDispute" class="space-y-4">
                    <div>
                        <label for="disputeReason" class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                            Alasan Komplain
                        </label>
                        <select
                            wire:model="disputeReason"
                            id="disputeReason"
                            class="w-full px-4 py-2.5 rounded-lg text-xs bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        >
                            <option value="Akun / item tidak sesuai deskripsi">Akun / item tidak sesuai deskripsi</option>
                            <option value="Akun tidak bisa login (sandi salah)">Akun tidak bisa login (sandi salah)</option>
                            <option value="Item belum diterima sama sekali">Item belum diterima sama sekali</option>
                            <option value="Akun terkena hack-back / rollback">Akun terkena hack-back / rollback</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                        @error('disputeReason')
                            <p class="mt-1 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="disputeMessage" class="block text-xs font-semibold uppercase tracking-wider text-[#706f6c] dark:text-[#A1A09A] mb-1.5">
                            Penjelasan Lengkap Kendala
                        </label>
                        <textarea
                            wire:model="disputeMessage"
                            id="disputeMessage"
                            rows="4"
                            placeholder="Jelaskan secara detail apa yang terjadi dan lampirkan bukti jika diperlukan..."
                            class="w-full px-4 py-2.5 rounded-lg text-xs bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433]"
                        ></textarea>
                        @error('disputeMessage')
                            <p class="mt-1 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="p-3 rounded-xl bg-purple-500/10 border border-purple-500/20 text-xs text-purple-700 dark:text-purple-300">
                        Setelah komplain dibuka, dana escrow otomatis dibekukan sampai moderator RobStore menyelesaikan sengketa ini.
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <button
                            type="button"
                            wire:click="closeDisputeModal"
                            class="px-4 py-2 rounded-lg border border-[#e3e3e0] dark:border-[#3E3E3A] text-xs font-semibold text-[#1b1b18] dark:text-white cursor-pointer"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="px-5 py-2 rounded-lg bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold cursor-pointer shadow-sm"
                        >
                            Ajukan Sengketa
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
