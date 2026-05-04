@extends('adminlte::page')

@section('title', 'Detail Vaksinasi')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Detail Vaksinasi</h1>
        <p class="text-muted mb-0 small">Informasi lengkap registrasi vaksinasi</p>
    </div>
    <a href="{{ route('administrasi.imunisasi.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>
@stop

@section('content')

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

{{-- CARD HEADER INFO --}}
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header {{ $registration->isCompleted() ? 'bg-success' : 'bg-warning' }}">
                <h3 class="card-title text-white">
                    <i class="fas fa-id-card"></i> Informasi Registrasi
                </h3>
                <div class="card-tools">
                    <span class="badge {{ $registration->isCompleted() ? 'badge-light' : 'badge-dark' }}">
                        {{ $registration->status === 'pending' ? 'PENDING' : 'COMPLETED' }}
                    </span>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th width="40%">Nomor Antrian</th>
                        <td><strong class="h4">{{ $registration->nomor_antrian }}</strong></td>
                    </tr>
                    <tr>
                        <th>Tanggal Registrasi</th>
                        <td>{{ $registration->tanggal_registrasi->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <th>Nama Bayi</th>
                        <td><strong>{{ $registration->baby->nama_bayi }}</strong></td>
                    </tr>
                    <tr>
                        <th>Usia</th>
                        <td>{{ $registration->baby->usia_lengkap }}</td>
                    </tr>
                    <tr>
                        <th>Nama Ibu</th>
                        <td>{{ $registration->baby->nama_ibu }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $registration->baby->alamat }}</td>
                    </tr>
                    <tr>
                        <th>Petugas Registrasi</th>
                        <td>{{ $registration->petugasRegistrasi->name }}</td>
                    </tr>
                    @if($registration->isCompleted())
                    <tr>
                        <th>Petugas Vaksinasi</th>
                        <td>{{ $registration->petugasVaksinasi->name }}</td>
                    </tr>
                    <tr>
                        <th>Waktu Selesai</th>
                        <td>{{ $registration->waktu_selesai->format('d F Y H:i') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info">
                <h3 class="card-title text-white">
                    <i class="fas fa-calculator"></i> Ringkasan
                </h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Jumlah Vaksin</small>
                    <h3>{{ $registration->jumlah_vaksin }} Vaksin</h3>
                </div>
                @if($registration->isCompleted())
                <div>
                    <small class="text-muted">Total Harga</small>
                    <h2 class="text-success">Rp {{ number_format($registration->total_harga, 0, ',', '.') }}</h2>
                </div>
                @else
                <div class="alert alert-warning mb-0">
                    <i class="fas fa-clock"></i> Menunggu proses vaksinasi
                </div>
                @endif
            </div>
            @if($registration->isPending())
            <div class="card-footer">
                <a href="{{ route('administrasi.imunisasi.proses', $registration->id) }}" 
                   class="btn btn-success btn-block">
                    <i class="fas fa-syringe"></i> Proses Vaksinasi
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- DAFTAR VAKSIN --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-list"></i> Daftar Vaksin
        </h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="25%">Jenis Vaksin</th>
                    <th width="10%">Dosis Ke-</th>
                    <th width="15%">Harga</th>
                    <th width="15%">Lokasi Suntik</th>
                    <th width="30%">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registration->vaccines as $vaccine)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <strong>{{ $vaccine->jenis_vaksin }}</strong>
                    </td>
                    <td>
                        <span class="badge badge-info">Dosis {{ $vaccine->dosis_ke }}</span>
                    </td>
                    <td>
                        @if($vaccine->harga)
                            <strong class="text-success">Rp {{ number_format($vaccine->harga, 0, ',', '.') }}</strong>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        {{ $vaccine->lokasi_suntik ?? '-' }}
                    </td>
                    <td>
                        @if($vaccine->catatan)
                            <small>{{ $vaccine->catatan }}</small>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
            @if($registration->isCompleted())
            <tfoot>
                <tr>
                    <th colspan="3" class="text-right">TOTAL:</th>
                    <th colspan="3">
                        <strong class="text-success h5">Rp {{ number_format($registration->total_harga, 0, ',', '.') }}</strong>
                    </th>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>

{{-- ACTION BUTTONS --}}
<div class="row mt-3">
    <div class="col-md-12">
        <div class="float-right">
            <a href="{{ route('administrasi.imunisasi.index') }}" class="btn btn-secondary">
                <i class="fas fa-list"></i> Ke Daftar Vaksinasi
            </a>
            @if($registration->isCompleted())
            <button class="btn btn-theme-primary" onclick="window.print()">
                <i class="fas fa-print"></i> Cetak
            </button>
            @endif
        </div>
    </div>
</div>

@stop

@push('css')
<style>
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .font-weight-bold { font-weight: 700; }
    
    /* Print Styles */
    @media print {
        .btn, .card-tools, .float-right { display: none !important; }
        .card { border: 1px solid #000 !important; }
    }
</style>
@endpush
