@extends('adminlte::page')

@section('title', 'Imunisasi')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Manajemen Imunisasi</h1>
        <p class="text-muted mb-0 small">Daftar registrasi dan proses vaksinasi</p>
    </div>
    <a href="{{ route('administrasi.imunisasi.create') }}" class="btn btn-theme-primary btn-sm">
        <i class="fas fa-plus"></i> Registrasi Vaksinasi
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

{{-- ERROR MESSAGE --}}
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

{{-- FILTER CARD --}}
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('administrasi.imunisasi.index') }}" method="GET" class="form-inline">
            <div class="form-group mr-3">
                <label for="status" class="mr-2">Status:</label>
                <select name="status" id="status" class="form-control form-control-sm">
                    <option value="">Semua</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div class="form-group mr-3">
                <label for="tanggal" class="mr-2">Tanggal:</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control form-control-sm" value="{{ request('tanggal') }}">
            </div>
            <button type="submit" class="btn btn-sm btn-theme-primary mr-2">
                <i class="fas fa-filter"></i> Filter
            </button>
            <a href="{{ route('administrasi.imunisasi.index') }}" class="btn btn-sm btn-secondary">
                <i class="fas fa-redo"></i> Reset
            </a>
        </form>
    </div>
</div>

{{-- DATA TABLE --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Registrasi Vaksinasi</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Nomor Antrian</th>
                    <th width="15%">Tanggal</th>
                    <th width="20%">Nama Bayi/Anak</th>
                    <th width="15%">Jumlah Vaksin</th>
                    <th width="10%">Status</th>
                    <th width="10%">Total</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($registrations as $registration)
                <tr>
                    <td>{{ $loop->iteration + ($registrations->currentPage() - 1) * $registrations->perPage() }}</td>
                    <td>
                        <strong>{{ $registration->nomor_antrian }}</strong>
                    </td>
                    <td>{{ $registration->tanggal_registrasi->format('d M Y') }}</td>
                    <td>
                        <strong>{{ $registration->baby->nama_bayi }}</strong><br>
                        <small class="text-muted">Ibu: {{ $registration->baby->nama_ibu }}</small>
                    </td>
                    <td>
                        <span class="badge badge-info">{{ $registration->jumlah_vaksin }} Vaksin</span>
                    </td>
                    <td>
                        @if($registration->status === 'pending')
                            <span class="badge badge-warning">
                                <i class="fas fa-clock"></i> Pending
                            </span>
                        @else
                            <span class="badge badge-success">
                                <i class="fas fa-check"></i> Completed
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($registration->isCompleted())
                            <strong>Rp {{ number_format($registration->total_harga, 0, ',', '.') }}</strong>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('administrasi.imunisasi.show', $registration->id) }}" 
                               class="btn btn-sm btn-info" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($registration->isPending())
                            <a href="{{ route('administrasi.imunisasi.proses', $registration->id) }}" 
                               class="btn btn-sm btn-success" title="Proses Vaksinasi">
                                <i class="fas fa-syringe"></i>
                            </a>
                            <form action="{{ route('administrasi.imunisasi.destroy', $registration->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus registrasi ini?')" 
                                  style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>Belum ada data registrasi vaksinasi</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($registrations->hasPages())
    <div class="card-footer clearfix">
        {{ $registrations->links('vendor.pagination.compact-four') }}
    </div>
    @endif
</div>

@stop

@push('css')
<style>
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .font-weight-bold { font-weight: 700; }
</style>
@endpush
