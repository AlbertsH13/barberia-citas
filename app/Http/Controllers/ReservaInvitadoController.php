<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Reservas\ConsultarDisponibilidadRequest;
use App\Models\Barbero;
use App\Models\HorarioBarbero;
use App\Models\Servicio;
use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class ReservaInvitadoController extends Controller
{
    public function create(): View
    {
        return view('reservas.crear', [
            'servicios' => Servicio::query()->activos()->orderBy('nombre')->get(),
            'barberos' => Barbero::query()->activos()->orderBy('nombre_artistico')->get(),
            'fechaMinima' => now()->toDateString(),
            'fechaSugerida' => now()->addDay()->toDateString(),
        ]);
    }

    public function horarios(ConsultarDisponibilidadRequest $request): View
    {
        $data = $request->validated();
        $servicioIds = array_map('intval', (array) ($data['servicio_ids'] ?? []));
        $barberoId = isset($data['barbero_id'])
            ? (int) $data['barbero_id']
            : null;
        $zonaHoraria = (string) config('barberia.zona_horaria', 'Europe/Madrid');
        $fecha = $this->parseFecha((string) $data['fecha'], $zonaHoraria);

        if ($fecha === null) {
            throw ValidationException::withMessages([
                'fecha' => 'La fecha seleccionada no es valida.',
            ]);
        }

        $servicios = Servicio::query()
            ->activos()
            ->whereIn('id', $servicioIds)
            ->orderBy('nombre')
            ->get();

        $barbero = $barberoId !== null
            ? Barbero::query()->activos()->findOrFail($barberoId)
            : null;

        $duracionTotal = (int) $servicios->sum('duracion_minutos');
        $totalReferencial = (float) $servicios->sum(
            fn (Servicio $servicio): float => (float) $servicio->precio_referencial,
        );

        $bloques = $this->generarBloquesProvisionales($fecha, $barberoId, $duracionTotal);

        /** @var Carbon $fechaLocalizada */
        $fechaLocalizada = $fecha->locale('es');

        return view('reservas.horarios', [
            'servicios' => $servicios,
            'barbero' => $barbero,
            'fecha' => $fecha,
            'fechaTexto' => $fechaLocalizada->isoFormat('dddd, D [de] MMMM [de] YYYY'),
            'duracionTotal' => $duracionTotal,
            'totalReferencial' => $totalReferencial,
            'bloques' => $bloques,
        ]);
    }

    public function demo(Request $request): View
    {
        $servicioIds = array_map('intval', (array) $request->query('servicio_ids', []));

        $servicios = $servicioIds !== []
            ? Servicio::query()->activos()->whereIn('id', $servicioIds)->orderBy('nombre')->get()
            : Servicio::query()->activos()->orderBy('nombre')->limit(2)->get();

        $totalReferencial = (float) $servicios->sum(
            fn (Servicio $servicio): float => (float) $servicio->precio_referencial,
        );

        $zonaHoraria = (string) config('barberia.zona_horaria', 'Europe/Madrid');
        $clienteNombre = (string) $request->query('cliente_nombre', 'Cliente Demo');
        $fecha = (string) $request->query('fecha', now($zonaHoraria)->addDay()->toDateString());
        $horaInicio = (string) $request->query('hora_inicio', '10:00');
        $codigo = 'BRB-DEMO2026';
        $fechaCarbon = $this->parseFecha($fecha, $zonaHoraria)
            ?? now($zonaHoraria)->addDay()->startOfDay();
        $fecha = $fechaCarbon->toDateString();

        /** @var Carbon $fechaLocalizada */
        $fechaLocalizada = $fechaCarbon->locale('es');
        $fechaTexto = $fechaLocalizada->isoFormat('dddd, D [de] MMMM [de] YYYY');

        $mensaje = sprintf(
            'Hola, soy %s. Quiero confirmar la cita %s para el %s a las %s. Servicios: %s. Total referencial: %.2f.',
            $clienteNombre,
            $codigo,
            $fecha,
            $horaInicio,
            $servicios->pluck('nombre')->implode(', '),
            $totalReferencial,
        );

        $whatsapp = preg_replace('/\D+/', '', (string) config('barberia.whatsapp_principal', ''));

        return view('reservas.demo', [
            'codigo' => $codigo,
            'clienteNombre' => $clienteNombre,
            'fecha' => $fecha,
            'fechaTexto' => $fechaTexto,
            'horaInicio' => $horaInicio,
            'servicios' => $servicios,
            'totalReferencial' => $totalReferencial,
            'whatsappUrl' => 'https://wa.me/'.($whatsapp ?? '').'?text='.rawurlencode($mensaje),
        ]);
    }

    private function parseFecha(string $fecha, string $zonaHoraria): ?Carbon
    {
        $zona = new DateTimeZone($zonaHoraria);
        $valor = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha, $zona);

        if ($valor === false) {
            return null;
        }

        $errores = DateTimeImmutable::getLastErrors();

        if ($errores !== false && ($errores['warning_count'] > 0 || $errores['error_count'] > 0)) {
            return null;
        }

        return Carbon::instance($valor);
    }

    /**
     * @return array<int, array{hora_inicio: string, hora_fin: string, barbero: string}>
     */
    private function generarBloquesProvisionales(Carbon $fecha, ?int $barberoId, int $duracionTotal): array
    {
        if ($duracionTotal <= 0) {
            return [];
        }

        $horarios = HorarioBarbero::query()
            ->with('barbero')
            ->where('dia_semana', $fecha->dayOfWeek)
            ->where('activo', true)
            ->when(
                $barberoId !== null,
                fn (Builder $query): Builder => $query->where('barbero_id', $barberoId),
            )
            ->orderBy('barbero_id')
            ->get();

        $bloques = [];
        $ahora = now();

        foreach ($horarios as $horario) {
            $inicio = $fecha->copy()->setTimeFromTimeString($horario->hora_inicio);
            $fin = $fecha->copy()->setTimeFromTimeString($horario->hora_fin);

            for (
                $cursor = $inicio;
                $cursor->copy()->addMinutes($duracionTotal)->lessThanOrEqualTo($fin);
                $cursor = $cursor->copy()->addMinutes(15)
            ) {
                if ($fecha->isToday() && $cursor->lessThan($ahora)) {
                    continue;
                }

                $clave = $cursor->format('H:i');

                if (isset($bloques[$clave])) {
                    continue;
                }

                $bloques[$clave] = [
                    'hora_inicio' => $clave,
                    'hora_fin' => $cursor->copy()->addMinutes($duracionTotal)->format('H:i'),
                    'barbero' => $horario->barbero->nombre_artistico,
                ];
            }
        }

        ksort($bloques);

        return array_values($bloques);
    }
}
