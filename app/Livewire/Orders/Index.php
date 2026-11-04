<?php

namespace App\Livewire\Orders;

use App\Models\Dispute;
use App\Models\DisputeMessage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Models\Review;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Daftar Pesanan - RobStore')]
class Index extends Component
{
    use WithPagination;

    #[Url(as: 'tab')]
    public string $type = 'purchases'; // 'purchases' or 'sales'

    #[Url(as: 'status')]
    public string $statusFilter = 'all';

    #[Url(as: 'q')]
    public string $search = '';

    public string $sortBy = 'latest';

    // Detail Modal
    public ?int $selectedOrderId = null;

    public bool $showDetailModal = false;

    // Review Modal
    public bool $showReviewModal = false;

    public int $reviewRating = 5;

    public string $reviewComment = '';

    // Dispute Modal
    public bool $showDisputeModal = false;

    public string $disputeReason = 'Akun / item tidak sesuai deskripsi';

    public string $disputeMessage = '';

    // Delivery Modal (for sellers)
    public bool $showDeliverModal = false;

    public string $deliveryNote = '';

    /**
     * Reset pagination when search or filters change.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedType(): void
    {
        $this->resetPage();
    }

    /**
     * Set active order status filter.
     */
    public function setStatusFilter(string $status): void
    {
        $this->statusFilter = $status;
        $this->resetPage();
    }

    /**
     * Set type: purchases (buyer) or sales (seller).
     */
    public function setType(string $type): void
    {
        if (in_array($type, ['purchases', 'sales'], true)) {
            $this->type = $type;
            $this->statusFilter = 'all';
            $this->resetPage();
        }
    }

    /**
     * Open Order Detail Modal.
     */
    public function viewOrder(int $orderId): void
    {
        $order = $this->findAccessibleOrder($orderId);

        if ($order !== null) {
            $this->selectedOrderId = $order->id;
            $this->showDetailModal = true;
        }
    }

    /**
     * Close Order Detail Modal.
     */
    public function closeDetailModal(): void
    {
        $this->showDetailModal = false;
        $this->selectedOrderId = null;
    }

    /**
     * Confirm order completed by buyer and release escrow funds to seller(s).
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

        $this->showDetailModal = false;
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
            session()->flash('error', 'Hanya pesanan pending yang dapat dibatalkan.');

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

        $this->showDetailModal = false;
        session()->flash('status', "Pesanan #{$order->order_number} berhasil dibatalkan.");
    }

    /**
     * Open delivery modal (for seller).
     */
    public function openDeliverModal(int $orderId): void
    {
        /** @var User $user */
        $user = Auth::user();

        $order = Order::whereHas('items', fn ($q) => $q->where('seller_id', $user->id))->findOrFail($orderId);

        $this->selectedOrderId = $order->id;
        $this->deliveryNote = '';
        $this->showDeliverModal = true;
    }

    public function closeDeliverModal(): void
    {
        $this->showDeliverModal = false;
    }

    /**
     * Mark order as delivered and attach credentials or delivery notes.
     */
    public function deliverOrder(): void
    {
        $this->validate([
            'deliveryNote' => ['required', 'string', 'max:1000'],
        ], [
            'deliveryNote.required' => 'Catatan atau data pengiriman akun/item wajib diisi.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if ($this->selectedOrderId === null) {
            return;
        }

        $order = Order::whereHas('items', fn ($q) => $q->where('seller_id', $user->id))->findOrFail($this->selectedOrderId);

        DB::transaction(function () use ($order, $user): void {
            $oldStatus = $order->status;
            $order->update([
                'status' => 'delivered',
                'delivered_at' => now(),
            ]);

            // Update item delivery note
            OrderItem::where('order_id', $order->id)
                ->where('seller_id', $user->id)
                ->update(['delivery_note' => $this->deliveryNote]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'from_status' => $oldStatus,
                'to_status' => 'delivered',
                'changed_by' => $user->id,
                'note' => 'Pesanan telah dikirimkan oleh penjual',
            ]);
        });

        $this->showDeliverModal = false;
        $this->deliveryNote = '';
        session()->flash('status', "Pesanan #{$order->order_number} berhasil ditandai sebagai terkirim!");
    }

    /**
     * Open Review Modal.
     */
    public function openReview(int $orderId): void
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

    public function closeReviewModal(): void
    {
        $this->showReviewModal = false;
    }

    /**
     * Submit review.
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
        session()->flash('status', "Ulasan untuk pesanan #{$order->order_number} berhasil disimpan!");
    }

    /**
     * Open Dispute Modal.
     */
    public function openDispute(int $orderId): void
    {
        /** @var User $user */
        $user = Auth::user();

        $order = Order::where('buyer_id', $user->id)->findOrFail($orderId);

        $this->selectedOrderId = $order->id;
        $this->disputeReason = 'Akun / item tidak sesuai deskripsi';
        $this->disputeMessage = '';
        $this->showDisputeModal = true;
    }

    public function closeDisputeModal(): void
    {
        $this->showDisputeModal = false;
    }

    /**
     * Submit Dispute / Complaint.
     */
    public function submitDispute(): void
    {
        $this->validate([
            'disputeReason' => ['required', 'string', 'max:255'],
            'disputeMessage' => ['required', 'string', 'max:1000'],
        ], [
            'disputeMessage.required' => 'Penjelasan kendala sengketa wajib diisi.',
        ]);

        /** @var User $user */
        $user = Auth::user();

        if ($this->selectedOrderId === null) {
            return;
        }

        $order = Order::where('buyer_id', $user->id)->findOrFail($this->selectedOrderId);

        DB::transaction(function () use ($order, $user): void {
            $oldStatus = $order->status;
            $order->update(['status' => 'disputed']);

            $dispute = Dispute::create([
                'order_id' => $order->id,
                'opened_by' => $user->id,
                'reason' => $this->disputeReason,
                'status' => 'open',
            ]);

            DisputeMessage::create([
                'dispute_id' => $dispute->id,
                'user_id' => $user->id,
                'message' => $this->disputeMessage,
            ]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'from_status' => $oldStatus,
                'to_status' => 'disputed',
                'changed_by' => $user->id,
                'note' => "Komplain dibuka: {$this->disputeReason}",
            ]);
        });

        $this->showDisputeModal = false;
        $this->showDetailModal = false;
        $this->disputeMessage = '';
        session()->flash('status', "Komplain untuk pesanan #{$order->order_number} berhasil diajukan. Tim admin RobStore akan segera menengahi.");
    }

    /**
     * Find order accessible to current user.
     */
    protected function findAccessibleOrder(int $orderId): ?Order
    {
        /** @var User $user */
        $user = Auth::user();

        return Order::with(['items.product', 'payment', 'statusLogs.changer', 'review', 'dispute.messages.user', 'buyer'])
            ->where(function ($query) use ($user): void {
                $query->where('buyer_id', $user->id)
                    ->orWhereHas('items', fn ($q) => $q->where('seller_id', $user->id));
            })
            ->find($orderId);
    }

    public function render(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $query = Order::with(['items.product', 'payment', 'review', 'dispute', 'buyer']);

        if ($this->type === 'sales') {
            $query->whereHas('items', fn ($q) => $q->where('seller_id', $user->id));
        } else {
            $query->where('buyer_id', $user->id);
        }

        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        if ($this->search !== '') {
            $search = trim($this->search);
            $query->where(function ($q) use ($search): void {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('items', fn ($itemQuery) => $itemQuery->where('product_title_snapshot', 'like', "%{$search}%"));
            });
        }

        if ($this->sortBy === 'oldest') {
            $query->oldest('created_at');
        } else {
            $query->latest('created_at');
        }

        $orders = $query->paginate(10);

        // Counts for tab badges
        $pendingPurchasesCount = Order::where('buyer_id', $user->id)->where('status', 'pending')->count();
        $pendingSalesCount = Order::whereHas('items', fn ($q) => $q->where('seller_id', $user->id))->whereIn('status', ['paid', 'pending'])->count();

        $selectedOrder = null;
        if ($this->selectedOrderId !== null) {
            $selectedOrder = $this->findAccessibleOrder($this->selectedOrderId);
        }

        return view('livewire.orders.index', [
            'user' => $user,
            'orders' => $orders,
            'pendingPurchasesCount' => $pendingPurchasesCount,
            'pendingSalesCount' => $pendingSalesCount,
            'selectedOrder' => $selectedOrder,
        ]);
    }
}
