@extends('adminlte::page')

@section('title', isset($visit) ? 'Edit Kunjungan Tumbuh Kembang Anak' : 'Kunjungan Tumbuh Kembang Anak')

@section('content_header')
    <h1>{{ isset($visit) ? 'Edit' : 'Tambah' }} Kunjungan Tumbuh Kembang Anak</h1>
@stop

@section('content')
<form action="{{ isset($visit) ? route('administrasi.kunjungan.update', $visit->id) : route('administrasi.kunjungan.store', $patient->id) }}" 
      method="POST">
    @csrf
    @if(isset($visit))
        @method('PUT')
    @endif
    
    <input type="hidden" name="jenis_kunjungan" value="anak">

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
            <!-- Data Anak -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h3 class="card-title">Data Tumbuh Kembang</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="berat_badan" class="form-label">Berat Badan (kg) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   class="form-control @error('berat_badan') is-invalid @enderror" 
                                   id="berat_badan" 
                                   name="berat_badan" 
                                   value="{{ old('berat_badan', $record->berat_badan ?? '') }}"
                                   step="0.01" min="0" required>
                            @error('berat_badan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="tinggi_badan" class="form-label">Tinggi Badan (cm) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   class="form-control @error('tinggi_badan') is-invalid @enderror" 
                                   id="tinggi_badan" 
                                   name="tinggi_badan" 
                                   value="{{ old('tinggi_badan', $record->tinggi_badan ?? '') }}"
                                   step="0.01" min="0" required>
                            @error('tinggi_badan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="suhu_tubuh" class="form-label">Suhu Tubuh (°C)</label>
                            <input type="number" 
                                   class="form-control @error('suhu_tubuh') is-invalid @enderror" 
                                   id="suhu_tubuh" 
                                   name="suhu_tubuh" 
                                   value="{{ old('suhu_tubuh', $record->suhu_tubuh ?? '') }}"
                                   step="0.1" min="30" max="45">
                            @error('suhu_tubuh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Normal: 36.5°C - 37.2°C</small>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="keluhan" class="form-label">Keluhan</label>
                            <textarea class="form-control @error('keluhan') is-invalid @enderror" 
                                      id="keluhan" 
                                      name="keluhan" 
                                      rows="3">{{ old('keluhan', $record->keluhan ?? '') }}</textarea>
                            @error('keluhan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label for="tindakan_edukasi" class="form-label">Tindakan & Edukasi <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('tindakan_edukasi') is-invalid @enderror" 
                                      id="tindakan_edukasi" 
                                      name="tindakan_edukasi" 
                                      rows="4" required>{{ old('tindakan_edukasi', $record->tindakan_edukasi ?? '') }}</textarea>
                            @error('tindakan_edukasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Tindakan yang dilakukan dan edukasi untuk orang tua</small>
                        </div>
                    </div>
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
