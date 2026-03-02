@extends('adminlte::page')

@section('title', 'Laporan Keuangan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Laporan Keuangan</h1>
        <p class="text-muted mb-0 small">Cashflow & pendapatan detail</p>
    </div>
</div>
@stop

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex align-items-center">
            <i class="fas fa-filter text-primary mr-2"></i>
            <h5 class="mb-0 font-weight-semibold">Filter Periode</h5>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('administrasi.laporan.keuangan') }}" method="GET">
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
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>
                        <button type="button" class="btn btn-success" onclick="window.print()">
                            <i class="fas fa-print"></i> Print
                        </button>
                        <a href="{{ route('administrasi.laporan.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Ringkasan Keuangan -->
<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Total Pendapatan</span>
                    <i class="fas fa-money-bill-wave text-success" style="font-size: 1.5rem;"></i>
                </div>
                <h2 class="mb-1 font-weight-bold text-success" style="font-size: 1.75rem;">
                    Rp {{ number_format($totalBulanan / 1000, 0) }}k
                </h2>
                <p class="text-muted small mb-0">{{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Jumlah Transaksi</span>
                    <i class="fas fa-file-invoice-dollar text-info" style="font-size: 1.5rem;"></i>
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 1.75rem;">
                    {{ $totalTransaksi }}
                </h2>
                <p class="text-muted small mb-0">Total pemeriksaan</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Rata-rata / Transaksi</span>
                    <i class="fas fa-calculator text-warning" style="font-size: 1.5rem;"></i>
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 1.75rem;">
                    Rp {{ number_format($rataRata / 1000, 0) }}k
                </h2>
                <p class="text-muted small mb-0">Per pemeriksaan</p>
            </div>
        </div>
    </div>
</div>

<!-- Pendapatan Harian -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex align-items-center">
            <i class="fas fa-calendar-day text-primary mr-2"></i>
            <h5 class="mb-0 font-weight-semibold">Pendapatan Harian - {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</h5>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="pendapatanTable">
                <thead class="bg-light">
                    <tr>
                        <th width="10%">No</th>
                        <th width="30%">Tanggal</th>
                        <th width="30%">Jumlah Transaksi</th>
                        <th width="30%">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendapatanHarian as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') }}</strong>
                            </td>
                            <td>
                                <span class="badge badge-info">{{ $item->jumlah }} pemeriksaan</span>
                            </td>
                            <td class="text-right">
                                <strong class="text-success">Rp {{ number_format($item->total, 0, ',', '.') }}</strong>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>Tidak ada transaksi pada periode ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($pendapatanHarian->count() > 0)
                    <tfoot class="bg-light">
                        <tr>
                            <th colspan="3" class="text-right">TOTAL:</th>
                            <th class="text-right text-success">
                                Rp {{ number_format($totalBulanan, 0, ',', '.') }}
                            </th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- Breakdown per Jenis Kunjungan -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex align-items-center">
            <i class="fas fa-chart-pie text-primary mr-2"></i>
            <h5 class="mb-0 font-weight-semibold">Breakdown Pendapatan per Jenis Layanan</h5>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="bg-light">
                            <tr>
                                <th>Jenis Layanan</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-right">Total</th>
                                <th class="text-center">%</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($breakdownJenis as $item)
                                <tr>
                                    <td><strong>{{ $item->jenis_kunjungan }}</strong></td>
                                    <td class="text-center">
                                        <span class="badge badge-primary">{{ $item->jumlah }}x</span>
                                    </td>
                                    <td class="text-right">
                                        <strong>Rp {{ number_format($item->total, 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-success">
                                            {{ $totalBulanan > 0 ? number_format(($item->total / $totalBulanan) * 100, 1) : 0 }}%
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
                <canvas id="pieChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

@stop

@section('css')
<style>
    /* Design System - Consistent with Management */
    .text-gray-900 { color: #111827 !important; }
    .text-muted { color: #6b7280 !important; }
    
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
            page-break-inside: avoid;
        }
        .table { font-size: 12px; }
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    $(document).ready(function() {
        $('#pendapatanTable').DataTable({
            "paging": false,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": false,
            "autoWidth": false,
            "responsive": true,
            "order": [[0, 'asc']]
        });

        // Pie Chart untuk breakdown jenis layanan
        @if($breakdownJenis->count() > 0)
        const ctx = document.getElementById('pieChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: [@foreach($breakdownJenis as $item) '{{ $item->jenis_kunjungan }}', @endforeach],
                datasets: [{
                    data: [@foreach($breakdownJenis as $item) {{ $item->total }}, @endforeach],
                    backgroundColor: [
                        '#007bff', '#28a745', '#ffc107', '#dc3545', '#17a2b8',
                        '#6c757d', '#fd7e14', '#20c997', '#6610f2', '#e83e8c'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                label += 'Rp ' + context.parsed.toLocaleString('id-ID');
                                return label;
                            }
                        }
                    }
                }
            }
        });
        @endif
    });
</script>
@stop
