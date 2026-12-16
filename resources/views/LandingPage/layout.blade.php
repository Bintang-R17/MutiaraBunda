<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', $siteName)</title>
    <meta name="description" content="{{ $siteSetting?->meta_description ?: $siteName . ' — praktik mandiri bidan untuk pemeriksaan kehamilan, USG bersama dokter kandungan, persalinan, imunisasi, Spa Baby & Mom, dan kelas yoga ibu hamil.' }}">
    @if ($siteSetting?->meta_keywords)
        <meta name="keywords" content="{{ $siteSetting->meta_keywords }}">
    @endif
    <meta name="theme-color" content="#147D73">
    <meta property="og:title" content="{{ $siteName }}">
    <meta property="og:type" content="website">
    @if ($faviconUrl)
        <link rel="icon" href="{{ $faviconUrl }}">
    @else
        <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%23147D73'/%3E%3Cpath d='M32 50S14 39 14 26a10 10 0 0 1 18-6 10 10 0 0 1 18 6c0 13-18 24-18 24z' fill='%23fff'/%3E%3C/svg%3E">
    @endif
    <link rel="preload" href="/assets/fonts/plus-jakarta-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body>
    <a href="#main" class="skip">Lewati ke konten</a>
    @include('LandingPage.partials.sprite')
    @include('LandingPage.partials.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('LandingPage.partials.footer')

    <div class="mbar" id="mbar" hidden>
        <span><b>Datang langsung</b><span class="num">Buka {{ $hoursRange }}</span></span>
        <a href="{{ $wa('Halo Kak, saya ingin bertanya.') }}" class="btn btn-orange btn-sm" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-wa"/></svg>Tanya</a>
    </div>

    @stack('landing-data')
</body>
</html>
