<?php

declare(strict_types=1);

namespace App\Enums;

enum EstadoCita: string
{
    case PendienteConfirmacion = 'pendiente_confirmacion';
    case Confirmada = 'confirmada';
    case Completada = 'completada';
    case Cancelada = 'cancelada';
    case NoAsistio = 'no_asistio';

    public function label(): string
    {
        return match ($this) {
            self::PendienteConfirmacion => 'Pendiente de confirmacion',
            self::Confirmada => 'Confirmada',
            self::Completada => 'Completada',
            self::Cancelada => 'Cancelada',
            self::NoAsistio => 'No asistio',
        };
    }

    public function esActiva(): bool
    {
        return match ($this) {
            self::PendienteConfirmacion, self::Confirmada => true,
            default => false,
        };
    }

    /**
     * @return list<self>
     */
    public static function activos(): array
    {
        return [
            self::PendienteConfirmacion,
            self::Confirmada,
        ];
    }

    /**
     * @return list<string>
     */
    public static function valoresActivos(): array
    {
        return [
            self::PendienteConfirmacion->value,
            self::Confirmada->value,
        ];
    }
}
