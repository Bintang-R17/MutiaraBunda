{{-- resources/views/partials/navbar.blade.php --}}
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">            
            @if($siteSetting && $siteSetting->logo_path)
                <img src="{{ asset($siteSetting->logo_path) }}" alt="{{ $siteSetting->site_name }}" class="logo-img me-3" style="height: 52px; width: auto; object-fit: contain;">
            @else
                <div class="brand-icon me-3 bg-primary text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                    <i class="fas fa-hospital-user" style="font-size: 1.5rem;"></i>
                </div>
            @endif
            <div class="brand-text">
                <span class="fw-bold d-block text-slate-900" style="font-size: 1.35rem; letter-spacing: -0.02em; line-height: 1.2;">
                    {{ $siteSetting->site_name ?? 'Mutiara Bunda' }}
                </span>
                @if($siteSetting && $siteSetting->site_subtitle)
                    <small class="d-block text-slate-400 fw-medium" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em;">
                        {{ $siteSetting->site_subtitle }}
                    </small>
                @endif
            </div>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="fas fa-bars-staggered text-primary" style="font-size: 1.5rem;"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-slate-600 hover-text-primary" href="{{ url('/') }}#home">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-slate-600 hover-text-primary" href="{{ url('/') }}#layanan">Layanan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-slate-600 hover-text-primary" href="{{ url('/') }}#fasilitas">Fasilitas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-slate-600 hover-text-primary" href="{{ url('/') }}#bidan">Bidan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3 text-slate-600 hover-text-primary" href="{{ url('/') }}#tentang">Tentang</a>
                </li>
                <li class="nav-item ms-lg-4">
                    <a href="#appointment" class="btn-premium btn-premium-primary py-2 px-4 shadow-none" style="font-size: 0.85rem;">
                        Buat Janji <i class="bi bi-calendar3 ms-2"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
.navbar-nav .nav-link {
    transition: all 0.3s ease;
    position: relative;
    font-size: 0.95rem;
}
.navbar-nav .nav-link::after {
    content: '';
    position: absolute;
    bottom: 5px; left: 1rem; right: 1rem;
    height: 2px;
    background: var(--primary);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}
.navbar-nav .nav-link:hover::after {
    transform: scaleX(1);
}
.hover-text-primary:hover { color: var(--primary) !important; }

@media (max-width: 991px) {
    .navbar-collapse {
        background: var(--white);
        margin-top: 1rem;
        padding: 1.5rem;
        border-radius: 1.5rem;
        box-shadow: var(--shadow-xl);
    }
}
</style>