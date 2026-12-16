@extends('adminlte::page')

@section('title', 'Laporan Penggunaan Obat')

@section('content_header')
    <h1><i class="fas fa-capsules"></i> Laporan Penggunaan Obat</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-filter"></i> Filter Laporan</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('administrasi.laporan.obat') }}" method="GET">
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
                    <div>
                        <button type="submit" class="btn btn-theme-primary">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>
                        <button type="button" class="btn btn-theme-outline" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row">
    <div class="col-md-4">
        <div class="info-box bg-theme-primary">
            <span class="info-box-icon"><i class="fas fa-pills"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Jenis Obat Digunakan</span>
                <span class="info-box-number">{{ $penggunaanObat->count() }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Pendapatan Obat</span>
                <span class="info-box-number">Rp {{ number_format($totalPendapatanObat, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-info">
            <span class="info-box-icon"><i class="fas fa-capsules"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Unit Terjual</span>
                <span class="info-box-number">{{ $penggunaanObat->sum('total_jumlah') }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Penggunaan Obat -->
<div class="card">
    <div class="card-header bg-theme-primary">
        <h3 class="card-title">
            <i class="fas fa-table"></i> Detail Penggunaan Obat - {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
        </h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="obatTable">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Nama Obat</th>
                        <th width="15%">Jenis Obat</th>
                        <th width="12%" class="text-right">Harga Satuan</th>
                        <th width="10%" class="text-center">Frekuensi Digunakan</th>
                        <th width="10%" class="text-center">Total Unit</th>
                        <th width="13%" class="text-right">Total Pendapatan</th>
                        <th width="10%" class="text-center">% Kontribusi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penggunaanObat as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $item->nama_obat }}</strong></td>
                            <td>
                                <span class="badge badge-secondary">{{ $item->jenis_obat }}</span>
                            </td>
                            <td class="text-right">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <span class="badge badge-theme-primary">{{ $item->frekuensi_penggunaan }}x</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info">{{ $item->total_jumlah }}</span>
                            </td>
                            <td class="text-right">
                                <strong class="text-success">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</strong>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-warning">
                                    {{ $totalPendapatanObat > 0 ? number_format(($item->total_pendapatan / $totalPendapatanObat) * 100, 1) : 0 }}%
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>Tidak ada data penggunaan obat pada periode ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($penggunaanObat->count() > 0)
                    <tfoot class="bg-light">
                        <tr>
                            <th colspan="5" class="text-right">TOTAL:</th>
                            <th class="text-center">{{ $penggunaanObat->sum('total_jumlah') }}</th>
                            <th class="text-right text-success">
                                Rp {{ number_format($totalPendapatanObat, 0, ',', '.') }}
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- Top 10 Obat Terlaris -->
@if($penggunaanObat->count() > 0)
<div class="card">
    <div class="card-header bg-success">
        <h3 class="card-title">
            <i class="fas fa-trophy"></i> Top 10 Obat Terlaris
        </h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5>Berdasarkan Frekuensi Penggunaan</h5>
                <ol class="list-group list-group-numbered">
                    @foreach($penggunaanObat->sortByDesc('frekuensi_penggunaan')->take(10) as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div class="ms-2 me-auto">
                                <div class="fw-bold">{{ $item->nama_obat }}</div>
                                <small class="text-muted">{{ $item->jenis_obat }}</small>
                            </div>
                            <span class="badge bg-theme-primary rounded-pill">{{ $item->frekuensi_penggunaan }}x</span>
                        </li>
                    @endforeach
                </ol>
            </div>
            <div class="col-md-6">
                <h5>Berdasarkan Pendapatan</h5>
                <ol class="list-group list-group-numbered">
                    @foreach($penggunaanObat->sortByDesc('total_pendapatan')->take(10) as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div class="ms-2 me-auto">
                                <div class="fw-bold">{{ $item->nama_obat }}</div>
                                <small class="text-muted">{{ $item->jenis_obat }}</small>
                            </div>
                            <span class="badge bg-success rounded-pill">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</div>
@endif

@stop

@section('css')
<style>
    @media print {
        .content-header, .card-header .btn, .no-print {
            display: none !important;
        }
        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            page-break-inside: avoid;
        }
    }
</style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        $('#obatTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "pageLength": 25,
            "order": [[6, 'desc']], // Sort by total pendapatan
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            }
        });
    });
</script>
@stop
