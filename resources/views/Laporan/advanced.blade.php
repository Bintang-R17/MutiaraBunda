@extends('adminlte::page')

@section('title', 'Laporan Advanced')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">
            <i class="fas fa-chart-line"></i> Laporan Advanced
        </h1>
        <p class="text-muted mb-0 small">Query Builder UI - Filter lengkap seperti SQL</p>
    </div>
    <a href="{{ route('administrasi.laporan.index') }}" class="btn btn-theme-outline btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>
@stop

@section('content')

{{-- TOOLBAR --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-6">
                <button type="button" class="btn btn-theme-primary" data-toggle="modal" data-target="#filterModal">
                    <i class="fas fa-filter"></i> Filter & Query Builder
                    @if(request()->hasAny(['tanggal_mulai', 'tanggal_selesai', 'jenis_kunjungan', 'status', 'pemeriksa', 'diagnosa', 'nama_pasien', 'harga_min', 'harga_max', 'umur_min', 'umur_max']))
                        <span class="badge badge-light ml-2">
                            {{ count(array_filter(request()->only(['tanggal_mulai', 'tanggal_selesai', 'jenis_kunjungan', 'status', 'pemeriksa', 'diagnosa', 'nama_pasien', 'harga_min', 'harga_max', 'umur_min', 'umur_max']))) }}
                        </span>
                    @endif
                </button>
                @if(request()->hasAny(['tanggal_mulai', 'tanggal_selesai', 'jenis_kunjungan', 'status']))
                    <a href="{{ route('administrasi.laporan.advanced') }}" class="btn btn-theme-outline">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                @endif
            </div>
            <div class="col-md-6 text-right">
                @if(request()->hasAny(['tanggal_mulai', 'tanggal_selesai', 'jenis_kunjungan', 'status']))
                    <a href="{{ route('administrasi.laporan.advanced.export') . '?' . http_build_query(request()->all()) }}" 
                       class="btn btn-theme-outline" data-loading-link>
                        <i class="fas fa-file-excel" aria-hidden="true"></i> Export
                    </a>
                @endif
                <button type="button" class="btn btn-theme-outline" onclick="window.print()">
                    <i class="fas fa-print"></i> Print
                </button>
                <span class="ml-2 text-muted">
                    <strong>{{ number_format($totalRecords) }}</strong> record(s)
                </span>
            </div>
        </div>

        {{-- ACTIVE FILTERS --}}
        @if(request()->hasAny(['tanggal_mulai', 'tanggal_selesai', 'jenis_kunjungan', 'status', 'pemeriksa', 'diagnosa', 'nama_pasien']))
            <div class="mt-3">
                <small class="text-muted">Filter Aktif:</small><br>
                @if(request('tanggal_mulai'))
                    <span class="badge badge-info mr-1">Dari: {{ \Carbon\Carbon::parse(request('tanggal_mulai'))->format('d/m/Y') }}</span>
                @endif
                @if(request('tanggal_selesai'))
                    <span class="badge badge-info mr-1">Sampai: {{ \Carbon\Carbon::parse(request('tanggal_selesai'))->format('d/m/Y') }}</span>
                @endif
                @if(request('jenis_kunjungan'))
                    <span class="badge badge-theme-primary mr-1">Jenis: {{ ucfirst(request('jenis_kunjungan')) }}</span>
                @endif
                @if(request('status'))
                    <span class="badge badge-success mr-1">Status: {{ ucfirst(request('status')) }}</span>
                @endif
                @if(request('pemeriksa'))
                    <span class="badge badge-secondary mr-1">Pemeriksa: {{ request('pemeriksa') }}</span>
                @endif
                @if(request('diagnosa'))
                    <span class="badge badge-warning mr-1">Diagnosa: {{ request('diagnosa') }}</span>
                @endif
                @if(request('nama_pasien'))
                    <span class="badge badge-warning mr-1">Pasien: {{ request('nama_pasien') }}</span>
                @endif
            </div>
        @endif
    </div>
</div>

{{-- FILTER MODAL --}}
<div class="modal fade" id="filterModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title"><i class="fas fa-filter"></i> Filter & Query Builder</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
        <form action="{{ route('administrasi.laporan.advanced') }}" method="GET" id="filterForm">
            
            {{-- TANGGAL FILTER --}}
            <div class="row mb-3">
                <div class="col-md-12 mb-2">
                    <h6 class="text-theme-primary"><i class="fas fa-calendar"></i> Filter Tanggal</h6>
                </div>
                <div class="col-md-4">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tanggal_mulai" class="form-control" 
                           value="{{ request('tanggal_mulai') }}">
                </div>
                <div class="col-md-4">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" class="form-control" 
                           value="{{ request('tanggal_selesai') }}">
                </div>
                <div class="col-md-4">
                    <label>Quick Filter</label>
                    <select class="form-control" id="quickDate">
                        <option value="">-- Pilih --</option>
                        <option value="today">Hari Ini</option>
                        <option value="yesterday">Kemarin</option>
                        <option value="this_week">Minggu Ini</option>
                        <option value="this_month">Bulan Ini</option>
                        <option value="last_month">Bulan Lalu</option>
                        <option value="this_year">Tahun Ini</option>
                    </select>
                </div>
            </div>

            <hr>

            {{-- JENIS & STATUS FILTER --}}
            <div class="row mb-3">
                <div class="col-md-12 mb-2">
                    <h6 class="text-theme-primary"><i class="fas fa-list-check"></i> Filter Jenis & Status</h6>
                </div>
                <div class="col-md-3">
                    <label>Jenis Kunjungan</label>
                    <select name="jenis_kunjungan" class="form-control">
                        <option value="">-- Semua --</option>
                        <option value="umum" {{ request('jenis_kunjungan') == 'umum' ? 'selected' : '' }}>Konsultasi Umum</option>
                        <option value="hamil" {{ request('jenis_kunjungan') == 'hamil' ? 'selected' : '' }}>Ibu Hamil</option>
                        <option value="anak" {{ request('jenis_kunjungan') == 'anak' ? 'selected' : '' }}>Pemeriksaan Anak</option>
                        <option value="imunisasi" {{ request('jenis_kunjungan') == 'imunisasi' ? 'selected' : '' }}>Imunisasi</option>
                        <option value="kb" {{ request('jenis_kunjungan') == 'kb' ? 'selected' : '' }}>KB</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">-- Semua --</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Pemeriksa</label>
                    <select name="pemeriksa" class="form-control">
                        <option value="">-- Semua --</option>
                        @foreach($daftarPemeriksa as $pemeriksa)
                            <option value="{{ $pemeriksa }}" {{ request('pemeriksa') == $pemeriksa ? 'selected' : '' }}>
                                {{ $pemeriksa }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Diagnosa (Contains)</label>
                    <input type="text" name="diagnosa" class="form-control" 
                           placeholder="Cari diagnosa..." value="{{ request('diagnosa') }}">
                </div>
            </div>

            <hr>

            {{-- RANGE FILTER --}}
            <div class="row mb-3">
                <div class="col-md-12 mb-2">
                    <h6 class="text-theme-primary"><i class="fas fa-sliders"></i> Filter Range</h6>
                </div>
                <div class="col-md-3">
                    <label>Harga Minimum (Rp)</label>
                    <input type="number" name="harga_min" class="form-control" 
                           placeholder="0" value="{{ request('harga_min') }}">
                </div>
                <div class="col-md-3">
                    <label>Harga Maksimum (Rp)</label>
                    <input type="number" name="harga_max" class="form-control" 
                           placeholder="999999" value="{{ request('harga_max') }}">
                </div>
                <div class="col-md-3">
                    <label>Umur Minimum (tahun)</label>
                    <input type="number" name="umur_min" class="form-control" 
                           placeholder="0" value="{{ request('umur_min') }}">
                </div>
                <div class="col-md-3">
                    <label>Umur Maksimum (tahun)</label>
                    <input type="number" name="umur_max" class="form-control" 
                           placeholder="100" value="{{ request('umur_max') }}">
                </div>
            </div>

            <hr>

            {{-- PASIEN & SORTING --}}
            <div class="row mb-3">
                <div class="col-md-12 mb-2">
                    <h6 class="text-theme-primary"><i class="fas fa-user"></i> Filter Pasien & Sort</h6>
                </div>
                <div class="col-md-3">
                    <label>Nama Pasien (Contains)</label>
                    <input type="text" name="nama_pasien" class="form-control" 
                           placeholder="Cari nama pasien..." value="{{ request('nama_pasien') }}">
                </div>
                <div class="col-md-3">
                    <label>Sort By</label>
                    <select name="sort_by" class="form-control">
                        <option value="tanggal_periksa" {{ request('sort_by') == 'tanggal_periksa' ? 'selected' : '' }}>Tanggal</option>
                        <option value="total_harga" {{ request('sort_by') == 'total_harga' ? 'selected' : '' }}>Total Harga</option>
                        <option value="umur" {{ request('sort_by') == 'umur' ? 'selected' : '' }}>Umur</option>
                        <option value="nama_pemeriksa" {{ request('sort_by') == 'nama_pemeriksa' ? 'selected' : '' }}>Pemeriksa</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Sort Order</label>
                    <select name="sort_order" class="form-control">
                        <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending (Z-A, 9-1)</option>
                        <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>Ascending (A-Z, 1-9)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>Group By</label>
                    <select name="group_by" class="form-control">
                        <option value="">-- Tidak Ada --</option>
                        <option value="hari" {{ request('group_by') == 'hari' ? 'selected' : '' }}>Per Hari</option>
                        <option value="minggu" {{ request('group_by') == 'minggu' ? 'selected' : '' }}>Per Minggu</option>
                        <option value="bulan" {{ request('group_by') == 'bulan' ? 'selected' : '' }}>Per Bulan</option>
                        <option value="jenis" {{ request('group_by') == 'jenis' ? 'selected' : '' }}>Per Jenis Kunjungan</option>
                    </select>
                </div>
            </div>

            <hr>

            {{-- ACTION BUTTONS --}}
            <div class="row mt-4">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-theme-primary btn-lg">
                        <i class="fas fa-search"></i> Terapkan Filter
                    </button>
                    <a href="{{ route('administrasi.laporan.advanced') }}" class="btn btn-theme-outline btn-lg">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                    <button type="button" class="btn btn-theme-outline btn-lg" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                </div>
            </div>

        </form>
            </div>
        </div>
    </div>
</div>

{{-- STATISTICS SUMMARY --}}
@if(request()->hasAny(['tanggal_mulai', 'tanggal_selesai', 'jenis_kunjungan', 'status']))
<div class="row mb-4">
    <div class="col-md-4">
        <div class="info-box bg-info">
            <span class="info-box-icon"><i class="fas fa-database"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Records</span>
                <span class="info-box-number">{{ number_format($totalRecords) }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Pendapatan</span>
                <span class="info-box-number">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box bg-warning">
            <span class="info-box-icon"><i class="fas fa-chart-line"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Rata-rata per Transaksi</span>
                <span class="info-box-number">Rp {{ number_format($rataRata, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endif

{{-- GROUP BY STATISTICS --}}
@if(request('group_by') && count($statistics) > 0)
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-theme-primary text-white">
        <h3 class="card-title">
            <i class="fas fa-chart-bar"></i> Statistik Group By: 
            <strong>{{ ucfirst(request('group_by')) }}</strong>
        </h3>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="bg-light">
                    <tr>
                        <th>
                            @if(request('group_by') == 'hari') Tanggal
                            @elseif(request('group_by') == 'minggu') Minggu
                            @elseif(request('group_by') == 'bulan') Bulan
                            @elseif(request('group_by') == 'jenis') Jenis Kunjungan
                            @endif
                        </th>
                        <th class="text-center">Jumlah Transaksi</th>
                        <th class="text-right">Total Pendapatan</th>
                        <th class="text-right">Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($statistics as $stat)
                        <tr>
                            <td>
                                @if(request('group_by') == 'hari')
                                    {{ \Carbon\Carbon::parse($stat->tanggal)->translatedFormat('l, d F Y') }}
                                @elseif(request('group_by') == 'minggu')
                                    Minggu {{ $stat->minggu }}
                                @elseif(request('group_by') == 'bulan')
                                    {{ \Carbon\Carbon::parse($stat->bulan . '-01')->translatedFormat('F Y') }}
                                @elseif(request('group_by') == 'jenis')
                                    <span class="badge badge-theme-primary">{{ ucfirst($stat->jenis_kunjungan) }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info">{{ $stat->jumlah }}</span>
                            </td>
                            <td class="text-right">
                                <strong class="text-success">Rp {{ number_format($stat->total, 0, ',', '.') }}</strong>
                            </td>
                            <td class="text-right">
                                Rp {{ number_format($stat->total / $stat->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-light">
                    <tr>
                        <th>TOTAL</th>
                        <th class="text-center">{{ $statistics->sum('jumlah') }}</th>
                        <th class="text-right">Rp {{ number_format($statistics->sum('total'), 0, ',', '.') }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endif

{{-- DATA TABLE --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold">
            <i class="fas fa-table"></i> Data Pemeriksaan
        </h3>
        <div class="card-tools">
            <select class="form-control form-control-sm" onchange="changePerPage(this.value)">
                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per halaman</option>
                <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15 per halaman</option>
                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20 per halaman</option>
                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per halaman</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per halaman</option>
            </select>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="10%">ID</th>
                        <th width="12%">Tanggal</th>
                        <th width="15%">Pasien</th>
                        <th width="10%">Jenis</th>
                        <th width="15%">Diagnosa</th>
                        <th width="10%">Pemeriksa</th>
                        <th width="8%" class="text-right">Harga</th>
                        <th width="8%">Status</th>
                        <th width="7%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        <tr>
                            <td>{{ $data->firstItem() + $index }}</td>
                            <td><code>{{ $item->id_pemeriksaan }}</code></td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d/m/Y H:i') }}</td>
                            <td>
                                <strong>{{ $item->pasien->nama ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $item->umur }} th</small>
                            </td>
                            <td>
                                @if($item->visit)
                                    <span class="badge 
                                        @if($item->visit->jenis_kunjungan == 'hamil') badge-danger
                                        @elseif($item->visit->jenis_kunjungan == 'anak') badge-theme-primary
                                        @elseif($item->visit->jenis_kunjungan == 'imunisasi') badge-success
                                        @else badge-info
                                        @endif">
                                        {{ ucfirst($item->visit->jenis_kunjungan) }}
                                    </span>
                                @else
                                    <span class="badge badge-secondary">N/A</span>
                                @endif
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($item->diagnosa, 30) }}</td>
                            <td>{{ $item->nama_pemeriksa }}</td>
                            <td class="text-right">
                                <strong class="text-success">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong>
                            </td>
                            <td>
                                <span class="badge {{ $item->status == 'completed' ? 'badge-success' : 'badge-warning' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('administrasi.pemeriksaan.show', $item->id_pemeriksaan) }}" 
                                   class="btn btn-sm btn-flat btn-flat-blue" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Tidak ada data. Silakan sesuaikan filter.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($data->hasPages())
        <div class="card-footer bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    Menampilkan {{ $data->firstItem() ?? 0 }} sampai {{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} record
                </div>
                <div>
                    {{ $data->appends(request()->query())->links('vendor.pagination.compact-four') }}
                </div>
            </div>
        </div>
    @endif
</div>

@stop

@push('css')
<style>
    .info-box {
        min-height: 90px;
    }
    .info-box-number {
        font-size: 1.5rem;
    }
    
    /* Modal Styles */
    .modal-xl {
        max-width: 1200px;
    }
    
    /* Active Filter Badges */
    .badge {
        font-size: 0.85rem;
        padding: 0.35em 0.65em;
    }
    
    /* Table Styles */
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    code {
        color: #6610f2;
        background-color: #f8f9fa;
        padding: 0.2rem 0.4rem;
        border-radius: 0.25rem;
    }
    
    @media print {
        .card-header .btn, .no-print, .btn, .pagination, .modal {
            display: none !important;
        }
        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
        }
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    /* Scrollable modal body */
    .modal-body {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
    }
</style>
@endpush

@push('js')
<script>
$(document).ready(function() {
    // Quick Date Filter
    $('#quickDate').on('change', function() {
        const value = $(this).val();
        const today = new Date();
        let startDate, endDate;
        
        switch(value) {
            case 'today':
                startDate = endDate = formatDate(today);
                break;
            case 'yesterday':
                const yesterday = new Date(today);
                yesterday.setDate(yesterday.getDate() - 1);
                startDate = endDate = formatDate(yesterday);
                break;
            case 'this_week':
                const startOfWeek = new Date(today);
                startOfWeek.setDate(today.getDate() - today.getDay());
                startDate = formatDate(startOfWeek);
                endDate = formatDate(today);
                break;
            case 'this_month':
                startDate = formatDate(new Date(today.getFullYear(), today.getMonth(), 1));
                endDate = formatDate(today);
                break;
            case 'last_month':
                const lastMonth = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                startDate = formatDate(lastMonth);
                const lastDayLastMonth = new Date(today.getFullYear(), today.getMonth(), 0);
                endDate = formatDate(lastDayLastMonth);
                break;
            case 'this_year':
                startDate = formatDate(new Date(today.getFullYear(), 0, 1));
                endDate = formatDate(today);
                break;
        }
        
        if (startDate) {
            $('input[name="tanggal_mulai"]').val(startDate);
            $('input[name="tanggal_selesai"]').val(endDate);
        }
    });
    
    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }
});

function changePerPage(value) {
    const url = new URL(window.location.href);
    url.searchParams.set('per_page', value);
    window.location.href = url.toString();
}
</script>
@endpush
