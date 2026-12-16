@extends('adminlte::page')

@section('title', 'Kelola Fasilitas')

@section('content_header')
<h1><i class="fas fa-hospital"></i> Kelola Fasilitas</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Fasilitas</h3>
        <div class="card-tools">
            <a href="{{ route('management.facilities.create') }}" class="btn btn-theme-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Fasilitas
            </a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="10%">Foto</th>
                        <th width="20%">Judul</th>
                        <th width="35%">Deskripsi</th>
                        <th width="5%">Urutan</th>
                        <th width="10%">Status</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($facilities as $index => $facility)
                    <tr>
                        <td>{{ $facilities->firstItem() + $index }}</td>
                        <td class="text-center">
                            @include('Admin.marketing._shared.thumb', ['path' => $facility->image, 'alt' => $facility->title, 'size' => 56])
                        </td>
                        <td>{{ $facility->title }}</td>
                        <td>{{ Str::limit($facility->description, 80) }}</td>
                        <td class="text-center">{{ $facility->display_order }}</td>
                        <td>
                            @if($facility->is_active)
                            <span class="badge badge-success">
                                <i class="fas fa-check-circle"></i> Aktif
                            </span>
                            @else
                            <span class="badge badge-secondary">
                                <i class="fas fa-times-circle"></i> Tidak Aktif
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('management.facilities.edit', $facility) }}" class="btn btn-flat btn-flat-amber btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('management.facilities.toggle-active', $facility) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-toggle btn-sm"
                                            aria-pressed="{{ $facility->is_active ? 'true' : 'false' }}"
                                            aria-label="{{ $facility->is_active ? 'Nonaktifkan' : 'Aktifkan' }} fasilitas"
                                            title="{{ $facility->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="fas fa-{{ $facility->is_active ? 'toggle-off' : 'toggle-on' }}" aria-hidden="true"></i>
                                    </button>
                                </form>
                                <form action="{{ route('management.facilities.destroy', $facility) }}" method="POST" class="d-inline" 
                                      data-confirm="Apakah Anda yakin ingin menghapus fasilitas ini?" data-loading>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-flat btn-flat-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            <i class="fas fa-info-circle"></i> Belum ada data fasilitas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $facilities->links('vendor.pagination.compact-four') }}
    </div>
</div>
@stop

@section('css')
<style>
    .table td {
        vertical-align: middle;
    }
</style>
@stop
