@extends('adminlte::page')

@section('title', 'Detail Pasien')

@section('content_header')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent px-0 mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('administrasi.pasien.index') }}" class="text-decoration-none">
                <x-heroicon name="users" class="w-4 h-4 inline-block" /> Data Pasien
            </a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Detail</li>
    </ol>
</nav>
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">{{ $pasien->nama }}</h1>
        <p class="text-muted mb-0 small">
            <x-heroicon name="identification-card" class="w-4 h-4 inline-block" /> ID #{{ $pasien->id }} 
            <span class="mx-2">•</span>
            {{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}, {{ $pasien->umur_lengkap }}
        </p>
    </div>
    <div>
        <a href="{{ route('administrasi.pasien.edit', $pasien->id) }}" class="btn btn-theme-primary">
            <x-heroicon name="pencil" class="w-4 h-4 inline-block" /> Edit Data
        </a>
    </div>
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
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Total Kunjungan</span>
                    <x-heroicon name="clipboard-document-list" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 2rem;">
                    {{ $pasien->pemeriksaan->count() }}
                </h2>
                <p class="text-muted small mb-0">Pemeriksaan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Usia</span>
                    <x-heroicon name="calendar" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 1.5rem;">
                    {{ $pasien->umur_lengkap }}
                </h2>
                <p class="text-muted small mb-0">&nbsp;</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Jenis Kelamin</span>
                    <x-heroicon name="user" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 1.5rem;">
                    {{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                </h2>
                <p class="text-muted small mb-0">Gender</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">ID Pasien</span>
                    <x-heroicon name="identification-card" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 2rem;">
                    #{{ $pasien->id }}
                </h2>
                <p class="text-muted small mb-0">Identitas</p>
            </div>
        </div>
    </div>
</div>

{{-- CARD IDENTITAS PASIEN --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="user" class="w-5 h-5 inline-block text-gray-400" /> Informasi Identitas
        </h3>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Nama Lengkap</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pasien->nama }}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Nama Kepala Keluarga</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pasien->nama_kk ?? '-' }}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">NIK (Nomor Induk Kependudukan)</label>
                <p class="mb-0 font-weight-semibold text-gray-900">
                    @if($pasien->nik)
                        <x-heroicon name="lock-closed" class="w-4 h-4 inline-block text-success" />
                        {{ $pasien->nik }}
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">No. Telepon</label>
                <p class="mb-0 font-weight-semibold text-gray-900">
                    <x-heroicon name="phone" class="w-4 h-4 inline-block text-gray-400" /> {{ $pasien->no_telp }}
                </p>
            </div>
        </div>

        <hr class="my-3">
        <h6 class="font-weight-semibold text-secondary mb-3">
            <x-heroicon name="map-pin" class="w-4 h-4 inline-block" /> Alamat Lengkap
        </h6>

        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="text-muted small mb-1">Alamat</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pasien->alamat }}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Dukuh/Dusun</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pasien->dukuh ?? '-' }}</p>
            </div>
            <div class="col-md-3 mb-3">
                <label class="text-muted small mb-1">RT</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pasien->rt ?? '-' }}</p>
            </div>
            <div class="col-md-3 mb-3">
                <label class="text-muted small mb-1">RW</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pasien->rw ?? '-' }}</p>
            </div>
            <div class="col-md-4 mb-3">
                <label class="text-muted small mb-1">Desa/Kelurahan</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pasien->desa ?? '-' }}</p>
            </div>
            <div class="col-md-4 mb-3">
                <label class="text-muted small mb-1">Kecamatan</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pasien->kecamatan ?? '-' }}</p>
            </div>
            <div class="col-md-4 mb-3">
                <label class="text-muted small mb-1">Kabupaten/Kota</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pasien->kabupaten ?? '-' }}</p>
            </div>
        </div>

        <hr class="my-3">
        <h6 class="font-weight-semibold text-secondary mb-3">
            <x-heroicon name="information-circle" class="w-4 h-4 inline-block" /> Data Tambahan
        </h6>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Tanggal Lahir</label>
                <p class="mb-0 font-weight-semibold text-gray-900">
                    {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d F Y') }}
                </p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Usia</label>
                <p class="mb-0 font-weight-semibold text-gray-900">
                    {{ $pasien->umur_lengkap }}
                </p>
            </div>
        </div>
    </div>

    <div class="card-footer" style="background-color: var(--mb-gray-50, #f9fafb);">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <form action="{{ route('administrasi.pasien.destroy', $pasien->id) }}" method="POST" class="d-inline"
                      data-confirm="Yakin hapus pasien {{ $pasien->nama }}? Data tidak dapat dikembalikan." data-loading>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-link text-danger btn-sm p-0">
                        <x-heroicon name="trash" class="w-4 h-4 inline-block" /> Hapus Pasien
                    </button>
                </form>
            </div>
            <div>
                <a href="{{ route('administrasi.pemeriksaan.create', ['pasien_id' => $pasien->id]) }}" class="btn btn-theme-primary btn-sm" data-loading-link>
                    <x-heroicon name="plus" class="w-4 h-4 inline-block" /> Tambah Pemeriksaan Baru
                </a>
            </div>
        </div>
    </div>
</div>

{{-- CARD RIWAYAT PEMERIKSAAN --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title font-weight-semibold mb-0">
                <x-heroicon name="clipboard-document-list" class="w-5 h-5 inline-block text-gray-400" /> Riwayat Pemeriksaan
            </h3>
            <div class="d-flex align-items-center">
                <span class="badge badge-theme-primary mr-2">
                    {{ $pasien->pemeriksaan->count() }} Kunjungan
                </span>
                <a href="{{ route('administrasi.pasien.riwayat', $pasien->id) }}" class="btn btn-flat btn-flat-primary btn-sm">
                    <x-heroicon name="document-text" class="w-4 h-4 inline-block" /> Riwayat Lengkap
                </a>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        @if($riwayat->count() > 0)
        <form action="{{ route('administrasi.pasien.printHistory', $pasien->id) }}" method="POST" target="_blank" id="formPrint">
            @csrf

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th width="50" class="text-center">
                                <input type="checkbox" id="checkAll">
                            </th>
                            <th>Tanggal</th>
                            <th width="120">Jenis</th>
                            <th>Diagnosa</th>
                            <th>Tindakan</th>
                            <th width="130">Biaya</th>
                            <th width="120">Status</th>
                            <th width="90" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat as $item)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" name="print_ids[]" value="{{ $item->id_pemeriksaan }}" class="checkbox-item">
                            </td>
                            @php
                                $jenis = $item->visit->jenis_kunjungan ?? null;
                                $jenisMeta = [
                                    'hamil' => ['Ibu Hamil', 'badge-danger'],
                                    'anak' => ['Anak', 'badge-info'],
                                    'imunisasi' => ['Imunisasi', 'badge-success'],
                                    'umum' => ['Umum', 'badge-secondary'],
                                    'kb' => ['KB', 'badge-warning'],
                                ][$jenis] ?? ['-', 'badge-light'];
                            @endphp
                            <td>
                                <strong>{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d/m/Y') }}</strong><br>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('H:i') }}</small>
                            </td>
                            <td><span class="badge {{ $jenisMeta[1] }}">{{ $jenisMeta[0] }}</span></td>
                            <td>{{ $item->diagnosa ?? '-' }}</td>
                            <td>{{ $item->tindakan ?? '-' }}</td>
                            <td>Rp {{ number_format($item->total_harga ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @if($item->status === 'completed')
                                    <span class="badge badge-success">Completed</span>
                                @else
                                    <span class="badge badge-secondary">Pending</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('administrasi.pemeriksaan.show', $item->id_pemeriksaan) }}"
                                   class="btn btn-flat btn-flat-primary btn-sm btn-flat-icon" title="Detail pemeriksaan">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 bg-light border-top">
                <button type="submit" class="btn btn-flat btn-flat-primary btn-sm" id="btnPrint">
                    <x-heroicon name="printer" class="w-4 h-4 inline-block" /> Print Terpilih
                </button>
            </div>
        </form>
        @else
        <div class="text-center text-muted py-5">
            <x-heroicon name="clipboard-document-list" class="w-12 h-12 inline-block mb-2 text-gray-400" />
            <p class="mb-0">Belum ada riwayat pemeriksaan</p>
        </div>
        @endif
    </div>

    @push('js')
    <script>
        $(document).ready(function() {
            // Check all functionality
            $('#checkAll').on('change', function() {
                $('.checkbox-item').prop('checked', this.checked);
            });

            // Uncheck "check all" if any item unchecked
            $('.checkbox-item').on('change', function() {
                if (!this.checked) {
                    $('#checkAll').prop('checked', false);
                }
                var allChecked = $('.checkbox-item:checked').length === $('.checkbox-item').length;
                $('#checkAll').prop('checked', allChecked);
            });

            // Validasi sebelum submit
            $('#formPrint').on('submit', function(e) {
                var checked = $('.checkbox-item:checked').length;
                if (checked === 0) {
                    e.preventDefault();
                    alert('Silakan pilih minimal 1 riwayat pemeriksaan untuk di-print!');
                    return false;
                }
            });
        });
    </script>
    @endpush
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
    
    /* Breadcrumb Styling */
    .breadcrumb {
        padding: 0;
        background: transparent;
        font-size: 0.875rem;
    }
    
    .breadcrumb-item a {
        color: var(--mb-gray-500, #6b7280);
        transition: color 0.2s;
    }
    
    .breadcrumb-item a:hover {
        color: var(--mb-primary, #147d73);
    }
    
    .breadcrumb-item.active {
        color: var(--mb-gray-900, #111827);
        font-weight: 500;
    }
    
    /* Dark Mode Breadcrumb */
    [data-theme="dark"] .breadcrumb-item a {
        color: var(--mb-gray-400, #9ca3af);
    }
    
    [data-theme="dark"] .breadcrumb-item a:hover {
        color: #3b82f6;
    }
    
    [data-theme="dark"] .breadcrumb-item.active {
        color: #f1f5f9;
    }
    
    [data-theme="dark"] .breadcrumb-item + .breadcrumb-item::before {
        color: #64748b;
    }
</style>
@endpush
