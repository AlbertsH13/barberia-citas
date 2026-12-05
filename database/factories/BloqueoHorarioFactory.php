<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Barbero;
use App\Models\BloqueoHorario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BloqueoHorario>
 */
class BloqueoHorarioFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = now()->addDays(2)->setTime(13, 0, 0);

        return [
            'barbero_id' => Barbero::factory(),
            'fecha_inicio' => $inicio,
            'fecha_fin' => $inicio->copy()->addHour(),
            'motivo' => 'Hora de almuerzo',
        ];
    }
}
