<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Barbero;
use App\Models\BloqueoHorario;
use App\Models\HorarioBarbero;
use Illuminate\Database\Seeder;

class HorariosBarberosSeeder extends Seeder
{
    public function run(): void
    {
        $barberos = Barbero::query()->orderBy('id')->get();

        foreach ($barberos as $barbero) {
            for ($dia = 0; $dia <= 6; $dia++) {
                $esDomingo = $dia === 0;
                $esSabado = $dia === 6;

                HorarioBarbero::query()->updateOrCreate(
                    [
                        'barbero_id' => $barbero->id,
                        'dia_semana' => $dia,
                    ],
                    [
                        'hora_inicio' => '09:00:00',
                        'hora_fin' => $esSabado ? '17:00:00' : ($esDomingo ? '13:00:00' : '19:00:00'),
                        'activo' => ! $esDomingo,
                    ],
                );
            }
        }

        $primerBarbero = $barberos->first();

        if ($primerBarbero !== null) {
            $inicioAlmuerzo = now()->addDay()->setTime(13, 0, 0);
            $finAlmuerzo = $inicioAlmuerzo->copy()->addHour();

            BloqueoHorario::query()->firstOrCreate(
                [
                    'barbero_id' => $primerBarbero->id,
                    'fecha_inicio' => $inicioAlmuerzo->format('Y-m-d H:i:s'),
                    'fecha_fin' => $finAlmuerzo->format('Y-m-d H:i:s'),
                ],
                [
                    'motivo' => 'Hora de almuerzo programada',
                ],
            );
        }
    }
}
