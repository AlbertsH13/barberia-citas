<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $telefono
 * @property UserRole $rol
 * @property int|null $barbero_favorito_id
 * @property int|null $servicio_favorito_id
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Barbero|null $barbero
 * @property-read Barbero|null $barberoFavorito
 * @property-read Servicio|null $servicioFavorito
 * @property-read Collection<int, Cita> $citas
 */
#[Fillable([
    'name',
    'email',
    'telefono',
    'rol',
    'barbero_favorito_id',
    'servicio_favorito_id',
    'password',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'rol' => UserRole::class,
        ];
    }

    /**
     * @return HasOne<Barbero, $this>
     */
    public function barbero(): HasOne
    {
        return $this->hasOne(Barbero::class, 'user_id');
    }

    /**
     * @return BelongsTo<Barbero, $this>
     */
    public function barberoFavorito(): BelongsTo
    {
        return $this->belongsTo(Barbero::class, 'barbero_favorito_id');
    }

    /**
     * @return BelongsTo<Servicio, $this>
     */
    public function servicioFavorito(): BelongsTo
    {
        return $this->belongsTo(Servicio::class, 'servicio_favorito_id');
    }

    /**
     * @return HasMany<Cita, $this>
     */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class, 'cliente_id');
    }

    public function esAdmin(): bool
    {
        return $this->rol === UserRole::Admin;
    }

    public function esBarbero(): bool
    {
        return $this->rol === UserRole::Barbero;
    }

    public function esCliente(): bool
    {
        return $this->rol === UserRole::Cliente;
    }

    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
}
