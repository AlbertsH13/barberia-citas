@props([
    'title' => null,
    'description' => null,
    'headerTransparent' => false,
])

@php
    $nombreBarberia = (string) config('barberia.nombre', 'Barberia Clasica');
    $iniciales = collect(explode(' ', $nombreBarberia))
        ->filter()
        ->map(fn (string $palabra): string => mb_substr($palabra, 0, 1))
        ->take(2)
        ->implode('');
    $whatsapp = preg_replace('/\D+/', '', (string) config('barberia.whatsapp_principal', '')) ?? '';
    $whatsappUrl = 'https://wa.me/'.$whatsapp;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title, 'description' => $description])
    </head>
    <body class="grain min-h-screen bg-cream font-sans text-carbon antialiased">
        <a href="#contenido" class="skip-link">Saltar al contenido</a>

        <header
            class="site-header fixed inset-x-0 top-0 z-50"
            data-site-header
            data-transparent="{{ $headerTransparent ? 'true' : 'false' }}"
        >
            <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-6 px-5 sm:px-8">
                <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="{{ $nombreBarberia }} - Inicio">
                    <span class="flex size-10 items-center justify-center border border-brass/60 font-display text-xl tracking-[0.08em] text-brass transition group-hover:border-brass group-hover:bg-brass group-hover:text-carbon">
                        {{ $iniciales }}
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-xl uppercase tracking-[0.18em] text-cream">{{ $nombreBarberia }}</span>
                        <span class="mt-1 text-[10px] uppercase tracking-[0.32em] text-brass">Corte y barba</span>
                    </span>
                </a>

                <nav class="hidden items-center gap-8 text-xs font-medium uppercase tracking-[0.18em] text-cream/70 lg:flex" aria-label="Navegacion principal">
                    <a href="{{ route('home') }}#servicios" class="nav-link transition hover:text-cream">Servicios</a>
                    <a href="{{ route('home') }}#experiencia" class="nav-link transition hover:text-cream">Experiencia</a>
                    <a href="{{ route('home') }}#equipo" class="nav-link transition hover:text-cream">Equipo</a>
                    <a href="{{ route('home') }}#horario" class="nav-link transition hover:text-cream">Horario</a>
                </nav>

                <div class="hidden items-center gap-5 lg:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-xs font-medium uppercase tracking-[0.18em] text-cream/60 transition hover:text-cream">Panel</a>
                    @else
                        <a href="{{ route('login') }}" class="text-xs font-medium uppercase tracking-[0.18em] text-cream/60 transition hover:text-cream">Ingresar</a>
                    @endauth

                    <a href="{{ route('reservas.create') }}" class="btn btn-brass">Reservar cita</a>
                </div>

                <button
                    type="button"
                    class="flex size-11 items-center justify-center border border-white/20 text-cream transition hover:border-brass hover:text-brass lg:hidden"
                    data-menu-button
                    aria-controls="menu-movil"
                    aria-expanded="false"
                    aria-label="Abrir menu"
                >
                    <svg data-menu-icon-open class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg data-menu-icon-close class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <div id="menu-movil" class="hidden border-t border-white/10 bg-carbon lg:hidden" data-mobile-menu>
                <nav class="mx-auto flex max-w-7xl flex-col gap-1 px-5 py-6 sm:px-8" aria-label="Navegacion movil">
                    <a href="{{ route('home') }}#servicios" class="border-b border-white/10 py-3 text-sm uppercase tracking-[0.18em] text-cream/80 transition hover:text-brass" data-menu-link>Servicios</a>
                    <a href="{{ route('home') }}#experiencia" class="border-b border-white/10 py-3 text-sm uppercase tracking-[0.18em] text-cream/80 transition hover:text-brass" data-menu-link>Experiencia</a>
                    <a href="{{ route('home') }}#equipo" class="border-b border-white/10 py-3 text-sm uppercase tracking-[0.18em] text-cream/80 transition hover:text-brass" data-menu-link>Equipo</a>
                    <a href="{{ route('home') }}#horario" class="border-b border-white/10 py-3 text-sm uppercase tracking-[0.18em] text-cream/80 transition hover:text-brass" data-menu-link>Horario</a>

                    <div class="mt-4 flex flex-col gap-3">
                        <a href="{{ route('reservas.create') }}" class="btn btn-brass w-full" data-menu-link>Reservar cita</a>

                        @auth
                            <a href="{{ route('dashboard') }}" class="text-center text-xs uppercase tracking-[0.18em] text-cream/60" data-menu-link>Panel</a>
                        @else
                            <a href="{{ route('login') }}" class="text-center text-xs uppercase tracking-[0.18em] text-cream/60" data-menu-link>Ingresar</a>
                        @endauth
                    </div>
                </nav>
            </div>
        </header>

        <main id="contenido" @class(['pt-20' => ! $headerTransparent])>
            {{ $slot }}
        </main>

        <footer class="border-t border-white/10 bg-carbon text-cream">
            <div class="mx-auto max-w-7xl px-5 py-14 sm:px-8 lg:py-16">
                <div class="grid gap-10 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
                    <div>
                        <a href="{{ route('home') }}" class="flex items-center gap-3">
                            <span class="flex size-10 items-center justify-center border border-brass/60 font-display text-xl text-brass">{{ $iniciales }}</span>
                            <span class="font-display text-xl uppercase tracking-[0.18em]">{{ $nombreBarberia }}</span>
                        </a>
                        <p class="mt-5 max-w-xs text-sm leading-7 text-cream/50">
                            Cortes clasicos, fades de precision y cuidado de barba en un ambiente pensado
                            para tomarse el tiempo de hacer las cosas bien.
                        </p>
                        <p class="mt-5 text-xs uppercase tracking-[0.2em] text-brass">Reservas abiertas</p>
                    </div>

                    <div>
                        <p class="section-label text-brass/80">Explora</p>
                        <ul class="mt-5 space-y-3 text-sm text-cream/60">
                            <li><a href="{{ route('home') }}#servicios" class="transition hover:text-brass">Servicios</a></li>
                            <li><a href="{{ route('home') }}#experiencia" class="transition hover:text-brass">Experiencia</a></li>
                            <li><a href="{{ route('home') }}#equipo" class="transition hover:text-brass">Equipo</a></li>
                            <li><a href="{{ route('home') }}#horario" class="transition hover:text-brass">Horario y contacto</a></li>
                        </ul>
                    </div>

                    <div>
                        <p class="section-label text-brass/80">Reservas</p>
                        <ul class="mt-5 space-y-3 text-sm text-cream/60">
                            <li><a href="{{ route('reservas.create') }}" class="transition hover:text-brass">Reservar cita</a></li>
                            <li><a href="{{ route('reservas.demo') }}" class="transition hover:text-brass">Confirmacion demo</a></li>
                            <li><a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-brass">WhatsApp</a></li>
                            <li class="pt-1 text-xs leading-6 text-cream/35">Precios referenciales. Sin pagos en linea.</li>
                        </ul>
                    </div>

                    <div>
                        <p class="section-label text-brass/80">Contacto</p>
                        <ul class="mt-5 space-y-3 text-sm text-cream/60">
                            <li>Madrid, Espana</li>
                            <li>Direccion exacta al confirmar</li>
                            <li class="text-cream/40">Lun - Vie: 09:00 - 19:00</li>
                            <li class="text-cream/40">Sabado: 09:00 - 17:00</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-cream/35 sm:flex-row sm:items-center sm:justify-between">
                    <p>&copy; {{ date('Y') }} {{ $nombreBarberia }}. Proyecto academico de demostracion.</p>
                    <p>Reservas sin llamadas ni esperas. Confirmacion por WhatsApp o en el local.</p>
                </div>
            </div>
        </footer>

        @fluxScripts
    </body>
</html>
