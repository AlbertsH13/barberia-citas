<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Barbero;
use App\Models\HorarioBarbero;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HorarioBarbero>
 */
class HorarioBarberoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'barbero_id' => Barbero::factory(),
            'dia_semana' => fake()->numberBetween(1, 6),
            'hora_inicio' => '09:00:00',
            'hora_fin' => '18:00:00',
            'activo' => true,
        ];
    }
}
