@extends('adminlte::page')

@section('title', 'Edit Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-start flex-wrap mb-3">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Edit Pemeriksaan</h1>
        <p class="text-muted mb-2 small">Perbarui tindakan medis, resep, dan total biaya pada data pemeriksaan yang sudah selesai</p>

        <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="status-pill {{ ($pemeriksaan->status ?? 'pending') === 'completed' ? 'status-completed' : 'status-pending' }}">
                Status: {{ strtoupper($pemeriksaan->status ?? 'pending') }}
            </span>
            <span class="status-pill status-id">ID: {{ $pemeriksaan->id_pemeriksaan }}</span>
        </div>
    </div>

    <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-sm border-0 btn-tonal-neutral">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="workflow-steps mb-4">
    <div class="step-item is-done">1. Registrasi</div>
    <div class="step-item is-done">2. Lengkapi Medis</div>
    <div class="step-item is-active">3. Selesai (Edit)</div>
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

    $jenisVisit = $pemeriksaan->visit?->jenis_kunjungan ?? $pemeriksaan->jenis_kunjungan ?? 'umum';

    $existingVaccines = old('vaccines');

    if ($existingVaccines === null) {
        $existingVaccines = ($pemeriksaan->visit?->immunizationRecords ?? collect())->map(function ($item) {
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
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>Perlu diperbaiki:</strong>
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

<form action="{{ route('administrasi.pemeriksaan.update', $pemeriksaan->id_pemeriksaan) }}" method="POST" id="edit-pemeriksaan-form">
@csrf
@method('PUT')

<div class="row">
    <div class="col-lg-4 mb-4">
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
                        <label>Umur</label>
                        <p>{{ $pemeriksaan->pasien->umur_lengkap ?? '-' }}</p>
                    </div>
                    <div>
                        <label>Tanggal Periksa</label>
                        <p>{{ \Carbon\Carbon::parse($pemeriksaan->tanggal_periksa)->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <label>Pemeriksa</label>
                        <p>{{ $pemeriksaan->nama_pemeriksa ?? '-' }}</p>
                    </div>
                </div>

                <div class="vital-grid">
                    <div class="vital-item">
                        <small>Tensi</small>
                        <strong>{{ $pemeriksaan->tensi ?: '-' }}</strong>
                    </div>
                    <div class="vital-item">
                        <small>Suhu</small>
                        <strong>{{ $pemeriksaan->suhu > 0 ? $pemeriksaan->suhu . ' °C' : '-' }}</strong>
                    </div>
                    <div class="vital-item">
                        <small>Tinggi</small>
                        <strong>{{ $pemeriksaan->tinggi_badan > 0 ? $pemeriksaan->tinggi_badan . ' cm' : '-' }}</strong>
                    </div>
                    <div class="vital-item">
                        <small>Berat</small>
                        <strong>{{ $pemeriksaan->berat_badan > 0 ? $pemeriksaan->berat_badan . ' kg' : '-' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon type="bold" name="currency-dollar" class="w-5 h-5 inline-block text-gray-400" /> Total Biaya
                </h3>
            </div>
            <div class="card-body">
                <div class="form-group mb-0">
                    <label>Total Biaya <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input
                            type="number"
                            name="total_harga"
                            class="form-control @error('total_harga') is-invalid @enderror"
                            required
                            min="0"
                            value="{{ old('total_harga', $pemeriksaan->total_harga) }}">
                        @error('total_harga')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <small class="form-text text-muted">Total biaya termasuk konsultasi, tindakan, dan obat.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon type="bold" name="clipboard-document-check" class="w-5 h-5 inline-block text-gray-400" /> Hasil Pemeriksaan Medis
                </h3>
            </div>

            <div class="card-body">
                <div class="form-group">
                    <label class="font-weight-bold">Keluhan Awal (readonly)</label>
                    <div class="readonly-box">{{ $pemeriksaan->diagnosa }}</div>
                </div>

                <div class="form-group">
                    <label for="tindakan">Tindakan Medis <span class="text-danger">*</span></label>
                    <textarea
                        name="tindakan"
                        id="tindakan"
                        class="form-control @error('tindakan') is-invalid @enderror"
                        rows="4"
                        required
                        placeholder="Contoh: Edukasi, terapi simptomatik, kontrol 7 hari">{{ old('tindakan', $pemeriksaan->tindakan !== '-' ? $pemeriksaan->tindakan : '') }}</textarea>
                    @error('tindakan')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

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

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon type="bold" name="beaker" class="w-5 h-5 inline-block text-gray-400" /> Resep Obat
                </h3>
            </div>

            <div class="card-body">
                <div id="obat-container">
                    @foreach($existingObat as $i => $obat)
                        <div class="obat-item mb-2">
                            <div class="row align-items-center">
                                <div class="col-md-8 mb-2 mb-md-0">
                                    <select name="obat[{{ $i }}][id_obat]" class="form-control">
                                        <option value="">-- Pilih Obat (Opsional) --</option>
                                        @foreach(\App\Models\Obat::all() as $opsiObat)
                                            <option value="{{ $opsiObat->id }}" {{ (string)($obat['id_obat'] ?? '') === (string)$opsiObat->id ? 'selected' : '' }}>
                                                {{ $opsiObat->nama }} - {{ $opsiObat->jenis_obat }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-2 mb-2 mb-md-0">
                                    <input
                                        type="number"
                                        name="obat[{{ $i }}][jumlah]"
                                        class="form-control"
                                        min="1"
                                        value="{{ $obat['jumlah'] ?? 1 }}">
                                </div>

                                <div class="col-md-2 d-flex align-items-center justify-content-center">
                                    <button type="button" class="btn btn-sm border-0 btn-tonal-danger remove-obat" title="Hapus obat">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="add-obat" class="btn btn-sm border-0 btn-tonal-neutral mt-2">
                    <i class="fas fa-plus"></i> Tambah Obat
                </button>
            </div>
        </div>
    </div>
</div>

<div class="sticky-action-bar">
    <div class="d-flex justify-content-end gap-2 flex-wrap">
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
<style>
    .inline-block { display: inline-block; vertical-align: middle; }
    .w-4 { width: 1rem; }
    .h-4 { height: 1rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }

    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .text-gray-400 { color: var(--mb-gray-400, #9ca3af) !important; }

    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 1px 2px rgba(0, 0, 0, .04) !important; }
    .card-header.border-bottom { border-bottom: 1px solid var(--mb-gray-200, #e5e7eb) !important; }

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

    .font-weight-semibold { font-weight: 600; }

    .gap-2 { gap: .5rem; }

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

    .status-completed {
        background: #ecfdf3;
        color: #166534;
        border-color: #bbf7d0;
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

    .readonly-box {
        background: #f3f4f6;
        border: 1px solid var(--mb-gray-200, #e5e7eb);
        border-radius: .35rem;
        padding: .7rem .8rem;
        color: var(--mb-gray-800, #1f2937);
        min-height: 46px;
    }

    .obat-item {
        background: var(--mb-gray-50, #f9fafb);
        border: 1px solid var(--mb-gray-200, #e5e7eb);
        border-left: 4px solid var(--mb-primary, #147d73);
        border-radius: .4rem;
        padding: .65rem;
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
        .summary-grid, .vital-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@push('js')
<script>
$(function () {
    const jenisVisit = @json($jenisVisit);
    const vaccineOptions = @json($vaccineOptions ?? []);
    let vaccineIndex = {{ count($existingVaccines) }};

    function vaccineOptionsHtml() {
        return Object.entries(vaccineOptions)
            .map(([value, label]) => `<option value="${value}">${label}</option>`)
            .join('');
    }

    function addVaccineRow() {
        const vaccineRowIndex = vaccineIndex++;

        $('#vaccine-container').append(`
            <div class="vaccine-item mb-3">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Jenis Vaksin</label>
                        <input type="hidden" name="vaccines[${vaccineRowIndex}][id]" value="">
                        <select name="vaccines[${vaccineRowIndex}][jenis_imunisasi]" class="form-control" required>
                            <option value="">-- Pilih Vaksin --</option>
                            ${vaccineOptionsHtml()}
                        </select>
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Dosis</label>
                        <input type="number" name="vaccines[${vaccineRowIndex}][dosis_ke]" class="form-control" min="1" value="1" required>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Lokasi</label>
                        <input type="text" name="vaccines[${vaccineRowIndex}][lokasi_suntik]" class="form-control" placeholder="Paha kanan">
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0">
                        <label class="small font-weight-bold mb-1">Reaksi</label>
                        <input type="text" name="vaccines[${vaccineRowIndex}][catatan_reaksi]" class="form-control" placeholder="Opsional">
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

    let index = {{ count($existingObat) }};

    $('#add-obat').on('click', function () {
        $('#obat-container').append(`
            <div class="obat-item mb-2">
                <div class="row align-items-center">
                    <div class="col-md-8 mb-2 mb-md-0">
                        <select name="obat[${index}][id_obat]" class="form-control">
                            <option value="">-- Pilih Obat (Opsional) --</option>
                            @foreach(\App\Models\Obat::all() as $obat)
                                <option value="{{ $obat->id }}">{{ $obat->nama }} - {{ $obat->jenis_obat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 mb-2 mb-md-0">
                        <input type="number" name="obat[${index}][jumlah]" class="form-control" value="1" min="1">
                    </div>
                    <div class="col-md-2 d-flex align-items-center justify-content-center">
                        <button type="button" class="btn btn-sm border-0 btn-tonal-danger remove-obat" title="Hapus obat">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `);

        index++;
    });

    $(document).on('click', '.remove-obat', function () {
        const totalRows = $('#obat-container .obat-item').length;

        if (totalRows <= 1) {
            $(this).closest('.obat-item').find('select').val('');
            $(this).closest('.obat-item').find('input[type="number"]').val(1);
            return;
        }

        $(this).closest('.obat-item').remove();
    });

    $('#edit-pemeriksaan-form').on('submit', function () {
        $('#submit-btn').prop('disabled', true).text('Menyimpan...');
    });
});
</script>
@endpush
