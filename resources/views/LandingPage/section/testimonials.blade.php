@php
    $ratingText = number_format($averageRating, 1, ',', '.');
    $stars = function (float $rating) {
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            $html .= $rating >= $i - 0.25
                ? '<svg aria-hidden="true"><use href="#i-star"/></svg>'
                : '<svg aria-hidden="true" style="opacity:.35"><use href="#i-star"/></svg>';
        }
        return $html;
    };
@endphp

@if ($testimonials->isNotEmpty())
<section class="section" id="testimoni">
    <div class="wrap">
        <div class="sec-head">
            <div>
                <h2 class="h2">Cerita keluarga yang pernah ke sini</h2>
                <div class="score">
                    <b>{{ $ratingText }}</b>
                    <span class="stars" role="img" aria-label="Rata-rata {{ $ratingText }} dari 5">{!! $stars($averageRating) !!}</span>
                    <small>dari {{ $totalTestimonials }} kisah pasien</small>
                </div>
            </div>
            <div class="car-nav">
                <button type="button" class="icon-btn" id="prev" aria-label="Cerita sebelumnya"><svg class="i" aria-hidden="true"><use href="#i-left"/></svg></button>
                <button type="button" class="icon-btn" id="next" aria-label="Cerita berikutnya"><svg class="i" aria-hidden="true"><use href="#i-arrow"/></svg></button>
            </div>
        </div>
        <div class="carousel" id="carousel" tabindex="0" aria-label="Cerita pasien, geser untuk melihat lainnya">
            @foreach ($testimonials as $testimonial)
                @php($photo = \App\Support\Media::url($testimonial->photo))
                <figure class="quote">
                    <span class="stars" role="img" aria-label="{{ number_format((float) $testimonial->rating, 1, ',', '.') }} dari 5">{!! $stars((float) $testimonial->rating) !!}</span>
                    <blockquote>{{ $testimonial->message }}</blockquote>
                    <figcaption>
                        <span class="av">
                            @if ($photo)
                                <img src="{{ $photo }}" alt="" loading="lazy">
                            @else
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(preg_replace('/^(ibu|bapak|bu|pak)\s+/i', '', trim($testimonial->name)), 0, 1)) }}
                            @endif
                        </span>
                        <div><b>{{ $testimonial->name }}</b>@if ($testimonial->service)<span>{{ $testimonial->service }}</span>@endif</div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif
