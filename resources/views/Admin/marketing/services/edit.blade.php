@extends('adminlte::page')

@section('title', 'Edit Service')

@section('content_header')
    <div class="admin-page-heading">
        <h1>Edit Service</h1>
        <p>Perbarui detail layanan tanpa mengubah data layanan lain.</p>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Edit Service</h3>
                <div class="card-tools">
                    <a href="{{ route('management.services.index') }}" class="btn btn-sm btn-theme-outline">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <form action="{{ route('management.services.update', $service->id) }}" method="POST" data-loading>
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="icon">Ikon (Class Bootstrap Icons / Font Awesome) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                               id="icon" name="icon" value="{{ old('icon', $service->icon) }}" required
                               data-icon-preview
                               data-icon-preview-wrapper="icon-preview"
                               data-icon-preview-target="icon-display"
                               placeholder="Contoh: bi bi-heart-pulse-fill atau fas fa-heartbeat">
                        <small class="form-text text-muted">
                            Lihat ikon di: 
                            <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a> atau 
                            <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>
                        </small>
                        @error('icon')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        
                        <div id="icon-preview" class="mt-2 p-3 bg-light text-center">
                            <i id="icon-display" class="{{ $service->icon }} text-theme-primary" data-icon-preview-base-class="text-theme-primary" style="font-size: 3rem;"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="title">Judul <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $service->title) }}" required>
                        @error('title')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="4" required>{{ old('description', $service->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="display_order">Urutan Tampilan <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('display_order') is-invalid @enderror" 
                               id="display_order" name="display_order" value="{{ old('display_order', $service->display_order) }}" 
                               min="0" required>
                        @error('display_order')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-theme-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('management.services.index') }}" class="btn btn-theme-outline">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop
