@php
    $siteName = $siteSetting?->site_name ?? 'Klinik Bunda Sejahtera';
    $waNumber = $contactSection?->whatsapp ?? $siteSetting?->whatsapp ?? 'https://wa.me/6281000000000';
    $waUrl = str_starts_with($waNumber, 'http') ? $waNumber : 'https://wa.me/' . preg_replace('/\D/', '', $waNumber);
    $hours = $contactSection?->operating_hours ?? 'Senin - Minggu, 08.00 - 20.00';
    $address = $contactSection?->address ?? $siteSetting?->address;
    $phone = $contactSection?->phone ?? $siteSetting?->phone;
    $email = $contactSection?->email ?? $siteSetting?->email;

    $socials = $siteSetting?->social_media ?? [];
    if (is_string($socials)) {
        $decoded = json_decode($socials, true);
        $socials = is_array($decoded) ? $decoded : [];
    }
    $socials = collect($socials)->filter(fn ($url) => is_string($url) && $url !== '');
@endphp

<footer class="book-footer py-16 sm:py-20">
    <div class="book-wrap">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <h2 class="book-title-sm">{{ $siteName }}</h2>
                <p class="book-lede mt-5">
                    {{ $siteSetting?->footer_text ?? 'Merawat ibu, menjaga masa depan keluarga. Setiap langkah kecil dalam kehamilan kami dampingi dengan tenang.' }}
                </p>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="book-stamp mt-8">Mulai konsultasi</a>
            </div>

            <div class="lg:col-span-6">
                <div class="grid gap-10 sm:grid-cols-2">
                    <div>
                        <p class="book-label">Jam buka</p>
                        <p class="mt-4 text-base font-semibold leading-relaxed text-sheet">{{ $hours }}</p>
                        <p class="book-note mt-3">Konsultasi dapat dijadwalkan lebih awal melalui WhatsApp.</p>
                    </div>

                    <div>
                        <p class="book-label">Temui kami</p>
                        <div class="book-list mt-4">
                            @if ($address)
                                <p class="book-rule border-b py-3 text-sm leading-relaxed text-white/85">{{ $address }}</p>
                            @endif
                            @if ($phone)
                                <a href="tel:{{ preg_replace('/\D/', '', $phone) }}" class="book-rule block border-b py-3 text-sm text-white/85 transition-colors duration-200 ease-book hover:text-sheet">{{ $phone }}</a>
                            @endif
                            @if ($email)
                                <a href="mailto:{{ $email }}" class="block break-all py-3 text-sm text-white/85 transition-colors duration-200 ease-book hover:text-sheet">{{ $email }}</a>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($socials->isNotEmpty())
                    <div class="book-rule mt-10 border-t pt-5">
                        <p class="book-label">Ikuti kami</p>
                        <div class="mt-3 flex flex-wrap gap-x-6 gap-y-2">
                            @foreach ($socials as $platform => $url)
                                <a href="{{ $url }}" target="_blank" rel="noopener" class="book-link">{{ ucfirst(str_replace('_', ' ', $platform)) }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="book-rule mt-14 border-t pt-6 text-xs text-white/70">
            © {{ date('Y') }} {{ $siteName }}. Dibuat dengan penuh perhatian.
        </div>
    </div>
</footer>
