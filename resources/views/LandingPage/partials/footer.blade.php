@php
    $socials = $siteSetting?->social_media ?? [];
    if (is_string($socials)) {
        $socials = json_decode($socials, true) ?: [];
    }
    $socials = collect($socials)->filter(fn ($url) => is_string($url) && preg_match('#^https?://#i', $url));
    $socialNames = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok', 'twitter' => 'X (Twitter)', 'x' => 'X'];
@endphp
<footer class="footer">
    <div class="wrap">
        <div class="f-grid">
            <div>
                <a href="#beranda" class="brand">
                    <span class="mark">
                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="">
                        @else
                            <svg aria-hidden="true"><use href="#i-logo"/></svg>
                        @endif
                    </span>
                    <b>{{ $siteName }}</b>
                </a>
                <p>{{ $siteSetting?->footer_text ?: 'Merawat ibu, menjaga masa depan keluarga. Setiap langkah kecil dalam kehamilan kami dampingi dengan tenang.' }}</p>
            </div>
            <div class="f-links">
                <h4>Layanan</h4>
                <a href="#kehamilan">Kehamilan &amp; USG</a>
                <a href="#spa">Spa Baby &amp; Mom</a>
                <a href="#yoga">Yoga ibu hamil</a>
                <a href="#kehamilan">Imunisasi anak</a>
            </div>
            <div class="f-links">
                <h4>Praktik</h4>
                <a href="#jadwal">Jadwal dokter</a>
                <a href="#tim">Tim</a>
                <a href="#tentang">Tentang</a>
                <a href="#galeri">Galeri</a>
                <a href="#faq">FAQ</a>
            </div>
            <div class="f-links">
                <h4>{{ $socials->isNotEmpty() ? 'Ikuti kami' : 'Kontak' }}</h4>
                @forelse ($socials as $platform => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener">{{ $socialNames[strtolower($platform)] ?? ucfirst($platform) }}</a>
                @empty
                    <a href="#kontak">Alamat &amp; jam praktik</a>
                @endforelse
            </div>
        </div>
        <p class="f-bottom">© {{ now()->year }} {{ $siteName }}.</p>
    </div>
</footer>
