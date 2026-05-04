@extends('adminlte::page')

@section('title', 'Services')

@section('content_header')
    <h1>Services / Layanan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Services</h3>
                <div class="card-tools">
                    <a href="{{ route('management.services.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Service
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Ikon</th>
                            <th>Judul</th>
                            <th>Deskripsi</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                        <tr>
                            <td>{{ $service->id }}</td>
                            <td>
                                <i class="{{ $service->icon }}" style="font-size: 1.5rem; color: #007bff;"></i>
                            </td>
                            <td><strong>{{ $service->title }}</strong></td>
                            <td>{{ Str::limit($service->description, 50) }}</td>
                            <td>{{ $service->display_order }}</td>
                            <td>
                                <form action="{{ route('management.services.toggle-active', $service->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $service->is_active ? 'btn-success' : 'btn-secondary' }}">
                                        {{ $service->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('management.services.show', $service->id) }}" class="btn btn-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('management.services.edit', $service->id) }}" class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('management.services.destroy', $service->id) }}" method="POST" 
                                          style="display: inline;" 
                                          onsubmit="return confirm('Yakin ingin menghapus service ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data Service</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($services->hasPages())
            <div class="card-footer clearfix">
                {{ $services->links('vendor.pagination.compact-four') }}
            </div>
            @endif
        </div>
    </div>
</div>
@stop
