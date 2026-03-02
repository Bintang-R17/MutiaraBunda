{{-- resources/views/sections/services.blade.php --}}
<section id="layanan" class="bg-premium-slate">
    <div class="container">
        <div class="row mb-5 justify-content-center text-center reveal">
            <div class="col-lg-8">
                <div class="badge-pill mb-3 d-inline-flex align-items-center py-2 px-3 rounded-pill bg-primary-soft">
                    <span class="fw-bold text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.1em; color: var(--primary);">Layanan Kami</span>
                </div>
                <h2 class="section-title">Solusi Kesehatan <span class="text-gradient">Terpadu & Modern</span></h2>
                <p class="text-slate-600 lead mx-auto" style="max-width: 700px;">
                    Menghadirkan standar pelayanan medis tertinggi dengan dukungan teknologi mutakhir dan tenaga ahli berpengalaman.
                </p>
            </div>
        </div>

        @if($services && $services->count() > 0)
        <div class="row g-4">
            @foreach($services as $service)
            <div class="col-md-6 col-lg-4 reveal">
                <div class="card-premium">
                    <div class="card-icon-box">
                        <i class="{{ $service->icon }}"></i>
                    </div>
                    <h4 class="fw-bold mb-3 text-slate-900">{{ $service->title }}</h4>
                    <p class="text-slate-600 mb-4" style="font-size: 0.95rem;">{{ $service->description }}</p>
                    <a href="#layanan-detail" class="text-decoration-none fw-bold text-primary d-inline-flex align-items-center premium-link">
                        Lihat Detail <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-5 bg-white rounded-4 shadow-sm reveal">
            <div class="card-icon-box mx-auto mb-4">
                <i class="bi bi-info-circle"></i>
            </div>
            <p class="text-slate-600 fw-medium">Layanan premium kami sedang dipersiapkan. Silakan hubungi kami untuk informasi lebih lanjut.</p>
        </div>
        @endif
    </div>
</section>

<style>
.premium-link { transition: all 0.3s ease; }
.premium-link:hover { gap: 16px !important; color: var(--primary-light) !important; }
</style>