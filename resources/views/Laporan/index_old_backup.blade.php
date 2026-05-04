@extends('adminlte::page')

@section('title', 'Laporan - BPM Mutiara Bunda')

@section('content_header')
    <h1><i class="fas fa-chart-bar"></i> Pusat Laporan</h1>
@stop

@section('content')
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-12">
            <div class="alert alert-info border-left-info shadow">
                <h5><i class="fas fa-info-circle"></i> Informasi</h5>
                <p class="mb-0">Silakan pilih jenis laporan yang ingin Anda tampilkan atau unduh. Semua laporan dapat difilter berdasarkan periode waktu tertentu.</p>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Laporan Pemeriksaan -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <i class="fas fa-file-medical fa-3x text-theme-primary"></i>
                        </div>
                        <div class="col-9">
                            <h5 class="card-title font-weight-bold">Laporan Pemeriksaan</h5>
                            <p class="card-text text-muted small">Data pemeriksaan pasien bulanan dengan detail lengkap</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('administrasi.laporan.pemeriksaan') }}" class="btn btn-theme-primary btn-block">
                        <i class="fas fa-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Keuangan -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <i class="fas fa-money-bill-wave fa-3x text-success"></i>
                        </div>
                        <div class="col-9">
                            <h5 class="card-title font-weight-bold">Laporan Keuangan</h5>
                            <p class="card-text text-muted small">Laporan cashflow dan pendapatan BPM</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('administrasi.laporan.keuangan') }}" class="btn btn-success btn-block">
                        <i class="fas fa-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistik Kunjungan -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <i class="fas fa-chart-pie fa-3x text-warning"></i>
                        </div>
                        <div class="col-9">
                            <h5 class="card-title font-weight-bold">Statistik Kunjungan</h5>
                            <p class="card-text text-muted small">Analisis statistik dan grafik kunjungan pasien</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('administrasi.laporan.statistik') }}" class="btn btn-warning btn-block">
                        <i class="fas fa-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Obat -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-left-purple shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <i class="fas fa-capsules fa-3x text-purple"></i>
                        </div>
                        <div class="col-9">
                            <h5 class="card-title font-weight-bold">Laporan Obat</h5>
                            <p class="card-text text-muted small">Penggunaan dan stok obat bulanan</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('administrasi.laporan.obat') }}" class="btn btn-purple btn-block">
                        <i class="fas fa-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Pasien Aktif -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-left-teal shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <i class="fas fa-user-check fa-3x text-teal"></i>
                        </div>
                        <div class="col-9">
                            <h5 class="card-title font-weight-bold">Pasien Aktif</h5>
                            <p class="card-text text-muted small">Daftar pasien dengan kunjungan terkini</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('administrasi.laporan.pasien-aktif') }}" class="btn btn-teal btn-block">
                        <i class="fas fa-eye"></i> Lihat Laporan
                    </a>
                </div>
            </div>
        </div>

        <!-- Laporan Advanced (NEW!) -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 position-relative">
                <span class="badge badge-danger position-absolute" style="top: 10px; right: 10px; z-index: 10;">NEW!</span>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <i class="fas fa-chart-line fa-3x text-danger"></i>
                        </div>
                        <div class="col-9">
                            <h5 class="card-title font-weight-bold">Laporan Advanced 🔥</h5>
                            <p class="card-text text-muted small">Query Builder UI - Filter lengkap seperti SQL</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('administrasi.laporan.advanced') }}" class="btn btn-danger btn-block">
                        <i class="fas fa-rocket"></i> Buka Laporan Advanced
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Stats Summary -->
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-3">
                            <i class="fas fa-clipboard-list fa-3x text-info"></i>
                        </div>
                        <div class="col-9">
                            <h5 class="card-title font-weight-bold">Ringkasan Cepat</h5>
                            <p class="card-text text-muted small">Statistik singkat bulan ini</p>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    <button class="btn btn-info btn-block" data-toggle="modal" data-target="#quickStatsModal">
                        <i class="fas fa-tachometer-alt"></i> Lihat Ringkasan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('administrasi.laporan.pemeriksaan.export', ['bulan' => date('m'), 'tahun' => date('Y')]) }}" 
                               class="btn btn-outline-primary btn-block">
                                <i class="fas fa-file-excel"></i> Export Pemeriksaan Bulan Ini
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-success btn-block" onclick="printReport('keuangan')">
                                <i class="fas fa-print"></i> Print Laporan Keuangan
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-warning btn-block" onclick="printReport('statistik')">
                                <i class="fas fa-print"></i> Print Statistik
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button class="btn btn-outline-info btn-block" data-toggle="modal" data-target="#customReportModal">
                                <i class="fas fa-cog"></i> Laporan Custom
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Modal -->
<div class="modal fade" id="quickStatsModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-chart-line"></i> Ringkasan Statistik Bulan Ini</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="info-box bg-gradient-primary">
                            <span class="info-box-icon"><i class="fas fa-users"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Kunjungan</span>
                                <span class="info-box-number" id="stat-kunjungan">Loading...</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-box bg-gradient-success">
                            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Pendapatan</span>
                                <span class="info-box-number" id="stat-pendapatan">Loading...</span>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="text-muted text-center">
                    <small><i class="fas fa-info-circle"></i> Data berdasarkan periode {{ \Carbon\Carbon::now()->format('F Y') }}</small>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Custom Report Modal -->
<div class="modal fade" id="customReportModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-cog"></i> Buat Laporan Custom</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="customReportForm">
                    <div class="form-group">
                        <label>Jenis Laporan</label>
                        <select class="form-control" id="reportType" required>
                            <option value="">-- Pilih Jenis Laporan --</option>
                            <option value="pemeriksaan">Laporan Pemeriksaan</option>
                            <option value="keuangan">Laporan Keuangan</option>
                            <option value="obat">Laporan Obat</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Bulan</label>
                        <select class="form-control" id="reportMonth" required>
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}" 
                                    {{ date('m') == $i ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tahun</label>
                        <select class="form-control" id="reportYear" required>
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Format Output</label>
                        <select class="form-control" id="reportFormat">
                            <option value="view">Tampilkan di Layar</option>
                            <option value="excel">Export ke Excel</option>
                            <option value="print">Cetak (Print)</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-theme-primary" onclick="generateCustomReport()">
                    <i class="fas fa-check"></i> Generate Laporan
                </button>
            </div>
        </div>
    </div>
</div>

@stop

@section('css')
<style>
    .border-left-primary {
        border-left: 4px solid #007bff !important;
    }
    .border-left-success {
        border-left: 4px solid #28a745 !important;
    }
    .border-left-warning {
        border-left: 4px solid #ffc107 !important;
    }
    .border-left-purple {
        border-left: 4px solid #6f42c1 !important;
    }
    .border-left-teal {
        border-left: 4px solid #20c997 !important;
    }
    .border-left-info {
        border-left: 4px solid #17a2b8 !important;
    }    .border-left-danger {
        border-left: 4px solid #dc3545 !important;
    }    .text-purple {
        color: #6f42c1 !important;
    }
    .text-teal {
        color: #20c997 !important;
    }
    .btn-purple {
        background-color: #6f42c1;
        border-color: #6f42c1;
        color: white;
    }
    .btn-purple:hover {
        background-color: #5a32a3;
        border-color: #5a32a3;
        color: white;
    }
    .btn-teal {
        background-color: #20c997;
        border-color: #20c997;
        color: white;
    }
    .btn-teal:hover {
        background-color: #1aa179;
        border-color: #1aa179;
        color: white;
    }
    .card {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.1) !important;
    }
</style>
@stop

@section('js')
<script>
    // Load quick stats when modal opens
    $('#quickStatsModal').on('show.bs.modal', function () {
        // Simulate loading stats (replace with actual AJAX call if needed)
        setTimeout(() => {
            $('#stat-kunjungan').text('{{ \App\Models\Visit::whereMonth("waktu_datang", date("m"))->whereYear("waktu_datang", date("Y"))->count() }}');
            $('#stat-pendapatan').text('Rp {{ number_format(\App\Models\Pemeriksaan::whereMonth("tanggal_periksa", date("m"))->whereYear("tanggal_periksa", date("Y"))->sum("total_harga"), 0, ",", ".") }}');
        }, 500);
    });

    function printReport(type) {
        const url = `{{ url('administrasi/laporan') }}/${type}`;
        window.open(url, '_blank');
        setTimeout(() => window.print(), 1000);
    }

    function generateCustomReport() {
        const type = $('#reportType').val();
        const month = $('#reportMonth').val();
        const year = $('#reportYear').val();
        const format = $('#reportFormat').val();

        if (!type) {
            alert('Pilih jenis laporan terlebih dahulu');
            return;
        }

        let url = `{{ url('administrasi/laporan') }}/${type}?bulan=${month}&tahun=${year}`;
        
        if (format === 'excel' && type === 'pemeriksaan') {
            url = `{{ url('administrasi/laporan') }}/pemeriksaan/export?bulan=${month}&tahun=${year}`;
        }

        if (format === 'print') {
            window.open(url, '_blank');
        } else {
            window.location.href = url;
        }

        $('#customReportModal').modal('hide');
    }
</script>
@stop
