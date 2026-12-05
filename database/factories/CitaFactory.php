<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\EstadoCita;
use App\Models\Barbero;
use App\Models\Cita;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Cita>
 */
class CitaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'codigo_reserva' => 'BRB-'.Str::upper(Str::random(8)),
            'cliente_id' => null,
            'barbero_id' => Barbero::factory(),
            'cliente_nombre' => fake()->name(),
            'cliente_telefono' => '58412'.fake()->numerify('#######'),
            'fecha' => now()->addDay()->toDateString(),
            'hora_inicio' => '10:00:00',
            'hora_fin' => '10:30:00',
            'duracion_total_minutos' => 30,
            'total_referencial' => 12.00,
            'estado' => EstadoCita::PendienteConfirmacion,
            'es_reserva_invitado' => true,
            'notas' => null,
        ];
    }
}
