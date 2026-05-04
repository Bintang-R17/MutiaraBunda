@extends('adminlte::page')

@section('title', 'List Pasien')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Data Pasien</h1>
        <p class="text-muted mb-0 small">Manajemen data pasien BPM</p>
    </div>
    <a href="{{ route('administrasi.pasien.create') }}" class="btn btn-theme-primary btn-sm">
        <x-heroicon name="user-plus" class="w-4 h-4 inline-block" /> Tambah Pasien
    </a>
</div>
@stop

@section('content')

{{-- ================= INFO CARD ================= --}}
<div class="row mb-4">
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm stat-card stat-card-primary h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="stat-label">Hasil Tampil</span>
                    <x-heroicon name="users" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="stat-value text-gray-900">
                    {{ $filteredTotal ?? $pasien->total() }}
                </h2>
                <p class="stat-desc mb-0">Total pasien sesuai filter saat ini</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="stat-label">Komposisi Gender</span>
                    <x-heroicon name="user-group" class="w-5 h-5 text-gray-400" />
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                    <span class="badge badge-gender-l">Laki-laki</span>
                    <strong class="text-gray-900">{{ $filteredLaki ?? 0 }}</strong>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge badge-gender-p">Perempuan</span>
                    <strong class="text-gray-900">{{ $filteredPerempuan ?? 0 }}</strong>
                </div>
                <p class="stat-desc mb-0 mt-2">Komposisi dari data hasil filter</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm stat-card stat-card-success h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="stat-label">Pasien Baru</span>
                    <x-heroicon name="calendar-days" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="stat-value text-gray-900">
                    {{ $pasienBaruBulanIni ?? 0 }}
                </h2>
                <p class="stat-desc mb-0">Registrasi pasien bulan berjalan</p>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="stat-label">Distribusi Usia</span>
                    <x-heroicon name="cake" class="w-5 h-5 text-gray-400" />
                </div>
                <div class="age-list mt-3">
                    <div class="age-item"><span>0-4 tahun (Balita)</span><strong>{{ $usiaBalita ?? 0 }}</strong></div>
                    <div class="age-item"><span>5-17 tahun (Anak)</span><strong>{{ $usiaAnak ?? 0 }}</strong></div>
                    <div class="age-item"><span>18-59 tahun (Dewasa)</span><strong>{{ $usiaDewasa ?? 0 }}</strong></div>
                    <div class="age-item"><span>>= 60 tahun (Lansia)</span><strong>{{ $usiaLansia ?? 0 }}</strong></div>
                </div>
                <p class="stat-desc mb-0 mt-2">Terhitung dari data yang sedang tampil</p>
            </div>
        </div>
    </div>
</div>

{{-- ================= TABLE CARD ================= --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-3">
            <x-heroicon name="user" class="w-5 h-5 inline-block text-gray-400" /> Data Pasien
        </h3>
        <div class="card-tools float-none" style="clear: both;">
            <form action="{{ route('administrasi.pasien.index') }}" method="GET" class="w-100">
                <div class="row">
                    <div class="col-md-4 mb-2">
                        <label class="small text-muted mb-1">Cari Data Pasien</label>
                        <input type="text"
                               name="search"
                               class="form-control form-control-sm"
                               placeholder="Nama, KK, telepon, alamat"
                               value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="small text-muted mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            <option value="L" {{ request('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ request('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="small text-muted mb-1">Rentang Umur</label>
                        <select name="rentang_umur" class="form-control form-control-sm">
                            <option value="">Semua</option>
                            <option value="balita" {{ request('rentang_umur') === 'balita' ? 'selected' : '' }}>0-4 Tahun</option>
                            <option value="anak" {{ request('rentang_umur') === 'anak' ? 'selected' : '' }}>5-17 Tahun</option>
                            <option value="dewasa" {{ request('rentang_umur') === 'dewasa' ? 'selected' : '' }}>18-59 Tahun</option>
                            <option value="lansia" {{ request('rentang_umur') === 'lansia' ? 'selected' : '' }}>>= 60 Tahun</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="small text-muted mb-1">Desa</label>
                        <input type="text"
                               name="desa"
                               class="form-control form-control-sm"
                               placeholder="Contoh: Bakalan"
                               value="{{ request('desa') }}">
                    </div>
                    <div class="col-md-2 mb-2">
                        <label class="small text-muted mb-1">Kecamatan</label>
                        <input type="text"
                               name="kecamatan"
                               class="form-control form-control-sm"
                               placeholder="Contoh: Polokarto"
                               value="{{ request('kecamatan') }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label class="small text-muted mb-1">Daftar Dari</label>
                        <input type="date" name="tanggal_daftar_mulai" class="form-control form-control-sm" value="{{ request('tanggal_daftar_mulai') }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="small text-muted mb-1">Daftar Sampai</label>
                        <input type="date" name="tanggal_daftar_selesai" class="form-control form-control-sm" value="{{ request('tanggal_daftar_selesai') }}">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label class="small text-muted mb-1">Urutkan</label>
                        <select name="sort" class="form-control form-control-sm">
                            <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                            <option value="terlama" {{ request('sort') === 'terlama' ? 'selected' : '' }}>Terlama</option>
                            <option value="nama_asc" {{ request('sort') === 'nama_asc' ? 'selected' : '' }}>Nama A-Z</option>
                            <option value="nama_desc" {{ request('sort') === 'nama_desc' ? 'selected' : '' }}>Nama Z-A</option>
                        </select>
                    </div>
                    <div class="col-md-3 mb-2 d-flex align-items-end justify-content-end">
                        <button type="submit" class="btn btn-theme-primary btn-sm mr-2">
                            <x-heroicon name="magnifying-glass" class="w-4 h-4 inline-block" /> Terapkan Filter
                        </button>
                        <a href="{{ route('administrasi.pasien.index') }}" class="btn btn-outline-secondary btn-sm">
                            <x-heroicon name="x-mark" class="w-4 h-4 inline-block" /> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No. Telp</th>
                    <th>Tgl Lahir</th>
                    <th>Usia</th>
                    <th>JK</th>
                    <th width="120" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse($pasien as $p)
                <tr>
                    <td>{{ $p->id }}</td>

                    <td>
                        <strong>{{ $p->nama }}</strong>
                    </td>

                    <td>
                        {{ \Illuminate\Support\Str::limit($p->alamat, 40) }}
                    </td>

                    <td>{{ $p->no_telp }}</td>

                    <td>
                        {{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ $p->umur_lengkap }}
                    </td>

                    <td>
                        @if(in_array($p->jenis_kelamin, ['L','Laki-laki']))
                            <span class="badge" style="background-color: var(--mb-primary-soft, #e6f4f2); color: var(--mb-primary, #147d73);">
                                L
                            </span>
                        @else
                            <span class="badge" style="background-color: var(--mb-danger-soft, #fef2f2); color: var(--mb-danger, #ef4444);">
                                P
                            </span>
                        @endif
                    </td>

                    <td class="text-center">
                        <div class="d-flex justify-content-center align-items-center" style="gap: 0.35rem;">
                            <!-- Detail: Mutiara Bunda Teal Tonal Button -->
                            <a href="{{ route('administrasi.pasien.show', $p->id) }}"
                               class="btn btn-sm border-0 d-flex align-items-center justify-content-center"
                               style="background-color: rgba(20, 125, 115, 0.12); color: #147d73; width: 32px; height: 32px; padding: 0;"
                               data-toggle="tooltip"
                               title="Detail">
                                <x-heroicon name="eye" class="w-4 h-4" />
                            </a>
                            
                            <!-- Edit: Amber Tonal Button -->
                            <a href="{{ route('administrasi.pasien.edit', $p->id) }}"
                               class="btn btn-sm border-0 d-flex align-items-center justify-content-center"
                               style="background-color: rgba(245, 158, 11, 0.12); color: #d97706; width: 32px; height: 32px; padding: 0;"
                               data-toggle="tooltip"
                               title="Edit">
                                <x-heroicon name="pencil" class="w-4 h-4" />
                            </a>
                            
                            <!-- Delete: Red Danger Tonal Button -->
                            <form action="{{ route('administrasi.pasien.destroy', $p->id) }}"
                                  method="POST"
                                  class="m-0 p-0"
                                  onsubmit="return confirm('Hapus pasien {{ $p->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-sm border-0 d-flex align-items-center justify-content-center shadow-none"
                                        style="background-color: rgba(239, 68, 68, 0.12); color: #ef4444; width: 32px; height: 32px; padding: 0;"
                                        data-toggle="tooltip"
                                        title="Hapus">
                                    <x-heroicon name="trash" class="w-4 h-4" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <x-heroicon name="user" class="w-12 h-12 inline-block mb-2 text-gray-400" /><br>
                        @if(request()->filled('search') || request()->filled('jenis_kelamin') || request()->filled('rentang_umur') || request()->filled('desa') || request()->filled('kecamatan') || request()->filled('tanggal_daftar_mulai') || request()->filled('tanggal_daftar_selesai'))
                            Data pasien tidak ditemukan
                        @else
                            Belum ada data pasien
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($pasien->hasPages())
<div class="card-footer" style="background-color: var(--mb-gray-50, #f9fafb);">
    <div class="d-flex justify-content-between align-items-center">
        <small class="text-muted">
            {{ $pasien->firstItem() }}–{{ $pasien->lastItem() }} / {{ $pasien->total() }}
        </small>

        {{ $pasien->appends(request()->query())->links('vendor.pagination.compact-four') }}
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
    .w-12 { width: 3rem; }
    .h-12 { height: 3rem; }
    .mb-2 { margin-bottom: 0.5rem; }
    
    /* Color System */
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .text-gray-400 { color: var(--mb-gray-400, #9ca3af) !important; }
    
    /* Card Enhancements */
    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important; }
    .card-header.border-bottom { border-bottom: 1px solid var(--mb-gray-200, #e5e7eb) !important; }
    
    /* Typography */
    .font-weight-medium { font-weight: 500; }
    .font-weight-semibold { font-weight: 600; }

    .stat-card {
        border-left: 4px solid #dbeafe;
    }
    .stat-card-primary {
        border-left-color: var(--mb-primary, #147d73);
    }
    .stat-card-success {
        border-left-color: var(--mb-success, #10b981);
    }
    .stat-label {
        font-size: 12px;
        letter-spacing: .4px;
        text-transform: uppercase;
        color: var(--mb-gray-500, #6b7280);
        font-weight: 600;
    }
    .stat-value {
        margin: 10px 0 6px;
        font-size: 2rem;
        font-weight: 700;
        line-height: 1.1;
    }
    .stat-desc {
        font-size: 12px;
        color: var(--mb-gray-500, #6b7280);
    }
    .badge-gender-l,
    .badge-gender-p {
        font-size: 11px;
        padding: .35rem .5rem;
    }
    .badge-gender-l {
        background: var(--mb-primary-soft, #e6f4f2);
        color: var(--mb-primary-dark, #0f665e);
    }
    .badge-gender-p {
        background: var(--mb-pink-soft, #fdf2f8);
        color: var(--mb-pink, #be185d);
    }
    .age-list {
        font-size: 13px;
    }
    .age-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px dashed var(--mb-gray-200, #e5e7eb);
        padding: 4px 0;
    }
    .age-item strong {
        color: var(--mb-gray-900, #111827);
        font-size: 14px;
    }
    
    /* Table */
    .table-hover tbody tr:hover { background-color: var(--mb-gray-50, #f9fafb); }
    
    .btn-outline-danger { color: var(--mb-danger, #ef4444); border-color: var(--mb-danger, #ef4444); }
    .btn-outline-danger:hover { background-color: var(--mb-danger, #ef4444); color: white; }
</style>
@endpush

@push('js')
<script>
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@endpush
