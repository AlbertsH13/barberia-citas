<x-layouts::public
    title="Confirmacion de ejemplo"
    description="Vista previa de la confirmacion de una reserva en Barberia Clasica."
>
    <section class="bg-carbon py-14 text-cream">
        <div class="mx-auto max-w-4xl px-5 sm:px-8">
            <div class="flex items-center gap-3 text-[10px] font-semibold uppercase tracking-[0.3em] text-brass">
                <span>Paso 3 de 3</span>
                <span class="h-px w-10 bg-brass/50"></span>
                <span class="text-cream/35">Confirmacion</span>
            </div>
            <h1 class="mt-4 font-display text-5xl uppercase leading-none tracking-[0.02em] sm:text-6xl">
                Cita coordinada
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-cream/55">
                Esta pantalla muestra como se vera la confirmacion de una reserva.
                No se ha guardado ninguna cita en la base de datos.
            </p>
        </div>
    </section>

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-3xl px-5 sm:px-8">
            <div class="ticket border border-carbon/10 bg-cream-soft p-6 shadow-[0_24px_80px_-40px_rgba(10,10,11,0.45)] sm:p-9" data-reveal>
                <div class="flex flex-col items-start gap-4">
                    <span class="border border-brass/40 bg-brass/10 px-3 py-1 text-[10px] font-semibold uppercase tracking-[0.22em] text-brass">
                        Vista previa
                    </span>
                    <div>
                        <h2 class="font-display text-3xl uppercase tracking-[0.03em] text-carbon">Confirmacion de ejemplo</h2>
                        <p class="mt-2 max-w-lg text-sm leading-6 text-carbon/55">
                            Revisa los datos y comparte el codigo al confirmar por WhatsApp o en el local.
                        </p>
                    </div>
                </div>

                <div class="mt-7 bg-carbon p-5 text-cream sm:p-6">
                    <p class="text-[10px] uppercase tracking-[0.24em] text-cream/40">Codigo de reserva</p>
                    <p class="mt-2 font-display text-4xl tracking-[0.16em] text-brass sm:text-5xl">{{ $codigo }}</p>
                    <p class="mt-2 text-sm leading-6 text-cream/50">
                        Comparte este codigo al confirmar por WhatsApp o en el local.
                    </p>
                </div>

                <dl class="mt-7 grid gap-5 border-b border-carbon/10 pb-7 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Cliente</dt>
                        <dd class="mt-1 font-semibold text-carbon">{{ $clienteNombre }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Fecha</dt>
                        <dd class="mt-1 font-semibold text-carbon">{{ ucfirst($fechaTexto) }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Hora de inicio</dt>
                        <dd class="mt-1 font-semibold text-carbon">{{ $horaInicio }}</dd>
                    </div>
                    <div>
                        <dt class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Total referencial</dt>
                        <dd class="mt-1 font-semibold text-carbon">{{ number_format($totalReferencial, 2, ',', '.') }} EUR</dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <p class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Servicios</p>
                    <ul class="mt-3 flex flex-col gap-2">
                        @forelse ($servicios as $servicio)
                            <li class="flex items-center justify-between gap-4 text-sm">
                                <span class="text-carbon/75">{{ $servicio->nombre }}</span>
                                <span class="text-carbon/40">{{ $servicio->duracion_minutos }} min</span>
                            </li>
                        @empty
                            <li class="text-sm text-carbon/50">Sin servicios seleccionados.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="notice mt-6 flex gap-3 p-4 text-sm leading-6">
                    <svg class="mt-0.5 size-5 shrink-0 text-brass" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20.5h15.6a2 2 0 0 0 1.7-3.1L13.7 3.9a2 2 0 0 0-3.4 0z" />
                    </svg>
                    <p>
                        Recordatorio: los precios son referenciales. La confirmacion final y el pago se coordinan
                        por WhatsApp o directamente en el local.
                    </p>
                </div>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-brass">
                        Confirmar por WhatsApp
                        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.3-.7.8-.8 1-.1.2-.3.2-.5.1-.3-.1-1.1-.4-2.1-1.3-.8-.7-1.3-1.5-1.4-1.8-.1-.2 0-.4.1-.5l.4-.5c.1-.2.1-.3.2-.5.1-.2 0-.4 0-.5-.1-.1-.6-1.4-.8-1.9-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1.1 2.7c.1.2 1.8 2.8 4.4 3.9.6.3 1.1.4 1.5.5.6.2 1.2.2 1.6.1.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2-.1-.1-.3-.2-.5-.3z" />
                        </svg>
                    </a>
                    <a href="{{ route('reservas.create') }}" class="btn btn-outline-dark">
                        Hacer otra reserva
                    </a>
                    <a href="{{ route('home') }}" class="text-center text-[11px] font-semibold uppercase tracking-[0.18em] text-carbon/45 transition hover:text-brass sm:ml-auto">
                        Volver al inicio
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-layouts::public>
