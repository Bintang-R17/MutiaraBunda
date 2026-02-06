@extends('adminlte::page')

@section('title', isset($visit) ? 'Edit Kunjungan Imunisasi' : 'Kunjungan Imunisasi')

@section('content_header')
    <h1>{{ isset($visit) ? 'Edit' : 'Tambah' }} Kunjungan Imunisasi</h1>
@stop

@section('content')
<form action="{{ isset($visit) ? route('administrasi.kunjungan.update', $visit->id) : route('administrasi.kunjungan.store', $patient->id) }}" 
      method="POST">
    @csrf
    @if(isset($visit))
        @method('PUT')
    @endif
    
    <input type="hidden" name="jenis_kunjungan" value="imunisasi">

    <!-- Patient Info -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="mb-0">{{ $patient->nama ?? $visit->patient->nama }}</h5>
            <p class="text-muted mb-0">
                {{ $patient->jenis_kelamin ?? $visit->patient->jenis_kelamin }} • 
                {{ \Carbon\Carbon::parse($patient->tanggal_lahir ?? $visit->patient->tanggal_lahir)->age }} tahun
                ({{ \Carbon\Carbon::parse($patient->tanggal_lahir ?? $visit->patient->tanggal_lahir)->diffInMonths(now()) }} bulan)
            </p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Data Imunisasi -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Data Imunisasi</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jenis_imunisasi" class="form-label">Jenis Imunisasi <span class="text-danger">*</span></label>
                            <select class="form-control @error('jenis_imunisasi') is-invalid @enderror" 
                                    id="jenis_imunisasi" 
                                    name="jenis_imunisasi" required>
                                <option value="">-- Pilih Jenis --</option>
                                @if($jadwalImunisasi)
                                    @foreach($jadwalImunisasi as $nama => $detail)
                                        <option value="{{ $nama }}" 
                                                {{ old('jenis_imunisasi', $record->jenis_imunisasi ?? '') == $nama ? 'selected' : '' }}>
                                            {{ $nama }}
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                            @error('jenis_imunisasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="dosis_ke" class="form-label">Dosis Ke- <span class="text-danger">*</span></label>
                            <input type="number" 
                                   class="form-control @error('dosis_ke') is-invalid @enderror" 
                                   id="dosis_ke" 
                                   name="dosis_ke" 
                                   value="{{ old('dosis_ke', $record->dosis_ke ?? '1') }}"
                                   min="1" max="5" required>
                            @error('dosis_ke')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="lokasi_suntik" class="form-label">Lokasi Suntik</label>
                            <input type="text" 
                                   class="form-control @error('lokasi_suntik') is-invalid @enderror" 
                                   id="lokasi_suntik" 
                                   name="lokasi_suntik" 
                                   value="{{ old('lokasi_suntik', $record->lokasi_suntik ?? '') }}"
                                   placeholder="Contoh: Lengan kiri, Paha kanan">
                            @error('lokasi_suntik')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label for="catatan_reaksi" class="form-label">Catatan & Reaksi</label>
                            <textarea class="form-control @error('catatan_reaksi') is-invalid @enderror" 
                                      id="catatan_reaksi" 
                                      name="catatan_reaksi" 
                                      rows="4">{{ old('catatan_reaksi', $record->catatan_reaksi ?? '') }}</textarea>
                            @error('catatan_reaksi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Catat reaksi alergi atau efek samping jika ada</small>
                        </div>
                    </div>

                    <!-- Jadwal Imunisasi Reference -->
                    @if($jadwalImunisasi)
                    <div class="alert alert-info">
                        <h6 class="mb-2"><strong>Jadwal Imunisasi Standar:</strong></h6>
                        <ul class="mb-0 pl-3">
                            @foreach($jadwalImunisasi as $nama => $detail)
                            <li>
                                <strong>{{ $nama }}</strong>: {{ $detail['dosis'] }} dosis 
                                ({{ implode(', ', $detail['usia_bulan']) }} bulan)
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Informasi Kunjungan -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Informasi Kunjungan</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="waktu_datang" class="form-label">Waktu Datang <span class="text-danger">*</span></label>
                        <input type="datetime-local" 
                               class="form-control @error('waktu_datang') is-invalid @enderror" 
                               id="waktu_datang" 
                               name="waktu_datang" 
                               value="{{ old('waktu_datang', isset($visit) ? $visit->waktu_datang->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
                               required>
                        @error('waktu_datang')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
                        <input type="datetime-local" 
                               class="form-control @error('waktu_selesai') is-invalid @enderror" 
                               id="waktu_selesai" 
                               name="waktu_selesai" 
                               value="{{ old('waktu_selesai', isset($visit) && $visit->waktu_selesai ? $visit->waktu_selesai->format('Y-m-d\TH:i') : '') }}">
                        @error('waktu_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-control @error('status') is-invalid @enderror" 
                                id="status" 
                                name="status">
                            <option value="waiting" {{ old('status', $visit->status ?? 'waiting') == 'waiting' ? 'selected' : '' }}>Menunggu</option>
                            <option value="in_progress" {{ old('status', $visit->status ?? '') == 'in_progress' ? 'selected' : '' }}>Sedang Diperiksa</option>
                            <option value="completed" {{ old('status', $visit->status ?? '') == 'completed' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="catatan_singkat" class="form-label">Catatan Singkat</label>
                        <textarea class="form-control @error('catatan_singkat') is-invalid @enderror" 
                                  id="catatan_singkat" 
                                  name="catatan_singkat" 
                                  rows="3">{{ old('catatan_singkat', $visit->catatan_singkat ?? '') }}</textarea>
                        @error('catatan_singkat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-success btn-block">
                        <x-heroicon name="check" class="mr-1"/>
                        Simpan Kunjungan
                    </button>
                    <a href="{{ route('administrasi.kunjungan.select-type', $patient->id ?? $visit->patient_id) }}" 
                       class="btn btn-secondary btn-block mt-2">
                        <x-heroicon name="arrow-left" class="mr-1"/>
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@stop
