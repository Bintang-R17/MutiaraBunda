{{-- resources/views/sections/hero.blade.php --}}
<section id="home" class="jumbotron-bg hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown">
                    Kesehatan Keluarga Anda <span class="custom-primary-text">Prioritas Kami</span>
                </h1>
                <p class="lead mb-4 animate__animated animate__fadeIn animate__delay-1s">
                    {{ config('app.clinic_description', 'Klinik Mutiara Bunda memberikan pelayanan kesehatan terbaik dengan pendekatan holistik, didukung oleh tim medis profesional dan fasilitas modern untuk kenyamanan Anda.') }}
                </p>
                <div class="d-flex flex-wrap gap-2 animate__animated animate__fadeIn animate__delay-2s">
                    <a href="#layanan" class="btn btn-custom-secondary btn-lg px-4 rounded-pill">
                        <i class="bi bi-heart-pulse me-2"></i>Layanan Kami
                    </a>
                    <a href="tel:{{ config('app.clinic_phone', '+6285725594681') }}" class="btn btn-custom-outline-secondary btn-lg px-4 rounded-pill">
                        <i class="bi bi-telephone me-2"></i>Hubungi Sekarang
                    </a>
                </div>

                <div class="mt-4 d-flex flex-wrap gap-3 animate__animated animate__fadeIn animate__delay-1s">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-custom-tosca text-white rounded-circle p-2 me-2">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <span>Berpengalaman {{ config('app.clinic_experience', '10') }} th+</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="bg-custom-tosca bg-primary text-white rounded-circle p-2 me-2">
                            <i class="bi bi-check-lg"></i>
                        </div>
                        <span>Fasilitas Modern</span>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="{{ asset('assets/images/hero-image.jpg') }}" 
                         alt="Klinik Mutiara Bunda"
                         class="img-fluid rounded-4 shadow-lg animate__animated animate__fadeInRight">
                    <div class="position-absolute bottom-0 start-0 bg-white p-3 rounded shadow-sm m-3 animate__animated animate__fadeInUp animate__delay-1s">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white rounded-circle p-2 me-2">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">{{ config('app.doctors_count', '10') }}+</h6>
                                <small class="text-muted">Dokter Spesialis</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>