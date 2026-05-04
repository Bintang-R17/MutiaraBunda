@extends('adminlte::page')

@section('title', 'Data Bayi')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Data Profil Bayi</h1>
        <p class="text-muted mb-0 small">Kelola data bayi untuk imunisasi</p>
    </div>
    <a href="{{ route('administrasi.bayi.create') }}" class="btn btn-theme-primary btn-sm">
        <i class="fas fa-plus"></i> Tambah Bayi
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

{{-- SEARCH --}}
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('administrasi.bayi.index') }}" method="GET" class="form-inline">
            <div class="input-group" style="width: 400px;">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Cari nama bayi atau nama ibu..." 
                       value="{{ request('search') }}">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-theme-primary">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </div>
            @if(request('search'))
            <a href="{{ route('administrasi.bayi.index') }}" class="btn btn-secondary ml-2">
                <i class="fas fa-redo"></i> Reset
            </a>
            @endif
        </form>
    </div>
</div>

{{-- DATA TABLE --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Bayi</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">Nama Bayi</th>
                    <th width="10%">Jenis Kelamin</th>
                    <th width="15%">Tanggal Lahir</th>
                    <th width="10%">Usia</th>
                    <th width="20%">Nama Ibu</th>
                    <th width="10%">No. Telp</th>
                    <th width="10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($babies as $baby)
                <tr>
                    <td>{{ $loop->iteration + ($babies->currentPage() - 1) * $babies->perPage() }}</td>
                    <td>
                        <strong>{{ $baby->nama_bayi }}</strong>
                    </td>
                    <td>
                        @if($baby->jenis_kelamin === 'L')
                            <span class="badge badge-info">Laki-laki</span>
                        @else
                            <span class="badge badge-pink">Perempuan</span>
                        @endif
                    </td>
                    <td>{{ $baby->tanggal_lahir->format('d M Y') }}</td>
                    <td>
                        <strong>{{ $baby->usia_lengkap }}</strong>
                    </td>
                    <td>{{ $baby->nama_ibu }}</td>
                    <td>{{ $baby->no_telp }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="{{ route('administrasi.bayi.show', $baby->id) }}" 
                               class="btn btn-sm btn-info" 
                               title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('administrasi.bayi.edit', $baby->id) }}" 
                               class="btn btn-sm btn-warning" 
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('administrasi.bayi.destroy', $baby->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus data bayi ini?')" 
                                  style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        <i class="fas fa-baby fa-3x mb-3"></i>
                        <p>Belum ada data bayi</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($babies->hasPages())
    <div class="card-footer clearfix">
        {{ $babies->links('vendor.pagination.compact-four') }}
    </div>
    @endif
</div>

@stop

@push('css')
<style>
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .font-weight-bold { font-weight: 700; }
    .badge-pink { background-color: #ec4899; color: white; }
</style>
@endpush
