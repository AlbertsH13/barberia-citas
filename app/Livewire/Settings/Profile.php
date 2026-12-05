<?php

declare(strict_types=1);

namespace App\Livewire\Settings;

use App\Concerns\ProfileValidationRules;
use App\Models\Barbero;
use App\Models\Servicio;
use App\Models\User;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Perfil de usuario')]
class Profile extends Component
{
    use ProfileValidationRules;

    public string $name = '';

    public string $email = '';

    public string $telefono = '';

    public ?int $barbero_favorito_id = null;

    public ?int $servicio_favorito_id = null;

    public function mount(): void
    {
        /** @var User $user */
        $user = Auth::user();

        $this->name = $user->name;
        $this->email = $user->email;
        $this->telefono = $user->telefono ?? '';
        $this->barbero_favorito_id = $user->barbero_favorito_id;
        $this->servicio_favorito_id = $user->servicio_favorito_id;
    }

    public function updateProfileInformation(): void
    {
        /** @var User $user */
        $user = Auth::user();

        if (config('fortify.lowercase_usernames')) {
            $this->email = Str::lower($this->email);
        }

        $validated = $this->validate([
            ...$this->profileRules($user->id),
            'barbero_favorito_id' => ['nullable', 'integer', Rule::exists('barberos', 'id')->where('activo', true)],
            'servicio_favorito_id' => ['nullable', 'integer', Rule::exists('servicios', 'id')->where('activo', true)],
        ]);

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'telefono' => $validated['telefono'] !== '' ? $validated['telefono'] : null,
            'barbero_favorito_id' => $validated['barbero_favorito_id'],
            'servicio_favorito_id' => $validated['servicio_favorito_id'],
        ]);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        Flux::toast(variant: 'success', text: 'Perfil actualizado.');
    }

    /**
     * @return Collection<int, Barbero>
     */
    #[Computed]
    public function barberos(): Collection
    {
        return Barbero::query()->activos()->orderBy('nombre_artistico')->get();
    }

    /**
     * @return Collection<int, Servicio>
     */
    #[Computed]
    public function servicios(): Collection
    {
        return Servicio::query()->activos()->orderBy('nombre')->get();
    }

    public function render(): View
    {
        return view('livewire.settings.profile');
    }
}
