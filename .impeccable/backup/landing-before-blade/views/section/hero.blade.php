@php
    $siteSetting = $siteSetting ?? null;
    $contactSection = $contactSection ?? null;
    $heroSection = $heroSection ?? null;
    $siteName = $siteSetting?->site_name ?? 'Klinik Bunda Sejahtera';
    $siteSubtitle = $siteSetting?->site_subtitle ?? 'Kesehatan Ibu & Anak';
    $waNumber = $contactSection?->whatsapp ?? $siteSetting?->whatsapp ?? 'https://wa.me/6281000000000';
    $waUrl = str_starts_with($waNumber, 'http') ? $waNumber : 'https://wa.me/' . preg_replace('/\D/', '', $waNumber);
    $hours = $contactSection?->operating_hours ?? 'Senin - Minggu, 08.00 - 20.00';
    $heroImage = $heroSection?->image_path
        ? Storage::url($heroSection->image_path)
        : 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=1920&q=85';
@endphp

<section id="home" class="clinic-hero">
    <figure class="clinic-hero-media">
        <img
            src="{{ $heroImage }}"
            alt="Suasana pelayanan {{ $siteName }}"
            class="h-full w-full object-cover"
            fetchpriority="high"
        />
        <figcaption class="clinic-hero-photo-caption">
            Foto fasilitas dan tim Klinik Bunda Sejahtera ditampilkan bila tersedia dari pengaturan; bila tidak, kami memakai foto ilustrasi.
        </figcaption>
    </figure>

    <div class="clinic-hero-inner">
        <div class="clinic-hero-rail">
            <h1 class="clinic-hero-title">
                Kesehatan Ibu &amp; Anak, {{ $siteName }} untuk Setiap Tahap
                <span class="clinic-hero-highlight">Dengan tenaga profesional dan fasilitas yang nyaman, kami menemani kehamilan, persalinan, dan tumbuh kembang si kecil.</span>
            </h1>
            <p class="clinic-hero-lede">{{ $siteSubtitle }} — {{ $siteName }}</p>

            <div class="clinic-hero-actions mt-8 flex flex-wrap items-center gap-4">
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="book-button">Daftar sekarang</a>
                <a href="#layanan" class="book-link">Lihat layanan</a>
            </div>

            <div class="clinic-care-strip">
                <div class="clinic-care-item">
                    <span class="book-check" aria-hidden="true"></span>
                    <div>
                        <p class="clinic-care-title">Kehamilan</p>
                        <p class="book-note mt-1">Pemeriksaan rutin &amp; edukasi</p>
                    </div>
                </div>
                <div class="clinic-care-item">
                    <span class="book-check" aria-hidden="true"></span>
                    <div>
                        <p class="clinic-care-title">Persalinan</p>
                        <p class="book-note mt-1">Pendampingan persalinan</p>
                    </div>
                </div>
                <div class="clinic-care-item">
                    <span class="book-check" aria-hidden="true"></span>
                    <div>
                        <p class="clinic-care-title">Tumbuh kembang</p>
                        <p class="book-note mt-1">Imunisasi &amp; konsultasi anak</p>
                    </div>
                </div>
            </div>

            <div class="clinic-figures">
                <span><strong>Pengalaman {{ $siteSetting?->clinic_experience ?? '20' }} tahun</strong></span>
                <span><strong>{{ $siteSetting?->doctors_count ?? '24' }}+</strong> Dokter</span>
                <span><strong>{{ $siteSetting?->patients_count ?? '10.000' }}+</strong> Pasien</span>
            </div>

            <p class="clinic-hero-note">
                <span class="book-label">Buka</span> {{ $hours }}
                <span class="mx-2" aria-hidden="true">•</span>
                Konsultasi dan pendaftaran melalui WhatsApp tersedia setiap hari.
            </p>
        </div>
    </div>
</section>
