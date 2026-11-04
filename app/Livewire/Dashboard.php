<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderStatusLog;
use App\Models\Review;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\Withdrawal;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard - RobStore')]
class Dashboard extends Component
{
    public string $activeTab = 'overview';

    // Orders Filter & Details
    public string $orderStatusFilter = 'all';

    public ?int $selectedOrderId = null;

    public bool $showOrderDetailModal = false;

    public bool $showReviewModal = false;

    public int $reviewRating = 5;

    public string $reviewComment = '';

    // Wallet & Top Up
    public bool $showTopUpModal = false;

    public float $topUpAmount = 50000;

    // Withdrawal
    public bool $showWithdrawalModal = false;

    public float $withdrawalAmount = 50000;

    public string $withdrawalBankName = 'BCA';

    public string $withdrawalAccountNumber = '';

    public string $withdrawalAccountHolder = '';

    // Profile Settings
    public string $profileName = '';

    public string $profileUsername = '';

    public string $profilePhone = '';

    // Password Settings
    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPasswordConfirmation = '';

    /**
     * Mount and initialize profile fields.
     */
    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->profileName = $user->name;
        $this->profileUsername = $user->username;
        $this->profilePhone = $user->phone ?? '';
    }

    /**
     * Switch active dashboard tab.
     */
    public function setTab(string $tab): void
    {
        if (in_array($tab, ['overview', 'orders', 'wallet', 'profile'], true)) {
            $this->activeTab = $tab;
        }
    }

    /**
     * Filter orders by status.
     */
    public function setOrderFilter(string $status): void
    {
        $this->orderStatusFilter = $status;
    }

    /**
     * Open Order Detail Modal.
     */
    public function viewOrderDetail(int $orderId): void
    {
        /** @var User $user */
        $user = Auth::user();

        $order = Order::where('buyer_id', $user->id)->find($orderId);

        if ($order !== null) {
            $this->selectedOrderId = $order->id;
            $this->showOrderDetailModal = true;
        }
    }

    /**
     * Close Order Detail Modal.
     */
    public function closeOrderDetailModal(): void
    {
        $this->showOrderDetailModal = false;
        $this->selectedOrderId = null;
    }

    /**
     * Confirm order completed by buyer and release funds to seller(s).
     */
    public function completeOrder(int $orderId): void
    {
        /** @var User $user */
        $user = Auth::user();

        $order = Order::with('items')->where('buyer_id', $user->id)->findOrFail($orderId);

        if (! in_array($order->status, ['delivered', 'paid', 'pending'], true)) {
            session()->flash('error', 'Pesanan ini tidak dapat diselesaikan.');

            return;
        }

        DB::transaction(function () use ($order, $user): void {
            $oldStatus = $order->status;
            $order->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'from_status' => $oldStatus,
                'to_status' => 'completed',
                'changed_by' => $user->id,
                'note' => 'Pesanan dikonfirmasi selesai oleh pembeli',
            ]);

            // Release payment to seller(s)
            foreach ($order->items as $item) {
                $sellerWallet = Wallet::firstOrCreate(
                    ['user_id' => $item->seller_id],
                    ['balance' => 0, 'pending_balance' => 0]
                );

                $itemTotal = (float) $item->price * (int) $item->quantity;
                $sellerWallet->increment('balance', $itemTotal);

                WalletTransaction::create([
                    'wallet_id' => $sellerWallet->id,
                    'order_id' => $order->id,
                    'type' => 'release',
                    'amount' => $itemTotal,
                    'description' => "Penerimaan dana pesanan #{$order->order_number} ({$item->product_title_snapshot})",
                ]);
            }
        });

        $this->showOrderDetailModal = false;
        session()->flash('status', "Pesanan #{$order->order_number} berhasil diselesaikan! Dana telah diteruskan ke penjual.");
    }

    /**
     * Cancel an order if still pending.
     */
    public function cancelOrder(int $orderId): void
    {
        /** @var User $user */
        $user = Auth::user();

        $order = Order::where('buyer_id', $user->id)->findOrFail($orderId);

        if ($order->status !== 'pending') {
            session()->flash('error', 'Hanya pesanan yang masih pending yang dapat dibatalkan.');

            return;
        }

        $order->update(['status' => 'cancelled']);

        OrderStatusLog::create([
            'order_id' => $order->id,
            'from_status' => 'pending',
            'to_status' => 'cancelled',
            'changed_by' => $user->id,
            'note' => 'Pesanan dibatalkan oleh pembeli',
        ]);

        $this->showOrderDetailModal = false;
        session()->flash('status', "Pesanan #{$order->order_number} berhasil dibatalkan.");
    }

    /**
     * Open Review Modal.
     */
    public function openReviewModal(int $orderId): void
    {
        /** @var User $user */
        $user = Auth::user();

        $order = Order::where('buyer_id', $user->id)->where('status', 'completed')->findOrFail($orderId);

        $this->selectedOrderId = $order->id;

        $existingReview = Review::where('order_id', $order->id)->first();
        if ($existingReview !== null) {
            $this->reviewRating = $existingReview->rating;
            $this->reviewComment = $existingReview->comment ?? '';
        } else {
            $this->reviewRating = 5;
            $this->reviewComment = '';
        }

        $this->showReviewModal = true;
    }

    /**
     * Close Review Modal.
     */
    public function closeReviewModal(): void
    {
        $this->showReviewModal = false;
    }

    /**
     * Submit or update review for an order.
     */
    public function submitReview(): void
    {
        $this->validate([
            'reviewRating' => ['required', 'integer', 'min:1', 'max:5'],
            'reviewComment' => ['nullable', 'string', 'max:500'],
        ]);

        /** @var User $user */
        $user = Auth::user();

        if ($this->selectedOrderId === null) {
            return;
        }

        $order = Order::with('items')->where('buyer_id', $user->id)->findOrFail($this->selectedOrderId);
        $sellerId = $order->items->first()?->seller_id ?? $user->id;

        Review::updateOrCreate(
            ['order_id' => $order->id],
            [
                'buyer_id' => $user->id,
                'seller_id' => $sellerId,
                'rating' => $this->reviewRating,
                'comment' => $this->reviewComment !== '' ? trim($this->reviewComment) : null,
            ]
        );

        $this->showReviewModal = false;
        session()->flash('status', "Ulasan untuk pesanan #{$order->order_number} berhasil disimpan. Terima kasih!");
    }

    /**
     * Open Top Up modal.
     */
    public function openTopUpModal(): void
    {
        $this->showTopUpModal = true;
    }

    /**
     * Close Top Up modal.
     */
    public function closeTopUpModal(): void
    {
        $this->showTopUpModal = false;
    }

    /**
     * Quick-select top up amount.
     */
    public function selectTopUpNominal(float $amount): void
    {
        $this->topUpAmount = $amount;
    }

    /**
     * Process Top Up balance.
     */
    public function processTopUp(): void
    {
        $this->validate([
            'topUpAmount' => ['required', 'numeric', 'min:10000', 'max:10000000'],
        ], [
            'topUpAmount.min' => 'Nominal top up minimal Rp 10.000.',
            'topUpAmount.max' => 'Nominal top up maksimal Rp 10.000.000.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        DB::transaction(function () use ($user): void {
            $wallet = Wallet::firstOrCreate(
                ['user_id' => $user->id],
                ['balance' => 0, 'pending_balance' => 0]
            );

            $wallet->increment('balance', $this->topUpAmount);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'credit',
                'amount' => $this->topUpAmount,
                'description' => 'Top up saldo dompet RobStore',
            ]);
        });

        $amountFormatted = number_format($this->topUpAmount, 0, ',', '.');
        $this->showTopUpModal = false;
        session()->flash('status', "Top up saldo sebesar Rp {$amountFormatted} berhasil ditambahkan!");
    }

    /**
     * Open Withdrawal Modal.
     */
    public function openWithdrawalModal(): void
    {
        $this->showWithdrawalModal = true;
    }

    /**
     * Close Withdrawal Modal.
     */
    public function closeWithdrawalModal(): void
    {
        $this->showWithdrawalModal = false;
    }

    /**
     * Process Withdrawal Request.
     */
    public function processWithdrawal(): void
    {
        /** @var User $user */
        $user = Auth::user();
        $wallet = Wallet::firstOrCreate(['user_id' => $user->id], ['balance' => 0, 'pending_balance' => 0]);

        $this->validate([
            'withdrawalAmount' => ['required', 'numeric', 'min:20000', "max:{$wallet->balance}"],
            'withdrawalBankName' => ['required', 'string', 'max:50'],
            'withdrawalAccountNumber' => ['required', 'string', 'max:50'],
            'withdrawalAccountHolder' => ['required', 'string', 'max:100'],
        ], [
            'withdrawalAmount.min' => 'Nominal penarikan minimal Rp 20.000.',
            'withdrawalAmount.max' => 'Saldo dompet tidak mencukupi untuk penarikan ini.',
            'withdrawalBankName.required' => 'Nama bank atau e-wallet wajib dipilih.',
            'withdrawalAccountNumber.required' => 'Nomor rekening atau e-wallet wajib diisi.',
            'withdrawalAccountHolder.required' => 'Nama pemilik rekening wajib diisi.',
        ]);

        DB::transaction(function () use ($user, $wallet): void {
            $wallet->decrement('balance', $this->withdrawalAmount);

            Withdrawal::create([
                'user_id' => $user->id,
                'amount' => $this->withdrawalAmount,
                'bank_name' => $this->withdrawalBankName,
                'account_number' => $this->withdrawalAccountNumber,
                'account_holder' => $this->withdrawalAccountHolder,
                'status' => 'pending',
            ]);

            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'withdrawal',
                'amount' => $this->withdrawalAmount,
                'description' => "Penarikan dana ke {$this->withdrawalBankName} ({$this->withdrawalAccountNumber})",
            ]);
        });

        $amountFormatted = number_format($this->withdrawalAmount, 0, ',', '.');
        $this->showWithdrawalModal = false;
        $this->withdrawalAccountNumber = '';
        $this->withdrawalAccountHolder = '';
        session()->flash('status', "Pengajuan penarikan dana sebesar Rp {$amountFormatted} berhasil dikirim dan sedang diproses.");
    }

    /**
     * Update user profile information.
     */
    public function updateProfile(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->validate([
            'profileName' => ['required', 'string', 'max:255'],
            'profileUsername' => ['required', 'string', 'min:3', 'max:30', 'regex:/^[a-zA-Z0-9._]+$/', 'unique:users,username,'.$user->id],
            'profilePhone' => ['nullable', 'string', 'max:20'],
        ], [
            'profileName.required' => 'Nama lengkap wajib diisi.',
            'profileUsername.required' => 'Username wajib diisi.',
            'profileUsername.unique' => 'Username sudah digunakan orang lain.',
            'profileUsername.regex' => 'Username hanya boleh berupa huruf, angka, titik, dan garis bawah.',
        ]);

        $user->update([
            'name' => $this->profileName,
            'username' => Str::lower(trim($this->profileUsername)),
            'phone' => $this->profilePhone !== '' ? trim($this->profilePhone) : null,
        ]);

        session()->flash('status', 'Profil akun Anda berhasil diperbarui!');
    }

    /**
     * Update user password.
     */
    public function updatePassword(): void
    {
        $this->validate([
            'currentPassword' => ['required', 'string'],
            'newPassword' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'currentPassword.required' => 'Kata sandi saat ini wajib diisi.',
            'newPassword.required' => 'Kata sandi baru wajib diisi.',
            'newPassword.min' => 'Kata sandi baru minimal 8 karakter.',
            'newPassword.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if (! Hash::check($this->currentPassword, $user->password)) {
            throw ValidationException::withMessages([
                'currentPassword' => 'Kata sandi saat ini tidak sesuai.',
            ]);
        }

        $user->update([
            'password' => $this->newPassword,
        ]);

        $this->currentPassword = '';
        $this->newPassword = '';
        $this->newPasswordConfirmation = '';

        session()->flash('status', 'Kata sandi akun Anda berhasil diperbarui!');
    }

    /**
     * Toggle or request seller status and verification.
     */
    public function toggleSellerVerification(): void
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->role === 'buyer') {
            $user->update([
                'role' => 'seller',
                'is_verified_seller' => true,
            ]);
            session()->flash('status', 'Selamat! Akun Anda telah diaktifkan sebagai Penjual Terverifikasi.');
        } else {
            $user->update([
                'is_verified_seller' => ! $user->is_verified_seller,
            ]);
            $statusText = $user->is_verified_seller ? 'diaktifkan' : 'dinonaktifkan';
            session()->flash('status', "Status verifikasi penjual berhasil {$statusText}.");
        }
    }

    public function render(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $wallet = Wallet::firstOrCreate(
            ['user_id' => $user->id],
            ['balance' => 0, 'pending_balance' => 0]
        );

        $walletBalance = (float) $wallet->balance;
        $pendingBalance = (float) $wallet->pending_balance;

        $activeOrdersCount = Order::where('buyer_id', $user->id)
            ->whereIn('status', ['pending', 'paid', 'delivered'])
            ->count();

        $completedOrdersCount = Order::where('buyer_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $totalSpent = (float) Order::where('buyer_id', $user->id)
            ->where('status', 'completed')
            ->sum('total');

        /** @var Collection<int, Order> $recentOrders */
        $recentOrders = Order::with(['items'])
            ->where('buyer_id', $user->id)
            ->latest('created_at')
            ->limit(5)
            ->get();

        // Orders query with filter
        $ordersQuery = Order::with(['items', 'review'])
            ->where('buyer_id', $user->id);

        if ($this->orderStatusFilter !== 'all') {
            $ordersQuery->where('status', $this->orderStatusFilter);
        }

        $filteredOrders = $ordersQuery->latest('created_at')->limit(30)->get();

        // Wallet transactions and withdrawals
        $walletTransactions = WalletTransaction::where('wallet_id', $wallet->id)
            ->latest('created_at')
            ->limit(20)
            ->get();

        $withdrawals = Withdrawal::where('user_id', $user->id)
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Selected order for detail modal
        $selectedOrder = null;
        if ($this->selectedOrderId !== null) {
            $selectedOrder = Order::with(['items.product', 'payment', 'statusLogs', 'review'])
                ->where('buyer_id', $user->id)
                ->find($this->selectedOrderId);
        }

        $sellerProductsCount = 0;
        $sellerActiveProductsCount = 0;

        if ($user->isSeller() || $user->isAdmin()) {
            $sellerProductsCount = DB::table('products')
                ->where('seller_id', $user->id)
                ->count();

            $sellerActiveProductsCount = DB::table('products')
                ->where('seller_id', $user->id)
                ->where('status', 'active')
                ->count();
        }

        return view('livewire.dashboard', [
            'user' => $user,
            'wallet' => $wallet,
            'walletBalance' => $walletBalance,
            'pendingBalance' => $pendingBalance,
            'activeOrdersCount' => $activeOrdersCount,
            'completedOrdersCount' => $completedOrdersCount,
            'totalSpent' => $totalSpent,
            'recentOrders' => $recentOrders,
            'filteredOrders' => $filteredOrders,
            'walletTransactions' => $walletTransactions,
            'withdrawals' => $withdrawals,
            'selectedOrder' => $selectedOrder,
            'sellerProductsCount' => $sellerProductsCount,
            'sellerActiveProductsCount' => $sellerActiveProductsCount,
        ]);
    }
}
