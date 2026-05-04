@extends('adminlte::page')

@section('title', 'Detail Bayi')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Detail Bayi</h1>
        <p class="text-muted mb-0 small">Informasi lengkap data bayi</p>
    </div>
    <a href="{{ route('administrasi.bayi.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>
@stop

@section('content')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-theme-primary">
                <h3 class="card-title text-white"><i class="fas fa-baby"></i> Data Bayi</h3>
                <div class="card-tools">
                    <a href="{{ route('administrasi.bayi.edit', $baby->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="35%">Nama Bayi</th>
                        <td><strong class="h5">{{ $baby->nama_bayi }}</strong></td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td>
                            @if($baby->jenis_kelamin === 'L')
                                <span class="badge badge-info">Laki-laki</span>
                            @else
                                <span class="badge badge-pink">Perempuan</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td>{{ $baby->tanggal_lahir->format('d F Y') }} ({{ $baby->usia_lengkap }})</td>
                    </tr>
                    <tr>
                        <th>Nama Ibu</th>
                        <td>{{ $baby->nama_ibu }}</td>
                    </tr>
                    <tr>
                        <th>Nama Ayah</th>
                        <td>{{ $baby->nama_ayah ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>NIK Bayi</th>
                        <td>
                            @if($baby->nik)
                                <x-heroicon name="lock-closed" class="w-4 h-4 inline-block text-success" />
                                {{ $baby->nik_secure }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $baby->alamat }}</td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td>{{ $baby->no_telp }}</td>
                    </tr>
                    <tr>
                        <th>Berat Lahir</th>
                        <td>{{ $baby->berat_lahir ? $baby->berat_lahir . ' kg' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tinggi Lahir</th>
                        <td>{{ $baby->tinggi_lahir ? $baby->tinggi_lahir . ' cm' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Golongan Darah</th>
                        <td>{{ $baby->golongan_darah ?? '-' }}</td>
                    </tr>
                    @if($baby->catatan)
                    <tr>
                        <th>Catatan</th>
                        <td>{{ $baby->catatan }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success">
                <h3 class="card-title text-white"><i class="fas fa-syringe"></i> Riwayat Imunisasi</h3>
            </div>
            <div class="card-body">
                @if($baby->immunizationRegistrations->count() > 0)
                    <div class="mb-3">
                        <small class="text-muted">Total Kunjungan</small>
                        <h3>{{ $baby->immunizationRegistrations->count() }} Kali</h3>
                    </div>
                    <a href="{{ route('administrasi.imunisasi.index') }}?baby_id={{ $baby->id }}" class="btn btn-sm btn-success btn-block">
                        <i class="fas fa-list"></i> Lihat Riwayat
                    </a>
                @else
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle"></i> Belum ada riwayat imunisasi
                    </div>
                @endif
                <a href="{{ route('administrasi.imunisasi.create') }}" class="btn btn-sm btn-theme-primary btn-block mt-2">
                    <i class="fas fa-plus"></i> Registrasi Imunisasi
                </a>
            </div>
        </div>
    </div>
</div>

@stop

@push('css')
<style>
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .font-weight-bold { font-weight: 700; }
    .badge-pink { background-color: #ec4899; color: white; }
</style>
@endpush
