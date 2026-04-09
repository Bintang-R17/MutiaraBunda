@extends('adminlte::page')

@section('title', 'List Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Data Pemeriksaan</h1>
        <p class="text-muted mb-0 small">Monitoring alur pemeriksaan dari registrasi sampai selesai</p>
    </div>
    <a href="{{ route('administrasi.pemeriksaan.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus-circle"></i> Tambah Pemeriksaan
    </a>
</div>
@stop

@section('content')

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

{{-- ERROR MESSAGE --}}
@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

{{-- KPI CARDS --}}
<div class="row mb-4">
    <div class="col-md-4 col-sm-6 mb-3">
        <div class="card border-0" style="background-color: #f9fafb;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Total Pemeriksaan</p>
                        <h2 class="mb-0 font-weight-bold" style="font-size: 2rem; color: #111827;">{{ $data->total() }}</h2>
                    </div>
                    <div class="text-right">
                        <i class="fas fa-clipboard-list fa-2x text-gray-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 mb-3">
        <div class="card border-0" style="background-color: #f0fdf4;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Completed</p>
                        <h2 class="mb-0 font-weight-bold" style="font-size: 2rem; color: #111827;">{{ $data->where('status','completed')->count() }}</h2>
                    </div>
                    <div class="text-right">
                        <i class="fas fa-check-circle fa-2x" style="color: #10b981;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 mb-3">
        <div class="card border-0" style="background-color: #fef3c7;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Pending</p>
                        <h2 class="mb-0 font-weight-bold" style="font-size: 2rem; color: #111827;">{{ $data->where('status','pending')->count() }}</h2>
                    </div>
                    <div class="text-right">
                        <i class="fas fa-clock fa-2x" style="color: #f59e0b;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CARD UTAMA --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <i class="fas fa-clipboard-list"></i> Tabel Pemeriksaan
        </h3>
    </div>

    <div class="card-body border-bottom" style="background-color: #fcfcfd;">
        <form method="GET" action="{{ route('administrasi.pemeriksaan.index') }}">
            <div class="form-row align-items-end">
                <div class="col-md-4 mb-2">
                    <label for="search" class="small text-muted mb-1">Cari Nama Pasien / ID / Pemeriksa</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Contoh: Siti, MB-30032026-001"
                    >
                </div>

                <div class="col-md-2 mb-2">
                    <label for="status" class="small text-muted mb-1">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">Semua Status</option>
                        <option value="completed" {{ request('status') === 'completed' || request('status') === 'complete' ? 'selected' : '' }}>Selesai</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>

                <div class="col-md-2 mb-2">
                    <label for="date_from" class="small text-muted mb-1">Tanggal Dari</label>
                    <input type="date" id="date_from" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>

                <div class="col-md-2 mb-2">
                    <label for="date_to" class="small text-muted mb-1">Tanggal Sampai</label>
                    <input type="date" id="date_to" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>

                <div class="col-md-2 mb-2 d-flex filter-actions">
                    <button type="submit" class="btn btn-primary w-100 mr-2 filter-action-btn">
                        <i class="fas fa-search mr-1"></i> Filter
                    </button>
                    <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-light w-100 border filter-action-btn" style="background-color: #f3f4f6; color: #374151; border-color: #d1d5db !important;">
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
            <thead class="thead-light">
                <tr>
                    <th width="50">#</th>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Pemeriksa</th>
                    <th>Diagnosa</th>
                    <th>Status</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d/m/Y H:i') }}
                    </td>
                    <td>
                        <strong>{{ $item->pasien->nama ?? '-' }}</strong><br>
                        <small class="text-muted">
                            {{ $item->pasien->alamat ?? '-' }}
                        </small>
                    </td>
                    <td>{{ $item->nama_pemeriksa }}</td>
                    <td>{{ $item->diagnosa }}</td>
                    <td>
                        @if($item->status === 'completed')
                            <span class="badge" style="background-color: #d1fae5; color: #065f46; font-weight: 500;">
                                Selesai
                            </span>
                        @else
                            <span class="badge" style="background-color: #f3f4f6; color: #374151; font-weight: 500;">
                                {{ ucfirst($item->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm" role="group">
                            <a href="{{ route('administrasi.pemeriksaan.show',$item->id_pemeriksaan) }}"
                               class="btn btn-outline-secondary"
                               data-toggle="tooltip"
                               title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            @if($item->status === 'pending')
                                          {{-- Tombol lengkapi untuk status pending --}}
                                <a href="{{ route('administrasi.pemeriksaan.complete',$item->id_pemeriksaan) }}"
                                   class="btn btn-outline-success"
                                   data-toggle="tooltip"
                                              title="Lengkapi Pemeriksaan">
                                    <i class="fas fa-file-medical"></i>
                                </a>
                            @else
                                {{-- Tombol Edit untuk status completed --}}
                                <a href="{{ route('administrasi.pemeriksaan.edit',$item->id_pemeriksaan) }}"
                                   class="btn btn-outline-secondary"
                                   data-toggle="tooltip"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endif
                            
                            <a href="{{ route('administrasi.pemeriksaan.print',$item->id_pemeriksaan) }}"
                               class="btn btn-outline-info"
                               data-toggle="tooltip"
                               title="Print"
                               target="_blank">
                                <i class="fas fa-print"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="fas fa-clipboard-list fa-3x mb-2 text-gray-400"></i><br>
                        Belum ada data pemeriksaan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    {{-- PAGINATION LINKS --}}
    @if($data->hasPages())
    <div class="card-footer" style="background-color: #f9fafb;">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                {{ $data->firstItem() ?? 0 }} – {{ $data->lastItem() ?? 0 }} / {{ $data->total() }}
            </small>
            {{ $data->links('vendor.pagination.compact-four') }}
        </div>
    </div>
    @endif
</div>

@stop

@push('css')
<style>
    /* Icon Utilities */
    .inline-block { display: inline-block; vertical-align: middle; }
    .w-4 { width: 1rem; }
    .h-4 { height: 1rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }
    .w-8 { width: 2rem; }
    .h-8 { height: 2rem; }
    .w-12 { width: 3rem; }
    .h-12 { height: 3rem; }
    .mb-2 { margin-bottom: 0.5rem; }
    
    /* Color System */
    .text-gray-900 { color: #111827 !important; }
    .text-gray-400 { color: #9ca3af !important; }
    
    /* Card Enhancements */
    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important; }
    .card-header.border-bottom { border-bottom: 1px solid #e5e7eb !important; }
    
    /* Typography */
    .font-weight-medium { font-weight: 500; }
    .font-weight-semibold { font-weight: 600; }
    
    /* Table */
    .table-hover tbody tr:hover { background-color: #f9fafb; }
    
    /* Button Refinements */
    .btn-outline-secondary { color: #6b7280; border-color: #d1d5db; }
    .btn-outline-secondary:hover { background-color: #f9fafb; color: #374151; border-color: #9ca3af; }

    /* Match filter button height with Bootstrap form-control */
    .filter-action-btn {
        height: calc(2.25rem + 2px);
        display: flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
        padding-top: 0;
        padding-bottom: 0;
    }

    .filter-actions {
        gap: 0.5rem;
    }

    .filter-actions .mr-2 {
        margin-right: 0 !important;
    }
</style>
@endpush

@push('js')
<script>
    $(function () {
        $('[data-toggle=\"tooltip\"]').tooltip();
    });
    
    // Flash message auto hide
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 3000);
</script>
@endpush
