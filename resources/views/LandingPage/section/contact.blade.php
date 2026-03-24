{{-- resources/views/sections/contact.blade.php --}}
<section id="kontak" class="contact-section">
    <div class="container">
        @if($contactSection)
        <!-- Header -->
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-7">
                <div class="contact-badge mb-3">
                    <span><i class="bi bi-chat-dots me-1"></i> Kontak</span>
                </div>
                <h2 class="contact-title">{{ $contactSection->title }}</h2>
                <p class="contact-subtitle">
                    {{ $contactSection->description }}
                </p>
            </div>
        </div>
        
        <!-- Contact Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-card-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <h5 class="contact-card-title">Alamat</h5>
                    <p class="contact-card-text">{{ $contactSection->address }}</p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-card-icon">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <h5 class="contact-card-title">Telepon</h5>
                    <p class="contact-card-text">
                        <a href="tel:{{ $contactSection->phone }}">{{ $contactSection->phone }}</a>
                        @if($contactSection->phone_alt)
                        <br><a href="tel:{{ $contactSection->phone_alt }}">{{ $contactSection->phone_alt }}</a>
                        @endif
                    </p>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="contact-card">
                    <div class="contact-card-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <h5 class="contact-card-title">Email</h5>
                    <p class="contact-card-text">
                        <a href="mailto:{{ $contactSection->email }}">{{ $contactSection->email }}</a>
                        @if($contactSection->email_alt)
                        <br><a href="mailto:{{ $contactSection->email_alt }}">{{ $contactSection->email_alt }}</a>
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <!-- Social Links -->
        @if($contactSection->whatsapp || ($contactSection->social_media && count($contactSection->social_media) > 0))
        <div class="row">
            <div class="col-12 text-center">
                <p class="social-label">Terhubung dengan kami</p>
                <div class="social-links">
                    @if($contactSection->whatsapp)
                    <a href="https://wa.me/{{ str_replace(['+', '-', ' '], '', $contactSection->whatsapp) }}" 
                       target="_blank" class="social-btn social-whatsapp" title="WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    @endif
                    @if($contactSection->social_media)
                        @foreach($contactSection->social_media as $platform => $url)
                            @if($url)
                            <a href="{{ $url }}" target="_blank" class="social-btn" title="{{ ucfirst($platform) }}">
                                <i class="bi bi-{{ $platform }}"></i>
                            </a>
                            @endif
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
        @endif
        @else
        <div class="text-center">
            <p style="color: var(--slate-400);">Data kontak belum tersedia. Silakan tambahkan melalui panel admin.</p>
        </div>
        @endif
    </div>
</section>