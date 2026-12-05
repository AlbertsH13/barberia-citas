<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EstadoCita;
use Database\Factories\CitaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $codigo_reserva
 * @property int|null $cliente_id
 * @property int $barbero_id
 * @property string $cliente_nombre
 * @property string $cliente_telefono
 * @property Carbon $fecha
 * @property string $hora_inicio
 * @property string $hora_fin
 * @property int $duracion_total_minutos
 * @property string $total_referencial
 * @property EstadoCita $estado
 * @property bool $es_reserva_invitado
 * @property string|null $notas
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User|null $cliente
 * @property-read Barbero $barbero
 * @property-read Collection<int, Servicio> $servicios
 */
#[Fillable([
    'codigo_reserva',
    'cliente_id',
    'barbero_id',
    'cliente_nombre',
    'cliente_telefono',
    'fecha',
    'hora_inicio',
    'hora_fin',
    'duracion_total_minutos',
    'total_referencial',
    'estado',
    'es_reserva_invitado',
    'notas',
])]
class Cita extends Model
{
    /** @use HasFactory<CitaFactory> */
    use HasFactory;

    protected $table = 'citas';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'duracion_total_minutos' => 'integer',
            'total_referencial' => 'decimal:2',
            'estado' => EstadoCita::class,
            'es_reserva_invitado' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    /**
     * @return BelongsTo<Barbero, $this>
     */
    public function barbero(): BelongsTo
    {
        return $this->belongsTo(Barbero::class, 'barbero_id');
    }

    /**
     * @return BelongsToMany<Servicio, $this, CitaServicio>
     */
    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(Servicio::class, 'cita_servicio', 'cita_id', 'servicio_id')
            ->using(CitaServicio::class)
            ->withPivot(['precio_referencial_momento', 'duracion_minutos_momento'])
            ->withTimestamps();
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActivas(Builder $query): Builder
    {
        return $query->whereIn('estado', EstadoCita::valoresActivos());
    }
}
