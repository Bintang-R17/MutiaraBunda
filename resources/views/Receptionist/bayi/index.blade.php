@extends('adminlte::page')

@section('title', 'Data Bayi')

@section('content_header')
<div class="admin-page-heading">
    <h1>Arsip Data Bayi</h1>
    <p>Data historis; input baru melalui Pemeriksaan.</p>
</div>
@stop

@section('content')

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="status" data-auto-dismiss="6000">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

{{-- ERROR MESSAGE --}}
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert" data-auto-dismiss="6000">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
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
            <a href="{{ route('administrasi.bayi.index') }}" class="btn btn-theme-outline ml-2">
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
                    <th scope="col" width="5%">No</th>
                    <th scope="col" width="20%">Nama Bayi</th>
                    <th scope="col" width="10%">Jenis Kelamin</th>
                    <th scope="col" width="15%">Tanggal Lahir</th>
                    <th scope="col" width="10%">Usia</th>
                    <th scope="col" width="20%">Nama Ibu</th>
                    <th scope="col" width="10%">No. Telp</th>
                    <th scope="col" width="10%">Aksi</th>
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
                        <span class="badge badge-theme-soft">{{ $baby->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    </td>
                    <td>{{ $baby->tanggal_lahir->format('d M Y') }}</td>
                    <td>
                        <strong>{{ $baby->usia_lengkap }}</strong>
                    </td>
                    <td>{{ $baby->nama_ibu }}</td>
                    <td>{{ $baby->no_telp }}</td>
                    <td>
                        <a href="{{ route('administrasi.bayi.show', $baby->id) }}" 
                           class="btn btn-sm btn-flat btn-flat-primary btn-flat-icon"
                           title="Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <x-admin-empty-state title="Belum ada data bayi" description="Data bayi akan muncul setelah pemeriksaan dicatat." icon="baby" />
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
