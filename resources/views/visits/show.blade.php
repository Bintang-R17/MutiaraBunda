@extends('adminlte::page')

@section('title', 'Detail Kunjungan')

@section('content_header')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb bg-transparent p-0 mb-0">
            <li class="breadcrumb-item"><a href="{{ route('administrasi.kunjungan.index') }}">Data Kunjungan</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail</li>
        </ol>
    </nav>
    <h1 class="m-0">Detail Kunjungan {{ ucfirst($visit->jenis_kunjungan) }}</h1>
    <p class="text-muted mb-0">
        @php
            $badges = [
                'hamil' => ['text' => 'Ibu Hamil', 'color' => 'danger'],
                'anak' => ['text' => 'Tumbuh Kembang Anak', 'color' => 'primary'],
                'imunisasi' => ['text' => 'Imunisasi', 'color' => 'success'],
                'umum' => ['text' => 'Konsultasi Umum', 'color' => 'info'],
            ];
            $badge = $badges[$visit->jenis_kunjungan] ?? ['text' => 'Umum', 'color' => 'secondary'];
        @endphp
        <span class="badge badge-{{ $badge['color'] }}">{{ $badge['text'] }}</span> •
        {{ $visit->waktu_datang->format('d F Y, H:i') }} •
        @if($visit->status === 'completed')
            <span class="badge badge-success">Selesai</span>
        @elseif($visit->status === 'in_progress')
            <span class="badge badge-warning">Sedang Diperiksa</span>
        @else
            <span class="badge badge-secondary">Menunggu</span>
        @endif
    </p>
@stop

@section('content')
<!-- Alerts -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

<!-- Patient Info Card -->
<div class="card shadow-sm mb-3">
    <div class="card-header">
        <h3 class="card-title">Informasi Pasien</h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td width="140"><strong>Nama</strong></td>
                        <td>: <a href="{{ route('administrasi.pasien.show', $visit->patient_id) }}">{{ $visit->patient->nama }}</a></td>
                    </tr>
                    <tr>
                        <td><strong>ID Pasien</strong></td>
                        <td>: #{{ $visit->patient_id }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Kelamin</strong></td>
                        <td>: 
                            <span class="badge badge-{{ $visit->patient->jenis_kelamin === 'Laki-laki' ? 'primary' : 'danger' }}">
                                {{ $visit->patient->jenis_kelamin }}
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td width="140"><strong>Umur</strong></td>
                        <td>: {{ \Carbon\Carbon::parse($visit->patient->tanggal_lahir)->age }} tahun</td>
                    </tr>
                    <tr>
                        <td><strong>No. Telepon</strong></td>
                        <td>: {{ $visit->patient->no_telp }}</td>
                    </tr>
                    <tr>
                        <td><strong>Alamat</strong></td>
                        <td>: {{ $visit->patient->alamat }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Visit Info & Specific Record -->
<div class="row">
    <div class="col-md-4">
        <!-- Visit Information -->
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h3 class="card-title">Informasi Kunjungan</h3>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr>
                        <td width="110"><strong>Waktu Datang</strong></td>
                        <td>: {{ $visit->waktu_datang->format('d M Y, H:i') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Waktu Selesai</strong></td>
                        <td>: {{ $visit->waktu_selesai ? $visit->waktu_selesai->format('--d M Y, H:i') : '-' }}</td>
                    </tr>
                    @if($visit->waktu_selesai)
                    <tr>
                        <td><strong>Durasi</strong></td>
                        <td>: {{ $visit->duration }} menit</td>
                    </tr>
                    @endif
                    <tr>
                        <td><strong>Bidan</strong></td>
                        <td>: {{ $visit->bidan->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status</strong></td>
                        <td>:
                            @if($visit->status === 'completed')
                                <span class="badge badge-success">Selesai</span>
                            @elseif($visit->status === 'in_progress')
                                <span class="badge badge-warning">Sedang Diperiksa</span>
                            @else
                                <span class="badge badge-secondary">Menunggu</span>
                            @endif
                        </td>
                    </tr>
                </table>

                @if($visit->catatan_singkat)
                <div class="mt-3">
                    <strong>Catatan:</strong>
                    <p class="mb-0 text-muted">{{ $visit->catatan_singkat }}</p>
                </div>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('administrasi.kunjungan.edit', $visit->id) }}" class="btn btn-primary btn-block">
                    <x-heroicon name="pencil" class="mr-1"/>
                    Edit
                </a>
                <form action="{{ route('administrasi.kunjungan.destroy', $visit->id) }}" method="POST" class="mt-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-link text-danger btn-block" 
                            onclick="return confirm('Yakin ingin menghapus kunjungan ini?')">
                        <x-heroicon name="trash" class="mr-1"/>
                        Hapus Kunjungan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        @if($visit->jenis_kunjungan === 'hamil' && $record)
            <!-- Pregnancy Record -->
            <div class="card shadow-sm">
                <div class="card-header bg-danger text-white">
                    <h3 class="card-title">Data Pemeriksaan Kehamilan</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-danger"><x-heroicon name="calendar"/></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Usia Kehamilan</span>
                                    <span class="info-box-number">{{ $record->usia_kehamilan }} minggu</span>
                                    <small>Trimester {{ $record->trimester }}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-danger"><x-heroicon name="heart"/></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Tekanan Darah</span>
                                    <span class="info-box-number">{{ $record->tekanan_darah }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-danger"><x-heroicon name="scale"/></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Berat Badan</span>
                                    <span class="info-box-number">{{ $record->berat_badan }} kg</span>
                                </div>
                            </div>
                        </div>
                        @if($record->tinggi_fundus)
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-danger"><x-heroicon name="arrow-trending-up"/></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Tinggi Fundus</span>
                                    <span class="info-box-number">{{ $record->tinggi_fundus }} cm</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    @if($record->keluhan_utama)
                    <div class="mb-3">
                        <h6><strong>Keluhan Utama:</strong></h6>
                        <p class="bg-light p-3 rounded">{{ $record->keluhan_utama }}</p>
                    </div>
                    @endif

                    <div class="mb-0">
                        <h6><strong>Tindakan & Saran:</strong></h6>
                        <p class="bg-light p-3 rounded mb-0">{{ $record->tindakan_saran }}</p>
                    </div>
                </div>
            </div>

        @elseif($visit->jenis_kunjungan === 'anak' && $record)
            <!-- Child Record -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Data Tumbuh Kembang Anak</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-primary"><x-heroicon name="scale"/></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Berat Badan</span>
                                    <span class="info-box-number">{{ $record->berat_badan }} kg</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-primary"><x-heroicon name="arrow-trending-up"/></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Tinggi Badan</span>
                                    <span class="info-box-number">{{ $record->tinggi_badan }} cm</span>
                                </div>
                            </div>
                        </div>
                        @if($record->suhu_tubuh)
                        <div class="col-md-4">
                            <div class="info-box bg-light">
                                <span class="info-box-icon {{ $record->isDemam() ? 'bg-warning' : 'bg-primary' }}">
                                    <x-heroicon name="fire"/>
                                </span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Suhu Tubuh</span>
                                    <span class="info-box-number">{{ $record->suhu_tubuh }}°C</span>
                                    @if($record->isDemam())
                                        <small class="text-warning"><strong>Demam</strong></small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>

                    <div class="alert alert-info">
                        <strong>Umur Anak:</strong> {{ $record->umur_tahun }} tahun ({{ $record->umur_bulan }} bulan)
                    </div>

                    @if($record->keluhan)
                    <div class="mb-3">
                        <h6><strong>Keluhan:</strong></h6>
                        <p class="bg-light p-3 rounded">{{ $record->keluhan }}</p>
                    </div>
                    @endif

                    <div class="mb-0">
                        <h6><strong>Tindakan & Edukasi:</strong></h6>
                        <p class="bg-light p-3 rounded mb-0">{{ $record->tindakan_edukasi }}</p>
                    </div>
                </div>
            </div>

        @elseif($visit->jenis_kunjungan === 'imunisasi' && $record)
            <!-- Immunization Record -->
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h3 class="card-title">Data Imunisasi</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-success"><x-heroicon name="shield-check"/></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Jenis Imunisasi</span>
                                    <span class="info-box-number">{{ $record->jenis_imunisasi }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box bg-light">
                                <span class="info-box-icon bg-success"><x-heroicon name="hashtag"/></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Dosis</span>
                                    <span class="info-box-number">Dosis ke-{{ $record->dosis_ke }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($record->lokasi_suntik)
                    <div class="mb-3">
                        <h6><strong>Lokasi Suntik:</strong></h6>
                        <p class="bg-light p-3 rounded">{{ $record->lokasi_suntik }}</p>
                    </div>
                    @endif

                    @if($record->catatan_reaksi)
                    <div class="mb-0">
                        <h6><strong>Catatan & Reaksi:</strong></h6>
                        <p class="bg-light p-3 rounded mb-0">{{ $record->catatan_reaksi }}</p>
                    </div>
                    @endif
                </div>
            </div>

        @elseif($visit->jenis_kunjungan === 'umum' && $record)
            <!-- General Record -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">Data Konsultasi Umum</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6><strong>Keluhan:</strong></h6>
                        <p class="bg-light p-3 rounded">{{ $record->keluhan }}</p>
                    </div>

                    @if($record->pemeriksaan_singkat)
                    <div class="mb-3">
                        <h6><strong>Pemeriksaan Singkat:</strong></h6>
                        <p class="bg-light p-3 rounded">{{ $record->pemeriksaan_singkat }}</p>
                    </div>
                    @endif

                    <div class="mb-3">
                        <h6><strong>Tindakan:</strong></h6>
                        <p class="bg-light p-3 rounded">{{ $record->tindakan }}</p>
                    </div>

                    @if($record->saran)
                    <div class="mb-0">
                        <h6><strong>Saran:</strong></h6>
                        <p class="bg-light p-3 rounded mb-0">{{ $record->saran }}</p>
                    </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@stop
