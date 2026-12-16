@php
    $heroTitle = $heroSection?->title ?: 'Menemani Bunda dari kehamilan';
    $heroHighlight = $heroSection?->highlighted_text ?: 'hingga si kecil tumbuh.';
    $heroLede = $heroSection?->description ?: 'Praktik mandiri bidan untuk pemeriksaan kehamilan, persalinan, imunisasi, dan kesehatan keluarga. Dilengkapi USG bersama dokter kandungan, Spa Baby & Mom, serta kelas yoga ibu hamil.';
    $heroImage = \App\Support\Media::url($heroSection?->hero_image);

    $primaryText = $heroSection?->primary_button_text ?: 'Tanya via WhatsApp';
    $primaryLink = trim((string) $heroSection?->primary_button_link);
    $primaryIsWa = $primaryLink === '' || str_contains($primaryLink, 'wa.me') || str_contains($primaryLink, 'whatsapp');
    $primaryHref = $primaryIsWa ? $wa('Halo Kak, saya ingin bertanya tentang layanan di praktik bidan.') : $primaryLink;

    $secondaryText = $heroSection?->secondary_button_text ?: 'Lihat layanan';
    $secondaryHref = $heroSection?->secondary_button_link ?: '#kehamilan';

    $pillars = [
        ['icon' => 'pregnant', 'title' => 'Kehamilan & USG', 'text' => 'Bidan setiap hari, dokter kandungan tiap bulan'],
        ['icon' => 'bed', 'title' => 'Persalinan & nifas', 'text' => 'Didampingi sampai masa pemulihan'],
        ['icon' => 'baby', 'title' => 'Spa Baby & Mom', 'text' => 'Untuk Bunda dan si kecil hingga 5 tahun'],
        ['icon' => 'vaccine', 'title' => 'Imunisasi & keluarga', 'text' => 'Tumbuh kembang anak dan keluhan umum'],
    ];
@endphp

<section class="hero" id="beranda">
    <div class="wrap">
        <div class="banner">
            <div>
                <h1 class="rise">{{ $heroTitle }} <span>{{ $heroHighlight }}</span></h1>
                <p class="lede rise d1">{{ $heroLede }}</p>
                <ul class="pillars rise d2">
                    @foreach ($pillars as $pillar)
                        <li>@include('LandingPage.partials.icon', ['name' => $pillar['icon'], 'filled' => true])<span><b>{{ $pillar['title'] }}</b>{{ $pillar['text'] }}</span></li>
                    @endforeach
                </ul>
                <div class="hero-actions rise d3">
                    <a href="{{ $primaryHref }}" id="heroWa" class="btn btn-orange" @if ($primaryIsWa || str_starts_with($primaryHref, 'http')) target="_blank" rel="noopener" @endif>
                        @if ($primaryIsWa)<svg class="i" aria-hidden="true"><use href="#i-wa"/></svg>@endif{{ $primaryText }}
                    </a>
                    <a href="{{ $secondaryHref }}" class="btn btn-ghost-light">{{ $secondaryText }}</a>
                </div>
            </div>
            <x-landing.photo class="hero-photo rise d2" :src="$heroImage" scene="room" :alt="'Suasana ' . $siteName">
                <div class="open-card">
                    <span class="ic"><svg class="i" aria-hidden="true"><use href="#i-clock"/></svg></span>
                    <span><b>{{ $openEveryDay ? 'Buka setiap hari' : 'Jam praktik bidan' }}</b><span class="num">{{ $hoursRange }} · datang langsung</span></span>
                </div>
            </x-landing.photo>
        </div>
    </div>
</section>
