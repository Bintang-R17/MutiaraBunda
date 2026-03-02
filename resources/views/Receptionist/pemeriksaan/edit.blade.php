@extends('adminlte::page')

@section('title', 'Lengkapi Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Lengkapi Pemeriksaan</h1>
        <p class="text-muted mb-0 small">Tambahkan tindakan dan resep obat</p>
    </div>
    <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-outline-secondary btn-sm">
        <x-heroicon name="arrow-left" class="w-4 h-4 inline-block" /> Kembali
    </a>
</div>
@stop

@section('content')

{{-- ===================== INFORMASI PASIEN ===================== --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="user" class="w-5 h-5 inline-block text-gray-400" /> Informasi Pasien
        </h3>
    </div>

    <div class="card-body">

        {{-- IDENTITAS --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <strong>Nama:</strong> {{ $pemeriksaan->pasien->nama ?? '-' }}<br>
                <strong>Umur:</strong> {{ $pemeriksaan->pasien->umur_lengkap ?? '-' }}<br>
                <strong>Tanggal Periksa:</strong>
                {{ \Carbon\Carbon::parse($pemeriksaan->tanggal_periksa)->format('d/m/Y H:i') }}
            </div>
            <div class="col-md-6 text-right">
                @php
                    $statusSuhu = $pemeriksaan->suhu >= 38 ? 'danger' : 'success';
                @endphp
                <span class="badge px-3 py-2" style="background-color: {{ $pemeriksaan->suhu >= 38 ? '#fef2f2' : '#d1fae5' }}; color: {{ $pemeriksaan->suhu >= 38 ? '#991b1b' : '#065f46' }}; font-weight: 500;">
                    {{ $pemeriksaan->suhu >= 38 ? 'Demam' : 'Suhu Normal' }}
                </span>
            </div>
        </div>

        {{-- DATA VITAL --}}
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="card border-0" style="background-color: #eff6ff;">
                    <div class="card-body">
                        <p class="text-muted mb-1 small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Suhu</p>
                        <h4 class="mb-0 font-weight-bold" style="color: #111827;">
                            @if($pemeriksaan->suhu > 0)
                                {{ $pemeriksaan->suhu }} °C
                            @else
                                - °C
                            @endif
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card border-0" style="background-color: #fef3c7;">
                    <div class="card-body">
                        <p class="text-muted mb-1 small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Tensi</p>
                        <h4 class="mb-0 font-weight-bold" style="color: #111827;">{{ $pemeriksaan->tensi ?: '-' }}</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card border-0" style="background-color: #d1fae5;">
                    <div class="card-body">
                        <p class="text-muted mb-1 small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Tinggi Badan</p>
                        <h4 class="mb-0 font-weight-bold" style="color: #111827;">
                            @if($pemeriksaan->tinggi_badan > 0)
                                {{ $pemeriksaan->tinggi_badan }} cm
                            @else
                                - cm
                            @endif
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card border-0" style="background-color: #fef2f2;">
                    <div class="card-body">
                        <p class="text-muted mb-1 small" style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">Berat Badan</p>
                        <h4 class="mb-0 font-weight-bold" style="color: #111827;">
                            @if($pemeriksaan->berat_badan > 0)
                                {{ $pemeriksaan->berat_badan }} kg
                            @else
                                - kg
                            @endif
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        {{-- DIAGNOSA --}}
        <div class="alert" style="background-color: #fffbeb; border-color: #fef3c7; color: #92400e;">
            <h6 class="font-weight-semibold mb-2">
                <x-heroicon name="clipboard-document-list" class="w-5 h-5 inline-block" /> Keluhan / Diagnosa
            </h6>
            <p class="mb-0">{{ $pemeriksaan->diagnosa }}</p>
        </div>

    </div>
</div>

{{-- ===================== FORM TINDAKAN ===================== --}}
<form action="{{ route('administrasi.pemeriksaan.update', $pemeriksaan->id_pemeriksaan) }}" method="POST">
@csrf
@method('PUT')

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="clipboard-document-list" class="w-5 h-5 inline-block text-gray-400" /> Tindakan & Resep Obat
        </h3>
    </div>

    <div class="card-body">

        <div class="alert" style="background-color: #eff6ff; border-color: #bfdbfe; color: #1e40af;">
            <p class="mb-0"><x-heroicon name="information-circle" class="w-5 h-5 inline-block" /> Isi tindakan medis dan obat yang diberikan kepada pasien.</p>
        </div>

        {{-- TINDAKAN --}}
        <div class="form-group">
            <label>Tindakan <span class="text-danger">*</span></label>
            <textarea name="tindakan" class="form-control" rows="3" required
            placeholder="Contoh: Istirahat cukup, obat oral, kontrol 1 minggu">{{ old('tindakan', $pemeriksaan->tindakan !== '-' ? $pemeriksaan->tindakan : '') }}</textarea>
        </div>

        {{-- OBAT --}}
        <div class="form-group">
            <label>Obat yang Diberikan</label>

            <div id="obat-container">
                <div class="obat-item mb-2">
                    <div class="row">
                        <div class="col-md-8">
                            <select name="obat[0][id_obat]" class="form-control">
                                <option value="">-- Pilih Obat (Opsional) --</option>
                                @foreach(\App\Models\Obat::all() as $obat)
                                    <option value="{{ $obat->id }}">
                                        {{ $obat->nama }} - {{ $obat->jenis_obat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="obat[0][jumlah]" class="form-control" value="1" min="1">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-danger btn-block remove-obat">
                                <x-heroicon name="trash" class="w-4 h-4 inline-block" />
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <button type="button" id="add-obat" class="btn btn-outline-secondary btn-sm mt-2">
                <x-heroicon name="plus" class="w-4 h-4 inline-block" /> Tambah Obat
            </button>
        </div>

        {{-- TOTAL HARGA --}}
        <div class="form-group">
            <label>Total Biaya <span class="text-danger">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Rp</span>
                </div>
                <input type="number" name="total_harga" class="form-control" required min="0"
                       value="{{ old('total_harga', $pemeriksaan->total_harga) }}">
            </div>
        </div>

    </div>

    <div class="card-footer" style="background-color: #f9fafb;">
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">
                <x-heroicon name="check" class="w-4 h-4 inline-block" /> Selesaikan Pemeriksaan
            </button>
        </div>
    </div>
</div>

</form>
@stop

@push('css')
<style>
    /* Icon Utilities */
    .inline-block { display: inline-block; vertical-align: middle; }
    .w-4 { width: 1rem; }
    .h-4 { height: 1rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }
    
    /* Color System */
    .text-gray-900 { color: #111827 !important; }
    .text-gray-400 { color: #9ca3af !important; }
    
    /* Card Enhancements */
    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important; }
    .card-header.border-bottom { border-bottom: 1px solid #e5e7eb !important; }
    
    /* Typography */
    .font-weight-semibold { font-weight: 600; }
    
    /* Obat Item */
    .obat-item {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 4px;
        border-left: 4px solid #2563eb;
    }
</style>
@endpush

@push('js')
<script>
$(function(){
    let index = 1;

    $('#add-obat').click(function(){
        $('#obat-container').append(`
            <div class="obat-item mb-2">
                <div class="row">
                    <div class="col-md-8">
                        <select name="obat[${index}][id_obat]" class="form-control">
                            <option value="">-- Pilih Obat (Opsional) --</option>
                            @foreach(\App\Models\Obat::all() as $obat)
                                <option value="{{ $obat->id }}">{{ $obat->nama }} - {{ $obat->jenis_obat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="obat[${index}][jumlah]" class="form-control" value="1" min="1">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-outline-danger btn-block remove-obat">
                            <x-heroicon name="trash" class="w-4 h-4 inline-block" />
                        </button>
                    </div>
                </div>
            </div>
        `);
        index++;
    });

    $(document).on('click', '.remove-obat', function(){
        $(this).closest('.obat-item').remove();
    });
});
</script>
@endpush
