<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Barbero;
use App\Models\Servicio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsuariosBarberosSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@barberia.local'],
            [
                'name' => 'Administrador Barberia',
                'telefono' => '584120000001',
                'rol' => UserRole::Admin,
                'password' => Hash::make('Barberia2026!'),
                'email_verified_at' => now(),
            ],
        );

        $barberosData = [
            [
                'email' => 'carlos@barberia.local',
                'name' => 'Carlos Mendoza',
                'telefono' => '584141000001',
                'nombre_artistico' => 'Carlos "El Clasico"',
                'especialidad' => 'Corte clasico y tijera',
            ],
            [
                'email' => 'mateo@barberia.local',
                'name' => 'Mateo Rojas',
                'telefono' => '584141000002',
                'nombre_artistico' => 'Mateo "Fade" Rojas',
                'especialidad' => 'Degradados y diseno urbano',
            ],
            [
                'email' => 'luis@barberia.local',
                'name' => 'Luis Silva',
                'telefono' => '584141000003',
                'nombre_artistico' => 'Luis "Maestro" Silva',
                'especialidad' => 'Barba tradicional y navaja',
            ],
        ];

        $barberosCreados = [];

        foreach ($barberosData as $item) {
            $user = User::query()->updateOrCreate(
                ['email' => $item['email']],
                [
                    'name' => $item['name'],
                    'telefono' => $item['telefono'],
                    'rol' => UserRole::Barbero,
                    'password' => Hash::make('Barberia2026!'),
                    'email_verified_at' => now(),
                ],
            );

            $barberosCreados[$item['email']] = Barbero::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nombre_artistico' => $item['nombre_artistico'],
                    'especialidad' => $item['especialidad'],
                    'telefono_whatsapp' => $item['telefono'],
                    'activo' => true,
                ],
            );
        }

        $corteFade = Servicio::query()->where('nombre', 'Corte Fade / Degradado')->first();
        $comboCorteBarba = Servicio::query()->where('nombre', 'Combo Corte y Barba')->first();

        User::query()->updateOrCreate(
            ['email' => 'cliente@barberia.local'],
            [
                'name' => 'Juan Cliente Frecuente',
                'telefono' => '584122000001',
                'rol' => UserRole::Cliente,
                'barbero_favorito_id' => $barberosCreados['mateo@barberia.local']->id,
                'servicio_favorito_id' => $corteFade?->id,
                'password' => Hash::make('Cliente2026!'),
                'email_verified_at' => now(),
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'diego@barberia.local'],
            [
                'name' => 'Diego Perez',
                'telefono' => '584122000002',
                'rol' => UserRole::Cliente,
                'barbero_favorito_id' => $barberosCreados['carlos@barberia.local']->id,
                'servicio_favorito_id' => $comboCorteBarba?->id,
                'password' => Hash::make('Cliente2026!'),
                'email_verified_at' => now(),
            ],
        );
    }
}
