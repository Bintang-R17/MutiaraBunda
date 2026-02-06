@extends('adminlte::page')

@section('title', 'Edit Pasien')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Edit Pasien</h1>
        <p class="text-muted mb-0 small">Ubah data pasien yang sudah ada</p>
    </div>
    <a href="{{ route('administrasi.pasien.index') }}" class="btn btn-outline-secondary btn-sm">
        <x-heroicon name="arrow-left" class="w-4 h-4 inline-block" /> Kembali
    </a>
</div>
@stop

@section('content')

{{-- INFO BOX --}}
{{-- <div class="row mb-3">
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-warning">
                <i class="fas fa-user-edit"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Manajemen Pasien</span>
                <span class="info-box-number">Update Data</span>
            </div>
        </div>
    </div>
</div> --}}

{{-- CARD FORM --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="user" class="w-5 h-5 inline-block text-gray-400" /> Form Edit Data Pasien
        </h3>
    </div>

    <form action="{{ route('administrasi.pasien.update', $pasien->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Pasien <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $pasien->nama) }}">
                        @error('nama')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>No. Telepon <span class="text-danger">*</span></label>
                        <input type="text"
                               name="no_telp"
                               class="form-control @error('no_telp') is-invalid @enderror"
                               value="{{ old('no_telp', $pasien->no_telp) }}">
                        @error('no_telp')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Alamat <span class="text-danger">*</span></label>
                <textarea name="alamat"
                          rows="3"
                          class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $pasien->alamat) }}</textarea>
                @error('alamat')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date"
                               name="tanggal_lahir"
                               class="form-control @error('tanggal_lahir') is-invalid @enderror"
                               value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}">
                        @error('tanggal_lahir')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Jenis Kelamin <span class="text-danger">*</span></label>
                        <select name="jenis_kelamin"
                                class="form-control @error('jenis_kelamin') is-invalid @enderror">
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="P" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'P' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                        @error('jenis_kelamin')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="alert" style="background-color: #eff6ff; border-color: #bfdbfe; color: #1e40af;">
                <x-heroicon name="information-circle" class="w-5 h-5 inline-block" />
                Field bertanda <span class="text-danger">*</span> wajib diisi.
            </div>

        </div>

        <div class="card-footer" style="background-color: #f9fafb;">
            <div class="d-flex justify-content-end gap-2">
                <button type="reset" class="btn btn-outline-secondary">
                    <x-heroicon name="arrow-path" class="w-4 h-4 inline-block" /> Reset
                </button>
                <button type="submit" class="btn btn-primary">
                    <x-heroicon name="check" class="w-4 h-4 inline-block" /> Update Data
                </button>
            </div>
        </div>
    </form>
</div>

@stop

@push('css')
<style>
    /* Icon Utilities */
    .inline-block { display: inline-block; vertical-align: middle; }
    .w-4 { width: 1rem; }
    .h-4 { height: 1rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }
    
    /* Color System */
    .text-gray-900 { color: #111827 !important; }
    .text-gray-400 { color: #9ca3af !important; }
    
    /* Card Enhancements */
    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important; }
    .card-header.border-bottom { border-bottom: 1px solid #e5e7eb !important; }
    
    /* Typography */
    .font-weight-semibold { font-weight: 600; }
    
    /* Button Gap */
    .gap-2 > * + * { margin-left: 0.5rem; }
</style>
@endpush
