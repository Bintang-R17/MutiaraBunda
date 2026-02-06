@extends('adminlte::page')

@section('title', 'Detail Fasilitas')

@section('content_header')
    <h1>Detail Fasilitas</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Fasilitas</h3>
                <div class="card-tools">
                    <a href="{{ route('management.facilities.edit', $facility->id) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('management.facilities.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-12 text-center">
                        <div class="icon-preview" style="font-size: 4rem; color: #007bff;">
                            <i class="{{ $facility->icon }}"></i>
                        </div>
                    </div>
                </div>

                <table class="table table-bordered">
                    <tr>
                        <th width="200">Ikon</th>
                        <td><code>{{ $facility->icon }}</code></td>
                    </tr>
                    <tr>
                        <th>Judul</th>
                        <td>{{ $facility->title }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $facility->description }}</td>
                    </tr>
                    <tr>
                        <th>Urutan Tampilan</th>
                        <td>{{ $facility->display_order }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($facility->is_active)
                                <span class="badge badge-success">Aktif</span>
                            @else
                                <span class="badge badge-danger">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $facility->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diupdate</th>
                        <td>{{ $facility->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
.icon-preview {
    padding: 30px;
    background: #f8f9fa;
    border-radius: 10px;
    margin-bottom: 20px;
}
</style>
@stop
