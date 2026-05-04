@extends('adminlte::page')

@section('title', 'Report Center')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Report Center</h1>
        <p class="text-muted mb-0 small">Pilih jenis laporan yang ingin Anda akses</p>
    </div>
    <div>
        <a href="{{ route('management.dashboard') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="fas fa-chart-line mr-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@stop

@section('content')

<div class="row">
    {{-- LAPORAN PEMERIKSAAN (UTAMA) --}}
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="icon-box bg-theme-primary-light rounded-lg p-3 mr-3">
                        <i class="fas fa-layer-group text-theme-primary fa-2x"></i>
                    </div>
                    <div>
                        <h4 class="font-weight-bold text-gray-900 mb-1">Laporan Pemeriksaan</h4>
                        <span class="badge badge-success px-2 py-1" style="font-size: 0.7rem;">UTAMA</span>
                    </div>
                </div>
                
                <p class="text-muted mb-4">
                    Rekap lengkap pemeriksaan pasien: identitas, data klinis, obat, pemeriksa, dan ringkasan transaksi dalam satu tabel.
                </p>

                <div class="features mb-4">
                    <div class="small text-muted mb-2"><i class="fas fa-check text-success mr-2"></i> Riwayat Pemeriksaan Terintegrasi</div>
                    <div class="small text-muted mb-2"><i class="fas fa-check text-success mr-2"></i> Data Pasien Full + Alamat</div>
                    <div class="small text-muted"><i class="fas fa-check text-success mr-2"></i> Export Excel Siap Pendataan</div>
                </div>

                <a href="{{ route('administrasi.laporan.comprehensive') }}" class="btn btn-theme-primary btn-block py-2 font-weight-bold">
                    <i class="fas fa-table mr-2"></i> BUKA LAPORAN PEMERIKSAAN
                </a>
            </div>
        </div>
    </div>

    {{-- LAPORAN KEUANGAN --}}
    <div class="col-md-6 mb-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="icon-box bg-success-light rounded-lg p-3 mr-3">
                        <i class="fas fa-wallet text-success fa-2x"></i>
                    </div>
                    <div>
                        <h4 class="font-weight-bold text-gray-900 mb-1">Laporan Keuangan</h4>
                        <span class="badge badge-info px-2 py-1" style="font-size: 0.7rem;">BUSINESS INTEL</span>
                    </div>
                </div>
                
                <p class="text-muted mb-4">
                    Laporan keputusan bisnis: pendapatan, pasien, pemeriksa, obat, diagnosa, keluhan terbanyak, dan segmentasi umur.
                </p>

                <div class="features mb-4">
                    <div class="small text-muted mb-2"><i class="fas fa-check text-info mr-2"></i> Pendapatan & Breakdown Layanan</div>
                    <div class="small text-muted mb-2"><i class="fas fa-check text-info mr-2"></i> Top Diagnosa, Keluhan, Obat, Pemeriksa</div>
                    <div class="small text-muted"><i class="fas fa-check text-info mr-2"></i> Segmentasi Umur & Perilaku Pasien</div>
                </div>

                <a href="{{ route('administrasi.laporan.keuangan') }}" class="btn btn-success btn-block py-2 font-weight-bold">
                    <i class="fas fa-money-bill-wave mr-2"></i> BUKA LAPORAN KEUANGAN
                </a>
            </div>
        </div>
    </div>
</div>

@stop

@push('css')
<style>
    /* Consistent UI Design System */
    .bg-theme-primary-light { background-color: var(--mb-primary-soft, #e6f4f2); }
    .bg-success-light { background-color: var(--mb-success-soft, #f0fdf4); }
    
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .text-muted { color: var(--mb-gray-500, #6b7280) !important; }
    
    .card {
        border-radius: 0.75rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.05) !important;
    }
    
    .btn-theme-primary {
        background-color: var(--mb-primary, #147d73);
        border-color: var(--mb-primary, #147d73);
        border-radius: 0.5rem;
    }
    
    .btn-success {
        background-color: var(--mb-success, #10b981);
        border-color: var(--mb-success, #10b981);
        border-radius: 0.5rem;
    }
    
    .btn-outline-secondary { border-radius: 0.5rem; }
    
    .icon-box {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
    }
</style>
@endpush
