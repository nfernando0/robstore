<div class="w-full max-w-lg mx-auto">
    <div class="bg-white dark:bg-[#161615] rounded-2xl p-8 sm:p-10 shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d]">
        {{-- Header --}}
        <div class="text-center mb-8">
            @if (file_exists(public_path('icons/robstore-icon.png')))
                <img src="{{ asset('icons/robstore-icon.png') }}" alt="RobStore Logo" class="w-12 h-12 rounded-xl object-contain mx-auto mb-4 shadow-sm">
            @else
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-[#f53003] text-white font-bold text-xl mb-4 shadow-sm">
                    R
                </div>
            @endif
            <h1 class="text-2xl font-bold tracking-tight text-[#1b1b18] dark:text-white">
                Buat Akun Baru
            </h1>
            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A] mt-2">
                Daftar sekarang untuk mulai berbelanja atau bertransaksi di RobStore.
            </p>
        </div>

        {{-- Form --}}
        <form wire:submit="register" class="space-y-4">
            {{-- Name --}}
            <div>
                <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                    Nama Lengkap
                </label>
                <input
                    wire:model="name"
                    id="name"
                    type="text"
                    autocomplete="name"
                    placeholder="Nama Anda"
                    required
                    autofocus
                    class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433] transition-colors"
                >
                @error('name')
                    <p class="mt-1.5 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Username --}}
                <div>
                    <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                        Username
                    </label>
                    <input
                        wire:model="username"
                        id="username"
                        type="text"
                        autocomplete="username"
                        placeholder="contoh: user123"
                        required
                        class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433] transition-colors"
                    >
                    @error('username')
                        <p class="mt-1.5 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Phone --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC]">
                            No. WhatsApp
                        </label>
                        <span class="text-[11px] text-[#706f6c] dark:text-[#A1A09A]">Opsional</span>
                    </div>
                    <input
                        wire:model="phone"
                        id="phone"
                        type="tel"
                        autocomplete="tel"
                        placeholder="08xxxxxxxxxx"
                        class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433] transition-colors"
                    >
                    @error('phone')
                        <p class="mt-1.5 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                    Alamat Email
                </label>
                <input
                    wire:model="email"
                    id="email"
                    type="email"
                    autocomplete="email"
                    placeholder="nama@email.com"
                    required
                    class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433] transition-colors"
                >
                @error('email')
                    <p class="mt-1.5 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Password --}}
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                        Password
                    </label>
                    <input
                        wire:model="password"
                        id="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Min. 8 karakter"
                        required
                        class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433] transition-colors"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-[#f53003] dark:text-[#FF4433]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-[#1b1b18] dark:text-[#EDEDEC] mb-1.5">
                        Konfirmasi Password
                    </label>
                    <input
                        wire:model="password_confirmation"
                        id="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        required
                        class="w-full px-4 py-2.5 rounded-lg text-sm bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] dark:text-[#EDEDEC] border border-[#e3e3e0] dark:border-[#3E3E3A] focus:outline-none focus:border-[#f53003] dark:focus:border-[#FF4433] transition-colors"
                    >
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="pt-2">
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-lg bg-[#f53003] hover:bg-[#d42a02] text-white text-sm font-semibold tracking-wide shadow-sm hover:shadow transition-all disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                >
                    <span wire:loading.remove wire:target="register">Daftar Akun</span>
                    <span wire:loading wire:target="register" class="inline-flex items-center gap-2">
                        <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Mendaftarkan...</span>
                    </span>
                </button>
            </div>
        </form>

        {{-- Divider / Link to Login --}}
        <div class="mt-8 pt-6 border-t border-[#e3e3e0] dark:border-[#3E3E3A] text-center text-xs text-[#706f6c] dark:text-[#A1A09A]">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#f53003] dark:text-[#FF4433] hover:underline underline-offset-4 ms-1">
                Masuk di sini
            </a>
        </div>
    </div>
</div>
