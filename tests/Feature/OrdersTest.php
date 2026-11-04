<?php

use App\Livewire\Orders\Index;
use App\Models\Category;
use App\Models\Dispute;
use App\Models\Game;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Wallet;
use Livewire\Livewire;

test('guests are redirected from orders page to login', function () {
    $response = $this->get('/orders');

    $response->assertRedirect(route('login'));
});

test('authenticated users can render the orders page', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/orders');

    $response->assertStatus(200);
    $response->assertSee('Daftar Pesanan');
    $response->assertSee('Pesanan Saya');
});

test('orders page type and status filters can be updated', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertSet('type', 'purchases')
        ->assertSet('statusFilter', 'all')
        ->call('setType', 'sales')
        ->assertSet('type', 'sales')
        ->call('setStatusFilter', 'completed')
        ->assertSet('statusFilter', 'completed');
});

test('buyer can search orders by order number or title', function () {
    $buyer = User::factory()->create();
    $seller = User::factory()->create();
    $game = Game::create(['name' => 'Roblox', 'slug' => 'roblox']);
    $category = Category::create(['game_id' => $game->id, 'name' => 'Akun', 'slug' => 'akun-roblox']);
    $product = Product::create([
        'seller_id' => $seller->id,
        'category_id' => $category->id,
        'title' => 'Akun Blox Fruits Max Level',
        'slug' => 'akun-blox-fruits-max-level',
        'price' => 150000,
        'stock' => 1,
        'delivery_type' => 'manual',
        'status' => 'active',
    ]);

    $order = Order::create([
        'order_number' => 'ROB-987654',
        'buyer_id' => $buyer->id,
        'subtotal' => 150000,
        'admin_fee' => 3000,
        'total' => 153000,
        'status' => 'pending',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $product->id,
        'seller_id' => $seller->id,
        'product_title_snapshot' => $product->title,
        'price' => 150000,
        'quantity' => 1,
    ]);

    Livewire::actingAs($buyer)
        ->test(Index::class)
        ->set('search', 'ROB-987654')
        ->assertSee('ROB-987654')
        ->assertSee('Akun Blox Fruits Max Level');
});

test('buyer can cancel pending order', function () {
    $buyer = User::factory()->create();
    $order = Order::create([
        'order_number' => 'ROB-CANCEL-1',
        'buyer_id' => $buyer->id,
        'subtotal' => 50000,
        'admin_fee' => 1000,
        'total' => 51000,
        'status' => 'pending',
    ]);

    Livewire::actingAs($buyer)
        ->test(Index::class)
        ->call('cancelOrder', $order->id)
        ->assertHasNoErrors();

    $order->refresh();
    expect($order->status)->toBe('cancelled');

    $this->assertDatabaseHas('order_status_logs', [
        'order_id' => $order->id,
        'from_status' => 'pending',
        'to_status' => 'cancelled',
    ]);
});

test('buyer can complete order and release escrow funds to seller', function () {
    $buyer = User::factory()->create();
    $seller = User::factory()->create();

    $order = Order::create([
        'order_number' => 'ROB-COMP-1',
        'buyer_id' => $buyer->id,
        'subtotal' => 100000,
        'admin_fee' => 2000,
        'total' => 102000,
        'status' => 'delivered',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => null,
        'seller_id' => $seller->id,
        'product_title_snapshot' => '1000 Robux Fast',
        'price' => 100000,
        'quantity' => 1,
    ]);

    Livewire::actingAs($buyer)
        ->test(Index::class)
        ->call('completeOrder', $order->id)
        ->assertHasNoErrors();

    $order->refresh();
    expect($order->status)->toBe('completed');
    expect($order->completed_at)->not->toBeNull();

    $sellerWallet = Wallet::where('user_id', $seller->id)->first();
    expect($sellerWallet)->not->toBeNull();
    expect((float) $sellerWallet->balance)->toBe(100000.0);

    $this->assertDatabaseHas('wallet_transactions', [
        'wallet_id' => $sellerWallet->id,
        'order_id' => $order->id,
        'type' => 'release',
        'amount' => 100000,
    ]);
});

test('seller can deliver order with credentials note', function () {
    $buyer = User::factory()->create();
    $seller = User::factory()->create(['role' => 'seller']);

    $order = Order::create([
        'order_number' => 'ROB-DELIV-1',
        'buyer_id' => $buyer->id,
        'subtotal' => 75000,
        'admin_fee' => 1500,
        'total' => 76500,
        'status' => 'paid',
    ]);

    $item = OrderItem::create([
        'order_id' => $order->id,
        'product_id' => null,
        'seller_id' => $seller->id,
        'product_title_snapshot' => 'Akun Steam GTA V',
        'price' => 75000,
        'quantity' => 1,
    ]);

    Livewire::actingAs($seller)
        ->test(Index::class)
        ->call('openDeliverModal', $order->id)
        ->assertSet('selectedOrderId', $order->id)
        ->assertSet('showDeliverModal', true)
        ->set('deliveryNote', 'User: steamuser / Pass: steampass123')
        ->call('deliverOrder')
        ->assertHasNoErrors()
        ->assertSet('showDeliverModal', false);

    $order->refresh();
    expect($order->status)->toBe('delivered');
    expect($order->delivered_at)->not->toBeNull();

    $item->refresh();
    expect($item->delivery_note)->toBe('User: steamuser / Pass: steampass123');
});

test('buyer can submit review for completed order', function () {
    $buyer = User::factory()->create();
    $seller = User::factory()->create();

    $order = Order::create([
        'order_number' => 'ROB-REV-1',
        'buyer_id' => $buyer->id,
        'subtotal' => 60000,
        'admin_fee' => 1000,
        'total' => 61000,
        'status' => 'completed',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => null,
        'seller_id' => $seller->id,
        'product_title_snapshot' => 'Diamond MLBB 1000',
        'price' => 60000,
        'quantity' => 1,
    ]);

    Livewire::actingAs($buyer)
        ->test(Index::class)
        ->call('openReview', $order->id)
        ->assertSet('selectedOrderId', $order->id)
        ->assertSet('showReviewModal', true)
        ->set('reviewRating', 5)
        ->set('reviewComment', 'Pengiriman sangat cepat, seller ramah!')
        ->call('submitReview')
        ->assertHasNoErrors()
        ->assertSet('showReviewModal', false);

    $this->assertDatabaseHas('reviews', [
        'order_id' => $order->id,
        'buyer_id' => $buyer->id,
        'rating' => 5,
        'comment' => 'Pengiriman sangat cepat, seller ramah!',
    ]);
});

test('buyer can submit dispute for an order', function () {
    $buyer = User::factory()->create();
    $seller = User::factory()->create();

    $order = Order::create([
        'order_number' => 'ROB-DISP-1',
        'buyer_id' => $buyer->id,
        'subtotal' => 120000,
        'admin_fee' => 2000,
        'total' => 122000,
        'status' => 'delivered',
    ]);

    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => null,
        'seller_id' => $seller->id,
        'product_title_snapshot' => 'Akun Genshin AR 60',
        'price' => 120000,
        'quantity' => 1,
    ]);

    Livewire::actingAs($buyer)
        ->test(Index::class)
        ->call('openDispute', $order->id)
        ->assertSet('selectedOrderId', $order->id)
        ->assertSet('showDisputeModal', true)
        ->set('disputeReason', 'Akun tidak bisa login (sandi salah)')
        ->set('disputeMessage', 'Password salah ketika saya coba login ke email dan game.')
        ->call('submitDispute')
        ->assertHasNoErrors()
        ->assertSet('showDisputeModal', false);

    $order->refresh();
    expect($order->status)->toBe('disputed');

    $dispute = Dispute::where('order_id', $order->id)->first();
    expect($dispute)->not->toBeNull();
    expect($dispute->reason)->toBe('Akun tidak bisa login (sandi salah)');
    expect($dispute->status)->toBe('open');

    $this->assertDatabaseHas('dispute_messages', [
        'dispute_id' => $dispute->id,
        'user_id' => $buyer->id,
        'message' => 'Password salah ketika saya coba login ke email dan game.',
    ]);
});
