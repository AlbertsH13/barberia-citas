<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\BloqueoHorarioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $barbero_id
 * @property Carbon $fecha_inicio
 * @property Carbon $fecha_fin
 * @property string|null $motivo
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Barbero $barbero
 */
#[Fillable([
    'barbero_id',
    'fecha_inicio',
    'fecha_fin',
    'motivo',
])]
class BloqueoHorario extends Model
{
    /** @use HasFactory<BloqueoHorarioFactory> */
    use HasFactory;

    protected $table = 'bloqueos_horarios';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Barbero, $this>
     */
    public function barbero(): BelongsTo
    {
        return $this->belongsTo(Barbero::class, 'barbero_id');
    }
}
