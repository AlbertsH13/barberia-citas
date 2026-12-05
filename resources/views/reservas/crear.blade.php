<x-layouts::public
    title="Reservar cita"
    description="Selecciona tus servicios, el barbero de tu preferencia y la fecha. Reserva tu cita en Barberia Clasica."
>
    <section class="bg-carbon py-14 text-cream">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <div class="flex items-center gap-3 text-[10px] font-semibold uppercase tracking-[0.3em] text-brass">
                <span>Paso 1 de 3</span>
                <span class="h-px w-10 bg-brass/50"></span>
                <span class="text-cream/35">Servicios y barbero</span>
            </div>
            <h1 class="mt-4 font-display text-5xl uppercase leading-none tracking-[0.02em] sm:text-6xl">
                Reserva tu cita
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-7 text-cream/55">
                Selecciona uno o varios servicios, el barbero de tu preferencia y la fecha.
                Luego podras elegir el horario que mejor te convenga.
            </p>
        </div>
    </section>

    <section class="py-12 sm:py-16">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <div class="grid gap-10 lg:grid-cols-[1fr_300px]">
                <form method="GET" action="{{ route('reservas.horarios') }}" class="flex flex-col gap-6">
                    <fieldset class="card p-5 sm:p-7" data-reveal>
                        <legend class="px-2 font-display text-2xl uppercase tracking-[0.04em] text-carbon">01 - Servicios</legend>
                        <p class="mt-1 text-sm text-carbon/55">Puedes combinar varios servicios en una misma cita.</p>

                        @php
                            $seleccionados = collect(old('servicio_ids', []))
                                ->map(fn ($id) => (int) $id)
                                ->all();
                        @endphp

                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            @forelse ($servicios as $servicio)
                                <label class="option-card flex cursor-pointer items-start gap-3 p-4">
                                    <input
                                        type="checkbox"
                                        name="servicio_ids[]"
                                        value="{{ $servicio->id }}"
                                        class="mt-1 size-4 rounded border-carbon/20 text-carbon focus:ring-brass"
                                        @checked(in_array($servicio->id, $seleccionados, true))
                                    >
                                    <span class="flex flex-1 flex-col gap-1">
                                        <span class="flex items-center justify-between gap-3">
                                            <span class="text-sm font-semibold text-carbon">{{ $servicio->nombre }}</span>
                                            <span class="shrink-0 border border-carbon/10 bg-cream px-2 py-0.5 text-[10px] uppercase tracking-[0.12em] text-carbon/50">
                                                {{ $servicio->duracion_minutos }} min
                                            </span>
                                        </span>
                                        <span class="text-sm leading-6 text-carbon/55">{{ $servicio->descripcion }}</span>
                                        <span class="text-sm font-semibold text-carbon">
                                            {{ number_format((float) $servicio->precio_referencial, 2, ',', '.') }} EUR
                                            <span class="font-normal text-carbon/40">referencial</span>
                                        </span>
                                    </span>
                                </label>
                            @empty
                                <p class="text-sm text-carbon/60">No hay servicios activos registrados.</p>
                            @endforelse
                        </div>

                        @error('servicio_ids')
                            <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        @error('servicio_ids.*')
                            <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="card p-5 sm:p-7" data-reveal>
                        <legend class="px-2 font-display text-2xl uppercase tracking-[0.04em] text-carbon">02 - Barbero</legend>
                        <p class="mt-1 text-sm text-carbon/55">Elige un barbero especifico o deja que asignemos uno disponible.</p>

                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            <label class="option-card flex cursor-pointer items-center gap-3 p-4">
                                <input
                                    type="radio"
                                    name="barbero_id"
                                    value=""
                                    class="size-4 border-carbon/20 text-carbon focus:ring-brass"
                                    @checked((string) old('barbero_id', '') === '')
                                >
                                <span class="flex flex-col">
                                    <span class="text-sm font-semibold text-carbon">Cualquier barbero disponible</span>
                                    <span class="text-sm text-carbon/55">Asignacion automatica segun disponibilidad.</span>
                                </span>
                            </label>

                            @foreach ($barberos as $barbero)
                                <label class="option-card flex cursor-pointer items-center gap-3 p-4">
                                    <input
                                        type="radio"
                                        name="barbero_id"
                                        value="{{ $barbero->id }}"
                                        class="size-4 border-carbon/20 text-carbon focus:ring-brass"
                                        @checked((string) old('barbero_id') === (string) $barbero->id)
                                    >
                                    <span class="flex flex-col">
                                        <span class="text-sm font-semibold text-carbon">{{ $barbero->nombre_artistico }}</span>
                                        <span class="text-sm text-carbon/55">{{ $barbero->especialidad ?? 'Barbero profesional' }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        @error('barbero_id')
                            <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </fieldset>

                    <fieldset class="card p-5 sm:p-7" data-reveal>
                        <legend class="px-2 font-display text-2xl uppercase tracking-[0.04em] text-carbon">03 - Fecha</legend>
                        <p class="mt-1 text-sm text-carbon/55">Selecciona el dia en que deseas visitarnos.</p>

                        <div class="mt-5 max-w-xs">
                            <label for="fecha" class="mb-2 block text-[10px] font-semibold uppercase tracking-[0.18em] text-carbon/50">Fecha de la cita</label>
                            <input
                                id="fecha"
                                name="fecha"
                                type="date"
                                min="{{ $fechaMinima }}"
                                value="{{ old('fecha', $fechaSugerida) }}"
                                class="field"
                                required
                            >
                            @error('fecha')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </fieldset>

                    <div class="notice flex gap-3 p-4 text-sm leading-6" data-reveal>
                        <svg class="mt-0.5 size-5 shrink-0 text-brass" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20.5h15.6a2 2 0 0 0 1.7-3.1L13.7 3.9a2 2 0 0 0-3.4 0z" />
                        </svg>
                        <p>
                            Vista provisional: esta pantalla consulta servicios y barberos reales de la base de datos,
                            pero todavia no guarda reservas. El motor de disponibilidad y reservas se habilitara en la siguiente fase.
                        </p>
                    </div>

                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between" data-reveal>
                        <a href="{{ route('home') }}" class="text-[11px] font-semibold uppercase tracking-[0.18em] text-carbon/45 transition hover:text-brass">
                            Volver al inicio
                        </a>
                        <button type="submit" class="btn btn-brass">
                            Ver horarios disponibles
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </button>
                    </div>
                </form>

                <aside class="self-start lg:sticky lg:top-28" data-reveal>
                    <div class="bg-carbon p-6 text-cream">
                        <p class="section-label text-brass/80">Como funciona</p>
                        <ol class="mt-5 space-y-5">
                            @foreach ([
                                ['titulo' => 'Elige tus servicios', 'texto' => 'Combina los servicios que necesitas.'],
                                ['titulo' => 'Selecciona un horario', 'texto' => 'Consulta los bloques disponibles.'],
                                ['titulo' => 'Confirma por WhatsApp', 'texto' => 'Recibe tu codigo y coordina la cita.'],
                            ] as $paso)
                                <li class="flex gap-4">
                                    <span class="font-display text-xl leading-none text-brass">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div>
                                        <p class="text-sm font-semibold text-cream">{{ $paso['titulo'] }}</p>
                                        <p class="mt-1 text-xs leading-5 text-cream/45">{{ $paso['texto'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>
                        <div class="mt-6 border-t border-white/10 pt-4 text-xs leading-6 text-cream/40">
                            Sin crear cuenta. Sin pagos en linea. Precios referenciales.
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts::public>
