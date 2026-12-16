@php
    $fallbackServices = [
        ['title' => 'Pemeriksaan Kehamilan', 'description' => 'Pantau tumbuh kembang janin dan kesehatan ibu melalui pemeriksaan rutin, edukasi, dan diskusi yang tenang bersama bidan kami.'],
        ['title' => 'Persalinan & Pemulihan', 'description' => 'Pendampingan persalinan yang aman disusul perawatan pasca melahirkan untuk ibu dan bayi di ruang yang nyaman.'],
        ['title' => 'Imunisasi Anak', 'description' => 'Jadwal imunisasi dan tumbuh kembang anak dipantau sesuai usia, dengan penjelasan orang tua tanpa terburu-buru.'],
        ['title' => 'Kesehatan Umum', 'description' => 'Konsultasi keluhan sehari-hari, pemeriksaan tanda vital, dan rujukan bila diperlukan.'],
        ['title' => 'Keluarga Berencana', 'description' => 'Pilihan kontrasepsi yang dijelaskan jelas, disesuaikan dengan kebutuhan dan rencana keluarga Anda.'],
        ['title' => 'Laboratorium & Apotek', 'description' => 'Pemeriksaan penunjang dan obat dalam satu tempat agar perawatan tetap sederhana dan terus berkesinambungan.'],
    ];

    $serviceItems = ($services ?? collect())->isNotEmpty()
        ? $services
        : collect($fallbackServices)->map(fn ($item) => (object) $item);

    $seen = [];
    $serviceItems = $serviceItems->filter(function ($service) use (&$seen) {
        $key = strtolower(trim((string) ($service->title ?? '')));
        if ($key === '' || isset($seen[$key])) {
            return false;
        }
        $seen[$key] = true;
        return true;
    })->values();

    $waNumber = $contactSection?->whatsapp ?? $siteSetting?->whatsapp ?? 'https://wa.me/6281000000000';
    $waUrl = str_starts_with($waNumber, 'http') ? $waNumber : 'https://wa.me/' . preg_replace('/\D/', '', $waNumber);
@endphp

<section id="layanan" class="book-section book-section-tint">
    <div class="book-wrap">
        <div class="grid gap-8 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5">
                <h2 class="book-title-sm">Layanan yang mengiringi setiap fase.</h2>
                <p class="book-lede mt-5">
                    Dari program kehamilan sampai masa balita, setiap layanan kami rancang agar Anda merasa didengar, bukan sekadar diperiksa.
                </p>
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="book-link mt-7 inline-flex">Tanya tim kami</a>
            </div>

            <div class="lg:col-span-7">
                <div class="book-list lg:columns-2 lg:gap-x-10">
                    @foreach ($serviceItems as $service)
                        <article class="book-row grid-cols-[auto_1fr_auto] break-inside-avoid">
                            <span class="book-check" aria-hidden="true"></span>
                            <div>
                                <h3 class="book-row-title">{{ $service->title }}</h3>
                                <p class="book-row-copy">{{ $service->description }}</p>
                            </div>
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="book-link whitespace-nowrap" aria-label="Tanya layanan {{ $service->title }}">
                                Tanya
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
