@extends('adminlte::page')

@section('title', 'Riwayat Pemeriksaan - ' . $pasien->nama)

@section('content_header')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent px-0 mb-0">
        <li class="breadcrumb-item">
            <a href="{{ route('administrasi.pasien.index') }}">Data Pasien</a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('administrasi.pasien.show', $pasien->id) }}">{{ $pasien->nama }}</a>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Riwayat Pemeriksaan</li>
    </ol>
</nav>
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h1 class="h3 mb-1 font-weight-bold">Riwayat Pemeriksaan</h1>
        <p class="text-muted mb-0 small">
            {{ $pasien->nama }} &middot; ID #{{ $pasien->id }} &middot;
            {{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }} &middot;
            {{ $pasien->umur_lengkap }}
        </p>
    </div>
    <a href="{{ route('administrasi.pasien.show', $pasien->id) }}" class="btn btn-flat btn-flat-neutral btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali ke Detail Pasien
    </a>
</div>
@stop

@section('content')
    @php
        $jenisLabels = [
            'hamil' => 'Ibu Hamil',
            'anak' => 'Anak',
            'imunisasi' => 'Imunisasi',
            'umum' => 'Umum',
            'kb' => 'KB',
        ];
        $jenisColors = [
            'hamil' => '#dc3545',
            'anak' => '#147d73',
            'imunisasi' => '#28a745',
            'umum' => '#6c757d',
            'kb' => '#17a2b8',
        ];
    @endphp

    {{-- RINGKASAN --}}
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted small mb-2" style="font-size: 11px; letter-spacing: .5px;">Total Kunjungan</div>
                    <h2 class="mb-0 font-weight-bold">{{ $ringkasan['total'] }}</h2>
                    <small class="text-muted">Pemeriksaan</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted small mb-2" style="font-size: 11px; letter-spacing: .5px;">Selesai</div>
                    <h2 class="mb-0 font-weight-bold text-success">{{ $ringkasan['selesai'] }}</h2>
                    <small class="text-muted">Completed</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted small mb-2" style="font-size: 11px; letter-spacing: .5px;">Pending</div>
                    <h2 class="mb-0 font-weight-bold text-warning">{{ $ringkasan['pending'] }}</h2>
                    <small class="text-muted">Belum lengkap</small>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-uppercase text-muted small mb-2" style="font-size: 11px; letter-spacing: .5px;">Total Biaya</div>
                    <h2 class="mb-0 font-weight-bold" style="font-size: 1.35rem; color: #147d73;">
                        Rp {{ number_format($ringkasan['total_biaya'], 0, ',', '.') }}
                    </h2>
                    <small class="text-muted">Akumulasi</small>
                </div>
            </div>
        </div>
    </div>

    {{-- DAFTAR RIWAYAT --}}
    @forelse($riwayat as $index => $item)
        @php
            $visit = $item->visit;
            $jenis = $visit->jenis_kunjungan ?? null;
            $jenisLabel = $jenisLabels[$jenis] ?? 'Pemeriksaan';
            $jenisColor = $jenisColors[$jenis] ?? '#6c757d';
            $tanggal = $item->tanggal_periksa ? \Carbon\Carbon::parse($item->tanggal_periksa) : null;
            $collapseId = 'riwayat-' . $item->id;
            $isOpen = $index === 0;
        @endphp

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white" style="cursor: pointer;" data-toggle="collapse" data-target="#{{ $collapseId }}" aria-expanded="{{ $isOpen ? 'true' : 'false' }}">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div class="d-flex align-items-center flex-wrap">
                        <span class="badge mr-2" style="background-color: {{ $jenisColor }}; color: #fff; font-size: 12px; padding: .45rem .7rem;">
                            {{ $jenisLabel }}
                        </span>
                        <strong class="mr-3">
                            {{ $tanggal ? $tanggal->format('d/m/Y') : '-' }}
                            <span class="text-muted font-weight-normal small">{{ $tanggal ? $tanggal->format('H:i') : '' }}</span>
                        </strong>
                        <span class="text-muted small mr-3">
                            <i class="fas fa-user-md"></i> {{ $item->nama_pemeriksa ?: '-' }}
                        </span>
                        @if($item->status === 'completed')
                            <span class="badge badge-success"><i class="fas fa-check-circle"></i> Completed</span>
                        @else
                            <span class="badge badge-secondary"><i class="fas fa-clock"></i> Pending</span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center mt-2 mt-md-0">
                        <span class="font-weight-bold mr-3" style="color: #147d73;">
                            Rp {{ number_format($item->total_harga ?? 0, 0, ',', '.') }}
                        </span>
                        <i class="fas fa-chevron-{{ $isOpen ? 'up' : 'down' }} text-muted"></i>
                    </div>
                </div>
            </div>
            <div id="{{ $collapseId }}" class="collapse {{ $isOpen ? 'show' : '' }}">
                <div class="card-body">
                    @include('Receptionist.pemeriksaan.partials.detail', [
                        'pemeriksaan' => $item,
                        'visit' => $visit,
                    ])

                    <div class="mt-3 pt-3 border-top d-flex flex-wrap">
                        <a href="{{ route('administrasi.pemeriksaan.show', $item->id_pemeriksaan) }}" class="btn btn-flat btn-flat-primary btn-sm mr-2 mb-2">
                            <i class="fas fa-eye"></i> Detail Pemeriksaan
                        </a>
                        <a href="{{ route('administrasi.pemeriksaan.print', $item->id_pemeriksaan) }}" target="_blank" class="btn btn-flat btn-flat-blue btn-sm mr-2 mb-2">
                            <i class="fas fa-print"></i> Print
                        </a>
                        @if($item->status === 'pending')
                            <a href="{{ route('administrasi.pemeriksaan.edit', $item->id_pemeriksaan) }}" class="btn btn-flat btn-flat-amber btn-sm mb-2">
                                <i class="fas fa-edit"></i> Lengkapi Data
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center text-muted py-5">
                <i class="fas fa-clipboard-list fa-3x mb-3 text-gray-400"></i>
                <p class="mb-0">Belum ada riwayat pemeriksaan untuk pasien ini.</p>
            </div>
        </div>
    @endforelse

    @if($riwayat->hasPages())
        <div class="d-flex justify-content-center">
            {{ $riwayat->links() }}
        </div>
    @endif
@stop
