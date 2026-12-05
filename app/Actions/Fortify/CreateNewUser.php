<?php

declare(strict_types=1);

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered client user.
     *
     * @param  array<string, mixed>  $input
     */
    public function create(array $input): User
    {
        $validated = Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
            'barbero_favorito_id' => ['nullable', 'integer', 'exists:barberos,id'],
            'servicio_favorito_id' => ['nullable', 'integer', 'exists:servicios,id'],
        ])->validate();

        return User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'] ?? null,
            'rol' => UserRole::Cliente,
            'barbero_favorito_id' => $validated['barbero_favorito_id'] ?? null,
            'servicio_favorito_id' => $validated['servicio_favorito_id'] ?? null,
            'password' => $validated['password'],
        ]);
    }
}
