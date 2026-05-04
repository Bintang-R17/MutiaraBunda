@extends('adminlte::page')

@section('title', 'Pilih Jenis Kunjungan')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Pilih Jenis Kunjungan</h1>
    </div>
@stop

@section('content')
<!-- Patient Info -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <div class="flex-grow-1">
                <h4 class="mb-1">{{ $patient->nama }}</h4>
                <p class="mb-0 text-muted">
                    ID #{{ $patient->id }} • 
                    {{ $patient->jenis_kelamin }} • 
                    {{ $patient->umur_lengkap }}
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Visit Type Selection -->
<div class="row">
    <!-- Ibu Hamil -->
    <div class="col-md-6 mb-3">
        <a href="{{ route('administrasi.kunjungan.create', ['patientId' => $patient->id, 'jenis' => 'hamil']) }}" 
           class="text-decoration-none">
            <div class="card shadow-sm h-100 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <x-heroicon name="heart" class="text-danger" style="width: 64px; height: 64px;"/>
                    </div>
                    <h4 class="card-title">Ibu Hamil</h4>
                    <p class="text-muted mb-0">
                        Pemeriksaan kehamilan, cek tensi, berat badan, dan tinggi fundus
                    </p>
                </div>
            </div>
        </a>
    </div>

    <!-- KB -->
    <div class="col-md-6 mb-3">
        <a href="{{ route('administrasi.kunjungan.create', ['patientId' => $patient->id, 'jenis' => 'kb']) }}" 
        class="text-decoration-none">
            <div class="card shadow-sm h-100 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <x-heroicon name="heart" class="text-warning" style="width: 64px; height: 64px;"/>
                    </div>
                    <h4 class="card-title">Keluarga Berencana (KB)</h4>
                    <p class="text-muted mb-0">
                        Pelayanan kontrasepsi dan pemantauan riwayat KB
                    </p>
                </div>
            </div>
        </a>
    </div>

    <!-- Anak -->
    <div class="col-md-6 mb-3">
        <a href="{{ route('administrasi.kunjungan.create', ['patientId' => $patient->id, 'jenis' => 'anak']) }}" 
           class="text-decoration-none">
            <div class="card shadow-sm h-100 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <x-heroicon name="user" class="text-primary" style="width: 64px; height: 64px;"/>
                    </div>
                    <h4 class="card-title">Pemeriksaan Anak</h4>
                    <p class="text-muted mb-0">
                        Pemantauan berat, tinggi badan, suhu, dan perkembangan anak
                    </p>
                </div>
            </div>
        </a>
    </div>

    <!-- Imunisasi -->
    <div class="col-md-6 mb-3">
        <a href="{{ route('administrasi.kunjungan.create', ['patientId' => $patient->id, 'jenis' => 'imunisasi']) }}" 
           class="text-decoration-none">
            <div class="card shadow-sm h-100 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <x-heroicon name="shield-check" class="text-success" style="width: 64px; height: 64px;"/>
                    </div>
                    <h4 class="card-title">Imunisasi</h4>
                    <p class="text-muted mb-0">
                        Vaksinasi sesuai jadwal imunisasi anak
                    </p>
                </div>
            </div>
        </a>
    </div>

    <!-- Umum -->
    <div class="col-md-6 mb-3">
        <a href="{{ route('administrasi.kunjungan.create', ['patientId' => $patient->id, 'jenis' => 'umum']) }}" 
           class="text-decoration-none">
            <div class="card shadow-sm h-100 hover-card">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <x-heroicon name="chat-bubble-left-right" class="text-info" style="width: 64px; height: 64px;"/>
                    </div>
                    <h4 class="card-title">Konsultasi Umum</h4>
                    <p class="text-muted mb-0">
                        Konsultasi cepat dan pemeriksaan umum
                    </p>
                </div>
            </div>
        </a>
    </div>
</div>

<div class="text-center mt-3">
    <a href="{{ route('administrasi.kunjungan.select-patient') }}" class="btn btn-secondary">
        <x-heroicon name="arrow-left" class="mr-1"/>
        Kembali
    </a>
</div>
@stop

@section('css')
<style>
.hover-card {
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
    border-color: var(--mb-primary, #147d73);
}
</style>
@stop
