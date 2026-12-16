@php
    $address = $contactSection?->address ?? $siteSetting?->address ?? 'Jl. Melati No. 12, Kecamatan Sejahtera, Kota Contoh';
    $mapEmbed = trim((string) ($siteSetting?->google_maps_embed ?? ''));
    $isMapUrl = $mapEmbed !== '' && filter_var($mapEmbed, FILTER_VALIDATE_URL) !== false;
@endphp

<section id="peta" class="book-section-tint py-12 sm:py-16">
    <div class="book-wrap">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <h2 class="book-title-sm">Mudah ditemukan.</h2>
            <p class="book-note max-w-md">{{ $address }}</p>
        </div>

        <div class="book-map">
            @if ($isMapUrl)
                <iframe src="{{ $mapEmbed }}" title="Lokasi {{ $siteSetting?->site_name ?? 'Klinik Bunda Sejahtera' }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            @elseif (str_contains(strtolower($mapEmbed), '<iframe'))
                {!! $mapEmbed !!}
            @else
                <div class="grid h-full min-h-[20rem] place-items-center px-6 text-center sm:min-h-[22rem] lg:min-h-[24rem]">
                    <div>
                        <p class="text-lg font-semibold tracking-[-0.02em] text-ink">Peta lokasi akan ditampilkan di sini.</p>
                        <p class="book-note mt-2">Tambahkan kode embed Google Maps melalui panel admin.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
