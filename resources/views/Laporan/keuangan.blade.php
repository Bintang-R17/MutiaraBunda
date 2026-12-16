@extends('adminlte::page')

@section('title', 'Laporan Keuangan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-0 px-2">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">
            <i class="fas fa-wallet text-theme-primary mr-2"></i> Laporan Keuangan
        </h1>
        <p class="text-muted mb-0 small ml-5">Laporan cashflow dan insight keputusan bisnis</p>
    </div>
    <div>
        <a href="{{ route('administrasi.laporan.index') }}" class="btn btn-theme-outline btn-sm shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Pusat Laporan
        </a>
    </div>
</div>
@stop

@section('content')

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <form action="{{ route('administrasi.laporan.keuangan') }}" method="GET" class="row align-items-end">
            <div class="col-md-3">
                <div class="form-group mb-0">
                    <label class="small font-weight-bold text-muted uppercase">Bulan</label>
                    <select name="bulan" class="form-control form-control-sm border-gray">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ sprintf('%02d', $i) }}" {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group mb-0">
                    <label class="small font-weight-bold text-muted uppercase">Tahun</label>
                    <select name="tahun" class="form-control form-control-sm border-gray">
                        @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group mb-0">
                    <label class="small font-weight-bold text-muted uppercase">Baris Detail</label>
                    <select name="per_page" class="form-control form-control-sm border-gray">
                        @foreach([10, 15, 25, 50] as $size)
                            <option value="{{ $size }}" {{ (int) request('per_page', 15) === $size ? 'selected' : '' }}>{{ $size }}/halaman</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group mb-0">
                    <label class="small font-weight-bold text-muted uppercase">Jenis Pasien</label>
                    <select name="jenis_pasien" class="form-control form-control-sm border-gray">
                        <option value="">Semua Jenis</option>
                        <option value="umum" {{ ($jenisPasien ?? '') === 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="hamil" {{ ($jenisPasien ?? '') === 'hamil' ? 'selected' : '' }}>Ibu Hamil</option>
                        <option value="anak" {{ ($jenisPasien ?? '') === 'anak' ? 'selected' : '' }}>Anak</option>
                        <option value="imunisasi" {{ ($jenisPasien ?? '') === 'imunisasi' ? 'selected' : '' }}>Imunisasi</option>
                        <option value="kb" {{ ($jenisPasien ?? '') === 'kb' ? 'selected' : '' }}>KB</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3 text-md-right mt-3 mt-md-0">
                <button type="submit" class="btn btn-theme-primary btn-sm px-4 shadow-sm">
                    <i class="fas fa-filter mr-1"></i> Terapkan
                </button>
                <a href="{{ route('administrasi.laporan.keuangan.export', ['bulan' => $bulan, 'tahun' => $tahun, 'jenis_pasien' => $jenisPasien]) }}" class="btn btn-theme-outline btn-sm px-4 shadow-sm" data-loading-link>
                    <i class="fas fa-file-excel mr-1"></i> Export Excel
                </a>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="small text-muted font-weight-bold uppercase mb-2">Total Pendapatan</p>
                <h3 class="font-weight-bold text-success mb-0">Rp {{ number_format($totalBulanan, 0, ',', '.') }}</h3>
                <small class="text-muted">{{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="small text-muted font-weight-bold uppercase mb-2">Transaksi Completed</p>
                <h3 class="font-weight-bold text-gray-900 mb-0">{{ $totalTransaksi }}</h3>
                <small class="text-muted">Jumlah pemeriksaan berstatus selesai</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <p class="small text-muted font-weight-bold uppercase mb-2">Rata-rata per Transaksi</p>
                <h3 class="font-weight-bold text-theme-primary mb-0">Rp {{ number_format($rataRata, 0, ',', '.') }}</h3>
                <small class="text-muted">Nilai transaksi rata-rata</small>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm overflow-hidden">
    <div class="card-header bg-white border-bottom">
        <ul class="nav nav-pills report-tabs" id="keuanganTabs">
            <li class="nav-item">
                <a href="#" class="nav-link active js-report-tab" data-target="summary-panel">
                    <i class="fas fa-chart-line mr-1"></i> Ringkasan Pendapatan
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link js-report-tab" data-target="insight-panel">
                    <i class="fas fa-brain mr-1"></i> Insight Bisnis
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link js-report-tab" data-target="detail-panel">
                    <i class="fas fa-table mr-1"></i> Detail Transaksi
                </a>
            </li>
        </ul>
    </div>

    <div class="card-body p-0">
        <div class="report-panel is-active" id="summary-panel">
            <div class="p-4 border-bottom">
                <h5 class="mb-0 font-weight-semibold text-gray-900">Pendapatan Harian</h5>
                <small class="text-muted">Performa harian untuk memantau cashflow bulan berjalan</small>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-bordered mb-0">
                    <thead>
                        <tr class="bg-gray-50 text-gray-700">
                            <th>No</th>
                            <th>Tanggal</th>
                            <th class="text-center">Jumlah Transaksi</th>
                            <th class="text-right">Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pendapatanHarian as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l, d F Y') }}</td>
                                <td class="text-center"><span class="badge badge-info">{{ $item->jumlah }}</span></td>
                                <td class="text-right font-weight-bold text-success">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-top">
                <h6 class="font-weight-semibold mb-3">Breakdown Jenis Layanan</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="bg-gray-50">
                            <tr>
                                <th>Jenis</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($breakdownJenis as $item)
                                <tr>
                                    <td>{{ strtoupper($item->jenis_kunjungan) }}</td>
                                    <td class="text-center">{{ $item->jumlah }}</td>
                                    <td class="text-right">Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="report-panel" id="insight-panel">
            <div class="p-4 border-bottom">
                <h5 class="mb-0 font-weight-semibold text-gray-900">Insight Keputusan Bisnis</h5>
                <small class="text-muted">Pasien, pemeriksa, diagnosa, keluhan, obat, dan segmentasi umur</small>
            </div>
            <div class="p-4">
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <h6 class="font-weight-semibold mb-2">Diagnosa Terbanyak</h6>
                        <ul class="list-group">
                            @forelse($topDiagnosa as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ \Illuminate\Support\Str::limit($item['label'], 55) }}</span>
                                    <span class="badge badge-theme-primary">{{ $item['jumlah'] }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">Belum ada data</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="col-md-4 mb-4">
                        <h6 class="font-weight-semibold mb-2">Keluhan Terbanyak</h6>
                        <ul class="list-group">
                            @forelse($topKeluhan as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ \Illuminate\Support\Str::limit($item['label'], 55) }}</span>
                                    <span class="badge badge-info">{{ $item['jumlah'] }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">Belum ada data</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="col-md-4 mb-4">
                        <h6 class="font-weight-semibold mb-2"><i class="fas fa-syringe text-success mr-1"></i>Vaksin Terbanyak</h6>
                        <ul class="list-group">
                            @forelse(($topVaksin ?? collect()) as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>{{ \Illuminate\Support\Str::limit($item['label'], 45) }}</span>
                                    <span class="badge badge-success">{{ $item['jumlah'] }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">Belum ada data imunisasi</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <h6 class="font-weight-semibold mb-2">Performa Pemeriksa</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th>Pemeriksa</th>
                                        <th class="text-center">Tx</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pemeriksaPerformance as $item)
                                        <tr>
                                            <td>{{ $item['nama'] }}</td>
                                            <td class="text-center">{{ $item['jumlah'] }}</td>
                                            <td class="text-right">Rp {{ number_format($item['total'], 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-muted">Belum ada data</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <h6 class="font-weight-semibold mb-2">Top Obat/Alkes</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th>Nama</th>
                                        <th class="text-right">Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($topObat as $item)
                                        <tr>
                                            <td>{{ $item['nama'] }}</td>
                                            <td class="text-right">{{ $item['jumlah'] }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="2" class="text-center text-muted">Belum ada data</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="font-weight-semibold mb-2">Segmentasi Rentang Umur</h6>
                        @php $totalAge = array_sum($rentangUmur ?? []); @endphp
                        @foreach(($rentangUmur ?? []) as $range => $count)
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 bg-gray-50 rounded">
                                <span>{{ $range }} tahun</span>
                                <span class="font-weight-semibold">{{ $count }} <small class="text-muted">({{ $totalAge > 0 ? number_format(($count / $totalAge) * 100, 1) : 0 }}%)</small></span>
                            </div>
                        @endforeach
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6 class="font-weight-semibold mb-2">Top Pasien (Nilai Transaksi)</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th>Pasien</th>
                                        <th class="text-center">Kunj.</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($topPasien as $item)
                                        <tr>
                                            <td>{{ $item['nama'] }}</td>
                                            <td class="text-center">{{ $item['jumlah'] }}</td>
                                            <td class="text-right">Rp {{ number_format($item['total'], 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="3" class="text-center text-muted">Belum ada data</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="report-panel" id="detail-panel">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="mb-0 font-weight-semibold text-gray-900">Detail Transaksi</h5>
                    <small class="text-muted">Data detail dipaginasi agar nyaman dibaca client</small>
                </div>
                <span class="badge badge-light border">Total Data: {{ $detailTransaksi->total() }}</span>
            </div>
            <div class="table-container">
                <table class="table table-hover table-bordered mb-0" style="font-size: 0.82rem;">
                    <thead>
                        <tr class="bg-gray-50 text-gray-700">
                            <th>Tanggal</th>
                            <th>Pasien</th>
                            <th>Umur</th>
                            <th>Pemeriksa</th>
                            <th>Jenis</th>
                            <th>Diagnosa</th>
                            <th>Keluhan</th>
                            <th>Obat/Alkes</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($detailTransaksi as $trx)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($trx->tanggal_periksa)->format('d/m/Y H:i') }}</td>
                                <td>{{ $trx->pasien->nama ?? '-' }}</td>
                                <td>{{ $trx->pasien?->umur_lengkap ?? '-' }}</td>
                                <td>{{ $trx->nama_pemeriksa ?? '-' }}</td>
                                <td>{{ strtoupper($trx->visit->jenis_kunjungan ?? 'N/A') }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($trx->diagnosa, 45) }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($trx->visit?->generalRecord?->keluhan ?? '-', 35) }}</td>
                                <td>
                                    @php
                                        $obat = $trx->obatPemeriksaan->map(function($op) {
                                            return ($op->obat->nama_obat ?? $op->obat->nama ?? 'N/A') . ' x' . ($op->jumlah ?? 0);
                                        })->implode(', ');
                                    @endphp
                                    {{ $obat ?: '-' }}
                                </td>
                                <td class="text-right font-weight-bold text-success">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Belum ada transaksi completed pada periode ini</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($detailTransaksi->hasPages())
                <div class="card-footer bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <small class="text-muted mb-2 mb-md-0">
                            {{ $detailTransaksi->firstItem() }} - {{ $detailTransaksi->lastItem() }} / {{ $detailTransaksi->total() }}
                        </small>
                        {{ $detailTransaksi->appends(request()->query())->links('vendor.pagination.compact-four') }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@stop

@push('css')
<style>
    .text-gray-900 { color: #0f172a !important; }
    .text-gray-700 { color: #334155 !important; }
    .bg-gray-50 { background-color: #f8fafc !important; }
    .uppercase { text-transform: uppercase; letter-spacing: 0.4px; }

    .border-gray { border-color: #e2e8f0 !important; }

    .table-container {
        max-height: 70vh;
        overflow-x: auto;
        overflow-y: auto;
    }

    .report-tabs .nav-link {
        border-radius: 0.375rem;
        margin-right: 0.5rem;
        padding: 0.45rem 0.95rem;
        color: #64748b;
        font-weight: 600;
        border: 1px solid transparent;
    }

    .report-tabs .nav-link:hover {
        background-color: #f1f5f9;
        color: #0f172a;
    }

    .report-tabs .nav-link.active {
        background-color: var(--mb-primary, #147d73);
        color: #fff;
        border-color: var(--mb-primary, #147d73);
    }

    .report-panel { display: none; }
    .report-panel.is-active { display: block; }

    .table-bordered th, .table-bordered td {
        border-color: var(--mb-gray-200, #e5e7eb) !important;
    }

    .card.shadow-sm { box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08), 0 1px 2px rgba(0, 0, 0, 0.04) !important; }
</style>
@endpush

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabLinks = document.querySelectorAll('.js-report-tab');
        const tabPanes = document.querySelectorAll('.report-panel');

        function activatePanel(targetId) {
            tabLinks.forEach(function (link) {
                link.classList.toggle('active', link.dataset.target === targetId);
            });

            tabPanes.forEach(function (pane) {
                pane.classList.toggle('is-active', pane.id === targetId);
            });
        }

        tabLinks.forEach(function (link) {
            link.addEventListener('click', function (event) {
                event.preventDefault();
                activatePanel(this.dataset.target);
            });
        });
    });
</script>
@endpush
