@extends('adminlte::page')

@section('title', 'Tambah Fasilitas')

@section('content_header')
<h1><i class="fas fa-plus-circle"></i> Tambah Fasilitas</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Form Tambah Fasilitas</h3>
        <div class="card-tools">
            <a href="{{ route('management.facilities.index') }}" class="btn btn-theme-outline btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <form action="{{ route('management.facilities.store') }}" method="POST" enctype="multipart/form-data">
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
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="title">Judul Fasilitas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" 
                               placeholder="Contoh: Ruang Tunggu Nyaman" required>
                        @error('title')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="icon">Icon Class <small class="text-muted">(opsional, tampilan lama)</small></label>
                        <input type="text" class="form-control @error('icon') is-invalid @enderror" 
                               id="icon" name="icon" value="{{ old('icon') }}" 
                               placeholder="Contoh: bi-tv atau fas fa-hospital">
                        <small class="form-text text-muted">
                            Gunakan Bootstrap Icons (bi-*) atau Font Awesome (fas fa-*). 
                            Lihat: <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a> |
                            <a href="https://fontawesome.com/icons" target="_blank">Font Awesome</a>
                        </small>
                        @error('icon')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <!-- Icon Preview -->
                        <div id="iconPreview" class="mt-2 p-3 border rounded text-center bg-light" style="display:none;">
                            <i id="iconDisplay" style="font-size: 3rem;"></i>
                            <p class="mb-0 mt-2"><small>Preview Icon</small></p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3" 
                                  placeholder="Deskripsi singkat fasilitas..." required>{{ old('description') }}</textarea>
                        @error('description')
                        <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    @include('Admin.marketing._shared.image-field', [
                        'name' => 'image',
                        'label' => 'Foto fasilitas',
                        'path' => null,
                        'help' => 'Tampil di galeri fasilitas bagian "Tentang". JPG/PNG/WebP maks. 4 MB.',
                    ])
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Pengaturan</h3>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="display_order">Urutan Tampilan</label>
                                <input type="number" class="form-control @error('display_order') is-invalid @enderror" 
                                       id="display_order" name="display_order" 
                                       value="{{ old('display_order', 0) }}" min="0">
                                <small class="form-text text-muted">Semakin kecil angka, semakin awal ditampilkan.</small>
                                @error('display_order')
                                <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <div class="custom-control custom-switch">
                                    <input type="checkbox" class="custom-control-input" 
                                           id="is_active" name="is_active" value="1"
                                           {{ old('is_active', true) ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="is_active">
                                        Tampilkan di landing page
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-theme-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('management.facilities.index') }}" class="btn btn-theme-outline">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@stop

@section('js')
<script>
    // Icon preview
    document.getElementById('icon').addEventListener('input', function(e) {
        const iconClass = e.target.value.trim();
        const preview = document.getElementById('iconPreview');
        const iconDisplay = document.getElementById('iconDisplay');
        
        if (iconClass) {
            iconDisplay.className = iconClass;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });

    // Trigger on page load if there's old value
    if (document.getElementById('icon').value) {
        document.getElementById('icon').dispatchEvent(new Event('input'));
    }
</script>
@stop
