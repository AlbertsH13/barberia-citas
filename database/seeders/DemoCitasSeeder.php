<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\EstadoCita;
use App\Models\Barbero;
use App\Models\Cita;
use App\Models\Servicio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class DemoCitasSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $barberos = Barbero::query()->orderBy('id')->get();

        if ($barberos->isEmpty()) {
            return;
        }

        $servicios = Servicio::query()
            ->whereIn('nombre', [
                'Corte Clasico',
                'Arreglo de Barba',
                'Combo Corte y Barba',
                'Corte Fade / Degradado',
            ])
            ->get()
            ->keyBy('nombre');

        if ($servicios->count() < 4) {
            return;
        }

        $hoy = now()->startOfDay();
        $manana = $hoy->copy()->addDay();
        $ayer = $hoy->copy()->subDay();

        $this->crearCita(
            codigo: 'DEMO-HOY-001',
            barbero: $barberos->get(0),
            fecha: $hoy->toDateString(),
            horaInicio: '10:00:00',
            horaFin: '10:30:00',
            clienteNombre: 'Carlos Demo',
            clienteTelefono: '34600000001',
            estado: EstadoCita::Confirmada,
            servicios: collect([$servicios->get('Corte Clasico')]),
        );

        $this->crearCita(
            codigo: 'DEMO-HOY-002',
            barbero: $barberos->get(1) ?? $barberos->get(0),
            fecha: $hoy->toDateString(),
            horaInicio: '12:00:00',
            horaFin: '13:00:00',
            clienteNombre: 'Laura Demo',
            clienteTelefono: '34600000002',
            estado: EstadoCita::PendienteConfirmacion,
            servicios: collect([$servicios->get('Combo Corte y Barba')]),
        );

        $this->crearCita(
            codigo: 'DEMO-MAN-001',
            barbero: $barberos->get(2) ?? $barberos->get(0),
            fecha: $manana->toDateString(),
            horaInicio: '16:00:00',
            horaFin: '16:30:00',
            clienteNombre: 'Miguel Demo',
            clienteTelefono: '34600000003',
            estado: EstadoCita::Confirmada,
            servicios: collect([$servicios->get('Arreglo de Barba')]),
        );

        $this->crearCita(
            codigo: 'DEMO-AYER-001',
            barbero: $barberos->get(1) ?? $barberos->get(0),
            fecha: $ayer->toDateString(),
            horaInicio: '11:00:00',
            horaFin: '11:45:00',
            clienteNombre: 'Ana Demo',
            clienteTelefono: '34600000004',
            estado: EstadoCita::Completada,
            servicios: collect([$servicios->get('Corte Fade / Degradado')]),
        );
    }

    /**
     * @param  Collection<int, Servicio|null>  $servicios
     */
    private function crearCita(
        string $codigo,
        ?Barbero $barbero,
        string $fecha,
        string $horaInicio,
        string $horaFin,
        string $clienteNombre,
        string $clienteTelefono,
        EstadoCita $estado,
        Collection $servicios,
    ): void {
        if (! $barbero instanceof Barbero) {
            return;
        }

        $serviciosValidos = $servicios->filter(
            fn (?Servicio $servicio): bool => $servicio instanceof Servicio,
        );

        if ($serviciosValidos->isEmpty()) {
            return;
        }

        $duracionTotal = (int) $serviciosValidos->sum('duracion_minutos');
        $totalReferencial = (float) $serviciosValidos->sum(
            fn (Servicio $servicio): float => (float) $servicio->precio_referencial,
        );

        $cita = Cita::query()->updateOrCreate(
            ['codigo_reserva' => $codigo],
            [
                'cliente_id' => null,
                'barbero_id' => $barbero->id,
                'cliente_nombre' => $clienteNombre,
                'cliente_telefono' => $clienteTelefono,
                'fecha' => $fecha,
                'hora_inicio' => $horaInicio,
                'hora_fin' => $horaFin,
                'duracion_total_minutos' => $duracionTotal,
                'total_referencial' => $totalReferencial,
                'estado' => $estado,
                'es_reserva_invitado' => true,
                'notas' => 'Cita de demostracion para vistas provisionales.',
            ],
        );

        $pivot = $serviciosValidos
            ->mapWithKeys(fn (Servicio $servicio): array => [
                $servicio->id => [
                    'precio_referencial_momento' => $servicio->precio_referencial,
                    'duracion_minutos_momento' => $servicio->duracion_minutos,
                ],
            ])
            ->all();

        $cita->servicios()->sync($pivot);
    }
}
