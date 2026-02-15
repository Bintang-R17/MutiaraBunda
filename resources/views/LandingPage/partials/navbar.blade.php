{{-- resources/views/partials/navbar.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">            
            @if($siteSetting && $siteSetting->logo_path)
                <img src="{{ asset($siteSetting->logo_path) }}" alt="{{ $siteSetting->site_name }}" class="logo-img me-2" style="height: 50px; width: auto;">
            @else
                <i class="fas fa-hospital text-primary me-2" style="font-size: 2rem;"></i>
            @endif
            <div class="brand-text">
                <span class="fw-bold">{{ $siteSetting->site_name ?? 'Klinik Mutiara Bunda' }}</span>
                @if($siteSetting && $siteSetting->site_subtitle)
                    <small class="d-block text-muted" style="font-size: 0.7rem; line-height: 1">
                        {{ $siteSetting->site_subtitle }}
                    </small>
                @endif
            </div>
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-lg-1">
                    <a class="nav-link" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link"href="{{ url('/') }}#layanan">Layanan</a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link" href="{{ url('/') }}#fasilitas">Fasilitas</a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link" href="{{ url('/') }}#dokter">Dokter</a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link" href="{{ url('/') }}#tentang">Tentang Kami</a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link" href="{{ url('/') }}#pemeriksaan"></a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link" href="{{ url('/') }}#kontak">Kontak</a>
                </li>
            </ul>
        </div>
    </div>
</nav>