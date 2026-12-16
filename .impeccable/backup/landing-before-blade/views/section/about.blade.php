@php
    $siteName = $siteSetting?->site_name ?? 'Klinik Bunda Sejahtera';
    $aboutTitle = $aboutSection?->title ?? 'Kesehatan dimulai dari rumah.';
    $aboutLead = $aboutSection?->lead_text ?? 'Kami percaya perawatan yang baik dimulai dari kepercayaan yang dibangun perlahan, satu kunjungan dalam satu waktu.';
    $aboutDescription = $aboutSection?->description ?? 'Klinik Bunda Sejahtera hadir sebagai ruang aman bagi ibu, bayi, dan keluarga. Kami menggabungkan layanan kebidanan yang profesional dengan sikap ramah, agar setiap pertanyaan kecil mendapat jawaban yang jelas.';
    $aboutVision = $aboutSection?->vision ?? 'Menjadi klinik ibu dan anak yang dipercaya keluarga, dengan layanan aman, nyaman, dan berpusat pada kesehatan jangka panjang.';
    $aboutMission = $aboutSection?->mission ?? 'Mendampingi setiap fase kehamilan dan tumbuh kembang anak melalui pemeriksaan rutin, edukasi, dan fasilitas yang bersih serta modern.';
    $patients = $aboutSection?->patients_count ?? 5000;
    $doctors = $aboutSection?->doctors_count ?? 8;
    $years = $aboutSection?->experience_years ?? 14;

    $aboutPath = $aboutSection?->image_path ? 'storage/' . $aboutSection->image_path : null;
    $localAbout = 'storage/about-sections/hIEo4DgCPFVHvpnKuX8ZqYj16eHBZNaSI2mwyS1l.jpg';
    $aboutImage = $aboutPath && file_exists(public_path($aboutPath))
        ? asset($aboutPath)
        : (file_exists(public_path($localAbout)) ? asset($localAbout) : 'https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=2070&auto=format&fit=crop');
@endphp

<section id="tentang" class="book-section">
    <div class="book-wrap">
        <div class="book-spread">
            <div class="book-page lg:col-span-6">
                <div class="book-page-pad">
                    <h2 class="book-title-sm">{{ $aboutTitle }}</h2>
                    <p class="mt-6 text-lg font-semibold leading-relaxed text-sage">{{ $aboutLead }}</p>
                    <p class="book-lede mt-5">{{ $aboutDescription }}</p>

                    <div class="book-list mt-10">
                        <div class="book-row grid-cols-[auto_1fr]">
                            <span class="book-folio">{{ number_format($patients) }}+</span>
                            <p class="book-note">Keluarga yang pernah kami dampingi</p>
                        </div>
                        <div class="book-row grid-cols-[auto_1fr]">
                            <span class="book-folio">{{ $doctors }}</span>
                            <p class="book-note">Tenaga medis yang hadir setiap hari</p>
                        </div>
                        <div class="book-row grid-cols-[auto_1fr]">
                            <span class="book-folio">{{ $years }}</span>
                            <p class="book-note">Tahun praktik merawat ibu dan anak</p>
                        </div>
                    </div>

                    <div class="book-list mt-10">
                        <div class="book-row grid-cols-[auto_1fr]">
                            <span class="book-label-leaf">Visi</span>
                            <p class="book-note">{{ $aboutVision }}</p>
                        </div>
                        <div class="book-row grid-cols-[auto_1fr]">
                            <span class="book-label-stamp">Misi</span>
                            <p class="book-note">{{ $aboutMission }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="book-page lg:col-span-6">
                <figure>
                    <div class="aspect-[4/5] w-full sm:aspect-[5/6] lg:aspect-[4/5]">
                        <img src="{{ $aboutImage }}" alt="Suasana {{ $siteName }}" class="h-full w-full object-cover" loading="lazy">
                    </div>
                    <figcaption class="book-caption">
                        Setiap kelahiran adalah keajaiban. Kami memastikan perjalanannya senyaman mungkin.
                    </figcaption>
                </figure>
            </div>
        </div>
    </div>
</section>
