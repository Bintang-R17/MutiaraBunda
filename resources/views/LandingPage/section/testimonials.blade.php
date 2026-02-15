{{-- resources/views/sections/testimonials.blade.php --}}
<section id="testimonial" class="py-5">
    <div class="container py-5">
        <h2 class="text-center section-title">Apa Kata Pasien Kami</h2>
        
        @php
            $testimonials = \App\Models\Testimonial::active()->latest()->take(6)->get();
            $totalTestimonials = \App\Models\Testimonial::active()->count();
            $averageRating = \App\Models\Testimonial::active()->avg('rating');
        @endphp

        @if($testimonials->count() > 0)
            <div class="row g-4">
                @foreach($testimonials as $testimonial)
                <div class="col-md-4">
                    <div class="testimonial-card h-100">
                        <div class="testimonial-header mb-3">
                            <div class="d-flex align-items-center">
                                @if($testimonial->photo && file_exists(public_path('assets/images/testimonials/' . $testimonial->photo)))
                                    <img src="{{ asset('assets/images/testimonials/' . $testimonial->photo) }}" 
                                         alt="{{ $testimonial->name }}" 
                                         class="rounded-circle me-3" 
                                         width="60" height="60"
                                         style="object-fit: cover;">
                                @else
                                    <div class="rounded-circle me-3 bg-primary d-flex align-items-center justify-content-center text-white" 
                                         style="width: 60px; height: 60px; font-size: 24px; font-weight: 600;">
                                        {{ strtoupper(substr($testimonial->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h6 class="mb-1">{{ $testimonial->name }}</h6>
                                    @if($testimonial->service)
                                        <small class="text-muted">{{ $testimonial->service }}</small>
                                    @endif
                                    <div class="text-warning">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= floor($testimonial->rating))
                                                <i class="bi bi-star-fill"></i>
                                            @elseif($i <= $testimonial->rating)
                                                <i class="bi bi-star-half"></i>
                                            @else
                                                <i class="bi bi-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                        <p class="mb-3">"{{ $testimonial->message }}"</p>
                        <small class="text-muted">
                            <i class="bi bi-clock me-1"></i>{{ $testimonial->created_at->diffForHumans() }}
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
                                <h2 class="text-primary mb-1">{{ number_format($averageRating, 1) }}</h2>
                                <div class="text-warning mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($averageRating))
                                            <i class="bi bi-star-fill"></i>
                                        @elseif($i <= $averageRating)
                                            <i class="bi bi-star-half"></i>
                                        @else
                                            <i class="bi bi-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <small class="text-muted">Rating Rata-rata</small>
                            </div>
                            <div class="col-md-3">
                                <h3 class="text-success mb-1">{{ round(($averageRating / 5) * 100) }}%</h3>
                                <small class="text-muted">Kepuasan Pasien</small>
                            </div>
                            <div class="col-md-3">
                                <h3 class="text-info mb-1">{{ $totalTestimonials }}+</h3>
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
        @else
            <!-- Empty State -->
            <div class="text-center py-5">
                <i class="bi bi-chat-quote text-muted" style="font-size: 4rem;"></i>
                <p class="text-muted mt-3">Belum ada testimonial dari pasien.</p>
            </div>
        @endif

        <!-- CTA for Reviews -->
        <div class="text-center mt-4">
            <p class="mb-3">Pernah berkunjung ke klinik kami?</p>
            <a href="#kontak" class="btn btn-custom-outline-secondary">
                <i class="bi bi-star me-2"></i>Berikan Ulasan Anda
            </a>
        </div>
    </div>
</section>
