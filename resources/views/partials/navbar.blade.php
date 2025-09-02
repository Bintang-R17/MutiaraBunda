{{-- resources/views/partials/navbar.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">            
            <img src="{{ asset('assets/images/logo.png') }}" alt="Logo Mutiara Bunda" class="d-inline-block align-top logo-img me-2">
            <div class="brand-text">
                <span class="fw-bold">{{ config('app.clinic_name', 'Mutiara Bunda') }}</span>
                <small class="d-block text-muted" style="font-size: 0.7rem; line-height: 1">
                    {{ config('app.clinic_subtitle', 'Praktek Mandiri Bidan') }}
                </small>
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
                    <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}>#home">Beranda</a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link"href="{{ url('/') }}>#layanan">Layanan</a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link" href="{{ url('/') }}>#fasilitas">Fasilitas</a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link" href="{{ url('/') }}>#dokter">Dokter</a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link" href="{{ url('/') }}>#tentang">Tentang Kami</a>
                </li>
                <li class="nav-item mx-lg-1">
                    <a class="nav-link" href="{{ url('/') }}>#kontak">Kontak</a>
                </li>
                @guest
                    @if(Route::has('login'))
                        <li class="nav-item mx-lg-1">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                    @endif
                @else
                    <li class="nav-item dropdown mx-lg-1">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endguest
            </ul>
        </div>
    </div>
</nav>