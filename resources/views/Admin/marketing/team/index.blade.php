@extends('adminlte::page')

@section('title', 'Tim Bidan - BPM Mutiara Bunda')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Tim Bidan</h1>
        <a href="{{ route('management.marketing.team.create') }}" class="btn btn-theme-primary">
            <i class="fas fa-plus"></i> Tambah Tim Bidan
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Tim Bidan</h3>
            <div class="card-tools">
                <span class="badge badge-primary">{{ $teams->count() }} Tim</span>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">Foto</th>
                        <th width="20%">Nama</th>
                        <th width="15%">Spesialisasi</th>
                        <th width="15%">Pendidikan</th>
                        <th width="10%">Pengalaman</th>
                        <th width="10%">Urutan</th>
                        <th width="5%">Status</th>
                        <th width="10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teams as $team)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($team->photo)
                                    <img src="{{ \App\Support\Media::url($team->photo) }}" 
                                         alt="{{ $team->name }}" 
                                         class="img-thumbnail"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                @else
                                    <img src="https://via.placeholder.com/50" 
                                         alt="No Photo" 
                                         class="img-thumbnail">
                                @endif
                            </td>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->speciality }}</td>
                            <td>{{ $team->education ?? '-' }}</td>
                            <td>{{ $team->experience ? $team->experience . ' Tahun' : '-' }}</td>
                            <td>{{ $team->display_order }}</td>
                            <td>
                                @if($team->is_active)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('management.marketing.team.show', $team) }}" 
                                       class="btn btn-sm btn-flat btn-flat-blue" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('management.marketing.team.edit', $team) }}" 
                                       class="btn btn-sm btn-flat btn-flat-amber" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('management.marketing.team.destroy', $team) }}" 
                                          method="POST" 
                                          data-confirm="Yakin ingin menghapus data ini?" data-loading
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-flat btn-flat-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                <div class="py-3">
                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada data tim bidan.</p>
                                    <a href="{{ route('management.marketing.team.create') }}" class="btn btn-theme-primary">
                                        <i class="fas fa-plus"></i> Tambah Tim Bidan
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@stop

@section('css')
<style>
    .alert {
        animation: fadeIn 0.3s ease-in;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@stop
