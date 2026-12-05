<?php

declare(strict_types=1);

use App\Models\Servicio;
use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

function fechaHabilProxima(): string
{
    $fecha = now()->addDay();

    while ($fecha->dayOfWeek === 0) {
        $fecha = $fecha->addDay();
    }

    return $fecha->toDateString();
}

test('la landing muestra servicios y barberos reales', function (): void {
    $this->get('/')
        ->assertOk()
        ->assertSee('Corte Clasico')
        ->assertSee('Corte clasico y tijera');
});

test('el paso uno de reserva carga el catalogo y la seleccion de barbero', function (): void {
    $this->get('/reservar')
        ->assertOk()
        ->assertSee('Corte Clasico')
        ->assertSee('Cualquier barbero disponible');
});

test('el paso dos genera bloques referenciales para una fecha habil', function (): void {
    $servicio = Servicio::query()->where('nombre', 'Corte Clasico')->firstOrFail();
    $fecha = fechaHabilProxima();

    $this->get(route('reservas.horarios', [
        'servicio_ids' => [$servicio->id],
        'fecha' => $fecha,
    ]))
        ->assertOk()
        ->assertSee('Horarios referenciales')
        ->assertSee('09:00');
});

test('el paso dos rechaza fechas pasadas', function (): void {
    $servicio = Servicio::query()->where('nombre', 'Corte Clasico')->firstOrFail();

    $this->get(route('reservas.horarios', [
        'servicio_ids' => [$servicio->id],
        'fecha' => now()->subDay()->toDateString(),
    ]))->assertSessionHasErrors('fecha');
});

test('la confirmacion provisional muestra el codigo y los datos del cliente', function (): void {
    $this->get(route('reservas.demo', [
        'cliente_nombre' => 'Carlos Perez',
        'fecha' => fechaHabilProxima(),
        'hora_inicio' => '10:00',
    ]))
        ->assertOk()
        ->assertSee('BRB-DEMO2026')
        ->assertSee('Carlos Perez');
});

test('la confirmacion provisional tolera una fecha invalida', function (): void {
    $this->get(route('reservas.demo', [
        'fecha' => 'invalida',
    ]))
        ->assertOk()
        ->assertSee('BRB-DEMO2026')
        ->assertDontSee('invalida');
});
