@php
    $aboutTitle = $aboutSection?->title ?: 'Kesehatan dimulai dari rumah.';
    $aboutText = $aboutSection?->lead_text ?: ($aboutSection?->description ?: 'Kami hadir sebagai ruang aman bagi ibu, bayi, dan keluarga. Layanan kebidanan yang profesional, sikap yang ramah, dan setiap pertanyaan kecil mendapat jawaban yang jelas.');
    $aboutImage = \App\Support\Media::url($aboutSection?->image_path);

    $stats = collect();
    if ($aboutSection?->experience_years) {
        $stats->push(['value' => $aboutSection->experience_years . ' tahun', 'label' => 'merawat ibu dan anak']);
    }
    if ($aboutSection?->patients_count) {
        $stats->push(['value' => number_format($aboutSection->patients_count, 0, ',', '.') . '+', 'label' => 'keluarga didampingi']);
    }
    if ($visitsThisMonth > 0) {
        $stats->push(['value' => $visitsThisMonth . '×', 'label' => 'kunjungan dokter kandungan bulan ini']);
    } elseif ($teams->isNotEmpty()) {
        $stats->push(['value' => $teams->count(), 'label' => 'tenaga kesehatan']);
    }

    // Fasilitas berfoto tampil sebagai galeri; bila belum ada foto, lima pertama memakai ilustrasi.
    $withPhoto = $facilities->filter(fn ($facility) => \App\Support\Media::url($facility->image));
    $tiles = ($withPhoto->isNotEmpty() ? $withPhoto : $facilities)->take(5);
    $chips = $facilities->reject(fn ($facility) => $tiles->contains('id', $facility->id));
@endphp

<section class="section wash" id="tentang">
    <div class="wrap">
        <div class="about">
            <x-landing.photo class="photo" :src="$aboutImage" scene="room" :alt="'Ruang praktik ' . $siteName" />
            <div>
                <h2 class="h2">{{ $aboutTitle }}</h2>
                <p class="sub">{{ $aboutText }}</p>
                @if ($stats->isNotEmpty())
                    <div class="stats">
                        @foreach ($stats as $stat)
                            <div class="stat"><b>{{ $stat['value'] }}</b><span>{{ $stat['label'] }}</span></div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @if ($tiles->isNotEmpty())
            <div class="gallery" aria-label="Foto fasilitas">
                @foreach ($tiles as $facility)
                    <x-landing.photo :src="\App\Support\Media::url($facility->image)" :scene="\App\Support\LandingVisuals::scene($facility->title)" :alt="$facility->title">
                        <figcaption class="g-cap">@include('LandingPage.partials.icon', ['name' => \App\Support\LandingVisuals::icon($facility->title, 'people')]){{ $facility->title }}</figcaption>
                    </x-landing.photo>
                @endforeach
            </div>
        @endif

        @if ($chips->isNotEmpty())
            <div class="fac" role="list" aria-label="Fasilitas lainnya">
                @foreach ($chips as $facility)
                    <div role="listitem" title="{{ $facility->description }}">@include('LandingPage.partials.icon', ['name' => \App\Support\LandingVisuals::icon($facility->title, 'people')]){{ $facility->title }}</div>
                @endforeach
            </div>
        @endif
    </div>
</section>
