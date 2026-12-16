@extends('adminlte::page')

@section('title', 'Edit Kontak')

@section('content_header')
    <h1>Edit Kontak</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Edit Kontak</h3>
                <div class="card-tools">
                    <a href="{{ route('management.contact.index') }}" class="btn btn-sm btn-theme-outline">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <form action="{{ route('management.contact.update', $contact->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="title">Judul <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title', $contact->title) }}" required>
                                @error('title')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Deskripsi <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="3" required>{{ old('description', $contact->description) }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="address">Alamat <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="2" required>{{ old('address', $contact->address) }}</textarea>
                                @error('address')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone">Telepon <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone', $contact->phone) }}" required>
                                @error('phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone_alt">Telepon Alternatif</label>
                                <input type="text" class="form-control @error('phone_alt') is-invalid @enderror" 
                                       id="phone_alt" name="phone_alt" value="{{ old('phone_alt', $contact->phone_alt) }}">
                                @error('phone_alt')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="whatsapp">WhatsApp</label>
                                <input type="text" class="form-control @error('whatsapp') is-invalid @enderror" 
                                       id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $contact->whatsapp) }}" 
                                       placeholder="Contoh: +6281234567890">
                                @error('whatsapp')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $contact->email) }}" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email_alt">Email Alternatif</label>
                                <input type="email" class="form-control @error('email_alt') is-invalid @enderror" 
                                       id="email_alt" name="email_alt" value="{{ old('email_alt', $contact->email_alt) }}">
                                @error('email_alt')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="operating_hours">Jam Operasional</label>
                                <input type="text" class="form-control @error('operating_hours') is-invalid @enderror" 
                                       id="operating_hours" name="operating_hours" value="{{ old('operating_hours', $contact->operating_hours) }}" 
                                       placeholder="Contoh: Senin - Jumat: 08:00 - 17:00">
                                @error('operating_hours')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <h5 class="mt-3 mb-3">Media Sosial</h5>

                            <div class="form-group">
                                <label for="facebook">
                                    <i class="fab fa-facebook"></i> Facebook
                                </label>
                                <input type="url" class="form-control @error('social_media.facebook') is-invalid @enderror" 
                                       id="facebook" name="social_media[facebook]" 
                                       value="{{ old('social_media.facebook', $contact->social_media['facebook'] ?? '') }}" 
                                       placeholder="https://facebook.com/...">
                                @error('social_media.facebook')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="instagram">
                                    <i class="fab fa-instagram"></i> Instagram
                                </label>
                                <input type="url" class="form-control @error('social_media.instagram') is-invalid @enderror" 
                                       id="instagram" name="social_media[instagram]" 
                                       value="{{ old('social_media.instagram', $contact->social_media['instagram'] ?? '') }}" 
                                       placeholder="https://instagram.com/...">
                                @error('social_media.instagram')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="twitter">
                                    <i class="fab fa-twitter"></i> Twitter
                                </label>
                                <input type="url" class="form-control @error('social_media.twitter') is-invalid @enderror" 
                                       id="twitter" name="social_media[twitter]" 
                                       value="{{ old('social_media.twitter', $contact->social_media['twitter'] ?? '') }}" 
                                       placeholder="https://twitter.com/...">
                                @error('social_media.twitter')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="youtube">
                                    <i class="fab fa-youtube"></i> YouTube
                                </label>
                                <input type="url" class="form-control @error('social_media.youtube') is-invalid @enderror" 
                                       id="youtube" name="social_media[youtube]" 
                                       value="{{ old('social_media.youtube', $contact->social_media['youtube'] ?? '') }}" 
                                       placeholder="https://youtube.com/...">
                                @error('social_media.youtube')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $contact->is_active) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">Aktif</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-theme-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('management.contact.index') }}" class="btn btn-theme-outline">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
