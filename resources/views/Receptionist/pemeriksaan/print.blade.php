@extends('adminlte::page')

@section('title', 'Cetak Hasil Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center no-print">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Preview Cetak</h1>
        <p class="text-muted mb-0 small">Pastikan data sudah benar sebelum mencetak</p>
    </div>
    <div class="btn-group shadow-sm">
        <button class="btn btn-theme-primary px-4" onclick="window.print()">
            <i class="fas fa-print mr-1"></i> CETAK DOKUMEN
        </button>
        <a href="{{ route('administrasi.pemeriksaan.index') }}" class="btn btn-white border px-4">
            <i class="fas fa-times mr-1"></i> TUTUP
        </a>
    </div>
</div>
@stop

@section('content')
<style>
    /* 
       DESIGN SYSTEM: NEO-CLINICAL PRINT
       Note: Font sizes preserved as per user request (22pt, etc.)
    */
    
    .print-area {
        background: white;
        width: 105mm; /* A6 Width */
        height: 148mm; /* A6 Height */
        margin: 0 auto;
        padding: 5mm; /* Very tight padding for A6 */
        font-family: 'Inter', 'Segoe UI', Arial, sans-serif;
        color: #1a202c;
        font-size: 22pt; /* PRESERVED */
        overflow: hidden; /* Prevent spill */
        position: relative;
    }

    /* Professional Kop Klinik */
    .header-kop {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid var(--mb-success, #10b981); 
        padding-bottom: 5px;
        margin-bottom: 8px;
    }

    .clinic-branding {
        text-align: left;
    }

    .clinic-logo-placeholder {
        width: 30px;
        height: 30px;
        background: #ecfdf5;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 3px;
        border: 1px solid #d1fae5;
    }

    .clinic-name {
        font-size: 16pt; 
        font-weight: 800;
        color: #065f46;
        letter-spacing: -0.5px;
        margin: 0;
        text-transform: uppercase;
    }

    .clinic-info {
        font-size: 7.5pt;
        color: #4a5568;
        line-height: 1.2;
        margin-top: 1px;
    }

    /* Document Identification */
    .doc-meta {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 8px;
        background: #f8fafc;
        padding: 5px 8px;
        border-radius: 4px;
        border: 1px solid #e2e8f0;
    }

    .doc-title {
        font-size: 9pt;
        font-weight: 700;
        color: #2d3748;
        text-transform: uppercase;
        margin: 0;
    }

    .doc-ref {
        font-size: 9pt; 
        text-align: right;
    }

    .doc-ref strong { color: var(--mb-primary, #147d73); }

    /* Info Table Styling */
    .info-table {
        width: 100%;
        margin-bottom: 8px;
        font-size: 11pt; 
    }

    .info-table td {
        padding: 2px 0;
        vertical-align: top;
        border-bottom: 1px dashed #f1f5f9;
        line-height: 1.2;
    }

    .anc-table td {
        padding: 4px 0;
    }
    
    .info-table td strong { font-size: 12pt; }

    .label-cell {
        width: 35%;
        color: #718096;
        font-weight: 500;
    }

    .value-cell {
        width: 65%;
        font-weight: 600;
        color: #1a202c;
    }

    /* Vital Stats Grid - Compact Inline */
    .vital-stats {
        display: flex;
        gap: 4px;
        margin-bottom: 6px;
    }

    .vital-card {
        flex: 1;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 2px 3px;
        border-radius: 4px;
        text-align: center;
        line-height: 1.1;
    }

    .vital-label {
        display: block;
        font-size: 5.5pt;
        color: #718096;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .vital-value {
        font-size: 10pt; 
        font-weight: 700;
        color: #1a202c;
        line-height: 1;
    }

    .vital-unit {
        font-size: 5.5pt;
        color: #a0aec0;
    }

    /* Sections / Writing Boxes */
    .section-header {
        font-size: 11pt; 
        font-weight: 800;
        color: #2d3748;
        border-left: 3px solid var(--mb-success, #10b981);
        padding-left: 8px;
        margin: 10px 0 5px 0;
    }

    .content-box {
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        height: 35mm; /* Explicit height to fit A6 */
        padding: 5px;
        background: #fff;
    }

    /* Footer / Signature */
    .print-footer {
        margin-top: 10px;
        display: flex;
        justify-content: flex-end;
    }

    .signature-box {
        text-align: center;
        width: 140px;
        font-size: 10pt; 
    }

    .signature-line {
        margin-top: 25px;
        border-top: 1.5px solid #2d3748;
        padding-top: 3px;
        font-weight: 700;
    }

    /* Helper Classes */
    .btn-white { background: #fff; color: #4a5568; }

    /* PRINT OVERRIDES */
    @media print {
        body { background: white !important; margin: 0; padding: 0; }
        .no-print { display: none !important; }
        
        .main-sidebar, .main-header, .content-header, .main-footer {
            display: none !important;
        }

        .content-wrapper { 
            margin: 0 !important; 
            padding: 0 !important; 
            background: white !important;
        }

        .print-area {
            box-shadow: none !important;
            width: 105mm !important;
            height: 148mm !important;
            padding: 5mm !important;
            margin: 0 !important;
            border: none;
            overflow: hidden;
        }

        .header-kop { border-bottom-color: var(--mb-success, #10b981) !important; -webkit-print-color-adjust: exact; }
        .section-header { border-left-color: var(--mb-success, #10b981) !important; -webkit-print-color-adjust: exact; }

        @page {
            size: 105mm 148mm;
            margin: 0;
        }
    }
</style>

<div class="print-area">
    <!-- HEADER KOP -->
    <div class="header-kop">
        <div class="clinic-branding">
            <div class="clinic-logo-placeholder no-print">
                <i class="fas fa-heart-pulse text-theme-primary fa-2x"></i>
            </div>
            <h1 class="clinic-name">BPM MUTIARA BUNDA</h1>
            <div class="clinic-info">
                Jl. Kopen - Janti, Beji, Kopen, Teras, Boyolali<br>
                Telp: (085)725594681 | Email: bpmmutiarabunda@gmail.com
            </div>
        </div>
        <div class="text-right d-none d-sm-block">
            <div class="text-muted small">SURAT HASIL PEMERIKSAAN</div>
        </div>
    </div>

    <!-- DOCUMENT INFO -->
    <div class="doc-meta">
        <div>
            <h2 class="doc-title">Rekam Kunjungan</h2>
        </div>
        <div class="doc-ref">
            No: <strong>#{{ $pemeriksaan->id_pemeriksaan }}</strong><br>
            <small class="text-muted">{{ \Carbon\Carbon::parse($pemeriksaan->tanggal_periksa)->format('d M Y, H:i') }}</small>
        </div>
    </div>

    @php
        $alamatParts = array_filter([
            $pemeriksaan->pasien->alamat ?? null,
            (!empty($pemeriksaan->pasien?->dukuh) ? 'Dukuh ' . $pemeriksaan->pasien->dukuh : null),
            (!empty($pemeriksaan->pasien?->rt) || !empty($pemeriksaan->pasien?->rw))
                ? 'RT ' . ($pemeriksaan->pasien->rt ?? '-') . '/RW ' . ($pemeriksaan->pasien->rw ?? '-')
                : null,
            $pemeriksaan->pasien->desa ?? null,
            $pemeriksaan->pasien->kecamatan ?? null,
            $pemeriksaan->pasien->kabupaten ?? null,
        ]);
        $alamatLengkap = !empty($alamatParts) ? implode(', ', $alamatParts) : '-';
    @endphp

    <!-- DATA PASIEN -->
    <table class="info-table">
        <tr>
            <td class="label-cell">Nama Pasien</td>
            <td class="value-cell">{{ $pemeriksaan->pasien->nama }}</td>
        </tr>
        <tr>
            <td class="label-cell">Identitas</td>
            <td class="value-cell">{{ $pemeriksaan->pasien->umur_lengkap }} | {{ $pemeriksaan->pasien->jenis_kelamin }}</td>
        </tr>
        <tr>
            <td class="label-cell">Alamat</td>
            <td class="value-cell">{{ $alamatLengkap }}</td>
        </tr>
        <tr>
            <td class="label-cell">Jenis Layanan</td>
            <td class="value-cell">
                @switch($jenisKunjungan)
                    @case('hamil') PEMERIKSAAN IBU HAMIL @break
                    @case('anak') PEMERIKSAAN ANAK @break
                    @case('imunisasi') IMUNISASI @break
                    @case('kb') KONSEPSI KB @break
                    @default KONSULTASI UMUM @break
                @endswitch
            </td>
        </tr>
        <tr>
            <td class="label-cell">Keluhan</td>
            <td class="value-cell">{{ $pemeriksaan->diagnosa }}</td>
        </tr>
    </table>

    <!-- VITAL STATS -->
    <div class="vital-stats">
        <div class="vital-card">
            <span class="vital-label">Tensi</span>
            <span class="vital-value">{{ $pemeriksaan->tensi }}</span>
            <span class="vital-unit">mmHg</span>
        </div>
        <div class="vital-card">
            <span class="vital-label">Suhu</span>
            <span class="vital-value">{{ $pemeriksaan->suhu }}°</span>
            <span class="vital-unit">C</span>
        </div>
        <div class="vital-card">
            <span class="vital-label">Tinggi</span>
            <span class="vital-value">{{ $pemeriksaan->tinggi_badan }}</span>
            <span class="vital-unit">cm</span>
        </div>
        <div class="vital-card">
            <span class="vital-label">Berat</span>
            <span class="vital-value">{{ $pemeriksaan->berat_badan }}</span>
            <span class="vital-unit">kg</span>
        </div>
    </div>

    <!-- SECTIONS -->

    @if($jenisKunjungan === 'hamil' && $pemeriksaan->visit->pregnancyRecord)
        <div class="section-header">DATA KEBIDANAN / ANC</div>
        <div class="content-box mb-2" style="height: auto; font-size: 9pt; padding: 6px; min-height: 25mm;">
            <table style="width: 100%; margin-bottom: 0; line-height: 1.4;" class="info-table anc-table">
                <tr>
                    <td class="label-cell" style="width: 25%;">GPA</td>
                    <td class="value-cell" style="width: 25%;">{{ $pemeriksaan->visit->pregnancyRecord->gpa ?? '' }}</td>
                    <td class="label-cell" style="width: 25%; padding-left: 10px;">HPHT</td>
                    <td class="value-cell" style="width: 25%;">{{ $pemeriksaan->visit->pregnancyRecord->hpht ? \Carbon\Carbon::parse($pemeriksaan->visit->pregnancyRecord->hpht)->format('d M Y') : '' }}</td>
                </tr>
                <tr>
                    <td class="label-cell">Usia Kehamilan</td>
                    <td class="value-cell">{{ $pemeriksaan->visit->pregnancyRecord->usia_kehamilan ? $pemeriksaan->visit->pregnancyRecord->usia_kehamilan . ' mg' : '' }}</td>
                    <td class="label-cell" style="padding-left: 10px;">HPL</td>
                    <td class="value-cell">{{ $pemeriksaan->visit->pregnancyRecord->hpl ? \Carbon\Carbon::parse($pemeriksaan->visit->pregnancyRecord->hpl)->format('d M Y') : '' }}</td>
                </tr>
                <tr>
                    <td class="label-cell">LILA</td>
                    <td class="value-cell">{{ $pemeriksaan->visit->pregnancyRecord->lila ? $pemeriksaan->visit->pregnancyRecord->lila . ' cm' : '' }}</td>
                    <td class="label-cell" style="padding-left: 10px;">Status Gizi</td>
                    <td class="value-cell">{{ ($pemeriksaan->visit->pregnancyRecord->lila && $pemeriksaan->visit->pregnancyRecord->lila < 23.5) ? 'KEK (Kurang)' : 'Normal' }}</td>
                </tr>
                <tr>
                    <td class="label-cell">TFU</td>
                    <td class="value-cell">{{ $pemeriksaan->visit->pregnancyRecord->tinggi_fundus ? $pemeriksaan->visit->pregnancyRecord->tinggi_fundus . ' cm' : '' }}</td>
                    <td class="label-cell" style="padding-left: 10px;">DJJ</td>
                    <td class="value-cell">{{ $pemeriksaan->visit->pregnancyRecord->djj ?? '' }}</td>
                </tr>
            </table>
            @if($pemeriksaan->visit->pregnancyRecord->tindakan_saran && $pemeriksaan->visit->pregnancyRecord->tindakan_saran !== '-')
                <div style="margin-top: 5px; border-top: 1px dashed #e2e8f0; padding-top: 4px;">
                    <strong>Tindakan Medis / Saran: </strong> {{ $pemeriksaan->visit->pregnancyRecord->tindakan_saran }}
                </div>
            @endif
        </div>
    @endif

    @if($jenisKunjungan !== 'hamil')
        <div class="section-header">TINDAKAN / RESEP OBAT</div>
        <div class="content-box" style="height: auto; min-height: 25mm; font-size: 10pt; padding: 6px;">
            @if($pemeriksaan->catatan_medis)
                <div style="margin-bottom: 5px;">
                    <strong>Instruksi:</strong> {{ $pemeriksaan->catatan_medis }}
                </div>
            @endif
            
            @if($pemeriksaan->obatPemeriksaan && $pemeriksaan->obatPemeriksaan->count() > 0)
                <ul style="margin: 5px 0 0 15px; padding: 0;">
                    @foreach($pemeriksaan->obatPemeriksaan as $op)
                        <li>{{ $op->obat->nama ?? 'Obat' }} ({{ $op->jumlah }} buah)</li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif

    <!-- SIGNATURE -->
    <div class="print-footer">
        <div class="signature-box">
            <p class="mb-0">Pemeriksa,</p>
            <div class="signature-line">
                {{ $pemeriksaan->nama_pemeriksa }}
            </div>
        </div>
    </div>
</div>

@stop