<?php

declare(strict_types=1);

use App\Enums\UserRole;
use App\Models\User;

test('registration screen can be rendered', function (): void {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register as cliente with optional phone', function (): void {
    $response = $this->post(route('register.store'), [
        'name' => 'Carlos Cliente',
        'email' => 'carlos.cliente@example.com',
        'telefono' => '584121234567',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    /** @var User $user */
    $user = User::query()->where('email', 'carlos.cliente@example.com')->firstOrFail();

    expect($user->rol)->toBe(UserRole::Cliente)
        ->and($user->telefono)->toBe('584121234567');

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});
