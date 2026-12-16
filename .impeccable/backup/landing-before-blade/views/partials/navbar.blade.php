@php
    $homeUrl = route('home');
    $siteName = $siteSetting?->site_name ?? 'Klinik Bunda Sejahtera';
    $siteSubtitle = $siteSetting?->site_subtitle ?? 'Kesehatan Ibu & Anak';
    $waNumber = $contactSection?->whatsapp ?? $siteSetting?->whatsapp ?? 'https://wa.me/6281000000000';
    $waUrl = str_starts_with($waNumber, 'http') ? $waNumber : 'https://wa.me/' . preg_replace('/\D/', '', $waNumber);
    $hours = $contactSection?->operating_hours ?? 'Senin - Minggu, 08.00 - 20.00';
    $navLinks = [
        ['label' => 'Beranda', 'href' => $homeUrl],
        ['label' => 'Layanan', 'href' => $homeUrl . '#layanan'],
        ['label' => 'Cerita kami', 'href' => route('about')],
        ['label' => 'Fasilitas', 'href' => $homeUrl . '#fasilitas'],
        ['label' => 'Tim', 'href' => $homeUrl . '#tim'],
        ['label' => 'Testimoni', 'href' => $homeUrl . '#testimoni'],
        ['label' => 'Kontak', 'href' => route('contact')],
    ];
@endphp

<header>
    <div class="clinic-utility">
        <div class="clinic-utility-inner">
            <span>{{ $hours }}</span>
            <span class="clinic-utility-center">{{ $siteName }}</span>
            <a class="clinic-utility-link" href="{{ $waUrl }}" target="_blank" rel="noopener">Chat WhatsApp</a>
        </div>
    </div>

    <div class="book-header">
        <div class="book-header-inner">
            <a href="{{ $homeUrl }}" class="book-wordmark" aria-label="{{ $siteName }} — beranda">
                {{ $siteName }}
                <span>{{ $siteSubtitle }}</span>
            </a>

            <nav aria-label="Navigasi utama" class="book-nav">
                @foreach (array_slice($navLinks, 1, 6) as $link)
                    <a href="{{ $link['href'] }}" class="book-nav-link">{{ $link['label'] }}</a>
                @endforeach
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="book-link">Chat WhatsApp</a>
            </nav>

            <div class="flex items-center gap-3 md:hidden">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="book-link hidden sm:inline-flex">Chat</a>
                <button type="button" data-book-menu-toggle data-open="false" aria-controls="book-menu" aria-expanded="false" aria-label="Buka menu" class="book-toggle">
                    <span class="sr-only">Menu</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" class="h-5 w-5">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="square" />
                    </svg>
                </button>
            </div>
        </div>

        <div id="book-menu" data-book-menu data-open="false" class="book-menu">
            <div class="book-menu-list">
                @foreach ($navLinks as $link)
                    <a href="{{ $link['href'] }}" class="book-menu-link">
                        {{ $link['label'] }}
                        <x-heroicon name="arrow-right" class="h-4 w-4 text-sage" />
                    </a>
                @endforeach
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="book-menu-link text-sage">
                    Chat WhatsApp
                    <x-heroicon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </div>
</header>
