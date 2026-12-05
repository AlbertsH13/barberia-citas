<?php

declare(strict_types=1);

use App\Enums\EstadoCita;
use App\Enums\UserRole;

test('user role enum expone etiquetas legibles', function (): void {
    expect(UserRole::Admin->label())->toBe('Administrador')
        ->and(UserRole::Barbero->label())->toBe('Barbero')
        ->and(UserRole::Cliente->label())->toBe('Cliente');
});

test('estado cita enum expone valores activos esperados', function (): void {
    expect(EstadoCita::valoresActivos())->toBe([
        'pendiente_confirmacion',
        'confirmada',
    ]);
});
