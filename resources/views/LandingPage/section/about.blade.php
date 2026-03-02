{{-- resources/views/sections/about.blade.php --}}
<section id="tentang" class="bg-white overflow-hidden">
    <!-- Premium Decor -->
    <div class="blur-decor decor-primary" style="bottom: -10%; left: -5%; width: 600px; height: 600px; opacity: 0.05;"></div>
    
    <div class="container position-relative">
        @if($aboutSection)
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-image-stack position-relative reveal">
                    <!-- Layered Image Composition -->
                    <div class="reveal reveal-delay-1 shadow-xl" style="border-radius: 3rem; overflow: hidden; border: 12px solid var(--white);">
                        @if($aboutSection->image_path)
                            <img src="{{ asset($aboutSection->image_path) }}" 
                                 alt="{{ $aboutSection->title }}" 
                                 class="img-fluid w-100 object-fit-cover" style="height: 540px;">
                        @else
                            <img src="https://images.unsplash.com/photo-1576091160550-217359f4ecf8?q=80&w=2070&auto=format&fit=crop" 
                                 alt="Modern Clinic" 
                                 class="img-fluid w-100 object-fit-cover" style="height: 540px;">
                        @endif
                    </div>
                    
                    <!-- Floating Experience Badge -->
                    <div class="position-absolute bottom-0 end-0 m-4 p-4 card-premium reveal reveal-delay-2" style="padding: 24px !important; backdrop-filter: blur(15px); border: 1px solid var(--glass-border);">
                        <div class="text-center">
                            <h2 class="display-title text-primary mb-0">{{ $aboutSection->experience_years }}</h2>
                            <p class="small text-slate-500 fw-bold uppercase tracking-widest mb-0">Tahun Dedikasi</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="about-text-content ps-lg-4">
                    <div class="badge-pill mb-3 reveal d-inline-flex align-items-center py-2 px-3 rounded-pill bg-primary-soft">
                        <span class="fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.1em; color: var(--primary);">Tentang Kami</span>
                    </div>
                    
                    <h2 class="section-title reveal reveal-delay-1">{{ $aboutSection->title }}</h2>
                    
                    <p class="lead fw-bold mb-4 text-slate-900 reveal reveal-delay-2" style="font-size: 1.35rem; line-height: 1.4;">
                        {{ $aboutSection->lead_text }}
                    </p>
                    
                    <p class="text-slate-600 mb-5 reveal reveal-delay-3" style="line-height: 1.9; font-size: 1.05rem;">
                        {{ $aboutSection->description }}
                    </p>
                    
                    <!-- Advanced Features List -->
                    <div class="row g-4 mb-5 reveal reveal-delay-3">
                        @php
                            $features = [
                                'service_24h' => ['icon' => 'fas fa-clock-rotate-left', 'label' => 'Akses 24/7'],
                                'professional_team' => ['icon' => 'fas fa-user-doctor', 'label' => 'Spesialis Ahli'],
                                'modern_equipment' => ['icon' => 'fas fa-microscope', 'label' => 'Teknologi AI'],
                                'clean_environment' => ['icon' => 'fas fa-hand-sparkles', 'label' => 'Higienitas Total']
                            ];
                        @endphp
                        
                        @foreach($features as $key => $feature)
                            @if(isset($aboutSection->$key) && $aboutSection->$key)
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 bg-primary-soft text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="{{ $feature['icon'] }}" style="font-size: 0.9rem;"></i>
                                    </div>
                                    <span class="fw-bold text-slate-900" style="font-size: 0.9rem;">{{ $feature['label'] }}</span>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Modern Stats Bar -->
                    <div class="row g-4 pt-4 border-top border-slate-100 reveal reveal-delay-3">
                        <div class="col-6">
                            <h3 class="display-title text-slate-900 mb-1">{{ number_format($aboutSection->patients_count) }}+</h3>
                            <p class="small text-slate-500 fw-bold uppercase tracking-widest mb-0">Pasien Terlayani</p>
                        </div>
                        <div class="col-6">
                            <h3 class="display-title text-slate-900 mb-1">{{ $aboutSection->doctors_count }}+</h3>
                            <p class="small text-slate-500 fw-bold uppercase tracking-widest mb-0">Tenaga Medis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-5 bg-premium-slate rounded-5 reveal">
            <h2 class="display-title mb-3">Visi Kami Untuk <span class="text-gradient">Keluarga Anda</span></h2>
            <p class="text-slate-600 fw-medium">Konten profil BPM kami sedang dalam tahap finalisasi.</p>
        </div>
        @endif
    </div>
</section>