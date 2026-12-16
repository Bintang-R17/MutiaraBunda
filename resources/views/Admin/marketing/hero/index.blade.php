@extends('adminlte::page')

@section('title', 'Hero Section')

@section('content_header')
    <h1>Hero Section</h1>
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
                <h3 class="card-title">Daftar Hero Section</h3>
                <div class="card-tools">
                    <a href="{{ route('management.hero.create') }}" class="btn btn-theme-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Hero Section
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Hero Image</th>
                            <th>Title</th>
                            <th>Buttons</th>
                            <th>Doctors Count</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($heroSections as $hero)
                        <tr>
                            <td>{{ $hero->id }}</td>
                            <td>
                                @if($hero->hero_image)
                                    <img src="{{ \App\Support\Media::url($hero->hero_image) }}" 
                                         alt="Hero Image" 
                                         style="width: 80px; height: 50px; object-fit: cover;">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $hero->title }}</strong>
                                @if($hero->highlighted_text)
                                    <br><small class="text-primary">{{ $hero->highlighted_text }}</small>
                                @endif
                            </td>
                            <td>
                                <small>{{ $hero->primary_button_text }}</small><br>
                                <small>{{ $hero->secondary_button_text }}</small>
                            </td>
                            <td>{{ $hero->doctors_count }}+</td>
                            <td>
                                <form action="{{ route('management.hero.toggle-active', $hero->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-toggle btn-sm" aria-pressed="{{ $hero->is_active ? 'true' : 'false' }}">
                                        {{ $hero->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('management.hero.show', $hero->id) }}" class="btn btn-flat btn-flat-blue" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('management.hero.edit', $hero->id) }}" class="btn btn-flat btn-flat-amber" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('management.hero.destroy', $hero->id) }}" method="POST"
                                          class="d-inline"
                                          data-confirm="Yakin ingin menghapus hero section ini?" data-loading>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-flat btn-flat-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Belum ada data Hero Section</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($heroSections->hasPages())
            <div class="card-footer clearfix">
                {{ $heroSections->links('vendor.pagination.compact-four') }}
            </div>
            @endif
        </div>
    </div>
</div>
@stop
