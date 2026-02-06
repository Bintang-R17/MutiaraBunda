{{-- resources/views/sections/about.blade.php --}}
<section id="tentang" class="py-5 bg-light-green">
    <div class="container py-5">
        @if($aboutSection)
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                @if($aboutSection->image_path)
                    <img src="{{ asset($aboutSection->image_path) }}" 
                         alt="{{ $aboutSection->title }}" 
                         class="img-fluid rounded-4 shadow">
                @else
                    <div class="bg-secondary rounded-4 d-flex align-items-center justify-content-center" style="min-height: 400px;">
                        <i class="fas fa-image fa-5x text-white"></i>
                    </div>
                @endif
            </div>
            <div class="col-lg-6">
                <h2 class="mb-4">{{ $aboutSection->title }}</h2>
                <p class="lead mb-4">
                    {{ $aboutSection->lead_text }}
                </p>
                <p class="mb-4">
                    {{ $aboutSection->description }}
                </p>
                
                <!-- Features Grid -->
                <div class="row mt-4">
                    @if($aboutSection->service_24h)
                    <div class="col-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-check-circle-fill text-primary me-2" style="font-size: 1.5rem"></i>
                            <span>Pelayanan 24 Jam</span>
                        </div>
                    </div>
                    @endif
                    
                    @if($aboutSection->professional_team)
                    <div class="col-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-check-circle-fill text-primary me-2" style="font-size: 1.5rem"></i>
                            <span>Tim Medis Profesional</span>
                        </div>
                    </div>
                    @endif
                    
                    @if($aboutSection->modern_equipment)
                    <div class="col-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-check-circle-fill text-primary me-2" style="font-size: 1.5rem"></i>
                            <span>Peralatan Modern</span>
                        </div>
                    </div>
                    @endif
                    
                    @if($aboutSection->clean_environment)
                    <div class="col-6">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-check-circle-fill text-primary me-2" style="font-size: 1.5rem"></i>
                            <span>Lingkungan Bersih</span>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Statistics -->
                <div class="row mt-4 pt-4 border-top">
                    <div class="col-4 text-center">
                        <h3 class="text-primary mb-1">{{ number_format($aboutSection->patients_count) }}+</h3>
                        <small class="text-muted">Pasien Dilayani</small>
                    </div>
                    <div class="col-4 text-center">
                        <h3 class="text-primary mb-1">{{ $aboutSection->doctors_count }}+</h3>
                        <small class="text-muted">Dokter Ahli</small>
                    </div>
                    <div class="col-4 text-center">
                        <h3 class="text-primary mb-1">{{ $aboutSection->experience_years }}</h3>
                        <small class="text-muted">Tahun Berpengalaman</small>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center">
            <p class="text-muted">Data section about belum tersedia. Silakan tambahkan melalui panel admin.</p>
        </div>
        @endif
    </div>
</section>

{{-- resources/views/sections/testimonials.blade.php --}}
<section class="py-5">
    <div class="container py-5">
        <h2 class="text-center section-title">Apa Kata Pasien Kami</h2>
        <div class="row g-4">
            @php
            $testimonials = [
                [
                    'name' => 'Siti Nurhaliza',
                    'photo' => 'testimonial-1.jpg',
                    'rating' => 5,
                    'message' => 'Pelayanan di Klinik Mutiara Bunda sangat baik. Dokter dan stafnya ramah serta profesional. Fasilitas juga lengkap dan bersih.',
                    'service' => 'Pemeriksaan Umum',
                    'date' => '2 minggu yang lalu'
                ],
                [
                    'name' => 'Ahmad Rizki',
                    'photo' => 'testimonial-2.jpg',
                    'rating' => 4.5,
                    'message' => 'Saya sangat puas dengan penanganan kesehatan anak saya. Dokter spesialis anaknya sangat sabar dan telaten dalam menjelaskan kondisi kesehatan.',
                    'service' => 'Spesialis Anak',
                    'date' => '1 bulan yang lalu'
                ],
                [
                    'name' => 'Maya Indah',
                    'photo' => 'testimonial-3.jpg',
                    'rating' => 5,
                    'message' => 'Proses pemeriksaan cepat dan ruang tunggu nyaman. Harga yang ditawarkan juga terjangkau dengan kualitas pelayanan yang baik.',
                    'service' => 'Kebidanan',
                    'date' => '3 minggu yang lalu'
                ]
            ];
            @endphp

            @foreach($testimonials as $testimonial)
            <div class="col-md-4">
                <div class="testimonial-card h-100">
                    <div class="testimonial-header mb-3">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('assets/images/testimonials/' . $testimonial['photo']) }}" 
                                 alt="{{ $testimonial['name'] }}" 
                                 class="rounded-circle me-3" 
                                 width="60" height="60"
                                 style="object-fit: cover;">
                            <div>
                                <h6 class="mb-1">{{ $testimonial['name'] }}</h6>
                                <small class="text-muted">{{ $testimonial['service'] }}</small>
                                <div class="text-warning">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($testimonial['rating']))
                                            <i class="bi bi-star-fill"></i>
                                        @elseif($i <= $testimonial['rating'])
                                            <i class="bi bi-star-half"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="mb-3">"{{ $testimonial['message'] }}"</p>
                    <small class="text-muted">
                        <i class="bi bi-clock me-1"></i>{{ $testimonial['date'] }}
                    </small>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Review Summary -->
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto">
                <div class="bg-light p-4 rounded-4 text-center">
                    <div class="row">
                        <div class="col-md-3">
                            <h2 class="text-primary mb-1">4.8</h2>
                            <div class="text-warning mb-2">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                            <small class="text-muted">Rating Rata-rata</small>
                        </div>
                        <div class="col-md-3">
                            <h3 class="text-success mb-1">98%</h3>
                            <small class="text-muted">Kepuasan Pasien</small>
                        </div>
                        <div class="col-md-3">
                            <h3 class="text-info mb-1">500+</h3>
                            <small class="text-muted">Ulasan Positif</small>
                        </div>
                        <div class="col-md-3">
                            <h3 class="text-warning mb-1">24/7</h3>
                            <small class="text-muted">Layanan Tersedia</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA for Reviews -->
        <div class="text-center mt-4">
            <p class="mb-3">Pernah berkunjung ke klinik kami?</p>
            {{-- <a href="{{ route('testimonial.create') }}" class="btn btn-custom-outline-secondary">
                <i class="bi bi-star me-2"></i>Berikan Ulasan Anda
            </a> --}}
        </div>
    </div>
</section>