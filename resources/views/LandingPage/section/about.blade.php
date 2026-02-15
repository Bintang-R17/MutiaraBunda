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