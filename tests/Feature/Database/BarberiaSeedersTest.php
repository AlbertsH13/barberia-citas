<?php

declare(strict_types=1);

use App\Enums\EstadoCita;
use App\Enums\UserRole;
use App\Models\Barbero;
use App\Models\BloqueoHorario;
use App\Models\Cita;
use App\Models\HorarioBarbero;
use App\Models\Servicio;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Schema;

test('esquema migrado contiene las siete tablas obligatorias del dominio', function (): void {
    $tablas = [
        'users',
        'barberos',
        'horarios_barberos',
        'bloqueos_horarios',
        'servicios',
        'citas',
        'cita_servicio',
    ];

    foreach ($tablas as $tabla) {
        expect(Schema::hasTable($tabla))->toBeTrue();
    }

    expect(Schema::hasTable('teams'))->toBeFalse()
        ->and(Schema::hasTable('passkeys'))->toBeFalse();
});

test('database seeder puebla los catalogos y es idempotente', function (): void {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(Servicio::query()->count())->toBe(6)
        ->and(User::query()->where('rol', UserRole::Admin)->count())->toBe(1)
        ->and(User::query()->where('rol', UserRole::Barbero)->count())->toBe(3)
        ->and(User::query()->where('rol', UserRole::Cliente)->count())->toBe(2)
        ->and(Barbero::query()->count())->toBe(3)
        ->and(HorarioBarbero::query()->count())->toBe(21)
        ->and(BloqueoHorario::query()->count())->toBe(1);

    /** @var User $cliente */
    $cliente = User::query()->where('email', 'cliente@barberia.local')->firstOrFail();

    expect($cliente->barberoFavorito)->not->toBeNull()
        ->and($cliente->servicioFavorito)->not->toBeNull();
});

test('modelo cita soporta relacion muchos a muchos con servicios y scope activas', function (): void {
    $barbero = Barbero::factory()->create();
    $servicio = Servicio::factory()->create([
        'duracion_minutos' => 30,
        'precio_referencial' => '12.50',
    ]);

    $citaActiva = Cita::factory()->create([
        'barbero_id' => $barbero->id,
        'estado' => EstadoCita::PendienteConfirmacion,
    ]);

    $citaActiva->servicios()->attach($servicio->id, [
        'precio_referencial_momento' => '12.50',
        'duracion_minutos_momento' => 30,
    ]);

    Cita::factory()->create([
        'barbero_id' => $barbero->id,
        'estado' => EstadoCita::Cancelada,
    ]);

    expect(Cita::query()->activas()->count())->toBe(1)
        ->and($citaActiva->servicios)->toHaveCount(1)
        ->and((int) $citaActiva->servicios->first()->pivot->duracion_minutos_momento)->toBe(30);
});
