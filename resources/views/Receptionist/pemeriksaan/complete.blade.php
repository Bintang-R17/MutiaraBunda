@extends('adminlte::page')

@section('title', 'Lengkapi Data Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Lengkapi Data Pemeriksaan</h1>
        <p class="text-muted mb-2 small">Lengkapi data klinis dan resep sebelum status pemeriksaan menjadi selesai</p>

        <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="status-pill status-pending">Status: {{ strtoupper($pemeriksaan->status ?? 'pending') }}</span>
            <span class="status-pill status-id">ID: {{ $pemeriksaan->id_pemeriksaan }}</span>
        </div>
    </div>

    <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-sm border-0 btn-tonal-neutral">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="workflow-steps mb-4">
    <div class="step-item is-done">1. Registrasi</div>
    <div class="step-item is-active">2. Lengkapi Medis</div>
    <div class="step-item">3. Selesai</div>
</div>
@stop

@section('content')
@php
    $existingObat = old('obat');

    if ($existingObat === null) {
        $existingObat = $pemeriksaan->obatPemeriksaan->map(function ($item) {
            return [
                'id_obat' => $item->id_obat,
                'jumlah' => $item->jumlah,
            ];
        })->toArray();
    }

    if (empty($existingObat)) {
        $existingObat = [['id_obat' => '', 'jumlah' => 1]];
    }

    $jenisVisit = $visit->jenis_kunjungan ?? $pemeriksaan->jenis_kunjungan ?? 'umum';

    $existingVaccines = old('vaccines');

    if ($existingVaccines === null) {
        $existingVaccines = ($visit?->immunizationRecords ?? collect())->map(function ($item) {
            return [
                'id' => $item->id,
                'jenis_imunisasi' => $item->jenis_imunisasi,
                'dosis_ke' => $item->dosis_ke,
                'lokasi_suntik' => $item->lokasi_suntik,
                'catatan_reaksi' => $item->catatan_reaksi,
            ];
        })->toArray();
    }

    if ($jenisVisit === 'imunisasi' && empty($existingVaccines)) {
        $existingVaccines = [[
            'id' => '',
            'jenis_imunisasi' => '',
            'dosis_ke' => 1,
            'lokasi_suntik' => '',
            'catatan_reaksi' => '',
        ]];
    }
@endphp

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Terdapat kesalahan:</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
@endif

<form action="{{ route('administrasi.pemeriksaan.updateComplete', $pemeriksaan->id_pemeriksaan) }}" method="POST" id="complete-form">
    @csrf
    @method('PUT')

<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon type="bold" name="user" class="w-5 h-5 inline-block text-gray-400" /> Ringkasan Pasien
                </h3>
            </div>

            <div class="card-body">
                <div class="summary-grid mb-3">
                    <div>
                        <label>Nama Pasien</label>
                        <p>{{ $pemeriksaan->pasien->nama ?? '-' }}</p>
                    </div>
                    <div>
                        <label>Usia</label>
                        <p>{{ $pemeriksaan->pasien->umur_lengkap ?? '-' }}</p>
                    </div>
                    <div>
                        <label>Jenis Kunjungan</label>
                        <p>
                            @if($jenisVisit === 'hamil')
                                <span class="badge badge-soft-danger">IBU HAMIL</span>
                            @elseif($jenisVisit === 'anak')
                                <span class="badge badge-soft-warning">PEMERIKSAAN ANAK</span>
                            @elseif($jenisVisit === 'kb')
                                <span class="badge badge-soft-info">KB</span>
                            @elseif($jenisVisit === 'imunisasi')
                                <span class="badge badge-soft-success">IMUNISASI</span>
                            @else
                                <span class="badge badge-soft-primary">UMUM</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <label>Pemeriksa</label>
                        <p>{{ $pemeriksaan->nama_pemeriksa ?? '-' }}</p>
                    </div>
                    <div>
                        <label>Tanggal Pemeriksaan</label>
                        <p>{{ \Carbon\Carbon::parse($pemeriksaan->tanggal_periksa)->format('d F Y, H:i') }} WIB</p>
                    </div>
                </div>

                <div class="vital-grid">
                    <div class="vital-item">
                        <small>Tensi</small>
                        <strong>{{ $pemeriksaan->tensi ?? '-' }}</strong>
                        <span class="metric-unit">mmHg</span>
                    </div>
                    <div class="vital-item">
                        <small>Suhu</small>
                        <strong class="{{ $pemeriksaan->suhu >= 38 ? 'text-danger' : '' }}">{{ $pemeriksaan->suhu ?? '-' }}</strong>
                        <span class="metric-unit">°C</span>
                    </div>
                    <div class="vital-item">
                        <small>Tinggi</small>
                        <strong>{{ $pemeriksaan->tinggi_badan ?? '-' }}</strong>
                        <span class="metric-unit">cm</span>
                    </div>
                    <div class="vital-item">
                        <small>Berat</small>
                        <strong>{{ $pemeriksaan->berat_badan ?? '-' }}</strong>
                        <span class="metric-unit">kg</span>
                    </div>
                </div>
            </div>
        </div>

        @if($jenisVisit === 'hamil' && $visit->pregnancyRecord)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom">
                    <h3 class="card-title font-weight-semibold mb-0">
                        <x-heroicon type="bold" name="heart" class="w-5 h-5 inline-block text-gray-400" /> Ringkasan ANC Tersimpan
                    </h3>
                </div>
                <div class="card-body">
                    <div class="summary-grid">
                        <div>
                            <label>Kunjungan Ke</label>
                            <p>{{ $visit->pregnancyRecord->kunjungan_ke ?? '-' }}</p>
                        </div>
                        <div>
                            <label>GPA</label>
                            <p>{{ $visit->pregnancyRecord->gpa ?? '-' }}</p>
                        </div>
                        <div>
                            <label>HPHT</label>
                            <p>{{ $visit->pregnancyRecord->hpht ? \Carbon\Carbon::parse($visit->pregnancyRecord->hpht)->format('d/m/Y') : '-' }}</p>
                        </div>
                        <div>
                            <label>HPL</label>
                            <p>{{ $visit->pregnancyRecord->hpl ? \Carbon\Carbon::parse($visit->pregnancyRecord->hpl)->format('d/m/Y') : '-' }}</p>
                        </div>
                        <div>
                            <label>Usia Kehamilan</label>
                            <p>{{ $visit->pregnancyRecord->usia_kehamilan ?? '-' }} minggu</p>
                        </div>
                        <div>
                            <label>LILA</label>
                            <p>{{ $visit->pregnancyRecord->lila ?? '-' }} cm</p>
                        </div>
                        <div>
                            <label>Status Gizi</label>
                            <p>
                                @if($visit->pregnancyRecord->lila && $visit->pregnancyRecord->lila < 23.5)
                                    <span class="badge badge-soft-danger">KEK</span>
                                @else
                                    <span class="badge badge-soft-success">Normal</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            @if($ancHistory->isNotEmpty())
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                        <h3 class="card-title font-weight-semibold mb-0">Riwayat ANC (10 Terakhir)</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Kunjungan</th>
                                        <th>Usia</th>
                                        <th>TFU</th>
                                        <th>DJJ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($ancHistory as $history)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($history->waktu_datang)->format('d/m/Y') }}</td>
                                            <td>{{ $history->kunjungan_ke ?? '-' }}</td>
                                            <td>{{ $history->usia_kehamilan ?? '-' }}</td>
                                            <td>{{ $history->tinggi_fundus ?? '-' }}</td>
                                            <td>{{ $history->djj ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon type="bold" name="currency-dollar" class="w-5 h-5 inline-block text-gray-400" /> Total Biaya
                </h3>
            </div>
            <div class="card-body">
                <div class="form-group mb-0">
                    <label for="total_harga" class="text-muted small mb-2">Total Biaya Pemeriksaan <span class="text-danger">*</span></label>
                    <div class="input-group input-group-lg">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input
                            type="number"
                            name="total_harga"
                            id="total_harga"
                            class="form-control form-control-lg @error('total_harga') is-invalid @enderror"
                            min="0"
                            step="1000"
                            value="{{ old('total_harga', $pemeriksaan->total_harga) }}"
                            required>
                        @error('total_harga')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <small class="form-text text-muted mt-2">Total biaya meliputi konsultasi, tindakan, dan obat.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon type="bold" name="clipboard-document-check" class="w-5 h-5 inline-block text-gray-400" /> Form Lengkapi Medis
                </h3>
            </div>

            <div class="card-body">
                <div class="form-group">
                    <label class="font-weight-bold">
                        <x-heroicon type="bold" name="document-text" class="w-4 h-4 inline-block text-gray-400" /> Keluhan Awal (readonly)
                    </label>
                    <div class="readonly-box">{{ $pemeriksaan->diagnosa ?: 'Belum ada keluhan tercatat' }}</div>
                    <input type="hidden" name="diagnosa" value="{{ $pemeriksaan->diagnosa }}">
                </div>

                @if($jenisVisit === 'hamil')
                    <div class="anc-panel mb-3">
                        <h6 class="font-weight-semibold mb-3">
                            <x-heroicon type="bold" name="heart" class="w-5 h-5 inline-block text-gray-400" /> Data ANC Lanjutan
                        </h6>

                        <div class="row">


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tinggi_fundus" class="font-weight-bold">Tinggi Fundus Uteri (TFU)</label>
                                    <div class="input-group">
                                        <input
                                            type="text"
                                            name="tinggi_fundus"
                                            id="tinggi_fundus"
                                            class="form-control @error('tinggi_fundus') is-invalid @enderror"
                                            placeholder="Contoh: 28 atau -"
                                            value="{{ old('tinggi_fundus', $visit->pregnancyRecord->tinggi_fundus ?? '') }}">
                                        <div class="input-group-append">
                                            <span class="input-group-text">cm</span>
                                        </div>
                                        @error('tinggi_fundus')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">Diukur dari simfisis pubis ke fundus uteri</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="djj" class="font-weight-bold">DJJ (Denyut Jantung Janin)</label>
                                    <input
                                        type="text"
                                        name="djj"
                                        id="djj"
                                        class="form-control @error('djj') is-invalid @enderror"
                                        placeholder="Contoh: 144 x/menit atau -"
                                        value="{{ old('djj', $visit->pregnancyRecord->djj ?? '') }}">
                                    @error('djj')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group mb-0">
                                    <label for="tindakan_saran" class="font-weight-bold">Tindakan & Saran Kehamilan</label>
                                    <textarea
                                        name="tindakan_saran"
                                        id="tindakan_saran"
                                        class="form-control @error('tindakan_saran') is-invalid @enderror"
                                        rows="3"
                                        placeholder="Contoh: Konsumsi tablet Fe, kontrol rutin tiap 2 minggu atau -">{{ old('tindakan_saran', $visit->pregnancyRecord->tindakan_saran ?? '') }}</textarea>
                                    @error('tindakan_saran')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($jenisVisit === 'imunisasi')
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-bottom">
                            <h3 class="card-title font-weight-semibold mb-0">
                                <x-heroicon type="bold" name="shield-check" class="w-5 h-5 inline-block text-gray-400" /> Data Vaksin
                            </h3>
                        </div>
                        <div class="card-body">
                            <div id="vaccine-container">
                                @foreach($existingVaccines as $i => $vaccine)
                                    <div class="vaccine-item mb-3">
                                        <div class="row align-items-end">
                                            <div class="col-md-4 mb-2 mb-md-0">
                                                <label class="small font-weight-bold mb-1">Jenis Vaksin</label>
                                                <input type="hidden" name="vaccines[{{ $i }}][id]" value="{{ $vaccine['id'] ?? '' }}">
                                                <select name="vaccines[{{ $i }}][jenis_imunisasi]" class="form-control @error('vaccines.'.$i.'.jenis_imunisasi') is-invalid @enderror" required>
                                                    <option value="">-- Pilih Vaksin --</option>
                                                    @foreach($vaccineOptions as $value => $label)
                                                        <option value="{{ $value }}" {{ ($vaccine['jenis_imunisasi'] ?? '') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                @error('vaccines.'.$i.'.jenis_imunisasi')
                                                    <span class="invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="col-md-2 mb-2 mb-md-0">
                                                <label class="small font-weight-bold mb-1">Dosis</label>
                                                <input type="number" name="vaccines[{{ $i }}][dosis_ke]" class="form-control @error('vaccines.'.$i.'.dosis_ke') is-invalid @enderror" min="1" value="{{ $vaccine['dosis_ke'] ?? 1 }}" required>
                                            </div>
                                            <div class="col-md-3 mb-2 mb-md-0">
                                                <label class="small font-weight-bold mb-1">Lokasi</label>
                                                <input type="text" name="vaccines[{{ $i }}][lokasi_suntik]" class="form-control" value="{{ $vaccine['lokasi_suntik'] ?? '' }}" placeholder="Paha kanan">
                                            </div>
                                            <div class="col-md-2 mb-2 mb-md-0">
                                                <label class="small font-weight-bold mb-1">Reaksi</label>
                                                <input type="text" name="vaccines[{{ $i }}][catatan_reaksi]" class="form-control" value="{{ $vaccine['catatan_reaksi'] ?? '' }}" placeholder="Opsional">
                                            </div>
                                            <div class="col-md-1 d-flex align-items-center justify-content-center">
                                                <button type="button" class="btn btn-sm border-0 btn-tonal-danger remove-vaccine" title="Hapus vaksin">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" class="btn btn-sm border-0 btn-tonal-neutral mt-2" id="add-vaccine">
                                <i class="fas fa-plus"></i> Tambah Vaksin
                            </button>
                        </div>
                    </div>
                @endif

                <div class="form-group">
                    <label for="tindakan" class="font-weight-bold">Tindakan Medis</label>
                    <textarea
                        name="tindakan"
                        id="tindakan"
                        class="form-control @error('tindakan') is-invalid @enderror"
                        rows="3"
                        placeholder="Contoh: Injeksi, nebulizer, infus, observasi">{{ old('tindakan', $pemeriksaan->tindakan) }}</textarea>
                    @error('tindakan')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group mb-0">
                        <label for="catatan_medis" class="font-weight-bold">Catatan Medis / Instruksi Obat</label>
                    <textarea
                        name="catatan_medis"
                        id="catatan_medis"
                        class="form-control @error('catatan_medis') is-invalid @enderror"
                        rows="4"
                        placeholder="Catatan tambahan, instruksi khusus, atau resep obat">{{ old('catatan_medis', $pemeriksaan->catatan_medis) }}</textarea>
                    @error('catatan_medis')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon type="bold" name="beaker" class="w-5 h-5 inline-block text-gray-400" /> Daftar Obat
                </h3>
            </div>
            <div class="card-body">
                <div id="obat-container">
                    @foreach($existingObat as $i => $obat)
                        <div class="obat-item mb-3">
                            <div class="row align-items-center">
                                <div class="col-md-8 mb-2 mb-md-0">
                                    <select name="obat[{{ $i }}][id_obat]" class="form-control select2">
                                        <option value="">-- Pilih Obat --</option>
                                        @foreach(\App\Models\Obat::all() as $opsiObat)
                                            <option value="{{ $opsiObat->id }}" {{ (string)($obat['id_obat'] ?? '') === (string)$opsiObat->id ? 'selected' : '' }}>
                                                {{ $opsiObat->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <input type="number" name="obat[{{ $i }}][jumlah]" class="form-control" min="1" value="{{ $obat['jumlah'] ?? 1 }}">
                                </div>
                                <div class="col-md-1 d-flex align-items-center justify-content-center">
                                    <button type="button" class="btn btn-sm border-0 btn-tonal-danger remove-obat" title="Hapus obat">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-sm border-0 btn-tonal-neutral mt-2" id="add-obat">
                    <i class="fas fa-plus"></i> Tambah Obat
                </button>
            </div>
        </div>
    </div>
</div>

<div class="sticky-action-bar">
    <div class="d-flex justify-content-end flex-wrap gap-2">
        <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn border-0 btn-tonal-neutral">
            <i class="fas fa-times"></i> Batal
        </a>
        <button type="submit" class="btn border-0 btn-tonal-primary" id="submit-btn">
            <i class="fas fa-check"></i> Simpan Pemeriksaan
        </button>
    </div>
</div>

</form>
@stop

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .text-gray-900 { color: var(--mb-gray-900, #111827); }
    .text-gray-400 { color: var(--mb-gray-400, #9ca3af); }
    .w-4 { width: 1rem; }
    .h-4 { height: 1rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }
    .inline-block { display: inline-block; }

    .gap-2 { gap: .5rem; }

    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 1px 2px rgba(0, 0, 0, .04) !important; }
    .card-header.bg-white { background-color: #fff !important; }

    /* Tonal action buttons aligned with action buttons in pemeriksaan table */
    .btn-tonal-neutral,
    .btn-tonal-primary,
    .btn-tonal-danger {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
        border: 0 !important;
        transition: none !important;
        box-shadow: none !important;
    }

    .btn-tonal-neutral {
        background-color: rgba(107, 114, 128, 0.12);
        color: #4b5563;
    }

    .btn-tonal-primary {
        background-color: rgba(20, 125, 115, 0.12);
        color: #147d73;
    }

    .btn-tonal-danger {
        background-color: rgba(239, 68, 68, 0.12);
        color: #dc2626;
    }

    .remove-obat {
        width: 36px;
        height: 32px;
        padding: 0;
        border-radius: .35rem;
    }

    .status-pill {
        display: inline-block;
        padding: .25rem .6rem;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid transparent;
    }

    .status-pending {
        background: var(--mb-primary-soft, #e6f4f2);
        color: var(--mb-primary-dark, #0f665e);
        border-color: var(--mb-primary-border-soft, #9fd6cf);
    }

    .status-id {
        background: var(--mb-gray-50, #f9fafb);
        color: var(--mb-gray-700, #374151);
        border-color: var(--mb-gray-200, #e5e7eb);
    }

    .workflow-steps {
        display: flex;
        gap: .5rem;
        flex-wrap: wrap;
    }

    .step-item {
        padding: .4rem .75rem;
        border-radius: .5rem;
        font-size: 12px;
        font-weight: 600;
        background: #f3f4f6;
        color: var(--mb-gray-500, #6b7280);
    }

    .step-item.is-done {
        background: #dcfce7;
        color: #166534;
    }

    .step-item.is-active {
        background: #dbeafe;
        color: var(--mb-primary-dark, #0f665e);
    }

    .summary-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: .75rem;
    }

    .summary-grid label {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .5px;
        margin: 0;
        color: var(--mb-gray-500, #6b7280);
        font-weight: 700;
    }

    .summary-grid p {
        margin: .2rem 0 0;
        font-weight: 600;
        color: var(--mb-gray-900, #111827);
    }

    .vital-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: .6rem;
    }

    .vital-item {
        background: #f8fafc;
        border: 1px solid var(--mb-gray-200, #e5e7eb);
        border-radius: .5rem;
        padding: .6rem .7rem;
    }

    .vital-item small {
        display: block;
        text-transform: uppercase;
        font-size: 10px;
        letter-spacing: .5px;
        color: var(--mb-gray-500, #6b7280);
        font-weight: 700;
    }

    .vital-item strong {
        font-size: 1rem;
        color: var(--mb-gray-900, #111827);
    }

    .metric-unit {
        display: block;
        font-size: 12px;
        color: var(--mb-gray-500, #6b7280);
    }

    .readonly-box {
        background: #f3f4f6;
        border: 1px solid var(--mb-gray-200, #e5e7eb);
        border-radius: .35rem;
        padding: .7rem .8rem;
        color: var(--mb-gray-800, #1f2937);
        min-height: 46px;
    }

    .anc-panel {
        background: var(--mb-primary-soft, #e6f4f2);
        border-left: 4px solid var(--mb-primary, #147d73);
        border-radius: .4rem;
        padding: .9rem;
    }

    .obat-item {
        background: var(--mb-gray-50, #f9fafb);
        border: 1px solid var(--mb-gray-200, #e5e7eb);
        border-left: 4px solid var(--mb-primary, #147d73);
        border-radius: .4rem;
        padding: .65rem;
    }

    .badge-soft-danger {
        background: var(--mb-danger-soft, #fef2f2);
        color: #b91c1c;
    }

    .badge-soft-warning {
        background: #fffbeb;
        color: #b45309;
    }

    .badge-soft-primary {
        background: var(--mb-primary-soft, #e6f4f2);
        color: var(--mb-primary-dark, #0f665e);
    }

    .badge-soft-info {
        background: #ecfeff;
        color: #0e7490;
    }

    .badge-soft-success {
        background: #dcfce7;
        color: #166534;
    }

    .select2-container { width: 100% !important; }
    .select2-container .select2-selection--single {
        height: 38px !important;
        padding: 5px;
    }

    .sticky-action-bar {
        position: sticky;
        bottom: 0;
        z-index: 20;
        background: rgba(255, 255, 255, .96);
        border: 1px solid var(--mb-gray-200, #e5e7eb);
        border-radius: .6rem;
        padding: .65rem;
        margin-top: .5rem;
        backdrop-filter: blur(4px);
    }

    @media (max-width: 991px) {
        .summary-grid,
        .vital-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    const jenisVisit = @json($jenisVisit);
    const vaccineOptions = @json($vaccineOptions ?? []);
    let vaccineIndex = {{ count($existingVaccines) }};

    function vaccineOptionsHtml() {
        return Object.entries(vaccineOptions)
            .map(([value, label]) => `<option value="${value}">${label}</option>`)
            .join('');
    }

    function addVaccineRow() {
        const index = vaccineIndex++;

        $('#vaccine-container').append(`
            <div class="vaccine-item mb-3">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Jenis Vaksin</label>
                        <input type="hidden" name="vaccines[${index}][id]" value="">
                        <select name="vaccines[${index}][jenis_imunisasi]" class="form-control" required>
                            <option value="">-- Pilih Vaksin --</option>
                            ${vaccineOptionsHtml()}
                        </select>
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Dosis</label>
                        <input type="number" name="vaccines[${index}][dosis_ke]" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Lokasi</label>
                        <input type="text" name="vaccines[${index}][lokasi_suntik]" class="form-control" placeholder="Paha kanan">
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Reaksi</label>
                        <input type="text" name="vaccines[${index}][catatan_reaksi]" class="form-control" placeholder="Opsional">
                    </div>
                    <div class="col-md-1 d-flex align-items-center justify-content-center">
                        <button type="button" class="btn btn-sm border-0 btn-tonal-danger remove-vaccine" title="Hapus vaksin">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `);
    }

    $('#add-vaccine').on('click', addVaccineRow);

    $(document).on('click', '.remove-vaccine', function () {
        if ($('.vaccine-item').length <= 1) {
            const item = $(this).closest('.vaccine-item');
            item.find('select').val('');
            item.find('input[type="number"]').val(1);
            item.find('input[type="text"]').val('');
            return;
        }

        $(this).closest('.vaccine-item').remove();
    });

    function initSelect2(context) {
        context.find('.select2').select2({
            placeholder: '-- Pilih Obat --',
            allowClear: true,
            width: '100%'
        });
    }

    initSelect2($(document));

    let obatIndex = {{ count($existingObat) }};

    $('#add-obat').on('click', function() {
        const newObat = `
            <div class="obat-item mb-3">
                <div class="row align-items-center">
                    <div class="col-md-8 mb-2 mb-md-0">
                        <select name="obat[${obatIndex}][id_obat]" class="form-control select2">
                            <option value="">-- Pilih Obat --</option>
                            @foreach(\App\Models\Obat::all() as $obat)
                                <option value="{{ $obat->id }}">{{ $obat->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <input type="number" name="obat[${obatIndex}][jumlah]" class="form-control" placeholder="Jumlah" min="1" value="1">
                    </div>
                    <div class="col-md-1 d-flex align-items-center justify-content-center">
                        <button type="button" class="btn btn-sm border-0 btn-tonal-danger remove-obat" title="Hapus obat">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;

        $('#obat-container').append(newObat);
        initSelect2($('#obat-container').children().last());
        obatIndex++;
        updateRemoveButtons();
    });

    $(document).on('click', '.remove-obat', function() {
        const items = $('.obat-item');

        if (items.length <= 1) {
            const current = $(this).closest('.obat-item');
            current.find('select').val(null).trigger('change');
            current.find('input[type="number"]').val(1);
            return;
        }

        $(this).closest('.obat-item').remove();
        updateRemoveButtons();
    });

    function updateRemoveButtons() {
        const items = $('.obat-item');
        if (items.length === 1) {
            items.find('.remove-obat').prop('disabled', false);
        } else {
            items.find('.remove-obat').prop('disabled', false);
        }
    }

    updateRemoveButtons();

    $('#complete-form').on('submit', function() {
        $('#submit-btn').prop('disabled', true).text('Menyimpan...');
    });
});
</script>
@endpush
