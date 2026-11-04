<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard - RobStore')]
class Dashboard extends Component
{
    public string $activeTab = 'overview';

    /**
     * Switch active dashboard tab.
     */
    public function setTab(string $tab): void
    {
        if (in_array($tab, ['overview', 'orders', 'profile'], true)) {
            $this->activeTab = $tab;
        }
    }

    public function render(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $wallet = DB::table('wallets')->where('user_id', $user->id)->first();
        $walletBalance = (float) ($wallet->balance ?? 0);
        $pendingBalance = (float) ($wallet->pending_balance ?? 0);

        $activeOrdersCount = DB::table('orders')
            ->where('buyer_id', $user->id)
            ->whereIn('status', ['pending', 'paid', 'delivered'])
            ->count();

        $completedOrdersCount = DB::table('orders')
            ->where('buyer_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $totalSpent = (float) DB::table('orders')
            ->where('buyer_id', $user->id)
            ->where('status', 'completed')
            ->sum('total');

        /** @var Collection<int, object> $recentOrders */
        $recentOrders = DB::table('orders')
            ->where('buyer_id', $user->id)
            ->latest('created_at')
            ->limit(5)
            ->get();

        /** @var Collection<int, object> $allOrders */
        $allOrders = DB::table('orders')
            ->where('buyer_id', $user->id)
            ->latest('created_at')
            ->limit(20)
            ->get();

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
            'walletBalance' => $walletBalance,
            'pendingBalance' => $pendingBalance,
            'activeOrdersCount' => $activeOrdersCount,
            'completedOrdersCount' => $completedOrdersCount,
            'totalSpent' => $totalSpent,
            'recentOrders' => $recentOrders,
            'allOrders' => $allOrders,
            'sellerProductsCount' => $sellerProductsCount,
            'sellerActiveProductsCount' => $sellerActiveProductsCount,
        ]);
    }
}
