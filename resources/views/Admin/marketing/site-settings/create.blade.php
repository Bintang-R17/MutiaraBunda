@extends('adminlte::page')

@section('title', 'Tambah Site Setting')

@section('content_header')
<h1><i class="fas fa-plus-circle"></i> Tambah Site Setting</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Site Setting</h3>
        <div class="card-tools">
            <a href="{{ route('management.site-settings.index') }}" class="btn btn-theme-outline btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <form action="{{ route('management.site-settings.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h5><i class="icon fas fa-ban"></i> Error!</h5>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <div class="row">
                <!-- Left Column -->
                <div class="col-md-8">
                    <!-- Basic Info -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Informasi Dasar</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="site_name">Nama Situs <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('site_name') is-invalid @enderror" 
                                       id="site_name" name="site_name" value="{{ old('site_name', 'BPM Mutiara Bunda') }}" required>
                                @error('site_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="site_subtitle">Subtitle</label>
                                <input type="text" class="form-control @error('site_subtitle') is-invalid @enderror" 
                                       id="site_subtitle" name="site_subtitle" value="{{ old('site_subtitle', 'Praktek Mandiri Bidan') }}" 
                                       placeholder="Contoh: Praktek Mandiri Bidan">
                                @error('site_subtitle')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Logo Upload -->
                            <div class="form-group">
                                <label for="logo">Logo</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('logo') is-invalid @enderror" 
                                               id="logo" name="logo" accept="image/*">
                                        <label class="custom-file-label" for="logo">Pilih logo...</label>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Format: JPG, PNG, GIF, SVG. Maksimal 2MB. Rekomendasi: 200x60px</small>
                                @error('logo')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                                <div id="logoPreview" class="mt-2"></div>
                            </div>

                            <!-- Favicon Upload -->
                            <div class="form-group">
                                <label for="favicon">Favicon</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('favicon') is-invalid @enderror" 
                                               id="favicon" name="favicon" accept="image/x-icon,image/png">
                                        <label class="custom-file-label" for="favicon">Pilih favicon...</label>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Format: ICO, PNG. Maksimal 512KB. Rekomendasi: 32x32px</small>
                                @error('favicon')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                                <div id="faviconPreview" class="mt-2"></div>
                            </div>

                            @include('Admin.marketing._shared.image-field', [
                                'name' => 'building_photo',
                                'label' => 'Foto gedung / tampak depan',
                                'path' => null,
                                'help' => 'Tampil di bagian "Kontak" landing page agar pengunjung mudah mengenali lokasi. JPG/PNG/WebP maks. 4 MB.',
                            ])
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">Informasi Kontak</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone">Telepon Utama</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                               id="phone" name="phone" value="{{ old('phone', '+6285725594681') }}" 
                                               placeholder="+62xxxxxxxxxx">
                                        @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone_alt">Telepon Alternatif</label>
                                        <input type="text" class="form-control @error('phone_alt') is-invalid @enderror" 
                                               id="phone_alt" name="phone_alt" value="{{ old('phone_alt') }}" 
                                               placeholder="+62xxxxxxxxxx">
                                        @error('phone_alt')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email Utama</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" value="{{ old('email', 'info@bpm-mutiarabunda.com') }}" 
                                               placeholder="email@example.com">
                                        @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email_alt">Email Alternatif</label>
                                        <input type="email" class="form-control @error('email_alt') is-invalid @enderror" 
                                               id="email_alt" name="email_alt" value="{{ old('email_alt') }}" 
                                               placeholder="email@example.com">
                                        @error('email_alt')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="whatsapp">WhatsApp</label>
                                <input type="text" class="form-control @error('whatsapp') is-invalid @enderror" 
                                       id="whatsapp" name="whatsapp" value="{{ old('whatsapp', 'https://wa.me/6281000000000') }}"
                                       placeholder="+62xxxxxxxxxx">
                                @error('whatsapp')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="address">Alamat Lengkap</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="3" 
                                          placeholder="Alamat lengkap BPM...">{{ old('address', 'Jl. Raya Kopen, Kopen, Teras, Boyolali, Jawa Tengah 57372') }}</textarea>
                                @error('address')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Google Maps -->
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Google Maps</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="google_maps_url">URL Google Maps</label>
                                <input type="url" class="form-control @error('google_maps_url') is-invalid @enderror" 
                                       id="google_maps_url" name="google_maps_url" value="{{ old('google_maps_url') }}" 
                                       placeholder="https://maps.google.com/?q=...">
                                <small class="form-text text-muted">Link langsung ke lokasi di Google Maps</small>
                                @error('google_maps_url')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="google_maps_embed">Embed Google Maps</label>
                                <textarea class="form-control @error('google_maps_embed') is-invalid @enderror" 
                                          id="google_maps_embed" name="google_maps_embed" rows="3" 
                                          placeholder="https://www.google.com/maps/embed?pb=...">{{ old('google_maps_embed') }}</textarea>
                                <small class="form-text text-muted">URL embed untuk menampilkan map di website</small>
                                @error('google_maps_embed')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="card card-warning">
                        <div class="card-header">
                            <h3 class="card-title">Social Media</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="facebook"><i class="fab fa-facebook"></i> Facebook</label>
                                <input type="url" class="form-control @error('facebook') is-invalid @enderror" 
                                       id="facebook" name="facebook" value="{{ old('facebook') }}" 
                                       placeholder="https://facebook.com/...">
                                @error('facebook')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="instagram"><i class="fab fa-instagram"></i> Instagram</label>
                                <input type="url" class="form-control @error('instagram') is-invalid @enderror" 
                                       id="instagram" name="instagram" value="{{ old('instagram') }}" 
                                       placeholder="https://instagram.com/...">
                                @error('instagram')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="twitter"><i class="fab fa-twitter"></i> Twitter</label>
                                <input type="url" class="form-control @error('twitter') is-invalid @enderror" 
                                       id="twitter" name="twitter" value="{{ old('twitter') }}" 
                                       placeholder="https://twitter.com/...">
                                @error('twitter')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="youtube"><i class="fab fa-youtube"></i> YouTube</label>
                                <input type="url" class="form-control @error('youtube') is-invalid @enderror" 
                                       id="youtube" name="youtube" value="{{ old('youtube') }}" 
                                       placeholder="https://youtube.com/...">
                                @error('youtube')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- SEO -->
                    <div class="card card-secondary">
                        <div class="card-header">
                            <h3 class="card-title">SEO Meta Tags</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="meta_description">Meta Description</label>
                                <textarea class="form-control @error('meta_description') is-invalid @enderror" 
                                          id="meta_description" name="meta_description" rows="3" 
                                          placeholder="Deskripsi singkat untuk search engine...">{{ old('meta_description', 'BPM Mutiara Bunda - Pelayanan Kesehatan Ibu dan Anak Terpercaya') }}</textarea>
                                <small class="form-text text-muted">Max 160 karakter untuk hasil pencarian optimal</small>
                                @error('meta_description')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="meta_keywords">Meta Keywords</label>
                                <textarea class="form-control @error('meta_keywords') is-invalid @enderror" 
                                          id="meta_keywords" name="meta_keywords" rows="2" 
                                          placeholder="keyword1, keyword2, keyword3...">{{ old('meta_keywords', 'BPM, bidan, boyolali, kesehatan ibu anak') }}</textarea>
                                <small class="form-text text-muted">Pisahkan dengan koma</small>
                                @error('meta_keywords')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-md-4">
                    <!-- Footer Text -->
                    <div class="card card-dark">
                        <div class="card-header">
                            <h3 class="card-title">Footer</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="footer_text">Teks Footer</label>
                                <textarea class="form-control @error('footer_text') is-invalid @enderror" 
                                          id="footer_text" name="footer_text" rows="4" 
                                          placeholder="Teks yang ditampilkan di footer...">{{ old('footer_text', 'Melayani dengan hati untuk kesehatan yang lebih baik bagi masyarakat Indonesia.') }}</textarea>
                                @error('footer_text')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">Status</h3>
                        </div>
                        <div class="card-body">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" 
                                       id="is_active" name="is_active" value="1" checked>
                                <label class="custom-control-label" for="is_active">
                                    <i class="fas fa-check-circle"></i> Aktifkan setting ini
                                </label>
                            </div>
                            <small class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle"></i> Hanya satu setting yang dapat aktif di website.
                            </small>
                        </div>
                    </div>

                    <!-- Help -->
                    <div class="card card-light">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-lightbulb"></i> Tips</h3>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Logo akan tampil di navbar & footer</li>
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Favicon muncul di tab browser</li>
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Kontak tampil di footer & contact section</li>
                                <li class="mb-2"><i class="fas fa-check text-success"></i> Social media link muncul di footer</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-theme-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('management.site-settings.index') }}" class="btn btn-theme-outline">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@stop

@section('js')
<script>
    // Custom file input label
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });

    // Logo preview
    document.getElementById('logo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('logoPreview').innerHTML = 
                    '<img src="' + e.target.result + '" class="img-thumbnail mt-2" style="max-width: 200px;">';
            }
            reader.readAsDataURL(file);
        }
    });

    // Favicon preview
    document.getElementById('favicon').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('faviconPreview').innerHTML = 
                    '<img src="' + e.target.result + '" class="img-thumbnail mt-2" style="max-width: 64px;">';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@stop
