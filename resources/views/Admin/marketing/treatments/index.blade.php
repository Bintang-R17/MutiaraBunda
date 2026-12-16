@extends('adminlte::page')

@section('title', 'Layanan & Harga')

@section('content_header')
<h1><i class="fas fa-spa"></i> Layanan &amp; Harga</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Spa Bunda, Spa si Kecil, Kelas Yoga, dan USG</h3>
        <div class="card-tools">
            <a href="{{ route('management.treatments.create', array_filter(['category' => $category])) }}" class="btn btn-theme-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Layanan
            </a>
        </div>
    </div>
    <div class="card-body">
        @include('Admin.marketing._shared.alerts')

        <ul class="nav nav-pills mb-3">
            <li class="nav-item"><a class="nav-link {{ $category ? '' : 'active' }}" href="{{ route('management.treatments.index') }}">Semua</a></li>
            @foreach($categories as $key => $label)
            <li class="nav-item"><a class="nav-link {{ $category === $key ? 'active' : '' }}" href="{{ route('management.treatments.index', ['category' => $key]) }}">{{ $label }}</a></li>
            @endforeach
        </ul>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="70">Foto</th>
                        <th>Nama layanan</th>
                        <th>Kategori</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th width="70">Urutan</th>
                        <th width="130">Status</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($treatments as $treatment)
                    <tr>
                        <td class="text-center">@include('Admin.marketing._shared.thumb', ['path' => $treatment->image, 'alt' => $treatment->name, 'size' => 48])</td>
                        <td>
                            <strong>{{ $treatment->name }}</strong>
                            @if($treatment->audience)<br><small class="text-muted">{{ $treatment->audience }}</small>@endif
                        </td>
                        <td>{{ $categories[$treatment->category] ?? $treatment->category }}</td>
                        <td>{{ $treatment->duration_minutes ? $treatment->duration_minutes . ' menit' : '—' }}</td>
                        <td>{{ $treatment->price_label ?: 'Tanya via WA' }}</td>
                        <td class="text-center">{{ $treatment->display_order }}</td>
                        <td>@include('Admin.marketing._shared.status-badge', ['active' => $treatment->is_active])</td>
                        <td>@include('Admin.marketing._shared.row-actions', ['base' => 'management.treatments', 'model' => $treatment, 'label' => $treatment->name])</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4"><i class="fas fa-info-circle"></i> Belum ada layanan di kategori ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $treatments->links('vendor.pagination.compact-four') }}</div>
</div>
@stop
