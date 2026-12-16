@php
    $fallbackTestimonials = [
        ['name' => 'Ibu Alya', 'service' => 'Pemeriksaan kehamilan', 'photo' => null, 'rating' => 5, 'message' => 'Pertama kali ke sini saya agak gugup, tetapi bidannya menjelaskan setiap langkah dengan sabar. Pulang dari pemeriksaan saya merasa jauh lebih tenang.'],
        ['name' => 'Ibu Dinda', 'service' => 'Persalinan', 'photo' => null, 'rating' => 5, 'message' => 'Seluruh proses persalinan terasa sudah tertata. Saya merasa didampingi, bukan dijadikan pasien yang hanya menerima instruksi.'],
        ['name' => 'Bapak Farhan', 'service' => 'Imunisasi anak', 'photo' => null, 'rating' => 5, 'message' => 'Anak saya biasanya takut ke tempat baru, tapi di sini ruangannya hangat dan petugasnya ramah. Jadwal imunisasinya juga selalu diingatkan.'],
        ['name' => 'Ibu Nabila', 'service' => 'Konsultasi bayi', 'photo' => null, 'rating' => 5, 'message' => 'Banyak pertanyaan kecil yang tidak saya berani tanya di tempat lain. Di sini semua dijawab dengan jelas tanpa merasa terburu-buru.'],
    ];

    $testimonialItems = ($testimonials ?? collect())->isNotEmpty()
        ? $testimonials
        : collect($fallbackTestimonials)->map(fn ($item) => (object) $item);

    $seen = [];
    $testimonialItems = $testimonialItems->filter(function ($testimonial) use (&$seen) {
        $key = strtolower(trim((string) $testimonial->name . '|' . (string) ($testimonial->message ?? $testimonial->review ?? '')));
        if ($key === '|' || isset($seen[$key]) || count($seen) >= 4) {
            return false;
        }
        $seen[$key] = true;
        return true;
    })->values();

    $ratingLabel = number_format((float) ($averageRating ?? 5), 1, ',', '.');
@endphp

<section id="testimoni" class="book-section book-section-tint">
    <div class="book-wrap">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5">
                <h2 class="book-title-sm">Kepercayaan yang diwariskan.</h2>
                <p class="book-lede mt-5">
                    Cerita mereka adalah alasan kami menjaga setiap detail kecil dalam pelayanan.
                </p>

                <div class="book-note-card mt-10">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-2xl font-semibold tabular-nums tracking-[-0.02em] text-ink">{{ $ratingLabel }}</p>
                            <p class="book-label mt-2">Rating rata-rata</p>
                        </div>
                        <div>
                            <p class="text-2xl font-semibold tabular-nums tracking-[-0.02em] text-ink">{{ $totalTestimonials ?? $testimonialItems->count() }}</p>
                            <p class="book-label mt-2">Kisah pasien</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="book-list">
                    @foreach ($testimonialItems as $testimonial)
                        @php
                            $testimonialPhoto = $testimonial->photo ? 'storage/' . $testimonial->photo : null;
                            $hasTestimonialPhoto = $testimonialPhoto && file_exists(public_path($testimonialPhoto));
                        @endphp

                        <article class="book-row grid-cols-[auto_1fr]">
                            @if ($hasTestimonialPhoto)
                                <img src="{{ asset($testimonialPhoto) }}" alt="{{ $testimonial->name }}" class="book-avatar h-12 w-12 object-cover" loading="lazy">
                            @else
                                <span class="book-avatar" aria-hidden="true">
                                    {{ strtoupper(mb_substr((string) $testimonial->name, 0, 1)) }}
                                </span>
                            @endif

                            <div>
                                <p class="text-base leading-relaxed text-ink">
                                    “{{ $testimonial->message ?? $testimonial->review ?? 'Perawatan yang ramah dan membuat saya merasa tenang.' }}”
                                </p>
                                <div class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1">
                                    <span class="text-sm font-semibold text-ink">{{ $testimonial->name }}</span>
                                    <span class="book-label-stamp">{{ (int) ($testimonial->rating ?? 5) }},0 / 5</span>
                                    @if ($testimonial->service)
                                        <span class="book-label">{{ $testimonial->service }}</span>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
