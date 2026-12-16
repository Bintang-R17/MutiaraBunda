@extends('adminlte::page')

@section('title', 'Services')

@section('content_header')
    <div class="admin-page-heading">
        <h1>Services / Layanan</h1>
        <p>Kelola layanan yang ditampilkan pada halaman publik.</p>
    </div>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="status" data-auto-dismiss="6000">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Services</h3>
                <div class="card-tools">
                    <a href="{{ route('management.services.create') }}" class="btn btn-theme-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Service
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Ikon</th>
                            <th scope="col">Judul</th>
                            <th scope="col">Deskripsi</th>
                            <th scope="col">Urutan</th>
                            <th scope="col">Status</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                        <tr>
                            <td>{{ $service->id }}</td>
                            <td>
                                <span class="admin-stat-icon">
                                    <i class="{{ $service->icon }} text-theme-primary"></i>
                                </span>
                            </td>
                            <td><strong>{{ $service->title }}</strong></td>
                            <td>{{ Str::limit($service->description, 50) }}</td>
                            <td>{{ $service->display_order }}</td>
                            <td>
                                <form action="{{ route('management.services.toggle-active', $service->id) }}" method="POST" class="d-inline" data-loading>
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-toggle btn-sm" aria-pressed="{{ $service->is_active ? 'true' : 'false' }}" aria-label="Status layanan {{ $service->title }}">
                                        {{ $service->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="admin-toolbar" role="group" aria-label="Aksi untuk {{ $service->title }}">
                                    <a href="{{ route('management.services.show', $service->id) }}" class="btn btn-flat btn-flat-primary btn-sm" aria-label="Lihat detail layanan {{ $service->title }}">
                                        <i class="fas fa-eye" aria-hidden="true"></i> <span>Detail</span>
                                    </a>
                                    <a href="{{ route('management.services.edit', $service->id) }}" class="btn btn-flat btn-flat-blue btn-sm" aria-label="Ubah layanan {{ $service->title }}">
                                        <i class="fas fa-edit" aria-hidden="true"></i> <span>Ubah</span>
                                    </a>
                                    <form action="{{ route('management.services.destroy', $service->id) }}" method="POST" class="d-inline admin-action-danger" data-confirm="Yakin ingin menghapus service ini?" data-loading>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-flat btn-flat-danger btn-sm" aria-label="Hapus layanan {{ $service->title }}">
                                            <i class="fas fa-trash" aria-hidden="true"></i> <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7">
                                <x-admin-empty-state title="Belum ada layanan" description="Tambahkan layanan pertama untuk ditampilkan di halaman publik.">
                                    <a href="{{ route('management.services.create') }}" class="btn btn-theme-primary btn-sm">Tambah Service</a>
                                </x-admin-empty-state>
                            </td>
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
