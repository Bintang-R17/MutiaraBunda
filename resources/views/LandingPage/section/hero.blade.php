{{-- resources/views/sections/hero.blade.php --}}
<section id="home" class="hero-section bg-white" style="padding-top: 180px; padding-bottom: 120px;">
    <!-- Premium Decor -->
    <div class="blur-decor decor-primary" style="top: -10%; right: -5%; width: 500px; height: 500px;"></div>
    <div class="blur-decor decor-secondary" style="bottom: 10%; left: -5%; width: 400px; height: 400px; opacity: 0.1;"></div>
    
    <div class="container position-relative">
        @if($heroSection)
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="hero-content pe-lg-5">
                    @if($heroSection->badge_1_text)
                    <div class="reveal badge-pill mb-4 d-inline-flex align-items-center py-2 px-3 rounded-pill bg-primary-soft shadow-sm border border-primary-light border-opacity-10">
                        <span class="pulse-dot me-2" style="width: 8px; height: 8px; background: var(--primary); border-radius: 50%; box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.1);"></span>
                        <span class="fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.1em; color: var(--primary);">{{ $heroSection->badge_1_text }}</span>
                    </div>
                    @endif
                    
                    <h1 class="reveal display-title display-1 mb-4" style="max-width: 90%;">
                        {{ $heroSection->title }} 
                        @if($heroSection->highlighted_text)
                        <span class="text-gradient d-block">{{ $heroSection->highlighted_text }}</span>
                        @endif
                    </h1>
                    
                    <p class="reveal lead mb-5 text-slate-600" style="font-size: 1.25rem; max-width: 85%;">
                        {{ $heroSection->description }}
                    </p>
                    
                    <div class="reveal d-flex flex-wrap gap-4">
                        <a href="{{ $heroSection->primary_button_link }}" class="btn-premium btn-premium-primary">
                            {{ $heroSection->primary_button_text }} <i class="fas fa-arrow-right-long ms-2"></i>
                        </a>
                        @if($heroSection->secondary_button_link)
                        <a href="{{ $heroSection->secondary_button_link }}" class="btn-premium btn-premium-outline">
                            {{ $heroSection->secondary_button_text }}
                        </a>
                        @endif
                    </div>

                    @if($heroSection->badge_2_text)
                    <div class="reveal mt-5 pt-4 d-flex align-items-center" style="border-top: 1px solid var(--slate-100);">
                        <div class="d-flex me-4">
                            <i class="fas fa-check-circle text-primary me-2"></i>
                            <span class="text-slate-900 fw-bold small uppercase tracking-wider">Terpercaya</span>
                        </div>
                        <span class="text-slate-400 fw-medium" style="font-size: 0.9rem;">{{ $heroSection->badge_2_text }}</span>
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="col-lg-5">
                <div class="hero-image-container position-relative reveal">
                    <!-- Premium Glass Stats -->
                    <div class="position-absolute top-10 start-0 m-4 p-4 rounded-4 shadow-xl card-premium d-none d-md-block" style="padding: 24px !important; backdrop-filter: blur(15px); border: 1px solid var(--glass-border);">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0 bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; font-size: 1.25rem;">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-slate-900">{{ $heroSection->doctors_count }}+</h5>
                                <p class="small text-slate-500 mb-0 fw-medium">Ahli Medis</p>
                            </div>
                        </div>
                    </div>

                    <!-- Main Image with Mask -->
                    <div class="hero-main-mask shadow-xl" style="border-radius: 4rem 4rem 10rem 4rem; overflow: hidden; border: 8px solid var(--white);">
                        @if($heroSection->hero_image)
                            <img src="{{ asset('storage/' . $heroSection->hero_image) }}" 
                                 alt="BPM Mutiara Bunda"
                                 class="img-fluid w-100 object-fit-cover" style="height: 640px; transform: scale(1.1); transition: transform 0.5s ease;">
                        @else
                            <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=2053&auto=format&fit=crop" 
                                 alt="BPM Mutiara Bunda"
                                 class="img-fluid w-100 object-fit-cover" style="height: 640px;">
                        @endif
                    </div>
                    
                    <!-- Decorative Grid -->
                    <div style="position: absolute; bottom: -30px; right: -30px; width: 140px; height: 140px; background-image: radial-gradient(var(--primary-light) 2px, transparent 2px); background-size: 20px 20px; z-index: -1; opacity: 0.3;"></div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-5 reveal">
            <h1 class="display-title mb-4">Masa Depan Kesehatan <span class="text-gradient">Ada Di Sini</span></h1>
            <p class="text-muted lead mb-5">Silakan aktifkan konten hero Anda melalui dashboard admin untuk melihat tampilan penuh.</p>
        </div>
        @endif
    </div>
</section>

<style>
.hero-main-mask img:hover { transform: scale(1) !important; }
</style>