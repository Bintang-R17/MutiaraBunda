@extends('adminlte::page')

@section('title', 'Edit Tim Bidan')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Edit Tim Bidan</h1>
        <a href="{{ route('management.marketing.team.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
@stop

@section('content')
    <form action="{{ route('management.marketing.team.update', $team) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informasi Tim Bidan</h3>
                    </div>
                    <div class="card-body">
                        <!-- Name -->
                        <div class="form-group">
                            <label for="name">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $team->name) }}" 
                                   placeholder="Contoh: Erni Puji Estri" required>
                            @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Speciality -->
                        <div class="form-group">
                            <label for="speciality">Spesialisasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('speciality') is-invalid @enderror" 
                                   id="speciality" name="speciality" value="{{ old('speciality', $team->speciality) }}" 
                                   placeholder="Contoh: Bidan" required>
                            @error('speciality')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Education -->
                        <div class="form-group">
                            <label for="education">Pendidikan</label>
                            <input type="text" class="form-control @error('education') is-invalid @enderror" 
                                   id="education" name="education" value="{{ old('education', $team->education) }}" 
                                   placeholder="Contoh: D3 Kebidanan, D4 Kebidanan, S1 Kebidanan">
                            @error('education')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Experience -->
                        <div class="form-group">
                            <label for="experience">Pengalaman (Tahun)</label>
                            <input type="text" class="form-control @error('experience') is-invalid @enderror" 
                                   id="experience" name="experience" value="{{ old('experience', $team->experience) }}" 
                                   placeholder="Contoh: 10, 15">
                            @error('experience')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Masukkan angka tahun pengalaman (contoh: 10)</small>
                        </div>

                        <!-- Schedule -->
                        <div class="form-group">
                            <label for="schedule">Jadwal Praktik</label>
                            <input type="text" class="form-control @error('schedule') is-invalid @enderror" 
                                   id="schedule" name="schedule" value="{{ old('schedule', $team->schedule) }}" 
                                   placeholder="Contoh: Senin - Sabtu, Selasa Kamis Sabtu">
                            @error('schedule')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="description">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" 
                                      placeholder="Deskripsi singkat tentang keahlian dan pengalaman...">{{ old('description', $team->description) }}</textarea>
                            @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Photo Upload -->
                        <div class="form-group">
                            <label for="photo">Foto</label>
                            
                            @if($team->photo)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $team->photo) }}" 
                                         alt="{{ $team->name }}" 
                                         class="img-thumbnail"
                                         style="max-width: 200px;">
                                    <p class="text-muted small mt-1">Foto saat ini</p>
                                </div>
                            @endif
                            
                            <div class="custom-file">
                                <input type="file" class="custom-file-input @error('photo') is-invalid @enderror" 
                                       id="photo" name="photo" accept="image/*">
                                <label class="custom-file-label" for="photo">Pilih foto baru...</label>
                            </div>
                            <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 2MB. Kosongkan jika tidak ingin mengubah foto.</small>
                            @error('photo')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                            <div id="photoPreview" class="mt-2"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Settings -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pengaturan</h3>
                    </div>
                    <div class="card-body">
                        <!-- Display Order -->
                        <div class="form-group">
                            <label for="display_order">Urutan Tampilan</label>
                            <input type="number" class="form-control @error('display_order') is-invalid @enderror" 
                                   id="display_order" name="display_order" value="{{ old('display_order', $team->display_order) }}" 
                                   min="0">
                            @error('display_order')
                            <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">Semakin kecil angka, semakin awal ditampilkan</small>
                        </div>

                        <!-- Is Active -->
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" 
                                       id="is_active" name="is_active" value="1" 
                                       {{ old('is_active', $team->is_active) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="is_active">
                                    <strong>Status Aktif</strong>
                                </label>
                            </div>
                            <small class="form-text text-muted">Aktifkan untuk menampilkan di landing page</small>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save"></i> Update
                        </button>
                        <a href="{{ route('management.marketing.team.index') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
    // Preview foto sebelum upload
    document.getElementById('photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('photoPreview');
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `
                    <p class="text-muted small">Preview foto baru:</p>
                    <img src="${e.target.result}" class="img-thumbnail" style="max-width: 200px;">
                `;
            };
            reader.readAsDataURL(file);
            
            // Update label
            const fileName = file.name;
            document.querySelector('.custom-file-label').textContent = fileName;
        } else {
            preview.innerHTML = '';
            document.querySelector('.custom-file-label').textContent = 'Pilih foto baru...';
        }
    });
</script>
@stop
