<header class="header" id="header">
    <div class="wrap header-in">
        <a href="#beranda" class="brand" aria-label="{{ $siteName }}, ke beranda">
            <span class="mark">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="">
                @else
                    <svg aria-hidden="true"><use href="#i-logo"/></svg>
                @endif
            </span>
            <span><b>{{ $siteName }}</b><small>{{ $siteTagline }}</small></span>
        </a>
        <nav class="nav" aria-label="Navigasi utama">
            @foreach ($navLinks as $href => $label)
                <a href="{{ $href }}">{{ $label }}</a>
            @endforeach
        </nav>
        <a href="{{ $wa('Halo Kak, saya ingin bertanya tentang layanan di praktik bidan.') }}" class="btn btn-orange btn-sm" target="_blank" rel="noopener"><svg class="i" aria-hidden="true"><use href="#i-wa"/></svg>Tanya via WhatsApp</a>
        <button type="button" class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="mnav" aria-label="Buka menu"><svg class="i" aria-hidden="true"><use href="#i-menu"/></svg></button>
    </div>
    <nav class="wrap mnav" id="mnav" aria-label="Navigasi seluler">
        @foreach ($navLinks as $href => $label)
            <a href="{{ $href }}">{{ $label }}</a>
        @endforeach
        <a href="{{ $wa('Halo Kak, saya ingin bertanya tentang layanan di praktik bidan.') }}" class="btn btn-orange" target="_blank" rel="noopener">Tanya via WhatsApp</a>
    </nav>
</header>
