@extends('adminlte::page')

@php($editing = $treatment->exists)

@section('title', $editing ? 'Edit Layanan' : 'Tambah Layanan')

@section('content_header')
<h1><i class="fas fa-{{ $editing ? 'edit' : 'plus' }}"></i> {{ $editing ? 'Edit' : 'Tambah' }} Layanan</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $editing ? $treatment->name : 'Layanan baru' }}</h3>
        <div class="card-tools">
            <a href="{{ route('management.treatments.index', ['category' => $treatment->category]) }}" class="btn btn-theme-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
    <form action="{{ $editing ? route('management.treatments.update', $treatment) : route('management.treatments.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="card-body">
            @include('Admin.marketing._shared.alerts')

            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-5 form-group">
                            <label for="category">Kategori <span class="text-danger">*</span></label>
                            <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                                @foreach($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $treatment->category) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('category')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-7 form-group">
                            <label for="name">Nama layanan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                                   value="{{ old('name', $treatment->name) }}" placeholder="Contoh: Pijat laktasi" required>
                            @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="audience">Untuk siapa</label>
                        <input type="text" class="form-control @error('audience') is-invalid @enderror" id="audience" name="audience"
                               value="{{ old('audience', $treatment->audience) }}" placeholder="Contoh: Ibu menyusui, bayi 0–12 bulan">
                        @error('audience')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="price">Harga (Rp)</label>
                            <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" name="price" min="0" step="1000"
                                   value="{{ old('price', $treatment->price) }}" placeholder="150000">
                            <small class="form-text text-muted">Kosongkan bila harga ditanyakan via WA.</small>
                            @error('price')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="duration_minutes">Durasi (menit)</label>
                            <input type="number" class="form-control @error('duration_minutes') is-invalid @enderror" id="duration_minutes" name="duration_minutes" min="1"
                                   value="{{ old('duration_minutes', $treatment->duration_minutes) }}" placeholder="60">
                            @error('duration_minutes')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-5 form-group">
                            <label for="schedule">Jadwal</label>
                            <input type="text" class="form-control @error('schedule') is-invalid @enderror" id="schedule" name="schedule"
                                   value="{{ old('schedule', $treatment->schedule) }}" placeholder="Contoh: Sabtu, 08.00">
                            <small class="form-text text-muted">Untuk kelas yoga atau layanan berjadwal.</small>
                            @error('schedule')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi singkat</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3"
                                  placeholder="Satu-dua kalimat tentang manfaat layanan ini">{{ old('description', $treatment->description) }}</textarea>
                        @error('description')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    @include('Admin.marketing._shared.image-field', [
                        'name' => 'image',
                        'label' => 'Foto layanan',
                        'path' => $treatment->image,
                    ])
                    @include('Admin.marketing._shared.settings-card', ['model' => $treatment])
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-theme-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="{{ route('management.treatments.index', ['category' => $treatment->category]) }}" class="btn btn-theme-outline"><i class="fas fa-times"></i> Batal</a>
        </div>
    </form>
</div>
@stop
