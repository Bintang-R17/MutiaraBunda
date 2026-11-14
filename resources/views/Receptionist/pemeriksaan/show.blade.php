@extends('adminlte::page')

@section('title', 'Detail Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 font-weight-bold">Detail Pemeriksaan</h1>
        <p class="text-muted mb-0 small">Informasi lengkap hasil pemeriksaan pasien</p>
    </div>
    <div class="d-flex align-items-center" style="gap: 0.5rem;">
        <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-flat btn-flat-neutral btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        @if($pemeriksaan->status === 'pending')
            <a href="{{ route('administrasi.pemeriksaan.complete', $pemeriksaan->id_pemeriksaan) }}" class="btn btn-flat btn-flat-primary btn-sm">
                <i class="fas fa-edit"></i> Lengkapi Data
            </a>
        @endif
    </div>
</div>
@stop

@section('content')

{{-- INFO PASIEN --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <i class="fas fa-user text-muted"></i> Informasi Pasien
        </h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="text-muted small mb-1">Nama Pasien</div>
                <div class="font-weight-semibold">{{ $pemeriksaan->pasien->nama ?? '-' }}</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="text-muted small mb-1">Jenis Kelamin</div>
                <div class="font-weight-semibold">{{ $pemeriksaan->pasien?->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="text-muted small mb-1">Usia</div>
                <div class="font-weight-semibold">{{ $pemeriksaan->pasien?->umur_lengkap ?? '-' }}</div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="text-muted small mb-1">No. Telepon</div>
                <div class="font-weight-semibold">
                    <i class="fas fa-phone text-muted"></i> {{ $pemeriksaan->pasien->no_telp ?? '-' }}
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="text-muted small mb-1">Alamat</div>
                <div class="font-weight-semibold">{{ $pemeriksaan->pasien->alamat ?? '-' }}</div>
            </div>
        </div>
    </div>
</div>

{{-- DETAIL PEMERIKSAAN LENGKAP --}}
@include('Receptionist.pemeriksaan.partials.detail', [
    'pemeriksaan' => $pemeriksaan,
    'visit' => $visit,
    'visitRecord' => $visitRecord,
])

@stop
