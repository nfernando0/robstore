<?php

use App\Livewire\Dashboard;
use App\Models\Order;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

test('guests are redirected from dashboard to login', function () {
    $response = $this->get('/dashboard');

    $response->assertRedirect(route('login'));
});

test('authenticated users can render the dashboard', function () {
    $user = User::factory()->create([
        'name' => 'Gamer User',
        'username' => 'gameruser',
    ]);

    $response = $this->actingAs($user)->get('/dashboard');

    $response->assertStatus(200);
    $response->assertSee('Gamer User');
    $response->assertSee('@gameruser');
    $response->assertSee('Saldo Dompet');
});

test('dashboard tab can be switched', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->assertSet('activeTab', 'overview')
        ->call('setTab', 'orders')
        ->assertSet('activeTab', 'orders')
        ->call('setTab', 'wallet')
        ->assertSet('activeTab', 'wallet')
        ->call('setTab', 'profile')
        ->assertSet('activeTab', 'profile')
        ->call('setTab', 'invalid_tab')
        ->assertSet('activeTab', 'profile');
});

test('user can top up wallet balance', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->set('topUpAmount', 100000)
        ->call('processTopUp')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('wallets', [
        'user_id' => $user->id,
        'balance' => 100000,
    ]);

    $this->assertDatabaseHas('wallet_transactions', [
        'type' => 'credit',
        'amount' => 100000,
    ]);
});

test('user can request withdrawal when balance is sufficient', function () {
    $user = User::factory()->create();
    $wallet = Wallet::create([
        'user_id' => $user->id,
        'balance' => 150000,
        'pending_balance' => 0,
    ]);

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->set('withdrawalAmount', 50000)
        ->set('withdrawalBankName', 'BCA')
        ->set('withdrawalAccountNumber', '1234567890')
        ->set('withdrawalAccountHolder', 'Nando Test')
        ->call('processWithdrawal')
        ->assertHasNoErrors();

    $wallet->refresh();
    expect((float) $wallet->balance)->toBe(100000.0);

    $this->assertDatabaseHas('withdrawals', [
        'user_id' => $user->id,
        'amount' => 50000,
        'bank_name' => 'BCA',
        'account_number' => '1234567890',
        'account_holder' => 'Nando Test',
        'status' => 'pending',
    ]);
});

test('user can update profile information', function () {
    $user = User::factory()->create([
        'name' => 'Old Name',
        'username' => 'olduser',
        'phone' => '0811111111',
    ]);

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->set('profileName', 'New Name')
        ->set('profileUsername', 'newuser')
        ->set('profilePhone', '0899999999')
        ->call('updateProfile')
        ->assertHasNoErrors();

    $user->refresh();
    expect($user->name)->toBe('New Name');
    expect($user->username)->toBe('newuser');
    expect($user->phone)->toBe('0899999999');
});

test('user can update password with valid current password', function () {
    $user = User::factory()->create([
        'password' => Hash::make('oldpassword123'),
    ]);

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->set('currentPassword', 'oldpassword123')
        ->set('newPassword', 'newpassword123')
        ->set('newPasswordConfirmation', 'newpassword123')
        ->call('updatePassword')
        ->assertHasNoErrors();

    $user->refresh();
    expect(Hash::check('newpassword123', $user->password))->toBeTrue();
});

test('buyer can cancel pending order', function () {
    $user = User::factory()->create();
    $order = Order::create([
        'order_number' => 'ROB-1001',
        'buyer_id' => $user->id,
        'subtotal' => 50000,
        'admin_fee' => 2000,
        'total' => 52000,
        'status' => 'pending',
    ]);

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->call('cancelOrder', $order->id)
        ->assertHasNoErrors();

    $order->refresh();
    expect($order->status)->toBe('cancelled');
});

test('user can toggle seller verification', function () {
    $user = User::factory()->create([
        'role' => 'buyer',
        'is_verified_seller' => false,
    ]);

    Livewire::actingAs($user)
        ->test(Dashboard::class)
        ->call('toggleSellerVerification')
        ->assertHasNoErrors();

    $user->refresh();
    expect($user->role)->toBe('seller');
    expect($user->is_verified_seller)->toBeTrue();
});
