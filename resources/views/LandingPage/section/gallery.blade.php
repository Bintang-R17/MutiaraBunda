@php
    $galleryCategories = collect(\App\Models\GalleryPost::CATEGORIES)
        ->filter(fn ($category) => $galleryPosts->contains('category', $category));
    $instagram = collect($siteSetting?->social_media ?? [])->first(fn ($url, $key) => strtolower((string) $key) === 'instagram' && is_string($url) && preg_match('#^https?://#i', $url));
    $tileSizes = [0 => 'tall', 3 => 'wide', 5 => 'tall'];
@endphp

@if ($galleryPosts->isNotEmpty())
<section class="section" id="galeri">
    <div class="wrap">
        <div class="sec-head">
            <div>
                <h2 class="h2">Galeri kegiatan</h2>
                <p class="sub">Momen dari kelas yoga, spa, imunisasi, dan kegiatan sehari-hari di praktik.</p>
            </div>
        </div>
        @if ($galleryCategories->count() > 1)
            <div class="g-filters" id="gFilters" role="group" aria-label="Saring galeri">
                <button type="button" class="g-filter" data-cat="" aria-pressed="true">Semua</button>
                @foreach ($galleryCategories as $category)
                    <button type="button" class="g-filter" data-cat="{{ $category }}" aria-pressed="false">{{ $category }}</button>
                @endforeach
            </div>
        @endif
        <div class="posts" id="posts">
            @foreach ($galleryPosts as $post)
                @php
                    $postImage = \App\Support\Media::url($post->image);
                    $postMeta = collect([$post->category, $post->taken_on?->locale('id')->translatedFormat('j F Y')])->filter()->implode(' · ');
                    $size = $tileSizes[$loop->index % 9] ?? '';
                @endphp
                <button type="button" class="post {{ $size }}" data-size="{{ $size }}" data-cat="{{ $post->category }}" data-title="{{ $post->title }}" data-meta="{{ $postMeta }}" aria-label="Buka foto: {{ $post->title }}">
                    @if ($postImage)
                        <img class="sc" src="{{ $postImage }}" alt="{{ $post->title }}" loading="lazy" decoding="async">
                    @else
                        <svg class="sc" viewBox="0 0 600 400" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><use href="#s-{{ \App\Support\LandingVisuals::scene($post->title . ' ' . $post->category) }}"/></svg>
                    @endif
                    <span class="cap"><b>{{ $post->title }}</b><span>{{ $postMeta }}</span></span>
                </button>
            @endforeach
        </div>
        @if ($instagram)
            <div class="g-foot"><span></span><a href="{{ $instagram }}" class="more" target="_blank" rel="noopener">Lihat lebih banyak di Instagram <svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></a></div>
        @endif
    </div>
    <dialog class="lb" id="lb" aria-label="Foto galeri">
        <div class="lb-img" id="lbImg"></div>
        <button type="button" class="lb-btn lb-x" id="lbClose" aria-label="Tutup"><svg class="i" aria-hidden="true"><use href="#i-plus" transform="rotate(45 12 12)"/></svg></button>
        <div class="lb-bar">
            <button type="button" class="lb-btn" id="lbPrev" aria-label="Foto sebelumnya"><svg class="i" aria-hidden="true"><use href="#i-left"/></svg></button>
            <div><b id="lbTitle"></b><span id="lbMeta"></span></div>
            <button type="button" class="lb-btn" id="lbNext" aria-label="Foto berikutnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></button>
        </div>
    </dialog>
</section>
@endif
