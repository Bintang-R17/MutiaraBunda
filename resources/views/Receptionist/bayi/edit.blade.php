@extends('adminlte::page')

@section('title', 'Edit Data Bayi')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Edit Data Bayi</h1>
        <p class="text-muted mb-0 small">Perbarui data bayi</p>
    </div>
    <a href="{{ route('administrasi.bayi.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>
@stop

@section('content')

@if($errors->any())
<div class="alert alert-warning alert-dismissible fade show">
    <i class="fas fa-exclamation-triangle"></i> <strong>Perhatian:</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
@endif

<div class="card">
    <form action="{{ route('administrasi.bayi.update', $baby->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Bayi <span class="text-danger">*</span></label>
                        <input type="text" name="nama_bayi" class="form-control" value="{{ old('nama_bayi', $baby->nama_bayi) }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $baby->tanggal_lahir->format('Y-m-d')) }}" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $baby->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin', $baby->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Ibu <span class="text-danger">*</span></label>
                        <input type="text" name="nama_ibu" class="form-control" value="{{ old('nama_ibu', $baby->nama_ibu) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Ayah</label>
                        <input type="text" name="nama_ayah" class="form-control" value="{{ old('nama_ayah', $baby->nama_ayah) }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>NIK Bayi</label>
                        <input type="text" name="nik" class="form-control" value="{{ old('nik', $baby->nik_secure ?? '') }}" maxlength="16" placeholder="16 digit NIK">
                        @if($baby->nik)
                            <small class="form-text text-success">
                                <i class="fas fa-check-circle"></i> NIK sudah tersimpan (terenkripsi). Kosongkan jika tidak ingin mengubah.
                            </small>
                        @else
                            <small class="form-text text-muted">
                                <i class="fas fa-lock text-success"></i> NIK disimpan terenkripsi untuk keamanan
                            </small>
                        @endif
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Alamat <span class="text-danger">*</span></label>
                <textarea name="alamat" class="form-control" rows="2" required>{{ old('alamat', $baby->alamat) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>No. Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="no_telp" class="form-control" value="{{ old('no_telp', $baby->no_telp) }}" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Berat Lahir (kg)</label>
                        <input type="number" name="berat_lahir" class="form-control" step="0.01" value="{{ old('berat_lahir', $baby->berat_lahir) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Tinggi Lahir (cm)</label>
                        <input type="number" name="tinggi_lahir" class="form-control" step="0.1" value="{{ old('tinggi_lahir', $baby->tinggi_lahir) }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Golongan Darah</label>
                        <select name="golongan_darah" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="AB">AB</option>
                            <option value="O">O</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Catatan</label>
                        <textarea name="catatan" class="form-control" rows="2">{{ old('catatan', $baby->catatan) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-theme-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="{{ route('administrasi.bayi.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@stop
