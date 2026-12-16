@extends('adminlte::page')

@section('title', 'Tambah Hero Section')

@section('content_header')
    <h1>Tambah Hero Section</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Hero Section</h3>
                <div class="card-tools">
                    <a href="{{ route('management.hero.index') }}" class="btn btn-sm btn-theme-outline">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <form action="{{ route('management.hero.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="title">Judul Utama <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" required>
                                @error('title')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="highlighted_text">Teks Highlight (opsional)</label>
                                <input type="text" class="form-control @error('highlighted_text') is-invalid @enderror" 
                                       id="highlighted_text" name="highlighted_text" value="{{ old('highlighted_text') }}"
                                       placeholder="Teks yang akan di-highlight dengan warna berbeda">
                                @error('highlighted_text')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="description">Deskripsi <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                          id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="primary_button_text">Teks Tombol Primary <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('primary_button_text') is-invalid @enderror" 
                                               id="primary_button_text" name="primary_button_text" 
                                               value="{{ old('primary_button_text', 'Layanan Kami') }}" required>
                                        @error('primary_button_text')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="primary_button_link">Link Tombol Primary <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('primary_button_link') is-invalid @enderror" 
                                               id="primary_button_link" name="primary_button_link" 
                                               value="{{ old('primary_button_link', '#layanan') }}" required>
                                        @error('primary_button_link')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="secondary_button_text">Teks Tombol Secondary <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('secondary_button_text') is-invalid @enderror" 
                                               id="secondary_button_text" name="secondary_button_text" 
                                               value="{{ old('secondary_button_text', 'Hubungi Sekarang') }}" required>
                                        @error('secondary_button_text')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="secondary_button_link">Link Tombol Secondary</label>
                                        <input type="text" class="form-control @error('secondary_button_link') is-invalid @enderror" 
                                               id="secondary_button_link" name="secondary_button_link" 
                                               value="{{ old('secondary_button_link') }}"
                                               placeholder="Contoh: tel:+6281234567890">
                                        @error('secondary_button_link')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="badge_1_text">Badge 1 Text</label>
                                <input type="text" class="form-control @error('badge_1_text') is-invalid @enderror" 
                                       id="badge_1_text" name="badge_1_text" value="{{ old('badge_1_text', 'Klinik ibu & anak') }}"
                                       placeholder="Contoh: Klinik ibu & anak">
                                @error('badge_1_text')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="badge_2_text">Badge 2 Text</label>
                                <input type="text" class="form-control @error('badge_2_text') is-invalid @enderror" 
                                       id="badge_2_text" name="badge_2_text" value="{{ old('badge_2_text', 'Dampingi setiap langkah') }}"
                                       placeholder="Contoh: Dampingi setiap langkah">
                                @error('badge_2_text')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="clinic_experience">Tahun pengalaman</label>
                                <input type="text" class="form-control @error('clinic_experience') is-invalid @enderror" 
                                       id="clinic_experience" name="clinic_experience" value="{{ old('clinic_experience', '14') }}"
                                       placeholder="Contoh: 14 (tanpa kata tahun)">
                                @error('clinic_experience')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="doctors_count">Jumlah Bidan <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('doctors_count') is-invalid @enderror" 
                                       id="doctors_count" name="doctors_count" value="{{ old('doctors_count', 8) }}"
                                       min="0" required>
                                @error('doctors_count')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="hero_image">Gambar Hero</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input @error('hero_image') is-invalid @enderror" 
                                           id="hero_image" name="hero_image" accept="image/*">
                                    <label class="custom-file-label" for="hero_image">Pilih gambar...</label>
                                </div>
                                <small class="form-text text-muted">Format: JPG, PNG, WEBP. Max: 2MB</small>
                                @error('hero_image')
                                    <span class="invalid-feedback d-block">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">Aktif</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-theme-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('management.hero.index') }}" class="btn btn-theme-outline">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
// Update file input label
$('#hero_image').on('change', function() {
    var fileName = $(this).val().split('\\').pop();
    $(this).next('.custom-file-label').html(fileName);
});
</script>
@stop
