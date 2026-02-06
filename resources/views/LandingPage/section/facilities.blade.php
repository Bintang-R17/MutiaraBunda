{{-- resources/views/sections/facilities.blade.php --}}
<section id="fasilitas" class="py-5 bg-light-blue">
    <div class="container py-5">
        <h2 class="text-center section-title">Fasilitas Kami</h2>
        <div class="row g-4">
            @forelse($facilities as $facility)
            <div class="col-md-3 col-6">
                <div class="card h-100 text-center p-4 facility-card">
                    <div class="mb-3">
                        <i class="{{ $facility->icon }} feature-icon"></i>
                    </div>
                    <h5>{{ $facility->title }}</h5>
                    <p class="text-muted">{{ $facility->description }}</p>
                </div>
            </div>
            @empty
            <div class="col-12 text-center">
                <p class="text-muted">Data fasilitas belum tersedia.</p>
            </div>
            @endforelse
        </div>
        
        <!-- Additional Facilities Info -->
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto text-center">
                <div class="bg-white p-4 rounded-4 shadow-sm">
                    <h4 class="mb-3">Standar Keamanan & Kebersihan</h4>
                    <p class="mb-4">
                        Semua fasilitas kami mengikuti protokol kesehatan yang ketat dan standar internasional 
                        untuk memastikan keamanan dan kenyamanan pasien.
                    </p>
                    <div class="row text-center">
                        <div class="col-md-4">
                            <i class="bi bi-shield-check text-success mb-2" style="font-size: 2rem;"></i>
                            <h6>Sterilisasi Alat</h6>
                            <small class="text-muted">Sterilisasi berkala</small>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-person-check text-primary mb-2" style="font-size: 2rem;"></i>
                            <h6>Protokol Kesehatan</h6>
                            <small class="text-muted">Standar WHO</small>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-heart-pulse text-danger mb-2" style="font-size: 2rem;"></i>
                            <h6>Pelayanan 24/7</h6>
                            <small class="text-muted">Siap sedia</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>