<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\BarberoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string $nombre_artistico
 * @property string|null $especialidad
 * @property string $telefono_whatsapp
 * @property bool $activo
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User|null $user
 * @property-read Collection<int, HorarioBarbero> $horarios
 * @property-read Collection<int, BloqueoHorario> $bloqueos
 * @property-read Collection<int, Cita> $citas
 */
#[Fillable([
    'user_id',
    'nombre_artistico',
    'especialidad',
    'telefono_whatsapp',
    'activo',
])]
class Barbero extends Model
{
    /** @use HasFactory<BarberoFactory> */
    use HasFactory;

    protected $table = 'barberos';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * @return HasMany<HorarioBarbero, $this>
     */
    public function horarios(): HasMany
    {
        return $this->hasMany(HorarioBarbero::class, 'barbero_id');
    }

    /**
     * @return HasMany<BloqueoHorario, $this>
     */
    public function bloqueos(): HasMany
    {
        return $this->hasMany(BloqueoHorario::class, 'barbero_id');
    }

    /**
     * @return HasMany<Cita, $this>
     */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'barbero_id');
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
