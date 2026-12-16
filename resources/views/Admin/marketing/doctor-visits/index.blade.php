@extends('adminlte::page')

@section('title', 'Jadwal Dokter')

@section('content_header')
<h1><i class="fas fa-user-md"></i> Jadwal Kunjungan Dokter</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tanggal praktik dokter kandungan di kalender landing page</h3>
        <div class="card-tools">
            <a href="{{ route('management.doctor-visits.create') }}" class="btn btn-theme-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Jadwal
            </a>
        </div>
    </div>
    <div class="card-body">
        @include('Admin.marketing._shared.alerts')

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="70">Foto</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Dokter</th>
                        <th>Layanan</th>
                        <th width="130">Status</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visits as $visit)
                    <tr class="{{ $visit->visit_date->isPast() && ! $visit->visit_date->isToday() ? 'text-muted' : '' }}">
                        <td class="text-center">@include('Admin.marketing._shared.thumb', ['path' => $visit->photo, 'alt' => $visit->doctor_name, 'size' => 48])</td>
                        <td>
                            <strong>{{ $visit->visit_date->translatedFormat('l, d F Y') }}</strong>
                            @if($visit->visit_date->isToday())<span class="badge badge-info ml-1">Hari ini</span>@endif
                        </td>
                        <td>{{ $visit->hours_label ?: '—' }}</td>
                        <td>{{ $visit->doctor_name }}@if($visit->doctor_title)<br><small class="text-muted">{{ $visit->doctor_title }}</small>@endif</td>
                        <td>{{ $visit->services ?: '—' }}@if($visit->note)<br><small class="text-muted">{{ $visit->note }}</small>@endif</td>
                        <td>@include('Admin.marketing._shared.status-badge', ['active' => $visit->is_active])</td>
                        <td>@include('Admin.marketing._shared.row-actions', ['base' => 'management.doctor-visits', 'model' => $visit, 'label' => 'jadwal ' . $visit->visit_date->format('d/m/Y')])</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4"><i class="fas fa-info-circle"></i> Belum ada jadwal kunjungan dokter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">{{ $visits->links('vendor.pagination.compact-four') }}</div>
</div>
@stop
