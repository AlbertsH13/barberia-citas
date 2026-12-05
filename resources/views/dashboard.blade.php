<x-layouts::app title="Panel Principal">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:heading size="lg">Bienvenido, {{ auth()->user()->name }}</flux:heading>
            <flux:text class="mt-1">
                Rol activo: {{ auth()->user()->rol->label() }}
            </flux:text>
        </div>
    </div>
</x-layouts::app>
