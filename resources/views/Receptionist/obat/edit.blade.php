@extends('adminlte::page')

@section('title', 'Edit Obat')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Edit Obat</h1>
        <p class="text-muted mb-0 small">Ubah data obat yang sudah ada</p>
    </div>
    <a href="{{ route('administrasi.obat.index') }}" class="btn btn-outline-secondary btn-sm">
        <x-heroicon name="arrow-left" class="w-4 h-4 inline-block" /> Kembali
    </a>
</div>
@stop

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="beaker" class="w-5 h-5 inline-block text-gray-400" /> Form Edit Data Obat
        </h3>
    </div>

    <form action="{{ route('administrasi.obat.update', $obat->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="card-body">
            <div class="form-group">
                <label for="nama">Nama Obat <span class="text-danger">*</span></label>
                <input type="text" 
                       name="nama" 
                       id="nama" 
                       class="form-control" 
                       value="{{ old('nama', $obat->nama) }}" 
                       required>
            </div>

            <div class="form-group">
                <label for="jenis_obat">Jenis Obat <span class="text-danger">*</span></label>
                <input type="text" 
                       name="jenis_obat" 
                       id="jenis_obat" 
                       class="form-control" 
                       value="{{ old('jenis_obat', $obat->jenis_obat) }}" 
                       required>
            </div>

            <div class="form-group">
                <label for="harga">Harga <span class="text-danger">*</span></label>
                <input type="number" 
                       name="harga" 
                       id="harga" 
                       class="form-control" 
                       value="{{ old('harga', $obat->harga) }}" 
                       required>
            </div>
        </div>

        <div class="card-footer" style="background-color: var(--mb-gray-50, #f9fafb);">
            <div class="d-flex justify-content-end gap-2">
                <button type="reset" class="btn btn-outline-secondary">
                    <x-heroicon name="arrow-path" class="w-4 h-4 inline-block" /> Reset
                </button>
                <button type="submit" class="btn btn-theme-primary">
                    <x-heroicon name="check" class="w-4 h-4 inline-block" /> Update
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
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .text-gray-400 { color: var(--mb-gray-400, #9ca3af) !important; }
    
    /* Card Enhancements */
    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important; }
    .card-header.border-bottom { border-bottom: 1px solid var(--mb-gray-200, #e5e7eb) !important; }
    
    /* Typography */
    .font-weight-semibold { font-weight: 600; }
    
    /* Button Gap */
    .gap-2 > * + * { margin-left: 0.5rem; }
</style>
@endpush