<?php

use App\Models\AccountDetail;
use App\Models\Category;
use App\Models\Dispute;
use App\Models\DisputeMessage;
use App\Models\Game;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\User;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use App\Models\Withdrawal;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

test('game relationships are properly configured', function () {
    $game = new Game;
    expect($game->categories())->toBeInstanceOf(HasMany::class);
    expect($game->products())->toBeInstanceOf(HasMany::class);
});

test('category relationships are properly configured', function () {
    $category = new Category;
    expect($category->game())->toBeInstanceOf(BelongsTo::class);
    expect($category->products())->toBeInstanceOf(HasMany::class);
});

test('product relationships are properly configured', function () {
    $product = new Product;
    expect($product->seller())->toBeInstanceOf(BelongsTo::class);
    expect($product->game())->toBeInstanceOf(BelongsTo::class);
    expect($product->category())->toBeInstanceOf(BelongsTo::class);
    expect($product->images())->toBeInstanceOf(HasMany::class);
    expect($product->accountDetail())->toBeInstanceOf(HasOne::class);
    expect($product->orderItems())->toBeInstanceOf(HasMany::class);
});

test('product image and account detail relationships are properly configured', function () {
    $image = new ProductImage;
    expect($image->product())->toBeInstanceOf(BelongsTo::class);

    $detail = new AccountDetail;
    expect($detail->product())->toBeInstanceOf(BelongsTo::class);
});

test('order relationships are properly configured', function () {
    $order = new Order;
    expect($order->buyer())->toBeInstanceOf(BelongsTo::class);
    expect($order->items())->toBeInstanceOf(HasMany::class);
    expect($order->payment())->toBeInstanceOf(HasOne::class);
    expect($order->statusLogs())->toBeInstanceOf(HasMany::class);
    expect($order->review())->toBeInstanceOf(HasOne::class);
    expect($order->dispute())->toBeInstanceOf(HasOne::class);
    expect($order->walletTransactions())->toBeInstanceOf(HasMany::class);
});

test('order item, payment, and order status log relationships are properly configured', function () {
    $item = new OrderItem;
    expect($item->order())->toBeInstanceOf(BelongsTo::class);
    expect($item->product())->toBeInstanceOf(BelongsTo::class);
    expect($item->seller())->toBeInstanceOf(BelongsTo::class);

    $payment = new Payment;
    expect($payment->order())->toBeInstanceOf(BelongsTo::class);

    $log = new OrderStatusLog;
    expect($log->order())->toBeInstanceOf(BelongsTo::class);
    expect($log->changer())->toBeInstanceOf(BelongsTo::class);
});

test('review relationships are properly configured', function () {
    $review = new Review;
    expect($review->order())->toBeInstanceOf(BelongsTo::class);
    expect($review->buyer())->toBeInstanceOf(BelongsTo::class);
    expect($review->seller())->toBeInstanceOf(BelongsTo::class);
});

test('wallet and wallet transaction relationships are properly configured', function () {
    $wallet = new Wallet;
    expect($wallet->user())->toBeInstanceOf(BelongsTo::class);
    expect($wallet->transactions())->toBeInstanceOf(HasMany::class);

    $transaction = new WalletTransaction;
    expect($transaction->wallet())->toBeInstanceOf(BelongsTo::class);
    expect($transaction->order())->toBeInstanceOf(BelongsTo::class);
});

test('withdrawal relationships are properly configured', function () {
    $withdrawal = new Withdrawal;
    expect($withdrawal->user())->toBeInstanceOf(BelongsTo::class);
    expect($withdrawal->processor())->toBeInstanceOf(BelongsTo::class);
});

test('dispute and dispute message relationships are properly configured', function () {
    $dispute = new Dispute;
    expect($dispute->order())->toBeInstanceOf(BelongsTo::class);
    expect($dispute->opener())->toBeInstanceOf(BelongsTo::class);
    expect($dispute->resolver())->toBeInstanceOf(BelongsTo::class);
    expect($dispute->messages())->toBeInstanceOf(HasMany::class);

    $message = new DisputeMessage;
    expect($message->dispute())->toBeInstanceOf(BelongsTo::class);
    expect($message->user())->toBeInstanceOf(BelongsTo::class);
});

test('user relationships are properly configured', function () {
    $user = new User;
    expect($user->products())->toBeInstanceOf(HasMany::class);
    expect($user->orders())->toBeInstanceOf(HasMany::class);
    expect($user->soldOrderItems())->toBeInstanceOf(HasMany::class);
    expect($user->wallet())->toBeInstanceOf(HasOne::class);
    expect($user->withdrawals())->toBeInstanceOf(HasMany::class);
    expect($user->processedWithdrawals())->toBeInstanceOf(HasMany::class);
    expect($user->reviewsGiven())->toBeInstanceOf(HasMany::class);
    expect($user->reviewsReceived())->toBeInstanceOf(HasMany::class);
    expect($user->openedDisputes())->toBeInstanceOf(HasMany::class);
    expect($user->resolvedDisputes())->toBeInstanceOf(HasMany::class);
    expect($user->disputeMessages())->toBeInstanceOf(HasMany::class);
    expect($user->orderStatusLogs())->toBeInstanceOf(HasMany::class);
});
