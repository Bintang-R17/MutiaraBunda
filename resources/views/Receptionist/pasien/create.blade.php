@extends('adminlte::page')

@section('title', 'Tambah Pasien')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Tambah Pasien</h1>
        <p class="text-muted mb-0 small">Form input data pasien baru</p>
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
            <span class="info-box-icon bg-info">
                <i class="fas fa-users"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Manajemen Pasien</span>
                <span class="info-box-number">Input Data Baru</span>
            </div>
        </div>
    </div>
</div> --}}

{{-- CARD FORM --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="user" class="w-5 h-5 inline-block text-gray-400" /> Form Data Pasien
        </h3>
    </div>

    <form action="{{ route('administrasi.pasien.store') }}" method="POST">
        @csrf
        <div class="card-body">

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Pasien</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama pasien">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telp" class="form-control" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"
                    placeholder="Masukkan alamat lengkap"></textarea>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div class="card-footer" style="background-color: #f9fafb;">
            <div class="d-flex justify-content-end gap-2">
                <button type="reset" class="btn btn-outline-secondary">
                    <x-heroicon name="arrow-path" class="w-4 h-4 inline-block" /> Reset
                </button>
                <button type="submit" class="btn btn-primary">
                    <x-heroicon name="check" class="w-4 h-4 inline-block" /> Simpan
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
