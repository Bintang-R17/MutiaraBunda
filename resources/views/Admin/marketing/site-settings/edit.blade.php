@extends('adminlte::page')

@section('title', 'Edit Site Setting')

@section('content_header')
<h1><i class="fas fa-edit"></i> Edit Site Setting</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Site Setting</h3>
        <div class="card-tools">
            <a href="{{ route('management.site-settings.index') }}" class="btn btn-theme-outline btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <form action="{{ route('management.site-settings.update', $siteSetting) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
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
                                       id="site_name" name="site_name" value="{{ old('site_name', $siteSetting->site_name) }}" required>
                                @error('site_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="site_subtitle">Subtitle</label>
                                <input type="text" class="form-control @error('site_subtitle') is-invalid @enderror" 
                                       id="site_subtitle" name="site_subtitle" value="{{ old('site_subtitle', $siteSetting->site_subtitle) }}">
                                @error('site_subtitle')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- Current Logo -->
                            @if($siteSetting->logo_path)
                            <div class="form-group">
                                <label>Logo Saat Ini</label>
                                <div>
                                    <img src="{{ \App\Support\Media::url($siteSetting->logo_path) }}" alt="Current Logo" class="img-thumbnail" style="max-width: 200px;">
                                    <p class="text-muted mt-2"><small>Upload file baru untuk mengganti logo</small></p>
                                </div>
                            </div>
                            @endif

                            <!-- Logo Upload -->
                            <div class="form-group">
                                <label for="logo">Logo {{ $siteSetting->logo_path ? '(Ganti)' : '' }}</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('logo') is-invalid @enderror" 
                                               id="logo" name="logo" accept="image/*">
                                        <label class="custom-file-label" for="logo">Pilih logo...</label>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Format: JPG, PNG, GIF, SVG. Maksimal 2MB.</small>
                                @error('logo')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                                <div id="logoPreview" class="mt-2"></div>
                            </div>

                            <!-- Current Favicon -->
                            @if($siteSetting->favicon_path)
                            <div class="form-group">
                                <label>Favicon Saat Ini</label>
                                <div>
                                    <img src="{{ \App\Support\Media::url($siteSetting->favicon_path) }}" alt="Current Favicon" class="img-thumbnail" style="max-width: 64px;">
                                    <p class="text-muted mt-2"><small>Upload file baru untuk mengganti favicon</small></p>
                                </div>
                            </div>
                            @endif

                            <!-- Favicon Upload -->
                            <div class="form-group">
                                <label for="favicon">Favicon {{ $siteSetting->favicon_path ? '(Ganti)' : '' }}</label>
                                <div class="input-group">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('favicon') is-invalid @enderror" 
                                               id="favicon" name="favicon" accept="image/x-icon,image/png">
                                        <label class="custom-file-label" for="favicon">Pilih favicon...</label>
                                    </div>
                                </div>
                                <small class="form-text text-muted">Format: ICO, PNG. Maksimal 512KB.</small>
                                @error('favicon')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                                <div id="faviconPreview" class="mt-2"></div>
                            </div>

                            @include('Admin.marketing._shared.image-field', [
                                'name' => 'building_photo',
                                'label' => 'Foto gedung / tampak depan',
                                'path' => $siteSetting->building_photo,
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
                                               id="phone" name="phone" value="{{ old('phone', $siteSetting->phone) }}">
                                        @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone_alt">Telepon Alternatif</label>
                                        <input type="text" class="form-control @error('phone_alt') is-invalid @enderror" 
                                               id="phone_alt" name="phone_alt" value="{{ old('phone_alt', $siteSetting->phone_alt) }}">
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
                                               id="email" name="email" value="{{ old('email', $siteSetting->email) }}">
                                        @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email_alt">Email Alternatif</label>
                                        <input type="email" class="form-control @error('email_alt') is-invalid @enderror" 
                                               id="email_alt" name="email_alt" value="{{ old('email_alt', $siteSetting->email_alt) }}">
                                        @error('email_alt')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="whatsapp">WhatsApp</label>
                                <input type="text" class="form-control @error('whatsapp') is-invalid @enderror" 
                                       id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $siteSetting->whatsapp) }}">
                                @error('whatsapp')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="address">Alamat Lengkap</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="3">{{ old('address', $siteSetting->address) }}</textarea>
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
                                       id="google_maps_url" name="google_maps_url" value="{{ old('google_maps_url', $siteSetting->google_maps_url) }}">
                                @error('google_maps_url')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="google_maps_embed">Embed Google Maps</label>
                                <textarea class="form-control @error('google_maps_embed') is-invalid @enderror" 
                                          id="google_maps_embed" name="google_maps_embed" rows="3">{{ old('google_maps_embed', $siteSetting->google_maps_embed) }}</textarea>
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
                            @php
                                $socialMedia = $siteSetting->social_media ?? [];
                            @endphp

                            <div class="form-group">
                                <label for="facebook"><i class="fab fa-facebook"></i> Facebook</label>
                                <input type="url" class="form-control @error('facebook') is-invalid @enderror" 
                                       id="facebook" name="facebook" value="{{ old('facebook', $socialMedia['facebook'] ?? '') }}">
                                @error('facebook')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="instagram"><i class="fab fa-instagram"></i> Instagram</label>
                                <input type="url" class="form-control @error('instagram') is-invalid @enderror" 
                                       id="instagram" name="instagram" value="{{ old('instagram', $socialMedia['instagram'] ?? '') }}">
                                @error('instagram')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="twitter"><i class="fab fa-twitter"></i> Twitter</label>
                                <input type="url" class="form-control @error('twitter') is-invalid @enderror" 
                                       id="twitter" name="twitter" value="{{ old('twitter', $socialMedia['twitter'] ?? '') }}">
                                @error('twitter')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="youtube"><i class="fab fa-youtube"></i> YouTube</label>
                                <input type="url" class="form-control @error('youtube') is-invalid @enderror" 
                                       id="youtube" name="youtube" value="{{ old('youtube', $socialMedia['youtube'] ?? '') }}">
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
                                          id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $siteSetting->meta_description) }}</textarea>
                                @error('meta_description')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="meta_keywords">Meta Keywords</label>
                                <textarea class="form-control @error('meta_keywords') is-invalid @enderror" 
                                          id="meta_keywords" name="meta_keywords" rows="2">{{ old('meta_keywords', $siteSetting->meta_keywords) }}</textarea>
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
                                          id="footer_text" name="footer_text" rows="4">{{ old('footer_text', $siteSetting->footer_text) }}</textarea>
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
                                       id="is_active" name="is_active" value="1" 
                                       {{ old('is_active', $siteSetting->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">
                                    <i class="fas fa-check-circle"></i> Aktifkan setting ini
                                </label>
                            </div>
                            <small class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle"></i> Hanya satu setting yang dapat aktif di website.
                            </small>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="card card-light">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-info-circle"></i> Informasi</h3>
                        </div>
                        <div class="card-body">
                            <p><strong>Dibuat:</strong><br>{{ $siteSetting->created_at->format('d M Y H:i') }}</p>
                            <p><strong>Terakhir Update:</strong><br>{{ $siteSetting->updated_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-theme-primary">
                <i class="fas fa-save"></i> Update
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
