<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\HorarioBarberoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $barbero_id
 * @property int $dia_semana
 * @property string $hora_inicio
 * @property string $hora_fin
 * @property bool $activo
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Barbero $barbero
 */
#[Fillable([
    'barbero_id',
    'dia_semana',
    'hora_inicio',
    'hora_fin',
    'activo',
])]
class HorarioBarbero extends Model
{
    /** @use HasFactory<HorarioBarberoFactory> */
    use HasFactory;

    protected $table = 'horarios_barberos';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dia_semana' => 'integer',
            'activo' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Barbero, $this>
     */
    public function barbero(): BelongsTo
    {
        return $this->belongsTo(Barbero::class, 'barbero_id');
    }

    public function nombreDia(): string
    {
        return match ($this->dia_semana) {
            0 => 'Domingo',
            1 => 'Lunes',
            2 => 'Martes',
            3 => 'Miercoles',
            4 => 'Jueves',
            5 => 'Viernes',
            6 => 'Sabado',
            default => 'Desconocido',
        };
    }
}
