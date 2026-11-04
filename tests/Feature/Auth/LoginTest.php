<?php

use App\Livewire\Auth\Login;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using email', function () {
    $user = User::factory()->create([
        'email' => 'testuser@example.com',
        'password' => Hash::make('password123'),
    ]);

    Livewire::test(Login::class)
        ->set('login', 'testuser@example.com')
        ->set('password', 'password123')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('users can authenticate using username', function () {
    $user = User::factory()->create([
        'username' => 'testuser',
        'password' => Hash::make('password123'),
    ]);

    Livewire::test(Login::class)
        ->set('login', 'testuser')
        ->set('password', 'password123')
        ->call('authenticate')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
});

test('users cannot authenticate with invalid password', function () {
    $user = User::factory()->create([
        'email' => 'testuser@example.com',
        'password' => Hash::make('password123'),
    ]);

    Livewire::test(Login::class)
        ->set('login', 'testuser@example.com')
        ->set('password', 'wrongpassword')
        ->call('authenticate')
        ->assertHasErrors(['login']);

    $this->assertGuest();
});

test('suspended users cannot authenticate', function () {
    $user = User::factory()->suspended()->create([
        'email' => 'suspended@example.com',
        'password' => Hash::make('password123'),
    ]);

    Livewire::test(Login::class)
        ->set('login', 'suspended@example.com')
        ->set('password', 'password123')
        ->call('authenticate')
        ->assertHasErrors(['login']);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect(route('home'));
});
