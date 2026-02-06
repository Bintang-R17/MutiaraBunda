{{-- resources/views/sections/contact.blade.php --}}
<section id="kontak" class="py-5 bg-custom-tosca text-white">
    <div class="container py-5">
        @if($contactSection)
        <div class="row">
            <div class="col-lg-6 mx-auto text-center">
                <h2 class="mb-4">{{ $contactSection->title }}</h2>
                <p class="lead mb-5">
                    {{ $contactSection->description }}
                </p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <div class="bg-white text-primary p-3 rounded-circle me-3">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div>
                        <h5>Alamat</h5>
                        <p>{{ $contactSection->address }}</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <div class="bg-white text-primary p-3 rounded-circle me-3">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <div>
                        <h5>Telepon</h5>
                        <p>
                            <a href="tel:{{ $contactSection->phone }}" class="text-white text-decoration-none">
                                {{ $contactSection->phone }}
                            </a>
                            @if($contactSection->phone_alt)
                            <br>
                            <a href="tel:{{ $contactSection->phone_alt }}" class="text-white text-decoration-none">
                                {{ $contactSection->phone_alt }}
                            </a>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <div class="bg-white text-primary p-3 rounded-circle me-3">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div>
                        <h5>Email</h5>
                        <p>
                            <a href="mailto:{{ $contactSection->email }}" class="text-white text-decoration-none">
                                {{ $contactSection->email }}
                            </a>
                            @if($contactSection->email_alt)
                            <br>
                            <a href="mailto:{{ $contactSection->email_alt }}" class="text-white text-decoration-none">
                                {{ $contactSection->email_alt }}
                            </a>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if($contactSection->whatsapp || ($contactSection->social_media && count($contactSection->social_media) > 0))
        <div class="row mt-4">
            <div class="col-12 text-center">
                <h5 class="mb-3">Hubungi Kami Melalui:</h5>
                @if($contactSection->whatsapp)
                <a href="https://wa.me/{{ str_replace(['+', '-', ' '], '', $contactSection->whatsapp) }}" 
                   target="_blank" class="btn btn-success btn-sm me-2">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
                @endif
                
                @if($contactSection->social_media)
                    @foreach($contactSection->social_media as $platform => $url)
                        @if($url)
                        <a href="{{ $url }}" target="_blank" class="btn btn-light btn-sm me-2">
                            <i class="bi bi-{{ $platform }}"></i> {{ ucfirst($platform) }}
                        </a>
                        @endif
                    @endforeach
                @endif
            </div>
        </div>
        @endif
        @else
        <div class="text-center">
            <p>Data kontak belum tersedia. Silakan tambahkan melalui panel admin.</p>
        </div>
        @endif
    </div>
</section>