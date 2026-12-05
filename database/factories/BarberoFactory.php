<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Barbero;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Barbero>
 */
class BarberoFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'nombre_artistico' => fake()->firstNameMale().' Barber',
            'especialidad' => fake()->randomElement([
                'Corte clasico y tijera',
                'Fade y degradado urbano',
                'Barba y toalla caliente',
            ]),
            'telefono_whatsapp' => '58414'.fake()->numerify('#######'),
            'activo' => true,
        ];
    }

    public function inactivo(): static
    {
        return $this->state(fn (array $attributes): array => [
            'activo' => false,
        ]);
    }
}
