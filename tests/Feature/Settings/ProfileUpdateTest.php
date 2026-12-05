<?php

declare(strict_types=1);

use App\Enums\EstadoCita;
use App\Enums\UserRole;
use App\Livewire\Settings\Profile;
use App\Models\Barbero;
use App\Models\Servicio;
use App\Models\User;
use Livewire\Livewire;

test('profile page is displayed for authenticated user', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertOk();
});

test('profile information and booking preferences can be updated', function (): void {
    $user = User::factory()->create(['rol' => UserRole::Cliente]);
    $barbero = Barbero::factory()->create(['activo' => true]);
    $servicio = Servicio::factory()->create(['activo' => true]);

    $this->actingAs($user);

    Livewire::test(Profile::class)
        ->set('name', 'Cliente Actualizado')
        ->set('email', 'cliente.nuevo@example.com')
        ->set('telefono', '584129998877')
        ->set('barbero_favorito_id', $barbero->id)
        ->set('servicio_favorito_id', $servicio->id)
        ->call('updateProfileInformation')
        ->assertHasNoErrors();

    $user->refresh();

    expect($user->name)->toBe('Cliente Actualizado')
        ->and($user->email)->toBe('cliente.nuevo@example.com')
        ->and($user->telefono)->toBe('584129998877')
        ->and($user->barbero_favorito_id)->toBe($barbero->id)
        ->and($user->servicio_favorito_id)->toBe($servicio->id);
});

test('password settings page is displayed for authenticated user', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('user-password.edit'))
        ->assertOk();
});

test('appearance settings page is displayed for authenticated user', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('appearance.edit'))
        ->assertOk();
});

test('estado cita enum identifica estados activos correctamente', function (): void {
    expect(EstadoCita::PendienteConfirmacion->esActiva())->toBeTrue()
        ->and(EstadoCita::Confirmada->esActiva())->toBeTrue()
        ->and(EstadoCita::Completada->esActiva())->toBeFalse()
        ->and(EstadoCita::Cancelada->esActiva())->toBeFalse()
        ->and(EstadoCita::NoAsistio->esActiva())->toBeFalse();
});
