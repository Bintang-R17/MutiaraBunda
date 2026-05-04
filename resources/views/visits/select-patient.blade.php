@extends('adminlte::page')

@section('title', 'Pilih Pasien - Kunjungan Baru')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Kunjungan Baru</h1>
    </div>
@stop

@section('content')
<!-- Search Form -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('administrasi.kunjungan.select-patient') }}" method="GET" class="form-inline">
            <div class="input-group w-100">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Cari nama pasien, alamat, atau no. telepon..."
                       value="{{ $search ?? '' }}">
                <div class="input-group-append">
                    <button type="submit" class="btn btn-primary">
                        <x-heroicon name="magnifying-glass" class="mr-1"/>
                        Cari
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Patients List -->
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">Pilih Pasien</h3>
    </div>
    <div class="card-body p-0">
        @if($patients->count() > 0)
            <div class="list-group list-group-flush">
                @foreach($patients as $patient)
                <a href="{{ route('administrasi.kunjungan.select-type', $patient->id) }}" 
                   class="list-group-item list-group-item-action">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">{{ $patient->nama }}</h5>
                            <p class="mb-0 text-muted small">
                                <x-heroicon name="identification-card" class="mr-1"/>
                                ID #{{ $patient->id }} •
                                <x-heroicon name="phone" class="mr-1"/>
                                {{ $patient->no_telp }} •
                                <x-heroicon name="cake" class="mr-1"/>
                                {{ \Carbon\Carbon::parse($patient->tanggal_lahir)->age }} tahun
                            </p>
                        </div>
                        <div>
                            <span class="badge badge-{{ $patient->jenis_kelamin === 'Laki-laki' ? 'primary' : 'danger' }}">
                                {{ $patient->jenis_kelamin }}
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <x-heroicon name="user-group" class="text-muted mb-3" style="width: 64px; height: 64px;"/>
                <p class="text-muted">
                    @if($search)
                        Tidak ada pasien ditemukan dengan kata kunci "{{ $search }}"
                    @else
                        Belum ada data pasien
                    @endif
                </p>
            </div>
        @endif
    </div>
    @if($patients->hasPages())
    <div class="card-footer">
        {{ $patients->links('vendor.pagination.compact-four') }}
    </div>
    @endif
</div>
@stop
