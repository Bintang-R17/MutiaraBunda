@extends('adminlte::page')

@section('title', 'Lengkapi Data Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Lengkapi Data Pemeriksaan</h1>
        <p class="text-muted mb-0 small">Isi hasil pemeriksaan fisik dan resep obat</p>
    </div>
    <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-outline-secondary btn-sm">
        <x-heroicon name="arrow-left" class="w-4 h-4 inline-block" /> Kembali
    </a>
</div>
@stop

@section('content')

{{-- ALERT MESSAGE --}}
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

<form action="{{ route('administrasi.pemeriksaan.updateComplete', $pemeriksaan->id_pemeriksaan) }}" method="POST">
    @csrf
    @method('PUT')

<div class="row">
    {{-- KOLOM KIRI: INFORMASI PASIEN --}}
    <div class="col-lg-5">
        {{-- ===================== INFORMASI PASIEN ===================== --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="user" class="w-5 h-5 inline-block text-gray-400" /> Informasi Pasien & Data Awal
                </h3>
            </div>

    <div class="card-body">
        {{-- IDENTITAS --}}
        <div class="row">
            <div class="col-12 mb-3">
                <label class="text-muted small mb-1">Nama Pasien</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pemeriksaan->pasien->nama ?? '-' }}</p>
            </div>
            <div class="col-6 mb-3">
                <label class="text-muted small mb-1">Usia</label>
                <p class="mb-0 font-weight-semibold text-gray-900">{{ $pemeriksaan->pasien->umur_lengkap ?? '-' }}</p>
            </div>
            <div class="col-6 mb-3">
                <label class="text-muted small mb-1">Jenis Kunjungan</label>
                <p class="mb-0">
                    @if($visit && $visit->jenis_kunjungan === 'hamil')
                        <span class="badge" style="background-color: #fef2f2; color: #ef4444;">IBU HAMIL</span>
                    @elseif($visit && $visit->jenis_kunjungan === 'anak')
                        <span class="badge" style="background-color: #fef3c7; color: #f59e0b;">PEMERIKSAAN ANAK</span>
                    @else
                        <span class="badge" style="background-color: #eff6ff; color: #2563eb;">UMUM</span>
                    @endif
                </p>
            </div>
            <div class="col-6 mb-3">
                <label class="text-muted small mb-1">Tanggal Pemeriksaan</label>
                <p class="mb-0 font-weight-semibold text-gray-900">
                    <x-heroicon name="calendar" class="w-4 h-4 inline-block text-gray-400" />
                    {{ \Carbon\Carbon::parse($pemeriksaan->tanggal_periksa)->format('d F Y, H:i') }} WIB
                </p>
            </div>
            <div class="col-6 mb-3">
                <label class="text-muted small mb-1">Pemeriksa</label>
                <p class="mb-0 font-weight-semibold text-gray-900">
                    <x-heroicon name="user-circle" class="w-4 h-4 inline-block text-gray-400" />
                    {{ $pemeriksaan->nama_pemeriksa }}
                </p>
            </div>
        </div>

        {{-- DATA VITAL SIGNS --}}
        <div class="row">
            <div class="col-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Tensi</span>
                            <x-heroicon name="heart" class="w-5 h-5 text-gray-400" />
                        </div>
                        <h2 class="mb-0 font-weight-bold" style="font-size: 1.5rem; color: {{ !empty($pemeriksaan->tensi) ? '#111827' : '#9ca3af' }};">
                            {{ $pemeriksaan->tensi ?? 'N/A' }}
                        </h2>
                        <p class="text-muted small mb-0">mmHg</p>
                    </div>
                </div>
            </div>
            <div class="col-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Suhu</span>
                            <x-heroicon name="fire" class="w-5 h-5 text-gray-400" />
                        </div>
                        <h2 class="mb-0 font-weight-bold" style="font-size: 1.5rem; color: {{ $pemeriksaan->suhu >= 38 ? '#ef4444' : '#111827' }};">
                            {{ $pemeriksaan->suhu ?? 'N/A' }}
                        </h2>
                        <p class="text-muted small mb-0">°C</p>
                    </div>
                </div>
            </div>
            <div class="col-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Tinggi</span>
                            <x-heroicon name="arrow-trending-up" class="w-5 h-5 text-gray-400" />
                        </div>
                        <h2 class="mb-0 font-weight-bold" style="font-size: 1.5rem; color: {{ !empty($pemeriksaan->tinggi_badan) ? '#111827' : '#9ca3af' }};">
                            {{ $pemeriksaan->tinggi_badan ?? 'N/A' }}
                        </h2>
                        <p class="text-muted small mb-0">cm</p>
                    </div>
                </div>
            </div>
            <div class="col-6 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Berat</span>
                            <x-heroicon name="scale" class="w-5 h-5 text-gray-400" />
                        </div>
                        <h2 class="mb-0 font-weight-bold" style="font-size: 1.5rem; color: {{ !empty($pemeriksaan->berat_badan) ? '#111827' : '#9ca3af' }};">
                            {{ $pemeriksaan->berat_badan ?? 'N/A' }}
                        </h2>
                        <p class="text-muted small mb-0">kg</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- DATA KHUSUS IBU HAMIL (dari form awal) --}}
        @if($visit && $visit->jenis_kunjungan === 'hamil' && $visit->pregnancyRecord)
            <div class="alert border-left-warning" style="background-color: #fffbeb; border-left: 4px solid #f59e0b;">
                <h6 class="font-weight-semibold mb-3">
                    <x-heroicon name="heart" class="w-5 h-5 inline-block text-gray-400" /> Data Kehamilan (dari form awal)
                </h6>
                <div class="row">
                    <div class="col-6 mb-2">
                        <label class="text-muted small mb-1">HPHT</label>
                        <p class="mb-0 font-weight-semibold">{{ $visit->pregnancyRecord->hpht ? \Carbon\Carbon::parse($visit->pregnancyRecord->hpht)->format('d/m/Y') : '-' }}</p>
                    </div>
                    <div class="col-6 mb-2">
                        <label class="text-muted small mb-1">Usia Kehamilan</label>
                        <p class="mb-0 font-weight-semibold">{{ $visit->pregnancyRecord->usia_kehamilan ?? '-' }} minggu</p>
                    </div>
                    <div class="col-6 mb-2">
                        <label class="text-muted small mb-1">LILA</label>
                        <p class="mb-0 font-weight-semibold">{{ $visit->pregnancyRecord->lila ?? '-' }} cm</p>
                    </div>
                    <div class="col-6 mb-2">
                        <label class="text-muted small mb-1">Status Gizi</label>
                        <p class="mb-0">
                            @if($visit->pregnancyRecord->lila && $visit->pregnancyRecord->lila < 23.5)
                                <span class="badge" style="background-color: #fef2f2; color: #ef4444;">KEK</span>
                            @else
                                <span class="badge" style="background-color: #d1fae5; color: #10b981;">Normal</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>

        {{-- TOTAL BIAYA PEMERIKSAAN --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom">
                <h3 class="card-title font-weight-semibold mb-0">
                    <x-heroicon name="currency-dollar" class="w-5 h-5 inline-block text-gray-400" /> Total Biaya
                </h3>
            </div>
            <div class="card-body">
                <div class="form-group mb-0">
                    <label for="total_harga" class="text-muted small mb-2">
                        Total Biaya Pemeriksaan <span class="text-danger">*</span>
                    </label>
                    <div class="input-group input-group-lg">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input 
                            type="number" 
                            name="total_harga" 
                            id="total_harga" 
                            class="form-control form-control-lg @error('total_harga') is-invalid @enderror" 
                            placeholder="Contoh: 150000"
                            min="0"
                            step="1000"
                            value="{{ old('total_harga', $pemeriksaan->total_harga) }}"
                            required>
                        @error('total_harga')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <small class="form-text text-muted mt-2">
                        Total biaya termasuk konsultasi, tindakan, dan obat
                    </small>
                </div>
            </div>
        </div>
    </div>
    {{-- END KOLOM KIRI --}}

    {{-- KOLOM KANAN: FORM PEMERIKSAAN --}}
    <div class="col-lg-7">
{{-- ===================== FORM LENGKAPI DATA PEMERIKSAAN ===================== --}}

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h3 class="card-title font-weight-semibold mb-0">
                <x-heroicon name="clipboard-document-check" class="w-5 h-5 inline-block text-gray-400" /> Hasil Pemeriksaan Fisik
            </h3>
        </div>

        <div class="card-body">
            
            {{-- KELUHAN AWAL (DATA DARI FORM PENDAFTARAN - NON EDITABLE) --}}
            <div class="form-group">
                <label class="font-weight-bold">
                    <x-heroicon name="document-text" class="w-4 h-4 inline-block text-gray-400" /> Keluhan Awal (dari form pendaftaran)
                </label>
                <div class="alert mb-2" style="background-color: #f3f4f6; border: 1px solid #e5e7eb;">
                    <p class="mb-0 text-dark">{{ $pemeriksaan->diagnosa ?: 'Belum ada keluhan tercatat' }}</p>
                </div>
                <small class="form-text text-muted">
                    <x-heroicon name="information-circle" class="w-4 h-4 inline-block" /> Data ini berasal dari form pendaftaran pemeriksaan dan tidak dapat diubah
                </small>
                {{-- Hidden input untuk mengirim data diagnosa --}}
                <input type="hidden" name="diagnosa" value="{{ $pemeriksaan->diagnosa }}">
            </div>

            {{-- KHUSUS IBU HAMIL: TINGGI FUNDUS --}}
            @if($visit && $visit->jenis_kunjungan === 'hamil')
                <div class="alert border-left-info" style="background-color: #eff6ff; border-left: 4px solid #2563eb;">
                    <h6 class="font-weight-semibold mb-3">
                        <x-heroicon name="heart" class="w-5 h-5 inline-block text-gray-400" /> Data Tambahan untuk Ibu Hamil
                    </h6>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tinggi_fundus" class="font-weight-bold">
                                    Tinggi Fundus Uteri (TFU)
                                </label>
                                <div class="input-group">
                                    <input 
                                        type="number" 
                                        name="tinggi_fundus" 
                                        id="tinggi_fundus" 
                                        class="form-control @error('tinggi_fundus') is-invalid @enderror"
                                        placeholder="Contoh: 28"
                                        step="0.1"
                                        min="0"
                                        value="{{ old('tinggi_fundus', $visit->pregnancyRecord->tinggi_fundus ?? '') }}">
                                    <div class="input-group-append">
                                        <span class="input-group-text">cm</span>
                                    </div>
                                    @error('tinggi_fundus')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                                <small class="form-text text-muted">
                                    <x-heroicon name="arrows-up-down" class="w-4 h-4 inline-block" /> Diukur dari simfisis pubis ke fundus uteri
                                </small>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tindakan_saran" class="font-weight-bold">
                                    Tindakan & Saran Kehamilan
                                </label>
                                <textarea 
                                    name="tindakan_saran" 
                                    id="tindakan_saran" 
                                    class="form-control @error('tindakan_saran') is-invalid @enderror"
                                    rows="3"
                                    placeholder="Contoh: Konsumsi tablet Fe, kontrol rutin tiap 2 minggu">{{ old('tindakan_saran', $visit->pregnancyRecord->tindakan_saran ?? '') }}</textarea>
                                @error('tindakan_saran')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- TINDAKAN MEDIS --}}
            <div class="form-group">
                <label for="tindakan" class="font-weight-bold">
                    Tindakan Medis
                </label>
                <textarea 
                    name="tindakan" 
                    id="tindakan" 
                    class="form-control @error('tindakan') is-invalid @enderror" 
                    rows="3"
                    placeholder="Contoh: Injeksi, Nebulizer, Infus, dll">{{ old('tindakan', $pemeriksaan->tindakan) }}</textarea>
                @error('tindakan')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            {{-- CATATAN MEDIS --}}
            <div class="form-group">
                <label for="catatan_medis" class="font-weight-bold">
                    Catatan Medis / Resep
                </label>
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

    {{-- ===================== DAFTAR OBAT ===================== --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h3 class="card-title font-weight-semibold mb-0">
                <x-heroicon name="beaker" class="w-5 h-5 inline-block text-gray-400" /> Daftar Obat
            </h3>
        </div>

        <div class="card-body">
            <div id="obat-container">
                {{-- Default 1 row obat --}}
                <div class="obat-item mb-3">
                    <div class="row">
                        <div class="col-md-8">
                            <select name="obat[0][id_obat]" class="form-control select2">
                                <option value="">-- Pilih Obat --</option>
                                @foreach(\App\Models\Obat::all() as $obat)
                                    <option value="{{ $obat->id }}">{{ $obat->nama }} </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="number" name="obat[0][jumlah]" class="form-control" placeholder="Jumlah" min="1" value="1">
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-danger btn-block remove-obat" disabled>
                                <x-heroicon name="trash" class="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" class="btn btn-success btn-sm" id="add-obat">
                Tambah Obat
            </button>
        </div>
    </div>

    {{-- TOMBOL AKSI --}}
    <div class="text-center mt-4 mb-3">
        <button type="submit" class="btn btn-primary px-4">
            <x-heroicon name="check" class="w-4 h-4 inline-block" /> Simpan Data Pemeriksaan
        </button>
        <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-outline-secondary px-4 ml-2">
            <x-heroicon name="x-mark" class="w-4 h-4 inline-block" /> Batal
        </a>
    </div>

    </div>
    {{-- END KOLOM KANAN --}}
</div>
{{-- END ROW --}}

</form>

@stop

@push('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .text-gray-900 { color: #111827; }
    .text-gray-400 { color: #9ca3af; }
    .w-4 { width: 1rem; }
    .h-4 { height: 1rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }
    .inline-block { display: inline-block; }
    .border-left-warning {
        border-left: 4px solid #f59e0b !important;
    }
    .border-left-info {
        border-left: 4px solid #2563eb !important;
    }
    .select2-container .select2-selection--single {
        height: 38px !important;
        padding: 5px;
    }
    .card-header.bg-white {
        background-color: #fff !important;
    }
    /* Responsive adjustments for 2-column layout */
    @media (max-width: 991px) {
        .col-lg-5, .col-lg-7 {
            margin-bottom: 1rem;
        }
    }
</style>
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        placeholder: '-- Pilih Obat --',
        allowClear: true
    });

    let obatIndex = 1;

    // Tambah obat
    $('#add-obat').on('click', function() {
        const newObat = `
            <div class="obat-item mb-3">
                <div class="row">
                    <div class="col-md-8">
                        <select name="obat[${obatIndex}][id_obat]" class="form-control select2">
                            <option value="">-- Pilih Obat --</option>
                            @foreach(\App\Models\Obat::all() as $obat)
                                <option value="{{ $obat->id }}">{{ $obat->nama }} </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="obat[${obatIndex}][jumlah]" class="form-control" placeholder="Jumlah" min="1" value="1">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger btn-block remove-obat">
                            <svg class="w-4 h-4 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                        </button>
                    </div>
                </div>
            </div>
        `;

        $('#obat-container').append(newObat);
        
        // Re-initialize Select2 for new element
        $('#obat-container').find('.select2').last().select2({
            placeholder: '-- Pilih Obat --',
            allowClear: true
        });

        obatIndex++;
        updateRemoveButtons();
    });

    // Hapus obat
    $(document).on('click', '.remove-obat', function() {
        $(this).closest('.obat-item').remove();
        updateRemoveButtons();
    });

    // Update status tombol hapus
    function updateRemoveButtons() {
        const items = $('.obat-item');
        if (items.length === 1) {
            items.find('.remove-obat').prop('disabled', true);
        } else {
            items.find('.remove-obat').prop('disabled', false);
        }
    }
});
</script>
@endpush
