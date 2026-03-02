@extends('adminlte::page')

@section('title', 'Dashboard Management & Analytics')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Dashboard Management & Analytics</h1>
        <p class="text-muted mb-0 small">Real-time overview dan business insights BPM Mutiara Bunda</p>
    </div>
    <div class="btn-group shadow-sm">
        <a href="{{ route('administrasi.laporan.index') }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-export mr-1"></i> Buka Pusat Laporan
        </a>
        <button type="button" class="btn btn-white btn-sm border-left" onclick="window.location.reload()">
            <x-heroicon name="arrow-path" class="w-4 h-4 inline-block" /> Refresh
        </button>
    </div>
</div>
@stop

@section('content')

{{-- Navigation Tabs --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <ul class="nav nav-pills nav-pills-modern">
            <li class="nav-item">
                <a class="nav-link active" href="#overview" data-toggle="tab">
                    <x-heroicon name="chart-pie" class="w-4 h-4 inline-block" /> Overview
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#insights" data-toggle="tab">
                    <x-heroicon name="light-bulb" class="w-4 h-4 inline-block" /> Insights
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#business" data-toggle="tab">
                    <x-heroicon name="currency-dollar" class="w-4 h-4 inline-block" /> Business
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#patients" data-toggle="tab">
                    <x-heroicon name="users" class="w-4 h-4 inline-block" /> Patients
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body p-4">
        <div class="tab-content">
            
            {{-- TAB 1: OVERVIEW --}}
            <div class="tab-pane active" id="overview">
                <!-- Today's Metrics -->
                <div class="row mb-4">
    <div class="col-lg-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Pemeriksaan</span>
                    <x-heroicon name="clipboard-document-list" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 2rem;">
                    {{ $pemeriksaanHariIni }}
                </h2>
                <p class="text-muted small mb-0">Hari ini</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Pasien</span>
                    <x-heroicon name="users" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 2rem;">
                    {{ $pasienHariIni }}
                </h2>
                <p class="text-muted small mb-0">Hari ini</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Pendapatan</span>
                    <x-heroicon name="currency-dollar" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-primary" style="font-size: 2rem;">
                    Rp {{ number_format($pendapatanHariIni / 1000, 0) }}k
                </h2>
                <p class="text-muted small mb-0">Hari ini</p>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Pending</span>
                    <x-heroicon name="clock" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold" style="font-size: 2rem; color: {{ $pemeriksaanPending > 0 ? '#ef4444' : '#10b981' }};">
                    {{ $pemeriksaanPending }}
                </h2>
                <p class="text-muted small mb-0">
                    <span class="{{ $pemeriksaanPending > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $pemeriksaanPending > 0 ? '⚠ Action required' : '✓ All clear' }}
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>

                <!-- 7-Day Charts -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="chart-bar" class="w-5 h-5 inline-block text-gray-400" /> Pemeriksaan
                </h3>
                <div class="card-tools">
                    <span class="badge badge-secondary">7 Days</span>
                </div>
            </div>
            <div class="card-body">
                <canvas id="chartPemeriksaan" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="currency-dollar" class="w-5 h-5 inline-block text-gray-400" /> Pendapatan
                </h3>
                <div class="card-tools">
                    <span class="badge badge-secondary">7 Days</span>
                </div>
            </div>
            <div class="card-body">
                <canvas id="chartPendapatan" height="200"></canvas>
            </div>
        </div>
    </div>
                <!-- Quick Access Reports (NEW Integration) -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card border-0 shadow-sm bg-light">
                            <div class="card-body py-3">
                                <div class="d-flex align-items-center justify-content-between flex-wrap">
                                    <div class="d-flex align-items-center mb-2 mb-md-0">
                                        <div class="bg-white p-2 rounded shadow-sm mr-3 text-success">
                                            <i class="fas fa-file-invoice-dollar fa-lg"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 font-weight-bold">Akses Cepat Laporan</h6>
                                            <p class="text-muted small mb-0">Butuh rincian data lebih dalam? Klik tombol di samping.</p>
                                        </div>
                                    </div>
                                    <div class="btn-group shadow-sm">
                                        <a href="{{ route('administrasi.laporan.comprehensive') }}" class="btn btn-primary btn-sm px-3">
                                            <i class="fas fa-layer-group mr-1"></i> Laporan Terintegrasi
                                        </a>
                                        <a href="{{ route('administrasi.laporan.keuangan') }}" class="btn btn-outline-primary btn-sm px-3 ml-2">
                                            <i class="fas fa-wallet mr-1"></i> Keuangan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- TAB 2: INSIGHTS --}}
            <div class="tab-pane" id="insights">
                <!-- Top Insights -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="heart" class="w-5 h-5 inline-block text-gray-400" /> Diagnosa Terbanyak
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <tbody>
                        @forelse($diagnosaTerbanyak as $item)
                        <tr>
                            <td>{{ $item->diagnosa }}</td>
                            <td class="text-right"><span class="badge" style="background-color: #eff6ff; color: #2563eb;">{{ $item->total }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td class="text-center text-muted py-3" colspan="2">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="beaker" class="w-5 h-5 inline-block text-gray-400" /> Obat Terbanyak
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <tbody>
                        @forelse($obatTerbanyak as $item)
                        <tr>
                            <td>{{ $item->obat_id }}</td>
                            <td class="text-right"><span class="badge" style="background-color: #eff6ff; color: #2563eb;">{{ $item->total }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td class="text-center text-muted py-3" colspan="2">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="user" class="w-5 h-5 inline-block text-gray-400" /> Pemeriksa Aktif
                </h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-sm table-hover mb-0">
                    <tbody>
                        @forelse($pemeriksaAktif as $item)
                        <tr>
                            <td>{{ $item->nama_pemeriksa }}</td>
                            <td class="text-right"><span class="badge" style="background-color: #eff6ff; color: #2563eb;">{{ $item->total }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td class="text-center text-muted py-3" colspan="2">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
            </div>
            
            {{-- TAB 3: BUSINESS --}}
            <div class="tab-pane" id="business">
                <!-- Business Metrics -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Avg Revenue</span>
                    <x-heroicon name="currency-dollar" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 2rem;">
                    Rp {{ number_format($avgRevenuePerPatient / 1000, 0) }}k
                </h2>
                <p class="text-muted small mb-0">Per pasien</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Growth Rate</span>
                    <x-heroicon name="chart-bar" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold" style="font-size: 2rem; color: {{ $growthRate >= 0 ? '#10b981' : '#ef4444' }};">
                    {{ $growthRate > 0 ? '+' : '' }}{{ number_format($growthRate, 1) }}%
                </h2>
                <p class="text-muted small mb-0">
                    <span class="{{ $growthRate >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $growthRate >= 0 ? '↑ Trending up' : '↓ Need attention' }}
                    </span>
                    <span class="text-muted"> • 30 days</span>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Retention Rate</span>
                    <x-heroicon name="arrow-path" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 2rem;">
                    {{ number_format($retentionRate, 1) }}%
                </h2>
                <p class="text-muted small mb-0">60 days period</p>
            </div>
        </div>
    </div>
</div>

<!-- Peak Analysis -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="fire" class="w-5 h-5 inline-block text-gray-400" /> Peak Analysis
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="p-3 rounded" style="background-color: #f9fafb; border-left: 3px solid #2563eb;">
                            <div class="d-flex align-items-center mb-2">
                                <x-heroicon name="clock" class="w-5 h-5 text-gray-400 mr-2" />
                                <small class="text-muted font-weight-medium">Jam Tersibuk</small>
                            </div>
                            <p class="mb-0 font-weight-semibold text-gray-900">{{ $jamTersibukInfo }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded" style="background-color: #f9fafb; border-left: 3px solid #10b981;">
                            <div class="d-flex align-items-center mb-2">
                                <x-heroicon name="calendar-days" class="w-5 h-5 text-gray-400 mr-2" />
                                <small class="text-muted font-weight-medium">Hari Tersibuk</small>
                            </div>
                            <p class="mb-0 font-weight-semibold text-gray-900">{{ $hariTersibukInfo }}</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded" style="background-color: #f9fafb; border-left: 3px solid #6b7280;">
                            <div class="d-flex align-items-center mb-2">
                                <x-heroicon name="calendar" class="w-5 h-5 text-gray-400 mr-2" />
                                <small class="text-muted font-weight-medium">Minggu Tersibuk</small>
                            </div>
                            <p class="mb-0 font-weight-semibold text-gray-900">{{ $mingguTersibukInfo }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Staff Productivity -->
<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="user-group" class="w-5 h-5 inline-block text-gray-400" /> Staff Productivity
                </h3>
                <p class="text-muted small mb-0 mt-1">Performance metrics (30 hari terakhir)</p>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama Pemeriksa</th>
                            <th class="text-center">Total Visits</th>
                            <th class="text-right">Total Revenue</th>
                            <th class="text-right">Avg Revenue/Visit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($staffProductivity as $staff)
                        <tr>
                            <td class="font-weight-semibold">{{ $staff->nama_pemeriksa }}</td>
                            <td class="text-center">
                                <span class="badge badge-primary">{{ $staff->total_visits }}</span>
                            </td>
                            <td class="text-right font-weight-semibold text-success">
                                Rp {{ number_format($staff->total_revenue, 0, ',', '.') }}
                            </td>
                            <td class="text-right text-muted">
                                Rp {{ number_format($staff->avg_revenue, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Belum ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
            </div>
            
            {{-- TAB 4: PATIENTS --}}
            <div class="tab-pane" id="patients">
                <!-- Top Patients -->
@if($topPatients->count() > 0)
<div class="row">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="star" class="w-5 h-5 inline-block text-gray-400" /> Top 5 Pasien
                </h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama Pasien</th>
                            <th>Total Kunjungan</th>
                            <th>Total Spending</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topPatients as $item)
                        <tr>
                            <td>{{ $item->pasien->nama ?? 'Unknown' }}</td>
                            <td><span class="badge" style="background-color: #eff6ff; color: #2563eb;">{{ $item->total_visits }}</span></td>
                            <td class="font-weight-semibold text-gray-900">Rp {{ number_format($item->total_spent, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Churn Risk Alerts -->
@if($churnRiskPatients->count() > 0)
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm border-left-warning">
            <div class="card-header bg-white border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-semibold mb-0">
                        <x-heroicon name="exclamation-triangle" class="w-5 h-5 inline-block text-warning" /> Churn Risk Alert
                    </h3>
                    <span class="badge badge-warning">{{ $churnRiskCount }} pasien berisiko</span>
                </div>
                <p class="text-muted small mb-0 mt-1">Pasien bernilai tinggi yang tidak kunjung >60 hari</p>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama Pasien</th>
                            <th>No. Telp</th>
                            <th>Last Visit</th>
                            <th>Days Ago</th>
                            <th>Lifetime Value</th>
                            <th>Total Visits</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($churnRiskPatients as $patient)
                        <tr>
                            <td class="font-weight-semibold">{{ $patient->nama }}</td>
                            <td>{{ $patient->no_telp }}</td>
                            <td>{{ \Carbon\Carbon::parse($patient->last_visit)->format('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $patient->days_ago > 90 ? 'badge-danger' : 'badge-warning' }}">
                                    {{ $patient->days_ago }} hari
                                </span>
                            </td>
                            <td class="font-weight-semibold text-success">Rp {{ number_format($patient->lifetime_value, 0, ',', '.') }}</td>
                            <td><span class="badge badge-info">{{ $patient->total_visits }}x</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endif
            </div>
            
        </div>
    </div>
</div>

@stop

@push('css')
<style>
    /* Design System - Professional Dashboard */
    
    /* Icon Utilities */
    .inline-block { display: inline-block; vertical-align: middle; }
    .w-4 { width: 1rem; }
    .h-4 { height: 1rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }
    .w-6 { width: 1.5rem; }
    .h-6 { height: 1.5rem; }
    .mr-2 { margin-right: 0.5rem; }
    .mb-2 { margin-bottom: 0.5rem; }
    
    /* Color System - Grayscale Palette */
    .text-gray-900 { color: #111827 !important; }
    .text-gray-600 { color: #4b5563 !important; }
    .text-gray-500 { color: #6b7280 !important; }
    .text-gray-400 { color: #9ca3af !important; }
    .bg-gray-50 { background-color: #f9fafb !important; }
    .bg-gray-100 { background-color: #f3f4f6 !important; }
    .border-gray-200 { border-color: #e5e7eb !important; }
    
    /* Brand Colors - Strategic Use Only */
    .text-primary { color: #2563eb !important; }
    .text-accent { color: #10b981 !important; }
    .bg-primary { background-color: #2563eb !important; }
    .bg-accent { background-color: #10b981 !important; }
    
    /* Tab Navigation - Modern Clean Style */
    .nav-pills-modern .nav-link {
        border-radius: 0.375rem;
        margin-right: 0.5rem;
        padding: 0.5rem 1rem;
        color: #6b7280;
        font-weight: 500;
        transition: all 0.2s;
        border: 1px solid transparent;
    }
    .nav-pills-modern .nav-link:hover {
        background-color: #f3f4f6;
        color: #111827;
    }
    .nav-pills-modern .nav-link.active {
        background-color: #2563eb;
        color: white;
        border-color: #2563eb;
    }
    .nav-pills-modern .nav-link.active:hover {
        background-color: #1d4ed8;
    }
    
    /* Card Enhancements */
    .card.border-0 {
        border: none !important;
    }
    .card.shadow-sm {
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important;
    }
    .card-header.border-bottom {
        border-bottom: 1px solid #e5e7eb !important;
    }
    
    /* Typography Hierarchy */
    .font-weight-medium { font-weight: 500; }
    .font-weight-semibold { font-weight: 600; }
    
    /* Table Styling */
    .table-hover tbody tr:hover {
        background-color: #f9fafb;
    }
    
    /* Badge Consistency */
    .badge-secondary {
        background-color: #6b7280;
        color: white;
    }
    
    /* Smooth Transitions */
    .card, .nav-link, .btn {
        transition: all 0.2s ease-in-out;
    }
</style>
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Chart Pemeriksaan
const ctxPemeriksaan = document.getElementById('chartPemeriksaan').getContext('2d');
new Chart(ctxPemeriksaan, {
    type: 'line',
    data: {
        labels: {!! json_encode($chartPemeriksaan->pluck('label')->toArray()) !!},
        datasets: [{
            label: 'Pemeriksaan',
            data: {!! json_encode($chartPemeriksaan->pluck('value')->toArray()) !!},
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37, 99, 235, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f3f4f6'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

// Chart Pendapatan
const ctxPendapatan = document.getElementById('chartPendapatan').getContext('2d');
new Chart(ctxPendapatan, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartPendapatan->pluck('label')->toArray()) !!},
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: {!! json_encode($chartPendapatan->pluck('value')->toArray()) !!},
            backgroundColor: 'rgba(37, 99, 235, 0.8)',
            borderColor: '#2563eb',
            borderWidth: 0,
            borderRadius: 4
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: '#f3f4f6'
                },
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>
@endpush
