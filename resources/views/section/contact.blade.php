{{-- resources/views/sections/contact.blade.php --}}
<section id="kontak" class="py-5 bg-custom-tosca text-white">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-6 mx-auto text-center">
                <h2 class="mb-4">Hubungi Kami</h2>
                <p class="lead mb-5">
                    Kami siap membantu menjawab pertanyaan Anda dan memberikan informasi yang dibutuhkan tentang layanan kesehatan kami.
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
                        <p>{{ config('app.clinic_address', 'Kopen, Teras, Boyolali, Jawa Tengah') }}</p>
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
                            <a href="tel:{{ config('app.clinic_phone') }}" class="text-white text-decoration-none">
                                {{ config('app.clinic_phone', '+6285725594681') }}
                            </a>
                            @if(config('app.clinic_phone_alt'))
                            <br>
                            <a href="tel:{{ config('app.clinic_phone_alt') }}" class="text-white text-decoration-none">
                                {{ config('app.clinic_phone_alt') }}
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
                            <a href="mailto:{{ config('app.clinic_email') }}" class="text-white text-decoration-none">
                                {{ config('app.clinic_email', 'info@mutiarabunda.com') }}
                            </a>
                            @if(config('app.clinic_email_alt'))
                            <br>
                            <a href="mailto:{{ config('app.clinic_email_alt') }}" class="text-white text-decoration-none">
                                {{ config('app.clinic_email_alt') }}
                            </a>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="row mt-5">
            <div class="col-lg-8 mx-auto">
                <div class="bg-white p-4 rounded-4 text-dark">
                    <h4 class="text-center mb-4">Kirim Pesan</h4>
                    <form action="#" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subjek</label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                   id="subject" name="subject" value="{{ old('subject') }}">
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      id="message" name="message" rows="4" required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-custom-secondary btn-lg px-5 rounded-pill">
                                <i class="bi bi-send me-2"></i>Kirim Pesan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>