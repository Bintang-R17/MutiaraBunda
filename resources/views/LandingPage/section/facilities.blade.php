{{-- resources/views/sections/facilities.blade.php --}}
<section id="fasilitas" class="bg-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 reveal">
            <div class="col-lg-8">
                <div class="badge-pill mb-3 d-inline-flex align-items-center py-2 px-3 rounded-pill bg-primary-soft">
                    <span class="fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.1em; color: var(--primary);">Fasilitas Kami</span>
                </div>
                <h2 class="section-title">Infrastruktur Medis <span class="text-gradient">Berstandar Global</span></h2>
                <p class="text-slate-600 lead mx-auto" style="max-width: 700px;">
                    Kami menginvestasikan sumber daya terbaik untuk memastikan fasilitas kami tetap modern, steril, dan nyaman bagi pemulihan Anda.
                </p>
            </div>
        </div>

        <div class="row g-4 mb-5">
            @forelse($facilities as $facility)
            <div class="col-md-6 col-lg-3 reveal">
                <div class="card-premium text-center py-5 px-4">
                    <div class="card-icon-box mx-auto mb-4" style="width: 64px; height: 64px; font-size: 1.5rem;">
                        <i class="{{ $facility->icon }}"></i>
                    </div>
                    <h5 class="fw-bold mb-3 text-slate-900">{{ $facility->title }}</h5>
                    <p class="text-slate-600 small mb-0">{{ $facility->description }}</p>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 bg-premium-slate rounded-4 reveal">
                <p class="text-slate-400 fw-medium">Detail fasilitas premium akan segera diperbarui.</p>
            </div>
            @endforelse
        </div>
        
        <!-- Premium Assurance Banner -->
        <div class="row mt-5">
            <div class="col-lg-11 mx-auto reveal">
                <div class="card-premium p-0 overflow-hidden border-0 shadow-xl" style="background: var(--slate-900);">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-lg-5 position-relative d-none d-lg-block">
                            <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?q=80&w=2070&auto=format&fit=crop" class="img-fluid h-100 object-fit-cover" alt="Sterility Assurance">
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(90deg, transparent, var(--slate-900));"></div>
                        </div>
                        <div class="col-lg-7 p-5">
                            <div class="px-md-3">
                                <h3 class="fw-bold mb-4" style="color: #ffffff;">Lingkungan Steril & Aman <span style="color: #14B8A6;">Adalah Janji Kami</span></h3>
                                <p class="mb-5" style="line-height: 1.8; color: #94A3B8;">
                                    Setiap sudut fasilitas BPM Mutiara Bunda dipantau secara ketat dengan protokol sterilisasi berstandar internasional untuk menjamin keamanan Anda dan keluarga.
                                </p>
                                
                                <div class="row g-4">
                                    <div class="col-sm-4">
                                        <div class="d-flex flex-column align-items-center text-center">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; font-size: 1.5rem; background: rgba(255,255,255,0.08); color: #14B8A6;">
                                                <i class="fas fa-virus-slash"></i>
                                            </div>
                                            <h6 class="fw-bold mb-1" style="color: #ffffff;">99.9% Steril</h6>
                                            <small style="color: #64748B;">Udara & Permukaan</small>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="d-flex flex-column align-items-center text-center">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; font-size: 1.5rem; background: rgba(255,255,255,0.08); color: #14B8A6;">
                                                <i class="fas fa-notes-medical"></i>
                                            </div>
                                            <h6 class="fw-bold mb-1" style="color: #ffffff;">WHO Protocol</h6>
                                            <small style="color: #64748B;">Standar Medis</small>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="d-flex flex-column align-items-center text-center">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 56px; height: 56px; font-size: 1.5rem; background: rgba(255,255,255,0.08); color: #14B8A6;">
                                                <i class="fas fa-clock"></i>
                                            </div>
                                            <h6 class="fw-bold mb-1" style="color: #ffffff;">Siaga 24/7</h6>
                                            <small style="color: #64748B;">Unit Gawat Darurat</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>