<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Barbero;
use App\Models\HorarioBarbero;
use App\Models\Servicio;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $horarios = HorarioBarbero::query()
            ->where('activo', true)
            ->get();

        $dias = [
            1 => 'Lunes',
            2 => 'Martes',
            3 => 'Miercoles',
            4 => 'Jueves',
            5 => 'Viernes',
            6 => 'Sabado',
            0 => 'Domingo',
        ];

        $resumenHorarios = collect($dias)
            ->map(function (string $nombre, int $dia) use ($horarios): array {
                $horariosDia = $horarios->where('dia_semana', $dia);
                $apertura = $horariosDia->min('hora_inicio');
                $cierre = $horariosDia->max('hora_fin');

                return [
                    'dia' => $nombre,
                    'activo' => $horariosDia->isNotEmpty(),
                    'apertura' => is_string($apertura) ? substr($apertura, 0, 5) : null,
                    'cierre' => is_string($cierre) ? substr($cierre, 0, 5) : null,
                ];
            })
            ->values()
            ->all();

        return view('welcome', [
            'servicios' => Servicio::query()->activos()->orderBy('nombre')->get(),
            'barberos' => Barbero::query()->activos()->orderBy('nombre_artistico')->get(),
            'resumenHorarios' => $resumenHorarios,
        ]);
    }
}
