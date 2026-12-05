<x-layouts::public
    title="Corte y barba"
    description="Barberia clasica con reservas online. Cortes clasicos, fades de precision y arreglo de barba. Reserva por WhatsApp sin crear cuenta y sin pagos en linea."
    header-transparent
>
    <section class="relative isolate flex min-h-[92svh] items-end overflow-hidden bg-carbon">
        <img
            src="{{ asset('images/hero-barberia.webp') }}"
            alt="Interior de la barberia con sillones clasicos y luz calida"
            class="absolute inset-0 -z-20 h-full w-full object-cover object-center opacity-70"
            fetchpriority="high"
        >
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-carbon via-carbon/85 to-carbon/25"></div>
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-carbon via-carbon/10 to-carbon/70"></div>

        <div class="mx-auto w-full max-w-7xl px-5 pb-16 pt-32 sm:px-8 lg:pb-24">
            <div class="flex items-center gap-3" data-reveal>
                <span class="h-px w-10 bg-brass"></span>
                <span class="text-[11px] font-semibold uppercase tracking-[0.35em] text-brass">Barberia clasica - Corte y barba</span>
            </div>

            <h1 class="mt-6 max-w-4xl font-display text-6xl uppercase leading-[0.88] tracking-[0.01em] text-cream sm:text-7xl lg:text-8xl" data-reveal>
                El arte del<br>
                <span class="text-brass">buen corte.</span>
            </h1>

            <p class="mt-6 max-w-xl text-base leading-7 text-cream/65 sm:text-lg" data-reveal>
                Cortes clasicos, fades de precision y arreglo de barba.
                Reserva en menos de un minuto y confirma por WhatsApp,
                sin crear cuenta y sin pagos en linea.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row" data-reveal>
                <a href="{{ route('reservas.create') }}" class="btn btn-brass">
                    Reservar cita
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </a>
                <a href="#servicios" class="btn btn-outline-light">Ver servicios</a>
            </div>

            <div class="mt-12 grid gap-4 border-t border-white/15 pt-6 text-[11px] uppercase tracking-[0.2em] text-cream/55 sm:grid-cols-3" data-reveal>
                <span class="flex items-center gap-2">
                    <span class="size-1.5 bg-brass"></span>
                    Sin crear cuenta
                </span>
                <span class="flex items-center gap-2">
                    <span class="size-1.5 bg-brass"></span>
                    Sin pagos en linea
                </span>
                <span class="flex items-center gap-2">
                    <span class="size-1.5 bg-brass"></span>
                    Confirmacion por WhatsApp
                </span>
            </div>
        </div>

        <a href="#servicios" class="absolute bottom-8 right-5 hidden flex-col items-center gap-3 text-[10px] uppercase tracking-[0.3em] text-cream/40 transition hover:text-brass sm:right-8 lg:flex">
            <span>Desliza</span>
            <svg class="float-y size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m-5-5 5 5 5-5" />
            </svg>
        </a>
    </section>

    <div class="marquee overflow-hidden border-y border-white/10 bg-carbon py-4">
        <div class="marquee-track flex w-max items-center gap-8 whitespace-nowrap">
            @for ($repeticion = 0; $repeticion < 2; $repeticion++)
                @foreach (['Corte clasico', 'Fade', 'Barba', 'Afeitado', 'Diseno'] as $palabra)
                    <span class="font-display text-2xl uppercase tracking-[0.2em] text-cream/75">{{ $palabra }}</span>
                    <span class="size-1.5 rotate-45 bg-brass"></span>
                @endforeach
            @endfor
        </div>
    </div>

    <section id="servicios" class="relative bg-cream py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="grid gap-12 lg:grid-cols-[0.75fr_1.25fr]">
                <div class="self-start lg:sticky lg:top-28" data-reveal>
                    <p class="section-label">01 - Servicios</p>
                    <h2 class="mt-4 font-display text-5xl uppercase leading-[0.92] tracking-[0.01em] text-carbon sm:text-6xl">
                        Precision<br>
                        en cada detalle
                    </h2>
                    <p class="mt-5 max-w-sm text-sm leading-7 text-carbon/60">
                        Trabajamos con tecnicas clasicas y acabados contemporaneos.
                        Elige uno o varios servicios y arma tu propia sesion.
                    </p>
                    <a href="{{ route('reservas.create') }}" class="btn btn-outline-dark mt-8">
                        Reservar cita
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                </div>

                <div class="border-y border-carbon/10" data-reveal>
                    @forelse ($servicios as $servicio)
                        <article class="group grid gap-4 border-b border-carbon/10 py-6 last:border-b-0 sm:grid-cols-[auto_1fr_auto] sm:items-baseline sm:gap-6">
                            <span class="font-display text-2xl leading-none text-brass">
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div>
                                <h3 class="font-display text-3xl uppercase leading-none tracking-[0.03em] text-carbon transition group-hover:text-brass">
                                    {{ $servicio->nombre }}
                                </h3>
                                <p class="mt-2 max-w-xl text-sm leading-6 text-carbon/55">{{ $servicio->descripcion }}</p>
                            </div>
                            <div class="flex items-center gap-5 sm:flex-col sm:items-end sm:gap-1">
                                <span class="text-sm font-semibold text-carbon">
                                    {{ number_format((float) $servicio->precio_referencial, 2, ',', '.') }} EUR
                                </span>
                                <span class="text-[10px] uppercase tracking-[0.2em] text-carbon/40">
                                    {{ $servicio->duracion_minutos }} min
                                </span>
                            </div>
                        </article>
                    @empty
                        <p class="py-6 text-sm text-carbon/60">No hay servicios activos registrados.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section id="experiencia" class="bg-carbon py-20 text-cream sm:py-28">
        <div class="mx-auto grid max-w-7xl gap-14 px-5 sm:px-8 lg:grid-cols-2 lg:items-center lg:gap-20">
            <div class="relative" data-reveal>
                <div class="absolute -inset-3 border border-brass/30"></div>
                <img
                    src="{{ asset('images/experiencia-afeitado.webp') }}"
                    alt="Afeitado clasico con navaja y toalla caliente"
                    class="relative aspect-[4/5] w-full object-cover grayscale"
                >
                <div class="absolute bottom-5 left-5 bg-brass px-4 py-3 text-carbon">
                    <p class="font-display text-3xl leading-none">01</p>
                    <p class="mt-1 text-[10px] uppercase tracking-[0.22em]">Ritual clasico</p>
                </div>
            </div>

            <div data-reveal>
                <p class="section-label text-brass/80">02 - La experiencia</p>
                <h2 class="mt-4 font-display text-5xl uppercase leading-[0.92] tracking-[0.01em] sm:text-6xl">
                    Mas que<br>
                    un corte
                </h2>
                <p class="mt-5 max-w-lg text-sm leading-7 text-cream/55">
                    Cada visita es un ritual: tiempo, precision y un acabado pensado
                    para durar. Sin prisas y sin atajos.
                </p>

                <div class="mt-9 border-y border-white/10">
                    @foreach ([
                        ['titulo' => 'Navaja y toalla caliente', 'texto' => 'Preparacion tradicional para ablandar la barba y proteger la piel antes del afeitado.'],
                        ['titulo' => 'Asesoria de estilo', 'texto' => 'Revisamos tu tipo de cabello, rutina y preferencias antes de tomar la maquina.'],
                        ['titulo' => 'Acabado de precision', 'texto' => 'Perfilado de contornos, lavado y peinado final para que salgas listo para todo.'],
                    ] as $pilar)
                        <div class="flex gap-5 border-b border-white/10 py-5 last:border-b-0">
                            <span class="font-display text-xl leading-none text-brass">
                                {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                            </span>
                            <div>
                                <h3 class="text-sm font-semibold uppercase tracking-[0.08em] text-cream">{{ $pilar['titulo'] }}</h3>
                                <p class="mt-1 text-sm leading-6 text-cream/45">{{ $pilar['texto'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="equipo" class="bg-cream-soft py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end" data-reveal>
                <div>
                    <p class="section-label">03 - Equipo</p>
                    <h2 class="mt-4 font-display text-5xl uppercase leading-[0.92] tracking-[0.01em] text-carbon sm:text-6xl">
                        Manos expertas
                    </h2>
                </div>
                <p class="max-w-sm text-sm leading-7 text-carbon/55">
                    Barberos con oficio, criterio y trato cercano.
                    Elige a tu barbero o deja que te asignemos uno disponible.
                </p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($barberos as $barbero)
                    <article class="group" data-reveal>
                        <div class="relative overflow-hidden bg-carbon">
                            <img
                                src="{{ asset('images/equipo-'.((($loop->iteration - 1) % 3) + 1).'.webp') }}"
                                alt="Barbero trabajando en la barberia"
                                class="aspect-[4/5] w-full object-cover grayscale transition duration-700 group-hover:scale-105 group-hover:grayscale-0"
                               
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/10 to-transparent"></div>
                            <div class="absolute inset-x-0 bottom-0 p-5">
                                <p class="font-display text-3xl uppercase leading-none tracking-[0.03em] text-cream">{{ $barbero->nombre_artistico }}</p>
                                <p class="mt-2 text-[10px] uppercase tracking-[0.22em] text-brass">
                                    {{ $barbero->especialidad ?? 'Barbero profesional' }}
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('reservas.create') }}" class="mt-3 inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.2em] text-carbon/55 transition hover:text-brass">
                            Reservar cita
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                        </a>
                    </article>
                @empty
                    <p class="text-sm text-carbon/60">No hay barberos activos registrados.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-cream py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end" data-reveal>
                <div>
                    <p class="section-label">04 - Galeria</p>
                    <h2 class="mt-4 font-display text-5xl uppercase leading-[0.92] tracking-[0.01em] text-carbon sm:text-6xl">
                        El ambiente
                    </h2>
                </div>
                <p class="max-w-sm text-sm leading-7 text-carbon/55">
                    Sillones clasicos, herramienta cuidada y luz calida.
                    Un espacio para bajar el ritmo.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4" data-reveal>
                <div class="col-span-2 row-span-2 overflow-hidden bg-carbon">
                    <img src="{{ asset('images/galeria-1.webp') }}" alt="Afeitado y perfilado de barba" class="h-full w-full object-cover transition duration-700 hover:scale-105">
                </div>
                <div class="overflow-hidden bg-carbon">
                    <img src="{{ asset('images/galeria-2.webp') }}" alt="Herramientas de barberia sobre la mesa" class="aspect-square h-full w-full object-cover transition duration-700 hover:scale-105">
                </div>
                <div class="overflow-hidden bg-carbon">
                    <img src="{{ asset('images/galeria-3.webp') }}" alt="Sillon clasico de barberia" class="aspect-square h-full w-full object-cover transition duration-700 hover:scale-105">
                </div>
                <div class="overflow-hidden bg-carbon">
                    <img src="{{ asset('images/galeria-4.webp') }}" alt="Detalle de corte masculino" class="aspect-square h-full w-full object-cover transition duration-700 hover:scale-105">
                </div>
                <div class="overflow-hidden bg-carbon">
                    <img src="{{ asset('images/galeria-5.webp') }}" alt="Brocha y navaja de barbero" class="aspect-square h-full w-full object-cover transition duration-700 hover:scale-105">
                </div>
            </div>
        </div>
    </section>

    <section class="border-y border-carbon/10 bg-cream-soft py-20 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end" data-reveal>
                <div>
                    <p class="section-label">05 - Opiniones</p>
                    <h2 class="mt-4 font-display text-5xl uppercase leading-[0.92] tracking-[0.01em] text-carbon sm:text-6xl">
                        Lo que dicen
                    </h2>
                </div>
                <p class="text-[10px] uppercase tracking-[0.24em] text-carbon/35">Contenido de demostracion</p>
            </div>

            <div class="mt-10 grid gap-5 md:grid-cols-3" data-reveal>
                @foreach ([
                    ['nombre' => 'Carlos P.', 'texto' => 'El fade quedo exactamente como lo pedi. Puntualidad, trato cercano y un acabado muy cuidado.'],
                    ['nombre' => 'Daniel R.', 'texto' => 'Reserve desde el movil en un minuto y confirme por WhatsApp. Asi de simple y sin complicaciones.'],
                    ['nombre' => 'Miguel A.', 'texto' => 'El ritual de navaja y toalla caliente vale la pena. Se nota el oficio y el tiempo que le dedican.'],
                ] as $opinion)
                    <figure class="border border-carbon/10 bg-cream p-6">
                        <div class="flex gap-1 text-brass">
                            @for ($estrella = 0; $estrella < 5; $estrella++)
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M12 2.5l2.9 6.1 6.6.9-4.8 4.6 1.2 6.6L12 17.6l-5.9 3.1 1.2-6.6L2.5 9.5l6.6-.9L12 2.5z" />
                                </svg>
                            @endfor
                        </div>
                        <blockquote class="mt-4 text-sm leading-7 text-carbon/65">{{ $opinion['texto'] }}</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3 border-t border-carbon/10 pt-4">
                            <span class="flex size-10 items-center justify-center rounded-full bg-carbon font-display text-lg text-brass">
                                {{ mb_substr($opinion['nombre'], 0, 1) }}
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-carbon">{{ $opinion['nombre'] }}</p>
                                <p class="text-[10px] uppercase tracking-[0.18em] text-carbon/40">Cliente demo</p>
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    <section class="bg-carbon py-20 text-cream sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <div class="max-w-2xl" data-reveal>
                <p class="section-label text-brass/80">06 - Como funciona</p>
                <h2 class="mt-4 font-display text-5xl uppercase leading-[0.92] tracking-[0.01em] sm:text-6xl">
                    Reservar es asi de simple
                </h2>
            </div>

            <div class="mt-12 grid gap-8 sm:grid-cols-3" data-reveal>
                @foreach ([
                    ['titulo' => 'Elige tus servicios', 'texto' => 'Combina corte, barba o afeitado. La duracion total se calcula automaticamente.'],
                    ['titulo' => 'Selecciona un horario', 'texto' => 'Consulta los bloques referenciales del barbero que prefieras o de cualquiera disponible.'],
                    ['titulo' => 'Confirma por WhatsApp', 'texto' => 'Recibes un codigo de reserva y un enlace directo para coordinar la confirmacion.'],
                ] as $paso)
                    <div class="border-t border-white/15 pt-5">
                        <p class="font-display text-5xl leading-none text-brass">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-4 text-sm font-semibold uppercase tracking-[0.1em] text-cream">{{ $paso['titulo'] }}</h3>
                        <p class="mt-2 text-sm leading-6 text-cream/45">{{ $paso['texto'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section id="horario" class="bg-cream py-20 sm:py-28">
        <div class="mx-auto grid max-w-7xl gap-12 px-5 sm:px-8 lg:grid-cols-[1.1fr_0.9fr] lg:gap-16">
            <div data-reveal>
                <p class="section-label">07 - Horario</p>
                <h2 class="mt-4 font-display text-5xl uppercase leading-[0.92] tracking-[0.01em] text-carbon sm:text-6xl">
                    Cuando visitarnos
                </h2>
                <p class="mt-5 max-w-md text-sm leading-7 text-carbon/55">
                    Horario referencial segun las jornadas activas registradas.
                    La disponibilidad exacta se consulta al reservar.
                </p>

                <div class="mt-8 border-y border-carbon/10">
                    @foreach ($resumenHorarios as $dia)
                        <div class="flex items-center justify-between border-b border-carbon/10 py-3 text-sm last:border-b-0">
                            <span class="text-carbon/55">{{ $dia['dia'] }}</span>
                            @if ($dia['activo'])
                                <span class="font-semibold text-carbon">{{ $dia['apertura'] }} - {{ $dia['cierre'] }}</span>
                            @else
                                <span class="text-carbon/35">Cerrado</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col justify-between bg-carbon p-7 text-cream sm:p-9" data-reveal>
                <div>
                    <p class="section-label text-brass/80">08 - Contacto</p>
                    <h2 class="mt-4 font-display text-4xl uppercase leading-none tracking-[0.02em] sm:text-5xl">
                        Reserva por<br>
                        <span class="text-brass">WhatsApp</span>
                    </h2>
                    <p class="mt-5 text-sm leading-7 text-cream/55">
                        Sin llamadas ni esperas. Escribenos, confirma tu horario
                        y nosotros nos encargamos del resto.
                    </p>

                    <dl class="mt-8 space-y-5 border-t border-white/10 pt-6 text-sm">
                        <div>
                            <dt class="text-[10px] uppercase tracking-[0.24em] text-cream/35">Ubicacion</dt>
                            <dd class="mt-1 text-cream/75">Madrid, Espana</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-[0.24em] text-cream/35">Direccion</dt>
                            <dd class="mt-1 text-cream/75">Se comparte al confirmar la cita</dd>
                        </div>
                        <div>
                            <dt class="text-[10px] uppercase tracking-[0.24em] text-cream/35">Atencion</dt>
                            <dd class="mt-1 text-cream/75">Lunes a sabado con cita previa</dd>
                        </div>
                    </dl>
                </div>

                <div class="mt-8 flex flex-col gap-3">
                    <a href="{{ 'https://wa.me/'.(preg_replace('/\D+/', '', (string) config('barberia.whatsapp_principal', '')) ?? '') }}" target="_blank" rel="noopener noreferrer" class="btn btn-brass w-full">
                        Escribir por WhatsApp
                        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2c-1.5 0-3-.4-4.3-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.6-6.1c-.3-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.3-.7.8-.8 1-.1.2-.3.2-.5.1-.3-.1-1.1-.4-2.1-1.3-.8-.7-1.3-1.5-1.4-1.8-.1-.2 0-.4.1-.5l.4-.5c.1-.2.1-.3.2-.5.1-.2 0-.4 0-.5-.1-.1-.6-1.4-.8-1.9-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.5.1-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1.1 2.7c.1.2 1.8 2.8 4.4 3.9.6.3 1.1.4 1.5.5.6.2 1.2.2 1.6.1.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2-.1-.1-.3-.2-.5-.3z" />
                        </svg>
                    </a>
                    <a href="{{ route('reservas.create') }}" class="btn btn-outline-light w-full">Reservar cita online</a>
                </div>
            </div>
        </div>
    </section>

    <section class="relative isolate overflow-hidden bg-carbon">
        <img
            src="{{ asset('images/cta-barberia.webp') }}"
            alt="Sillon de barberia clasico"
            class="absolute inset-0 -z-20 h-full w-full object-cover opacity-30"
           
        >
        <div class="absolute inset-0 -z-10 bg-carbon/75"></div>
        <div class="mx-auto max-w-4xl px-5 py-24 text-center sm:px-8 sm:py-32" data-reveal>
            <p class="section-label text-brass">Reservas abiertas</p>
            <h2 class="mt-5 font-display text-5xl uppercase leading-[0.9] tracking-[0.01em] text-cream sm:text-6xl lg:text-7xl">
                Tu proximo corte<br>
                <span class="text-brass">empieza aqui</span>
            </h2>
            <p class="mx-auto mt-5 max-w-md text-sm leading-7 text-cream/55">
                Elige servicio, barbero y horario. Nosotros ponemos el oficio.
            </p>
            <a href="{{ route('reservas.create') }}" class="btn btn-brass mt-8">
                Reservar cita
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </a>
        </div>
    </section>
</x-layouts::public>
