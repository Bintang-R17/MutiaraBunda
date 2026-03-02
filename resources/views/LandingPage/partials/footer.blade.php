{{-- resources/views/partials/footer.blade.php --}}
<footer class="py-5 bg-premium-dark" style="border-top: 5px solid var(--primary-light);">
    <div class="container py-4">
        <div class="row g-5">
            <!-- Brand Section -->
            <div class="col-lg-4">
                <div class="d-flex align-items-center mb-4">
                    @if($siteSetting && $siteSetting->logo_path)
                        <img src="{{ asset($siteSetting->logo_path) }}" alt="{{ $siteSetting->site_name }}" class="logo-img" style="height: 52px; width: auto; filter: brightness(0) invert(1);">
                    @else
                        <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 44px; height: 44px;">
                            <i class="fas fa-hospital-user" style="font-size: 1.25rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-0 text-white">{{ $siteSetting->site_name ?? 'Mutiara Bunda' }}</h4>
                    @endif
                </div>
                <p class="text-slate-400 mb-4 pe-lg-5" style="line-height: 1.8; font-size: 0.95rem;">
                    {{ $siteSetting->footer_text ?? 'Melayani dengan dedikasi tertinggi untuk menciptakan masa depan kesehatan yang lebih cerah bagi keluarga Indonesia.' }}
                </p>
                <div class="social-links d-flex gap-3">
                    @php
                        $socials = [
                            'facebook' => 'fab fa-facebook-f',
                            'twitter' => 'fab fa-x-twitter',
                            'instagram' => 'fab fa-instagram',
                            'whatsapp' => 'fab fa-whatsapp'
                        ];
                    @endphp
                    @foreach($socials as $key => $icon)
                        @if(config("app.social.$key") || ($key == 'whatsapp' && config('app.clinic_phone')))
                            @php
                                $link = $key == 'whatsapp' ? "https://wa.me/" . str_replace(['+', '-', ' '], '', config('app.clinic_phone')) : config("app.social.$key");
                            @endphp
                            <a href="{{ $link }}" target="_blank" class="footer-social-btn">
                                <i class="{{ $icon }}"></i>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
            
            <!-- Links Columns -->
            <div class="col-lg-2 col-md-4">
                <h6 class="text-white fw-bold mb-4 uppercase tracking-widest" style="font-size: 0.8rem;">Eksplorasi</h6>
                <ul class="list-unstyled footer-nav">
                    <li class="mb-3"><a href="{{ url('/') }}#home">Beranda</a></li>
                    <li class="mb-3"><a href="{{ url('/') }}#layanan">Layanan</a></li>
                    <li class="mb-3"><a href="{{ url('/') }}#fasilitas">Fasilitas</a></li>
                    <li class="mb-3"><a href="{{ url('/') }}#bidan">Tim Bidan</a></li>
                    <li class="mb-3"><a href="{{ url('/') }}#tentang">Tentang</a></li>
                </ul>
            </div>
            
            <div class="col-lg-3 col-md-4">
                <h6 class="text-white fw-bold mb-4 uppercase tracking-widest" style="font-size: 0.8rem;">Jam Layanan</h6>
                <div class="text-slate-400 small">
                    <div class="d-flex justify-content-between mb-3 pb-2 border-bottom border-slate-800">
                        <span>Senin - Jumat</span>
                        <span class="text-white fw-bold">{{ config('app.hours.weekday', '08:00 - 20:00') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 pb-2 border-bottom border-slate-800">
                        <span>Sabtu</span>
                        <span class="text-white fw-bold">{{ config('app.hours.saturday', '08:00 - 16:00') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Minggu</span>
                        <span class="text-accent fw-bold">{{ config('app.hours.sunday', 'Tutup') }}</span>
                    </div>
                </div>
            </div>

            <!-- Contact Section -->
            <div class="col-lg-3 col-md-4">
                <h6 class="text-white fw-bold mb-4 uppercase tracking-widest" style="font-size: 0.8rem;">Hubungi Kami</h6>
                <div class="text-slate-400 small">
                    <p class="d-flex mb-3">
                        <i class="fas fa-location-dot text-primary-light me-3 mt-1"></i>
                        <span>Jl. Protokol No. 123, Jakarta Selatan, Indonesia 12190</span>
                    </p>
                    <p class="d-flex mb-3">
                        <i class="fas fa-phone text-primary-light me-3 mt-1"></i>
                        <span>{{ config('app.clinic_phone', '(021) 123-4567') }}</span>
                    </p>
                    <p class="d-flex">
                        <i class="fas fa-envelope text-primary-light me-3 mt-1"></i>
                        <span>contact@mutiarabunda.com</span>
                    </p>
                </div>
            </div>
        </div>
        
        <div class="mt-5 pt-4 border-top border-slate-800 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="text-slate-500 small mb-0">© {{ date('Y') }} BPM Mutiara Bunda. Pelayanan Bidan dengan Hati.</p>
            <div class="d-flex gap-4 small">
                <a href="#" class="text-slate-500 text-decoration-none hover-text-primary">Syarat & Ketentuan</a>
                <a href="#" class="text-slate-500 text-decoration-none hover-text-primary">Kebijakan Privasi</a>
            </div>
        </div>
    </div>
</footer>

<style>
.bg-slate-800 { background-color: #1E293B; }
.footer-social-btn {
    width: 38px; height: 38px;
    background: rgba(255,255,255,0.05);
    color: var(--white);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    text-decoration: none;
    transition: all 0.4s ease;
}
.footer-social-btn:hover {
    background: var(--primary);
    transform: translateY(-5px) rotate(8deg);
    color: white;
}
.footer-nav { margin: 0; padding: 0; }
.footer-nav a {
    color: var(--slate-400);
    text-decoration: none;
    font-size: 0.95rem;
    transition: all 0.3s ease;
}
.footer-nav a:hover {
    color: var(--primary-light);
    padding-left: 8px;
}
.text-accent { color: var(--accent); }
</style>