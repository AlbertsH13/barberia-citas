<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-pages::settings.layout :heading="__('Profile')" :subheading="__('Actualiza tus datos de contacto y preferencias de reserva rapida')">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <flux:input wire:model="name" :label="__('Name')" type="text" required autofocus autocomplete="name" />

            <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />

            <flux:input wire:model="telefono" label="Telefono / WhatsApp" type="tel" autocomplete="tel" placeholder="584121234567" />

            <flux:select wire:model="barbero_favorito_id" label="Barbero favorito">
                <flux:select.option value="">Cualquier barbero disponible</flux:select.option>
                @foreach ($this->barberos as $barbero)
                    <flux:select.option :value="$barbero->id">{{ $barbero->nombre_artistico }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:select wire:model="servicio_favorito_id" label="Servicio frecuente">
                <flux:select.option value="">Sin preferencia</flux:select.option>
                @foreach ($this->servicios as $servicio)
                    <flux:select.option :value="$servicio->id">
                        {{ $servicio->nombre }} ({{ $servicio->duracion_minutos }} min - Ref. ${{ $servicio->precio_referencial }})
                    </flux:select.option>
                @endforeach
            </flux:select>

            <div class="flex items-center gap-4">
                <flux:button variant="primary" type="submit" class="w-full sm:w-auto" data-test="update-profile-button">
                    {{ __('Save') }}
                </flux:button>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-pages::settings.layout>
</section>
