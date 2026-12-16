@extends('adminlte::page')

@section('title', 'Laporan Statistik')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Laporan Statistik</h1>
        <p class="text-muted mb-0 small">Analisis kunjungan & diagnosa pasien</p>
    </div>
</div>
@stop

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex align-items-center">
            <i class="fas fa-filter text-theme-primary mr-2"></i>
            <h5 class="mb-0 font-weight-semibold">Filter Periode</h5>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('administrasi.laporan.statistik') }}" method="GET">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Bulan</label>
                        <select name="bulan" class="form-control">
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ sprintf('%02d', $i) }}" {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Tahun</label>
                        <select name="tahun" class="form-control">
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <label>&nbsp;</label>
                    <div class="btn-group d-block">
                        <button type="submit" class="btn btn-theme-primary">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>
                        <button type="button" class="btn btn-theme-outline" onclick="window.print()">
                            <i class="fas fa-print"></i> Print
                        </button>
                        <a href="{{ route('administrasi.laporan.index') }}" class="btn btn-theme-outline">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Statistik Overview -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Total Kunjungan</span>
                    <i class="fas fa-users text-info" style="font-size: 1.5rem;"></i>
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 1.75rem;">
                    {{ $totalKunjungan }}
                </h2>
                <p class="text-muted small mb-0">Periode bulan ini</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Pasien Baru</span>
                    <i class="fas fa-user-plus text-success" style="font-size: 1.5rem;"></i>
                </div>
                <h2 class="mb-1 font-weight-bold text-success" style="font-size: 1.75rem;">
                    {{ $pasienBaru }}
                </h2>
                <p class="text-muted small mb-0">
                    {{ $totalKunjungan > 0 ? number_format(($pasienBaru / $totalKunjungan) * 100, 1) : 0 }}% dari total
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Pasien Lama</span>
                    <i class="fas fa-user-check text-warning" style="font-size: 1.5rem;"></i>
                </div>
                <h2 class="mb-1 font-weight-bold text-warning" style="font-size: 1.75rem;">
                    {{ $pasienLama }}
                </h2>
                <p class="text-muted small mb-0">
                    {{ $totalKunjungan > 0 ? number_format(($pasienLama / $totalKunjungan) * 100, 1) : 0 }}% dari total
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Jenis Kunjungan Terbanyak -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex align-items-center">
            <i class="fas fa-hospital-user text-theme-primary mr-2"></i>
            <h5 class="mb-0 font-weight-semibold">Statistik Jenis Kunjungan</h5>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th>No</th>
                                <th>Jenis Kunjungan</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-center">Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jenisKunjungan as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><strong>{{ $item->jenis_kunjungan }}</strong></td>
                                    <td class="text-center">
                                        <span class="badge badge-theme-primary">{{ $item->jumlah }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-success">
                                            {{ $totalKunjungan > 0 ? number_format(($item->jumlah / $totalKunjungan) * 100, 1) : 0 }}%
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-md-6">
                <canvas id="jenisKunjunganChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Diagnosa Terbanyak -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex align-items-center">
            <i class="fas fa-stethoscope text-theme-primary mr-2"></i>
            <h5 class="mb-0 font-weight-semibold">Top 10 Diagnosa Terbanyak</h5>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="70%">Diagnosa</th>
                        <th width="15%" class="text-center">Jumlah Kasus</th>
                        <th width="10%" class="text-center">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($diagnosaTerbanyak as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $item->diagnosa }}</strong>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-theme-primary badge-lg">{{ $item->jumlah }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-warning">
                                    {{ $totalKunjungan > 0 ? number_format(($item->jumlah / $totalKunjungan) * 100, 1) : 0 }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>Tidak ada data diagnosa</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@stop

@section('css')
<style>
    /* Design System - Consistent with Management */
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .text-muted { color: var(--mb-gray-500, #6b7280) !important; }
    
    .shadow-sm {
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1), 0 1px 2px rgba(0, 0, 0, 0.06) !important;
    }
    
    .card {
        border-radius: 0.5rem;
    }
    
    @media print {
        .content-header, .card-header .btn, .no-print, .btn-group {
            display: none !important;
        }
        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
        .table { font-size: 12px; }
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        // Jenis Kunjungan Chart
        @if($jenisKunjungan->count() > 0)
        const ctx = document.getElementById('jenisKunjunganChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: [@foreach($jenisKunjungan as $item) '{{ $item->jenis_kunjungan }}', @endforeach],
                datasets: [{
                    data: [@foreach($jenisKunjungan as $item) {{ $item->jumlah }}, @endforeach],
                    backgroundColor: [
                        '#147d73', '#ff8a1c', '#0f665e', '#4b5563', '#d9f2ee',
                        '#9fd6cf', '#e5e7eb', '#0d5f57', '#f4f6f9', '#6b7280'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
        @endif
    });
</script>
@stop
