<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Servicio;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Servicio>
 */
class ServicioFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->randomElement([
                'Corte Clasico',
                'Corte Fade',
                'Arreglo de Barba',
                'Combo Corte y Barba',
            ]),
            'descripcion' => fake()->sentence(),
            'duracion_minutos' => fake()->randomElement([15, 30, 45, 60]),
            'precio_referencial' => fake()->randomFloat(2, 5, 25),
            'activo' => true,
        ];
    }
}
