<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\ServicioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $nombre
 * @property string|null $descripcion
 * @property int $duracion_minutos
 * @property string $precio_referencial
 * @property bool $activo
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, Cita> $citas
 */
#[Fillable([
    'nombre',
    'descripcion',
    'duracion_minutos',
    'precio_referencial',
    'activo',
])]
class Servicio extends Model
{
    /** @use HasFactory<ServicioFactory> */
    use HasFactory;

    protected $table = 'servicios';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'duracion_minutos' => 'integer',
            'precio_referencial' => 'decimal:2',
            'activo' => 'boolean',
        ];
    }

    /**
     * @return BelongsToMany<Cita, $this, CitaServicio>
     */
    public function citas(): BelongsToMany
    {
        return $this->belongsToMany(Cita::class, 'cita_servicio', 'servicio_id', 'cita_id')
            ->using(CitaServicio::class)
            ->withPivot(['precio_referencial_momento', 'duracion_minutos_momento'])
            ->withTimestamps();
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('activo', true);
    }
}
