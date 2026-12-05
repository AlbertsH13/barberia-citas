<?php

declare(strict_types=1);

use App\Models\Cita;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoCitasSeeder;

test('el seeder demo crea citas de ejemplo y es idempotente', function (): void {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DemoCitasSeeder::class);
    $this->seed(DemoCitasSeeder::class);

    $cita = Cita::query()->where('codigo_reserva', 'DEMO-HOY-001')->firstOrFail();

    expect(Cita::query()->count())->toBe(4)
        ->and(Cita::query()->where('codigo_reserva', 'DEMO-HOY-001')->count())->toBe(1)
        ->and($cita->servicios)->toHaveCount(1);
});
