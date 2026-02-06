{{-- resources/views/sections/hero.blade.php --}}
<section id="home" class="jumbotron-bg hero-section">
    <div class="container">
        @if($heroSection)
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown">
                    {{ $heroSection->title }} 
                    @if($heroSection->highlighted_text)
                    <span class="custom-primary-text">{{ $heroSection->highlighted_text }}</span>
                    @endif
                </h1>
                <p class="lead mb-4 animate__animated animate__fadeIn animate__delay-1s">
                    {{ $heroSection->description }}
                </p>
                <div class="d-flex flex-wrap gap-2 animate__animated animate__fadeIn animate__delay-2s">
                    <a href="{{ $heroSection->primary_button_link }}" class="btn btn-custom-secondary btn-lg px-4 rounded-pill">
                        <i class="bi bi-heart-pulse me-2"></i>{{ $heroSection->primary_button_text }}
                    </a>
                    @if($heroSection->secondary_button_link)
                    <a href="{{ $heroSection->secondary_button_link }}" class="btn btn-custom-outline-secondary btn-lg px-4 rounded-pill">
                        <i class="bi bi-telephone me-2"></i>{{ $heroSection->secondary_button_text }}
                    </a>
                    @endif
                </div>

                @if($heroSection->badge_1_text || $heroSection->badge_2_text)
                <div class="mt-4 d-flex flex-wrap gap-3 animate__animated animate__fadeIn animate__delay-1s">
                    @if($heroSection->badge_1_text)
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-custom-tosca text-white rounded-circle p-2 me-2">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <span>{{ $heroSection->badge_1_text }}</span>
                    </div>
                    @endif
                    @if($heroSection->badge_2_text)
                    <div class="d-flex align-items-center">
                        <div class="bg-custom-tosca bg-primary text-white rounded-circle p-2 me-2">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <span>{{ $heroSection->badge_2_text }}</span>
                    </div>
                    @endif
                </div>
                @endif
            </div>
            
            <div class="col-lg-6">
                <div class="position-relative">
                    @if($heroSection->hero_image)
                        <img src="{{ asset('storage/' . $heroSection->hero_image) }}" 
                             alt="Klinik Mutiara Bunda"
                             class="img-fluid rounded-4 shadow-lg animate__animated animate__fadeInRight">
                    @else
                        <img src="{{ asset('assets/images/hero-image.jpg') }}" 
                             alt="Klinik Mutiara Bunda"
                             class="img-fluid rounded-4 shadow-lg animate__animated animate__fadeInRight">
                    @endif
                    <div class="position-absolute bottom-0 start-0 bg-white p-3 rounded shadow-sm m-3 animate__animated animate__fadeInUp animate__delay-1s">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle p-2 me-2">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ $heroSection->doctors_count }}+</h6>
                                <small class="text-muted">Dokter Spesialis</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center">
            <p>Data hero section belum tersedia. Silakan tambahkan melalui panel admin.</p>
        </div>
        @endif
    </div>
</section>