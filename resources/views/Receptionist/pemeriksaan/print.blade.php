@extends('adminlte::page')

@section('title', 'Cetak Hasil Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Cetak Hasil Pemeriksaan</h1>
        <p class="text-muted mb-0 small">Preview dokumen hasil pemeriksaan</p>
    </div>
    <div class="btn-group">
        <button class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak
        </button>
        <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@stop

@section('content')
<style>
    /* Print Area Styling */
    .print-area {
        background: white;
        max-width: 900px;
        margin: 0 auto;
        padding: 15px 20px;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
        font-size: 22pt;
    }

    .header-kop {
        background: #28a745;
        color: white;
        padding: 15px 18px;
        text-align: center;
        margin-bottom: 15px;
        border: 2px solid #28a745;
    }

    .clinic-name {
        font-size: 28px;
        font-weight: bold;
        margin-bottom: 5px;
        letter-spacing: 0.5px;
    }

    .clinic-tagline {
        font-size: 14px;
        font-style: italic;
        margin-bottom: 4px;
    }

    .clinic-info {
        font-size: 12px;
        line-height: 1.4;
    }

    .doc-info {
        border: 1px solid #000;
        padding: 10px 12px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 16pt;
    }

    .doc-number {
        font-weight: bold;
    }

    .section-header {
        border: 1px solid #000;
        border-bottom: 2px solid #000;
        padding: 10px 12px;
        margin: 18px 0 10px 0;
        font-weight: bold;
        font-size: 25pt;
        text-transform: uppercase;
        background: #f8f9fa;
    }

    .info-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
        font-size: 22pt;
    }

    .info-table td {
        padding: 8px 10px;
        vertical-align: top;
        border: 1px solid #dee2e6;
    }

    .info-table td:first-child {
        width: 28%;
        font-weight: 600;
        background: #f8f9fa;
    }

    .info-table td:nth-child(2) {
        width: 2%;
        text-align: center;
    }

    .info-table td:last-child {
        width: 70%;
    }

    .vital-grid {
        border: 1px solid #000;
        padding: 10px;
        margin-bottom: 15px;
        font-size: 22pt;
        display: flex;
        justify-content: space-between;
    }

    .vital-item {
        display: inline-block;
    }

    .vital-item strong {
        font-weight: bold;
        font-size: 25pt;
    }

    /* Kotak Kosong untuk menulis */
    .writing-box {
        border: 1px solid #000;
        min-height: 120px;
        padding: 12px;
        margin-bottom: 15px;
    }

    .footer-doc {
        margin-top: 15px;
        padding-top: 10px;
        border-top: 1px solid #000;
        text-align: center;
        font-size: 22pt;
    }

    /* Print Styles */
    @media print {
        body {
            background: white !important;
        }

        .content-wrapper,
        .print-area {
            background: white !important;
            box-shadow: none !important;
            margin: 0 !important;
            padding: 8px !important;
            max-width: 100% !important;
        }

        .main-sidebar,
        .main-header,
        .content-header,
        .main-footer,
        .btn-group,
        button {
            display: none !important;
        }

        .header-kop {
            background: #28a745 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .vital-card,
        .info-table,
        .tabel-obat,
        .tabel-administrasi {
            break-inside: avoid;
        }

        @page {
            margin: 0.5cm;
        }
    }
</style>

<div class="print-area">
    <!-- HEADER KOP -->
    <div class="header-kop">
        <div class="clinic-name">KLINIK MUTIARA BUNDA</div>
        <div class="clinic-tagline">"Kesehatan Ibu dan Anak adalah Prioritas Kami"</div>
        <div class="clinic-info">
            Jl. Kesehatan No. 123, Jakarta Pusat 10110 | Telp: (021) 1234-5678 | Email: info@mutiarabunda.com
        </div>
    </div>

    <!-- DOCUMENT INFO -->
    <div class="doc-info">
        <div class="doc-number">No: {{ $pemeriksaan->id_pemeriksaan }}</div>
        <div class="doc-date">{{ \Carbon\Carbon::parse($pemeriksaan->tanggal_periksa)->format('d M Y, H:i') }}</div>
    </div>

    <!-- DATA PASIEN -->
    <div class="section-header">DATA PASIEN</div>
    <table class="info-table">
        <tr>
            <td>Nama Pasien</td>
            <td>:</td>
            <td><strong>{{ $pemeriksaan->pasien->nama }}</strong> ({{ \Carbon\Carbon::parse($pemeriksaan->pasien->tanggal_lahir)->age }} th - {{ $pemeriksaan->pasien->jenis_kelamin === 'L' ? 'L' : 'P' }})</td>
        </tr>
    </table>

    <!-- KELUHAN & PEMERIKSAAN -->
    <div class="section-header">PEMERIKSAAN</div>
    <table class="info-table">
        <tr>
            <td>Jenis Kunjungan</td>
            <td>:</td>
            <td><strong>{{ strtoupper($jenisKunjungan) }}</strong> @if($jenisKunjungan === 'hamil' && $visitRecord && $visitRecord->usia_kehamilan) - UK: {{ $visitRecord->usia_kehamilan }} minggu @if($visitRecord->tinggi_fundus) - TFU: {{ $visitRecord->tinggi_fundus }} cm @endif @endif</td>
        </tr>
        <tr>
            <td>Keluhan</td>
            <td>:</td>
            <td>{{ $pemeriksaan->diagnosa }}</td>
        </tr>
        <tr>
            <td>Pemeriksa</td>
            <td>:</td>
            <td>{{ $pemeriksaan->nama_pemeriksa }}</td>
        </tr>
    </table>

    <div class="vital-grid">
        <div class="vital-item">Tensi: <strong>{{ $pemeriksaan->tensi }}</strong> mmHg</div>
        <div class="vital-item">Suhu: <strong>{{ $pemeriksaan->suhu }}°</strong>C</div>
        <div class="vital-item">TB: <strong>{{ $pemeriksaan->tinggi_badan }}</strong> cm</div>
        <div class="vital-item">BB: <strong>{{ $pemeriksaan->berat_badan }}</strong> kg</div>
    </div>

    {{-- <!-- TANDA VITAL -->
    <div class="section-header">TANDA VITAL</div>
     --}}

    <!-- OBAT -->
    <div class="section-header">DAFTAR OBAT</div>
    <div class="writing-box" style="min-height: 180px;"></div>

    <!-- RESEP -->
    <div class="section-header">RESEP / CATATAN MEDIS</div>
    <div class="writing-box" style="min-height: 160px;"></div>

    <!-- ADMINISTRASI -->
    <div class="section-header">ADMINISTRASI</div>
    <div class="writing-box" style="min-height: 140px;"></div>

</div>

@stop