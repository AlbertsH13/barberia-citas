<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Servicio;
use Illuminate\Database\Seeder;

class ServiciosSeeder extends Seeder
{
    public function run(): void
    {
        $servicios = [
            [
                'nombre' => 'Corte Clasico',
                'descripcion' => 'Corte tradicional a tijera y maquina con lavado rapido y acabado natural.',
                'duracion_minutos' => 30,
                'precio_referencial' => '10.00',
                'activo' => true,
            ],
            [
                'nombre' => 'Corte Fade / Degradado',
                'descripcion' => 'Degradado de precision (low, mid o high fade) con perfilado de contornos.',
                'duracion_minutos' => 45,
                'precio_referencial' => '14.00',
                'activo' => true,
            ],
            [
                'nombre' => 'Arreglo de Barba',
                'descripcion' => 'Perfilado con navaja, rebaje uniforme y aplicacion de balsamo hidratante.',
                'duracion_minutos' => 30,
                'precio_referencial' => '8.00',
                'activo' => true,
            ],
            [
                'nombre' => 'Perfilado de Cejas',
                'descripcion' => 'Limpieza y diseno masculino natural con navaja y tijera de precision.',
                'duracion_minutos' => 15,
                'precio_referencial' => '4.00',
                'activo' => true,
            ],
            [
                'nombre' => 'Combo Corte y Barba',
                'descripcion' => 'Servicio completo de corte personalizado mas perfilado y cuidado integral de barba.',
                'duracion_minutos' => 60,
                'precio_referencial' => '18.00',
                'activo' => true,
            ],
            [
                'nombre' => 'Ritual Barba Toalla Caliente',
                'descripcion' => 'Vaporizacion con toalla caliente, aceites esenciales, navaja clasica y locion calmante.',
                'duracion_minutos' => 45,
                'precio_referencial' => '15.00',
                'activo' => true,
            ],
        ];

        foreach ($servicios as $servicio) {
            Servicio::query()->updateOrCreate(
                ['nombre' => $servicio['nombre']],
                $servicio,
            );
        }
    }
}
