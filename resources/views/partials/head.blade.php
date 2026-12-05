@php
    $metaTitle = filled($title ?? null)
        ? $title.' - '.config('app.name', 'Laravel')
        : config('app.name', 'Laravel');
    $metaDescription = $description ?? 'Barberia clasica con reservas online. Elige tus servicios, consulta horarios y confirma por WhatsApp, sin crear cuenta y sin pagos en linea.';
@endphp

<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<meta name="theme-color" content="#0a0a0b">
<link rel="canonical" href="{{ url()->current() }}">

<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('barberia.nombre') }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:image" content="{{ asset('images/hero-barberia.webp') }}">
<meta name="twitter:card" content="summary_large_image">

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

@stack('head')

@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
