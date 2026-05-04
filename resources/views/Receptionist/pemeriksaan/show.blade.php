@extends('adminlte::page')

@section('title', 'Detail Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Detail Pemeriksaan</h1>
        <p class="text-muted mb-0 small">Informasi lengkap hasil pemeriksaan pasien</p>
    </div>
    <div class="btn-group">
        <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-sm border-0 btn-tonal-neutral">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        @if($pemeriksaan->status === 'pending')
        <a href="{{ route('administrasi.pemeriksaan.edit', $pemeriksaan->id_pemeriksaan) }}" class="btn btn-sm border-0 btn-tonal-primary">
            <i class="fas fa-edit"></i> Lengkapi Data
        </a>
        @endif
    </div>
</div>
@stop

@section('content')

{{-- INFO PASIEN --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon type="bold" name="user" class="w-5 h-5 inline-block text-gray-400" /> Informasi Pasien
        </h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Nama Pasien</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pemeriksaan->pasien->nama ?? '-' }}</p>
            </div>
            <div class="col-md-3 mb-3">
                <label class="text-muted small mb-1">Jenis Kelamin</label>
                <p class="mb-0">
                    @if($pemeriksaan->pasien)
                        <span class="badge" style="background-color: {{ $pemeriksaan->pasien->jenis_kelamin == 'L' ? 'var(--mb-primary-soft, #e6f4f2)' : 'var(--mb-danger-soft, #fef2f2)' }}; color: {{ $pemeriksaan->pasien->jenis_kelamin == 'L' ? 'var(--mb-primary, #147d73)' : 'var(--mb-danger, #ef4444)' }};">
                            {{ $pemeriksaan->pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </span>
                    @else
                        -
                    @endif
                </p>
            </div>
            <div class="col-md-3 mb-3">
                <label class="text-muted small mb-1">Usia</label>
                <p class="mb-0 font-weight-semibold text-gray-900">
                    @if($pemeriksaan->pasien)
                        {{ $pemeriksaan->pasien->umur_lengkap }}
                    @else
                        -
                    @endif
                </p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">No. Telepon</label>
                <p class="mb-0 font-weight-semibold text-gray-900">
                    <x-heroicon type="bold" name="phone" class="w-4 h-4 inline-block text-gray-400" /> {{ $pemeriksaan->pasien->no_telp ?? '-' }}
                </p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Alamat</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pemeriksaan->pasien->alamat ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>

{{-- VITAL SIGNS --}}
<div class="row mb-4">
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Tensi</span>
                    <x-heroicon type="bold" name="heart" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-0 font-weight-bold" style="font-size: 1.5rem; color: {{ !empty($pemeriksaan->tensi) ? 'var(--mb-gray-900, #111827)' : 'var(--mb-gray-400, #9ca3af)' }};">
                    {{ $pemeriksaan->tensi ?? 'N/A' }}
                </h2>
                <p class="text-muted small mb-0">mmHg</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Suhu</span>
                    <x-heroicon type="bold" name="fire" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-0 font-weight-bold" style="font-size: 1.5rem; color: {{ $pemeriksaan->suhu >= 38 ? 'var(--mb-danger, #ef4444)' : 'var(--mb-gray-900, #111827)' }};">
                    {{ $pemeriksaan->suhu ?? 'N/A' }}
                </h2>
                <p class="text-muted small mb-0">°C</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Tinggi</span>
                    <x-heroicon type="bold" name="arrow-trending-up" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-0 font-weight-bold" style="font-size: 1.5rem; color: {{ !empty($pemeriksaan->tinggi_badan) ? 'var(--mb-gray-900, #111827)' : 'var(--mb-gray-400, #9ca3af)' }};">
                    {{ $pemeriksaan->tinggi_badan ?? 'N/A' }}
                </h2>
                <p class="text-muted small mb-0">cm</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Berat</span>
                    <x-heroicon type="bold" name="scale" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-0 font-weight-bold" style="font-size: 1.5rem; color: {{ !empty($pemeriksaan->berat_badan) ? 'var(--mb-gray-900, #111827)' : 'var(--mb-gray-400, #9ca3af)' }};">
                    {{ $pemeriksaan->berat_badan ?? 'N/A' }}
                </h2>
                <p class="text-muted small mb-0">kg</p>
            </div>
        </div>
    </div>
</div>

{{-- DATA PEMERIKSAAN --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon type="bold" name="clipboard-document-list" class="w-5 h-5 inline-block text-gray-400" /> Data Pemeriksaan
        </h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Tanggal Pemeriksaan</label>
                <p class="mb-0 font-weight-semibold text-gray-900">
                    <x-heroicon type="bold" name="calendar" class="w-4 h-4 inline-block text-gray-400" />
                    {{ \Carbon\Carbon::parse($pemeriksaan->tanggal_periksa)->format('d F Y, H:i') }} WIB
                </p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Nama Pemeriksa</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pemeriksaan->nama_pemeriksa ?? '-' }}</p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Status Pemeriksaan</label>
                <p class="mb-0">
                    @if($pemeriksaan->status === 'completed')
                        <span class="badge" style="background-color: #d1fae5; color: #065f46; font-weight: 500; padding: 0.5rem 1rem;">
                            <i class="fas fa-check-circle"></i> Completed
                        </span>
                    @else
                        <span class="badge" style="background-color: var(--mb-gray-100, #f3f4f6); color: var(--mb-gray-700, #374151); font-weight: 500; padding: 0.5rem 1rem;">
                            <i class="fas fa-clock"></i> Pending
                        </span>
                    @endif
                </p>
            </div>
            <div class="col-md-6 mb-3">
                <label class="text-muted small mb-1">Total Biaya</label>
                <p class="mb-0 font-weight-bold" style="font-size: 1.25rem; color: var(--mb-primary, #147d73);">
                    Rp {{ number_format($pemeriksaan->total_harga ?? 0, 0, ',', '.') }}
                </p>
            </div>
            <div class="col-md-12 mb-3">
                <label class="text-muted small mb-1">Diagnosa</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pemeriksaan->diagnosa ?? '-' }}</p>
            </div>
            <div class="col-md-12 mb-3">
                <label class="text-muted small mb-1">Tindakan</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pemeriksaan->tindakan ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>

{{-- DATA KUNJUNGAN KHUSUS (IBU HAMIL / ANAK / IMUNISASI) --}}
@if($visit && $visitRecord)
    @if($visit->jenis_kunjungan === 'hamil')
        {{-- DATA KEHAMILAN --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-danger text-white">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon type="bold" name="heart" class="w-5 h-5 inline-block" /> Data Pemeriksaan Kehamilan (ANC)
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="text-muted small mb-1">Usia Kehamilan</label>
                        <p class="mb-0 font-weight-bold" style="font-size: 1.25rem;">
                            {{ $visitRecord->usia_kehamilan }} minggu
                        </p>
                        <small class="text-muted">Trimester {{ $visitRecord->trimester }}</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="text-muted small mb-1">Tekanan Darah</label>
                        <p class="mb-0 font-weight-bold" style="font-size: 1.25rem;">
                            {{ $visitRecord->tekanan_darah }}
                        </p>
                        <small class="text-muted">mmHg</small>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="text-muted small mb-1">Berat Badan Ibu</label>
                        <p class="mb-0 font-weight-bold" style="font-size: 1.25rem;">
                            {{ $visitRecord->berat_badan }} kg
                        </p>
                    </div>
                    @if($visitRecord->tinggi_fundus)
                    <div class="col-md-3 mb-3">
                        <label class="text-muted small mb-1">Tinggi Fundus</label>
                        <p class="mb-0 font-weight-bold" style="font-size: 1.25rem;">
                            {{ $visitRecord->tinggi_fundus }} cm
                        </p>
                    </div>
                    @endif
                </div>

                @if($visitRecord->keluhan_utama)
                <div class="mb-3">
                    <label class="text-muted small mb-1">Keluhan Ibu Hamil</label>
                    <p class="mb-0 bg-light p-3 rounded">{{ $visitRecord->keluhan_utama }}</p>
                </div>
                @endif

                <div class="mb-0">
                    <label class="text-muted small mb-1">Tindakan & Saran</label>
                    <p class="mb-0 bg-light p-3 rounded">{{ $visitRecord->tindakan_saran }}</p>
                </div>
            </div>
        </div>

    @elseif($visit->jenis_kunjungan === 'anak')
        {{-- DATA PEMERIKSAAN ANAK --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-theme-primary text-white">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon type="bold" name="user" class="w-5 h-5 inline-block" /> Data Pemeriksaan Anak
                </h3>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <strong>Umur Anak:</strong> {{ $visitRecord->umur_tahun }} tahun 
                    ({{ $visitRecord->umur_bulan }} bulan)
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="text-muted small mb-1">Berat Badan</label>
                        <p class="mb-0 font-weight-bold" style="font-size: 1.25rem;">
                            {{ $visitRecord->berat_badan }} kg
                        </p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="text-muted small mb-1">Tinggi Badan</label>
                        <p class="mb-0 font-weight-bold" style="font-size: 1.25rem;">
                            {{ $visitRecord->tinggi_badan }} cm
                        </p>
                    </div>
                    @if($visitRecord->suhu_tubuh)
                    <div class="col-md-4 mb-3">
                        <label class="text-muted small mb-1">Suhu Tubuh</label>
                        <p class="mb-0 font-weight-bold" style="font-size: 1.25rem; color: {{ $visitRecord->isDemam() ? 'var(--mb-danger, #ef4444)' : 'var(--mb-gray-900, #111827)' }};">
                            {{ $visitRecord->suhu_tubuh }}°C
                            @if($visitRecord->isDemam())
                                <span class="badge badge-warning">Demam</span>
                            @endif
                        </p>
                    </div>
                    @endif
                </div>

                @if($visitRecord->keluhan)
                <div class="mb-3">
                    <label class="text-muted small mb-1">Keluhan</label>
                    <p class="mb-0 bg-light p-3 rounded">{{ $visitRecord->keluhan }}</p>
                </div>
                @endif

                <div class="mb-0">
                    <label class="text-muted small mb-1">Tindakan & Edukasi</label>
                    <p class="mb-0 bg-light p-3 rounded">{{ $visitRecord->tindakan_edukasi }}</p>
                </div>
            </div>
        </div>

    @elseif($visit->jenis_kunjungan === 'imunisasi')
        {{-- DATA IMUNISASI --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-success text-white">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon type="bold" name="shield-check" class="w-5 h-5 inline-block" /> Data Imunisasi
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small mb-1">Jenis Imunisasi</label>
                        <p class="mb-0 font-weight-bold" style="font-size: 1.25rem;">
                            {{ $visitRecord->jenis_imunisasi }}
                        </p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small mb-1">Dosis</label>
                        <p class="mb-0 font-weight-bold" style="font-size: 1.25rem;">
                            Dosis ke-{{ $visitRecord->dosis_ke }}
                        </p>
                    </div>
                </div>

                @if($visitRecord->lokasi_suntik)
                <div class="mb-3">
                    <label class="text-muted small mb-1">Lokasi Suntik</label>
                    <p class="mb-0 bg-light p-3 rounded">{{ $visitRecord->lokasi_suntik }}</p>
                </div>
                @endif

                @if($visitRecord->catatan_reaksi)
                <div class="mb-0">
                    <label class="text-muted small mb-1">Catatan & Reaksi</label>
                    <p class="mb-0 bg-light p-3 rounded">{{ $visitRecord->catatan_reaksi }}</p>
                </div>
                @endif
            </div>
        </div>
    @endif
@endif

{{-- OBAT YANG DIBERIKAN --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon type="bold" name="beaker" class="w-5 h-5 inline-block text-gray-400" /> Obat yang Diberikan
        </h3>
    </div>
    <div class="card-body p-0">
        @if($pemeriksaan->obatPemeriksaan && $pemeriksaan->obatPemeriksaan->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th width="50">#</th>
                            <th>Nama Obat</th>
                            <th width="120">Jumlah</th>
                            <th width="150">Harga Satuan</th>
                            <th width="150">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pemeriksaan->obatPemeriksaan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $item->obat->nama ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $item->obat->kategori ?? '' }}</small>
                            </td>
                            <td>{{ $item->jumlah ?? 0 }}</td>
                            <td>Rp {{ number_format($item->obat->harga ?? 0, 0, ',', '.') }}</td>
                            <td class="font-weight-semibold">Rp {{ number_format(($item->jumlah ?? 0) * ($item->obat->harga ?? 0), 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center text-muted py-5">
                <x-heroicon type="bold" name="beaker" class="w-12 h-12 inline-block mb-2 text-gray-400" />
                <p class="mb-0">Tidak ada obat yang diberikan</p>
            </div>
        @endif
    </div>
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

    .btn-tonal-neutral,
    .btn-tonal-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
        border: 0 !important;
        transition: background-color .15s ease, color .15s ease, transform .08s ease;
    }

    .btn-tonal-neutral {
        background-color: rgba(107, 114, 128, 0.12);
        color: #4b5563;
    }

    .btn-tonal-neutral:hover,
    .btn-tonal-neutral:focus {
        background-color: rgba(107, 114, 128, 0.18);
        color: #374151;
    }

    .btn-tonal-primary {
        background-color: rgba(20, 125, 115, 0.12);
        color: #147d73;
    }

    .btn-tonal-primary:hover,
    .btn-tonal-primary:focus {
        background-color: rgba(20, 125, 115, 0.18);
        color: #0f665e;
    }

    .btn-tonal-neutral:active,
    .btn-tonal-primary:active {
        transform: translateY(1px);
    }
</style>
@endpush
