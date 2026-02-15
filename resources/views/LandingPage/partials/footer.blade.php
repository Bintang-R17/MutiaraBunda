{{-- resources/views/partials/footer.blade.php --}}
<footer class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Brand Section -->
            <div class="col-lg-4">
                <div class="d-flex align-items-center mb-3">
                    @if($siteSetting && $siteSetting->logo_path)
                        <img src="{{ asset($siteSetting->logo_path) }}" alt="{{ $siteSetting->site_name }}" class="logo-img" style="height: 60px; width: auto;">
                    @else
                        <i class="fas fa-hospital text-white" style="font-size: 3rem;"></i>
                    @endif
                </div>
                <p class="mb-4">
                    {{ $siteSetting->footer_text ?? 'Melayani dengan hati untuk kesehatan yang lebih baik bagi masyarakat Indonesia.' }}
                </p>
                <div class="social-icons">
                    @if(config('app.social.facebook'))
                        <a href="{{ config('app.social.facebook') }}" target="_blank" rel="noopener">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif
                    @if(config('app.social.twitter'))
                        <a href="{{ config('app.social.twitter') }}" target="_blank" rel="noopener">
                            <i class="bi bi-twitter"></i>
                        </a>
                    @endif
                    @if(config('app.social.instagram'))
                        <a href="{{ config('app.social.instagram') }}" target="_blank" rel="noopener">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif
                    @if(config('app.social.whatsapp'))
                        <a href="https://wa.me/{{ str_replace(['+', '-', ' '], '', config('app.clinic_phone')) }}" target="_blank" rel="noopener">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    @endif
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-4 footer-links">
                <h5>Tautan Cepat</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ url('/') }}#home">Beranda</a></li>
                    <li class="mb-2"><a href="{{ url('/') }}#layanan">Layanan</a></li>
                    <li class="mb-2"><a href="{{ url('/') }}#fasilitas">Fasilitas</a></li>
                    <li class="mb-2">href="{{ url('/') }}#dokter">Dokter</a></li>
                    <li class="mb-2"><a href="{{ url('/') }}Tentang Kami</a></li>
                    @auth
                        <li class="mb-2"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    @endauth
                </ul>
            </div>
            
            <!-- Services Links -->
            <div class="col-lg-3 col-md-4 footer-links">
                <h5>Layanan Kami</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ url('/') }}">Pemeriksaan Umum</a></li>
                    <li class="mb-2"><a href="{{ url('/') }}">Spesialis Anak</a></li>
                    <li class="mb-2"><a href="{{ url('/') }}">Kesehatan Gigi</a></li>
                    <li class="mb-2"><a href="{{ url('/') }}">Kebidanan & Kandungan</a></li>
                    <li class="mb-2"><a href="{{ url('/') }}">SPA Baby & Mom</a></li>
                    <li class="mb-2"><a href="{{ url('/') }}">Yoga</a></li>
                </ul>
            </div>
            
            <!-- Operating Hours -->
            <div class="col-lg-3 col-md-4">
                <h5>Jam Operasional</h5>
                <div class="operating-hours">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Senin - Jumat</span>
                        <span>{{ config('app.hours.weekday', '08:00 - 20:00') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sabtu</span>
                        <span>{{ config('app.hours.saturday', '08:00 - 16:00') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Minggu</span>
                        <span class="text-danger">{{ config('app.hours.sunday', 'Tutup') }}</span>
                    </div>
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Untuk keadaan darurat, hubungi nomor telepon kami
                    </small>
                </div>
            </div>