<?php

use App\Livewire\Dashboard;
use App\Models\User;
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
        ->call('setTab', 'profile')
        ->assertSet('activeTab', 'profile')
        ->call('setTab', 'invalid_tab')
        ->assertSet('activeTab', 'profile');
});
