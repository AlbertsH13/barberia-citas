<x-layouts::public
    title="Elige tu horario"
    description="Consulta los horarios referenciales de tu barbero y completa tus datos para la confirmacion."
>
    <section class="bg-carbon py-14 text-cream">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <div class="flex items-center gap-3 text-[10px] font-semibold uppercase tracking-[0.3em] text-brass">
                <span>Paso 2 de 3</span>
                <span class="h-px w-10 bg-brass/50"></span>
                <span class="text-cream/35">Horario y datos</span>
            </div>
            <h1 class="mt-4 font-display text-5xl uppercase leading-none tracking-[0.02em] sm:text-6xl">
                Elige tu horario
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-cream/55">
                Estos son los bloques referenciales para la fecha seleccionada. La disponibilidad real
                se validara cuando se habilite el motor de reservas.
            </p>
        </div>
    </section>

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <div class="grid gap-6 lg:grid-cols-[1fr_400px]">
                <div class="flex flex-col gap-6">
                    <div class="card p-5 sm:p-7" data-reveal>
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="font-display text-2xl uppercase tracking-[0.04em] text-carbon">Resumen de tu seleccion</h2>
                            <span class="border border-carbon/10 bg-white px-2.5 py-1 text-[10px] uppercase tracking-[0.14em] text-carbon/45">
                                Paso 2 de 3
                            </span>
                        </div>

                        <dl class="mt-5 grid gap-4 border-t border-carbon/10 pt-5 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Fecha</dt>
                                <dd class="mt-1 font-semibold text-carbon">{{ ucfirst($fechaTexto) }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Barbero</dt>
                                <dd class="mt-1 font-semibold text-carbon">{{ $barbero?->nombre_artistico ?? 'Cualquier barbero disponible' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Duracion total</dt>
                                <dd class="mt-1 font-semibold text-carbon">{{ $duracionTotal }} minutos</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Total referencial</dt>
                                <dd class="mt-1 font-semibold text-carbon">{{ number_format($totalReferencial, 2, ',', '.') }} EUR</dd>
                            </div>
                        </dl>

                        <div class="mt-5 border-t border-carbon/10 pt-4">
                            <p class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Servicios seleccionados</p>
                            <ul class="mt-3 flex flex-col gap-2">
                                @foreach ($servicios as $servicio)
                                    <li class="flex items-center justify-between gap-4 text-sm">
                                        <span class="text-carbon/75">{{ $servicio->nombre }}</span>
                                        <span class="text-carbon/40">{{ $servicio->duracion_minutos }} min</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="card p-5 sm:p-7" data-reveal>
                        <div class="flex items-center justify-between gap-4">
                            <h2 class="font-display text-2xl uppercase tracking-[0.04em] text-carbon">Horarios referenciales</h2>
                            <span class="border border-carbon/10 bg-white px-2.5 py-1 text-[10px] uppercase tracking-[0.14em] text-carbon/45">
                                {{ count($bloques) }} bloques
                            </span>
                        </div>

                        @if (count($bloques) === 0)
                            <div class="notice mt-4 flex gap-3 p-4 text-sm leading-6">
                                <svg class="mt-0.5 size-5 shrink-0 text-brass" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20.5h15.6a2 2 0 0 0 1.7-3.1L13.7 3.9a2 2 0 0 0-3.4 0z" />
                                </svg>
                                <p>
                                    No hay horarios referenciales para esta fecha. Puede ser un dia sin jornada activa
                                    o una fecha demasiado proxima al cierre. Prueba con otro dia.
                                </p>
                            </div>
                            <a href="{{ route('reservas.create') }}" class="btn btn-outline-dark mt-4">
                                Cambiar fecha o servicios
                            </a>
                        @else
                            <p class="mt-2 text-sm leading-6 text-carbon/55">
                                Selecciona el bloque que prefieras. Los horarios mostrados no descuentan citas ni bloqueos.
                            </p>
                            <p class="mt-4 text-xs leading-6 text-carbon/40">
                                El formulario de la derecha te permite completar tus datos y ver una confirmacion de ejemplo.
                            </p>
                        @endif
                    </div>
                </div>

                <div class="bg-carbon p-5 text-cream sm:p-7" data-reveal>
                    <p class="section-label text-brass/80">Paso 2 de 3</p>
                    <h2 class="mt-3 font-display text-3xl uppercase tracking-[0.03em]">Datos de contacto</h2>
                    <p class="mt-2 text-sm leading-6 text-cream/50">
                        Completa tus datos para generar la vista previa de la confirmacion.
                    </p>

                    <form method="GET" action="{{ route('reservas.demo') }}" class="mt-6 flex flex-col gap-4">
                        @foreach ($servicios as $servicio)
                            <input type="hidden" name="servicio_ids[]" value="{{ $servicio->id }}">
                        @endforeach
                        <input type="hidden" name="barbero_id" value="{{ $barbero?->id ?? '' }}">
                        <input type="hidden" name="fecha" value="{{ $fecha->toDateString() }}">

                        <div>
                            <label for="cliente_nombre" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-[0.18em] text-cream/45">Nombre completo</label>
                            <input
                                id="cliente_nombre"
                                name="cliente_nombre"
                                type="text"
                                value="{{ old('cliente_nombre') }}"
                                placeholder="Ej. Carlos Perez"
                                class="field"
                                required
                            >
                        </div>

                        <div>
                            <label for="cliente_telefono" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-[0.18em] text-cream/45">Telefono / WhatsApp</label>
                            <input
                                id="cliente_telefono"
                                name="cliente_telefono"
                                type="tel"
                                value="{{ old('cliente_telefono') }}"
                                placeholder="Ej. 34600000000"
                                class="field"
                                required
                            >
                        </div>

                        <div>
                            <label for="notas" class="mb-1.5 block text-[10px] font-semibold uppercase tracking-[0.18em] text-cream/45">Notas opcionales</label>
                            <textarea
                                id="notas"
                                name="notas"
                                rows="3"
                                placeholder="Preferencias o comentarios para el barbero"
                                class="field"
                            >{{ old('notas') }}</textarea>
                        </div>

                        <fieldset class="border-t border-white/10 pt-4">
                            <legend class="text-[10px] font-semibold uppercase tracking-[0.18em] text-cream/45">Selecciona un bloque</legend>
                            @if (count($bloques) > 0)
                                <div class="mt-3 grid max-h-72 grid-cols-2 gap-2 overflow-y-auto pr-1">
                                    @foreach ($bloques as $bloque)
                                        <label class="option-card flex cursor-pointer flex-col px-3 py-2.5">
                                            <span class="flex items-center gap-2">
                                                <input
                                                    type="radio"
                                                    name="hora_inicio"
                                                    value="{{ $bloque['hora_inicio'] }}"
                                                    class="size-4 border-carbon/20 text-carbon focus:ring-brass"
                                                    required
                                                >
                                                <span class="text-sm font-semibold text-carbon">{{ $bloque['hora_inicio'] }}</span>
                                            </span>
                                            <span class="mt-1 pl-6 text-[10px] uppercase tracking-[0.12em] text-carbon/40">Hasta {{ $bloque['hora_fin'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <p class="mt-3 text-sm text-cream/45">No hay bloques disponibles para seleccionar.</p>
                            @endif
                        </fieldset>

                        <div class="notice p-4 text-sm leading-6">
                            Vista provisional: al continuar veras una confirmacion de ejemplo. No se guardara ninguna cita.
                        </div>

                        <button type="submit" @disabled(count($bloques) === 0) class="btn btn-brass w-full">
                            Ver confirmacion provisional
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </button>

                        <a href="{{ route('reservas.create') }}" class="text-center text-[11px] font-semibold uppercase tracking-[0.18em] text-cream/40 transition hover:text-brass">
                            Cambiar servicios o fecha
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts::public>
