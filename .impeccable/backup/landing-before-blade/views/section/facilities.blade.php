@php
    $fallbackFacilities = [
        ['title' => 'Ruang Tunggu yang Tenang', 'description' => 'Tempat duduk yang lapang, cahaya lembut, dan bacaan anak agar menunggu terasa lebih ringan.'],
        ['title' => 'Ruang Pemeriksaan Privat', 'description' => 'Setiap konsultasi dilakukan dalam ruang tersendiri untuk menjaga kenyamanan dan kerahasiaan.'],
        ['title' => 'Ruang Persalinan', 'description' => 'Area persalinan yang bersih dan hangat, didukung peralatan dasar untuk pendampingan ibu dan bayi.'],
        ['title' => 'Apotek Internal', 'description' => 'Obat dan vitamin yang diresepkan dapat diambil langsung setelah pemeriksaan.'],
        ['title' => 'Laboratorium', 'description' => 'Pemeriksaan penunjang rutin tersedia di lokasi untuk hasil yang lebih cepat dan mudah dipantau.'],
        ['title' => 'Mushola', 'description' => 'Ruang kecil untuk beristirahat dan berdoa, tersedia bagi keluarga yang membutuhkan.'],
        ['title' => 'Koneksi & Area Kerja', 'description' => 'Wi-Fi dan sudut kerja sederhana membuat waktu tunggu tetap produktif.'],
        ['title' => 'Area Parkir', 'description' => 'Akses parkir yang mudah dijangkau, dekat dengan pintu masuk utama klinik.'],
    ];

    $facilityItems = ($facilities ?? collect())->isNotEmpty()
        ? $facilities
        : collect($fallbackFacilities)->map(fn ($item) => (object) $item);

    $seen = [];
    $facilityItems = $facilityItems->filter(function ($facility) use (&$seen) {
        $key = strtolower(trim((string) ($facility->title ?? '')));
        if ($key === '' || isset($seen[$key]) || count($seen) >= 8) {
            return false;
        }
        $seen[$key] = true;
        return true;
    })->values();
@endphp

<section id="fasilitas" class="book-section book-section-tint">
    <div class="book-wrap">
        <div class="grid gap-8 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5">
                <h2 class="book-title-sm">Ruang yang dibuat untuk menenangkan.</h2>
                <p class="book-lede mt-5">
                    Bersih, tertata, dan tidak berisik. Kami percaya fasilitas yang baik membantu Anda lebih fokus pada hal yang paling penting.
                </p>
                <a href="{{ route('contact') }}#peta" class="book-button-secondary mt-7">Lihat lokasi</a>
            </div>

            <div class="lg:col-span-7">
                <div class="book-list">
                    @foreach ($facilityItems as $facility)
                        <article class="book-row grid-cols-[auto_1fr]">
                            <span class="book-check" aria-hidden="true"></span>
                            <div>
                                <h3 class="book-row-title">{{ $facility->title }}</h3>
                                <p class="book-row-copy">{{ $facility->description }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
