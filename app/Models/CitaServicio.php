<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $cita_id
 * @property int $servicio_id
 * @property string $precio_referencial_momento
 * @property int $duracion_minutos_momento
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class CitaServicio extends Pivot
{
    public $incrementing = true;

    protected $table = 'cita_servicio';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'precio_referencial_momento' => 'decimal:2',
            'duracion_minutos_momento' => 'integer',
        ];
    }
}
