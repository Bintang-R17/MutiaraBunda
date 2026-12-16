@php
    $waNumber = $contactSection?->whatsapp ?? $siteSetting?->whatsapp ?? 'https://wa.me/6281000000000';
    $waUrl = str_starts_with($waNumber, 'http') ? $waNumber : 'https://wa.me/' . preg_replace('/\D/', '', $waNumber);
    $waLink = fn (string $text) => $waUrl . '?text=' . rawurlencode($text);

    $address = $contactSection?->address ?? $siteSetting?->address ?? 'Jl. Melati No. 12, Kecamatan Sejahtera, Kota Contoh';
    $phone = $contactSection?->phone ?? $siteSetting?->phone ?? '(021) 000-0000';
    $phoneAlt = $contactSection?->phone_alt ?? $siteSetting?->phone_alt;
    $email = $contactSection?->email ?? $siteSetting?->email ?? 'halo@bundasejahtera.example';
    $emailAlt = $contactSection?->email_alt ?? $siteSetting?->email_alt;
    $hours = $contactSection?->operating_hours ?? 'Senin - Minggu, 08.00 - 20.00';

    $templates = [
        ['title' => 'Reservasi pemeriksaan', 'copy' => 'Jadwalkan USG atau pemeriksaan kehamilan.', 'text' => 'Halo Kak, saya ingin reservasi pemeriksaan kehamilan. Bisa dibantu untuk jadwal hari ini?'],
        ['title' => 'Informasi persalinan', 'copy' => 'Tanya paket bersalin dan fasilitas kamar.', 'text' => 'Halo Kak, saya ingin bertanya tentang paket persalinan dan fasilitas kamar yang tersedia.'],
        ['title' => 'Konsultasi umum', 'copy' => 'Ceritakan keluhan atau pertanyaan laktasi.', 'text' => 'Halo Kak, saya ingin konsultasi mengenai kesehatan ibu dan bayi. Bisa saya ceritakan keluhannya di sini?'],
    ];
@endphp

<section id="kontak" class="book-section book-section-tint">
    <div class="book-wrap">
        <div class="book-spread">
            <div class="book-page lg:col-span-6">
                <div class="book-page-pad">
                    <h2 class="book-title-sm">Kami siap mendengar.</h2>
                    <p class="book-lede mt-5">
                        {{ $contactSection?->description ?? 'Ceritakan kebutuhan Anda. Tim kami akan membantu menjelaskan layanan, jadwal, dan langkah selanjutnya dengan bahasa yang mudah dipahami.' }}
                    </p>

                    <div class="book-list mt-10">
                        <div class="book-row grid-cols-[auto_1fr]">
                            <span class="book-label">Alamat</span>
                            <p class="text-sm leading-relaxed text-muted">{{ $address }}</p>
                        </div>
                        <div class="book-row grid-cols-[auto_1fr]">
                            <span class="book-label">Telepon</span>
                            <div>
                                <a href="tel:{{ preg_replace('/\D/', '', $phone) }}" class="book-link">{{ $phone }}</a>
                                @if ($phoneAlt)
                                    <p class="book-note mt-1">{{ $phoneAlt }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="book-row grid-cols-[auto_1fr]">
                            <span class="book-label">Email</span>
                            <div>
                                <a href="mailto:{{ $email }}" class="book-link break-all">{{ $email }}</a>
                                @if ($emailAlt)
                                    <p class="book-note mt-1 break-all">{{ $emailAlt }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="book-row grid-cols-[auto_1fr]">
                            <span class="book-label">Jam buka</span>
                            <p class="text-sm leading-relaxed text-muted">{{ $hours }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="book-panel lg:col-span-6">
                <div class="flex h-full flex-col p-6 sm:p-8 lg:p-10">
                    <div>
                        <h3 class="book-title-sm">
                            Konsultasi cepat: pilih topik, kami bantu lanjutkan.
                        </h3>
                        <p class="book-note mt-4">
                            Pesan Anda akan terbuka di WhatsApp dengan template yang sudah siap dikirim.
                        </p>
                    </div>

                    <div class="book-list mt-10">
                        @foreach ($templates as $template)
                            <a href="{{ $waLink($template['text']) }}" target="_blank" rel="noopener" class="book-row grid-cols-[1fr_auto] py-4">
                                <span>
                                    <span class="block text-sm font-semibold text-sheet">{{ $template['title'] }}</span>
                                    <span class="mt-1 block text-xs leading-relaxed text-white/90">{{ $template['copy'] }}</span>
                                </span>
                                <x-heroicon name="arrow-right" class="h-4 w-4 text-sheet" />
                            </a>
                        @endforeach
                    </div>

                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="book-button-secondary mt-auto w-full">
                        Mulai chat WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
