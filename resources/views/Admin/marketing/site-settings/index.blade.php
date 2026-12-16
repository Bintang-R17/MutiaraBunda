@extends('adminlte::page')

@section('title', 'Kelola Site Settings')

@section('content_header')
<h1><i class="fas fa-cog"></i> Kelola Site Settings</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Site Settings</h3>
        <div class="card-tools">
            <a href="{{ route('management.site-settings.create') }}" class="btn btn-theme-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Setting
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
                        <th width="15%">Logo</th>
                        <th width="20%">Nama Situs</th>
                        <th width="15%">Kontak</th>
                        <th width="10%">Status</th>
                        <th width="15%">Terakhir Update</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siteSettings as $index => $setting)
                    <tr>
                        <td>{{ $siteSettings->firstItem() + $index }}</td>
                        <td>
                            @if($setting->logo_path)
                            <img src="{{ \App\Support\Media::url($setting->logo_path) }}" alt="Logo" class="img-thumbnail" style="max-width: 80px; max-height: 80px;">
                            @else
                            <span class="badge badge-secondary"><i class="fas fa-hospital"></i> No Logo</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $setting->site_name }}</strong>
                            @if($setting->site_subtitle)
                            <br><small class="text-muted">{{ $setting->site_subtitle }}</small>
                            @endif
                        </td>
                        <td>
                            @if($setting->phone)
                            <i class="fas fa-phone text-primary"></i> {{ $setting->phone }}<br>
                            @endif
                            @if($setting->email)
                            <i class="fas fa-envelope text-info"></i> {{ $setting->email }}
                            @endif
                        </td>
                        <td>
                            @if($setting->is_active)
                            <span class="badge badge-success">
                                <i class="fas fa-check-circle"></i> Aktif
                            </span>
                            @else
                            <span class="badge badge-secondary">
                                <i class="fas fa-times-circle"></i> Tidak Aktif
                            </span>
                            @endif
                        </td>
                        <td>{{ $setting->updated_at->diffForHumans() }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('management.site-settings.edit', $setting) }}" class="btn btn-flat btn-flat-amber btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('management.site-settings.toggle-active', $setting) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-toggle btn-sm" aria-pressed="{{ $setting->is_active ? 'true' : 'false' }}" aria-label="{{ $setting->is_active ? 'Nonaktifkan' : 'Aktifkan' }} pengaturan situs" title="{{ $setting->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="fas fa-{{ $setting->is_active ? 'toggle-off' : 'toggle-on' }}" aria-hidden="true"></i>
                                    </button>
                                </form>
                                <form action="{{ route('management.site-settings.destroy', $setting) }}" method="POST" class="d-inline" data-confirm="Apakah Anda yakin ingin menghapus setting ini?" data-loading>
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
                            <i class="fas fa-info-circle"></i> Belum ada data site settings.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $siteSettings->links('vendor.pagination.compact-four') }}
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
