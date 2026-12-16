<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $siteSetting?->site_name ?? 'Klinik Bunda Sejahtera')</title>
    <meta name="description" content="{{ $siteSetting?->meta_description ?? 'Klinik Bunda Sejahtera melayani kesehatan ibu dan anak: pemeriksaan kehamilan, persalinan, imunisasi, dan konsultasi keluarga.' }}">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' fill='%23F2F0E9'/%3E%3Crect x='8' y='8' width='48' height='48' fill='none' stroke='%233C6E5E' stroke-width='4'/%3E%3Ctext x='32' y='40' text-anchor='middle' font-family='Arial,sans-serif' font-size='22' font-weight='700' fill='%2326302C'%3EBS%3C/text%3E%3C/svg%3E">
    @vite(['resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body>
    <a href="#main" class="book-skip">Lewati ke konten</a>

    @include('LandingPage.partials.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('LandingPage.partials.footer')
</body>
</html>
