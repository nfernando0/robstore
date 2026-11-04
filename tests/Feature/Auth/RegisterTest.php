<?php

use App\Livewire\Auth\Register;
use App\Models\User;
use Livewire\Livewire;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    Livewire::test(Register::class)
        ->set('name', 'Nando Test')
        ->set('username', 'nandotest')
        ->set('email', 'nando@example.com')
        ->set('phone', '081234567890')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    $this->assertAuthenticated();

    $this->assertDatabaseHas('users', [
        'name' => 'Nando Test',
        'username' => 'nandotest',
        'email' => 'nando@example.com',
        'phone' => '081234567890',
        'role' => 'buyer',
        'status' => 'active',
    ]);
});

test('registration validates duplicate email and username', function () {
    User::factory()->create([
        'username' => 'nandotest',
        'email' => 'nando@example.com',
    ]);

    Livewire::test(Register::class)
        ->set('name', 'Other User')
        ->set('username', 'nandotest')
        ->set('email', 'nando@example.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'password123')
        ->call('register')
        ->assertHasErrors(['username', 'email']);

    $this->assertGuest();
});

test('registration validates password confirmation', function () {
    Livewire::test(Register::class)
        ->set('name', 'Nando Test')
        ->set('username', 'nandotest')
        ->set('email', 'nando@example.com')
        ->set('password', 'password123')
        ->set('password_confirmation', 'differentpassword')
        ->call('register')
        ->assertHasErrors(['password']);

    $this->assertGuest();
});
