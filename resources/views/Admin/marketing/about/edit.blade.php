@extends('adminlte::page')

@section('title', 'Edit Section About')

@section('content_header')
<h1><i class="fas fa-edit"></i> Edit Section About</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Edit Section About</h3>
        <div class="card-tools">
            <a href="{{ route('management.about.index') }}" class="btn btn-theme-outline btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <form action="{{ route('management.about.update', $about) }}" method="POST" enctype="multipart/form-data">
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
                <div class="col-md-8">
                    <!-- Title -->
                    <div class="form-group">
                        <label for="title">Judul <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $about->title) }}" 
                               placeholder="Contoh: Tentang BPM Mutiara Bunda" required>
                        @error('title')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Lead Text -->
                    <div class="form-group">
                        <label for="lead_text">Teks Pembuka <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('lead_text') is-invalid @enderror" 
                                  id="lead_text" name="lead_text" rows="3" 
                                  placeholder="Teks pembuka yang menarik perhatian..." required>{{ old('lead_text', $about->lead_text) }}</textarea>
                        @error('lead_text')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="form-group">
                        <label for="description">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="5" 
                                  placeholder="Deskripsi lengkap tentang BPM..." required>{{ old('description', $about->description) }}</textarea>
                        @error('description')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Vision -->
                    <div class="form-group">
                        <label for="vision">Visi</label>
                        <textarea class="form-control @error('vision') is-invalid @enderror"
                                  id="vision" name="vision" rows="3"
                                  placeholder="Contoh: Menjadi klinik ibu dan anak yang dipercaya keluarga.">{{ old('vision', $about->vision) }}</textarea>
                        @error('vision')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Mission -->
                    <div class="form-group">
                        <label for="mission">Misi</label>
                        <textarea class="form-control @error('mission') is-invalid @enderror"
                                  id="mission" name="mission" rows="3"
                                  placeholder="Contoh: Mendampingi kesehatan ibu dan anak melalui pelayanan yang ramah.">{{ old('mission', $about->mission) }}</textarea>
                        @error('mission')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Current Image -->
                    @if($about->image_path)
                    <div class="form-group">
                        <label>Gambar Saat Ini</label>
                        <div>
                            <img src="{{ \App\Support\Media::url($about->image_path) }}" alt="Current Image" class="img-thumbnail" style="max-width: 300px;">
                        </div>
                    </div>
                    @endif

                    <!-- Image Upload -->
                    <div class="form-group">
                        <label for="image">Gambar Baru (Opsional)</label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                <label class="custom-file-label" for="image">Pilih gambar...</label>
                            </div>
                        </div>
                        <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah.</small>
                        @error('image')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                        <div id="imagePreview" class="mt-2"></div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Statistics -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Statistik</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="patients_count">Jumlah Pasien <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('patients_count') is-invalid @enderror" 
                                       id="patients_count" name="patients_count" 
                                       value="{{ old('patients_count', $about->patients_count) }}" min="0" required>
                                @error('patients_count')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="doctors_count">Jumlah Bidan <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('doctors_count') is-invalid @enderror" 
                                       id="doctors_count" name="doctors_count" 
                                       value="{{ old('doctors_count', $about->doctors_count) }}" min="0" required>
                                @error('doctors_count')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="experience_years">Tahun Pengalaman <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('experience_years') is-invalid @enderror" 
                                       id="experience_years" name="experience_years" 
                                       value="{{ old('experience_years', $about->experience_years) }}" min="0" required>
                                @error('experience_years')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Features -->
                    <div class="card card-info">
                        <div class="card-header">
                            <h3 class="card-title">Fitur Layanan</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" 
                                           id="service_24h" name="service_24h" value="1"
                                           {{ old('service_24h', $about->service_24h) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="service_24h">
                                        <i class="fas fa-clock"></i> Pelayanan 24 Jam
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" 
                                           id="professional_team" name="professional_team" value="1"
                                           {{ old('professional_team', $about->professional_team) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="professional_team">
                                        <i class="fas fa-user-md"></i> Tim Medis Profesional
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" 
                                           id="modern_equipment" name="modern_equipment" value="1"
                                           {{ old('modern_equipment', $about->modern_equipment) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="modern_equipment">
                                        <i class="fas fa-laptop-medical"></i> Peralatan Modern
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" 
                                           id="clean_environment" name="clean_environment" value="1"
                                           {{ old('clean_environment', $about->clean_environment) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="clean_environment">
                                        <i class="fas fa-broom"></i> Lingkungan Bersih
                                    </label>
                                </div>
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
                                       {{ old('is_active', $about->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">
                                    Aktifkan section ini
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                Hanya satu section yang dapat aktif di landing page.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-theme-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('management.about.index') }}" class="btn btn-theme-outline">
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

    // Image preview
    document.getElementById('image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').innerHTML = 
                    '<img src="' + e.target.result + '" class="img-thumbnail mt-2" style="max-width: 300px;">';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@stop
