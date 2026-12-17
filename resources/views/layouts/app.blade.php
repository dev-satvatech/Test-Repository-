<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $agency['name'].' — '.$agency['tagline'])</title>
    <meta name="description" content="@yield('description', $agency['description'])">
    <meta name="theme-color" content="#0d0d12">
    <link rel="canonical" href="{{ url('/') }}">

    {{-- Open Graph / social --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $agency['name'] }}">
    <meta property="og:title" content="@yield('title', $agency['name'].' — '.$agency['tagline'])">
    <meta property="og:description" content="@yield('description', $agency['description'])">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('images/og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $agency['name'] }} — {{ $agency['tagline'] }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    {{-- Fonts: Inter Tight (display + UI) and Instrument Serif (editorial accents) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter+Tight:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>

    {{-- Structured data --}}
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            'name' => $agency['name'],
            'description' => $agency['description'],
            'url' => url('/'),
            'email' => $agency['contact']['email'],
            'telephone' => $agency['contact']['phone'],
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Lisbon', 'addressCountry' => 'PT'],
            'sameAs' => array_column($agency['social'], 'url'),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}
    </script>
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    @include('partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')

    <button type="button" class="back-to-top" data-back-to-top aria-label="Back to top">
        <x-icon name="arrow-up" :size="20" />
    </button>

    <script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}" defer></script>
</body>
</html>
