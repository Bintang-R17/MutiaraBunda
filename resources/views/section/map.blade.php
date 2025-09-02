{{-- resources/views/sections/map.blade.php --}}
<section class="map-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-4">
                <h2 class="section-title">Lokasi Kami</h2>
                <p class="lead">Temukan kami di lokasi yang mudah dijangkau</p>
            </div>
        </div>
        
        <div class="row">
            <!-- Google Maps -->
            <div class="col-lg-7 mb-4 mb-lg-0">
                <div class="maps-container-wrapper">
                    <iframe 
                        src="{{ config('app.google_maps_embed', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3955.018034827773!2d110.62539327588375!3d-7.5730120748059795!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a6bd204b31cd7%3A0x5784c2a362c89d63!2sMutiara%20Bunda%20Bidan%20Praktek%20Mom%20%26%20Baby%20Spa!5e0!3m2!1sid!2sid!4v1744789122459!5m2!1sid!2sid') }}" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        style="border:0; width: 100%; height: 450px; border-radius: 15px;">
                    </iframe>
                </div>
            </div>
            
            <!-- Location Info -->
            <div class="col-lg-5">
                <div class="alamat-info">
                    <div class="alamat-header">
                        <i class="bi bi-geo-alt-fill location-icon"></i>
                        <h3>Alamat Praktek</h3>
                    </div>
                    
                    <div class="alamat-detail">
                        <h4 class="facility-name">{{ config('app.clinic_name', 'Mutiara Bunda Bidan Praktek Mom & Baby Spa') }}</h4>
                        
                        <!-- Address -->
                        <p class="address-line">
                            <i class="bi bi-pin-map"></i> 
                            {{ config('app.clinic_address', 'Kopen, Teras, Boyolali, Jawa Tengah') }}
                        </p>
                        
                        <!-- Phone -->
                        <p class="phone-line">
                            <i class="bi bi-telephone-fill"></i> 
                            <a href="tel:{{ config('app.clinic_phone', '+6285725594681') }}">
                                {{ config('app.clinic_phone', '085725594681') }}
                            </a>
                        </p>
                        
                        <!-- Hours -->
                        <p class="hours-line">
                            <i class="bi bi-clock"></i> 
                            Buka: {{ config('app.operating_hours', 'Senin - Sabtu (06.00 - 20.00)') }}
                        </p>

                        <!-- Email -->
                        @if(config('app.clinic_email'))
                        <p class="email-line">
                            <i class="bi bi-envelope-fill"></i> 
                            <a href="mailto:{{ config('app.clinic_email') }}">
                                {{ config('app.clinic_email') }}
                            </a>
                        </p>
                        @endif
                        
                        <!-- Action Buttons -->
                        <div class="maps-actions">
                            <a href="{{ config('app.google_maps_link', 'https://maps.app.goo.gl/GUGN1ddwX1wi33Mc7') }}" 
                               target="_blank" 
                               class="btn btn-custom-secondary me-2 mb-2">
                                <i class="bi bi-google"></i> Buka di Google Maps
                            </a>
                            <a href="tel:{{ config('app.clinic_phone') }}" 
                               class="btn btn-custom-outline-secondary mb-2">
                                <i class="bi bi-telephone"></i> Hubungi Kami
                            </a>
                            <a href="https://wa.me/{{ str_replace(['+', '-', ' '], '', config('app.clinic_phone')) }}" 
                               target="_blank" 
                               class="btn btn-success mb-2 ms-2">
                                <i class="bi bi-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                        
                        <!-- Rating -->
                        <div class="rating-section mt-3">
                            <div class="stars">
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <i class="bi bi-star-fill text-warning"></i>
                                <span class="rating-text ms-2 fw-bold">{{ config('app.google_rating', '5.0') }}</span>
                            </div>
                            <small class="review-count text-muted d-block">
                                {{ config('app.google_reviews_count', '144') }} ulasan di Google Maps
                            </small>
                        </div>

                        <!-- Additional Info -->
                        <div class="additional-info mt-4">
                            <div class="info-item mb-2">
                                <i class="bi bi-car-front text-primary me-2"></i>
                                <span>Parkir tersedia</span>
                            </div>
                            <div class="info-item mb-2">
                                <i class="bi bi-universal-access text-primary me-2"></i>
                                <span>Akses kursi roda</span>
                            </div>
                            <div class="info-item mb-2">
                                <i class="bi bi-credit-card text-primary me-2"></i>
                                <span>Terima kartu debit/kredit</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transportation Info -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="bg-light p-4 rounded-4">
                    <h4 class="text-center mb-4">Cara Menuju Klinik</h4>
                    <div class="row g-4">
                        <div class="col-md-4 text-center">
                            <i class="bi bi-bus-front text-primary mb-3" style="font-size: 3rem;"></i>
                            <h6>Transportasi Umum</h6>
                            <p class="text-muted small">
                                Tersedia angkutan umum menuju lokasi. 
                                Turun di halte terdekat dan jalan kaki 5 menit.
                            </p>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="bi bi-car-front text-primary mb-3" style="font-size: 3rem;"></i>
                            <h6>Kendaraan Pribadi</h6>
                            <p class="text-muted small">
                                Akses mudah dari jalan utama dengan area parkir 
                                yang luas dan aman.
                            </p>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="bi bi-bicycle text-primary mb-3" style="font-size: 3rem;"></i>
                            <h6>Ojek Online</h6>
                            <p class="text-muted small">
                                Dapat diakses melalui berbagai aplikasi ojek online 
                                dengan mudah.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>