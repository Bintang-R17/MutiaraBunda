<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pemeriksaan - {{ $pemeriksaan->pasien->nama ?? 'Pasien' }}</title>
    <style>
        /* Menghilangkan header & footer bawaan browser (Tanggal, URL, dll) */
        @page {
            margin: 0; 
        }

        /* Pengaturan kertas thermal (58mm) */
        body {
            margin: 0;
            padding: 2mm; 
            font-family: 'Courier New', Courier, monospace; 
            font-size: 12px;
            color: #000;
            background: #fff;
            width: 58mm; 
        }

        /* Mempertahankan enter dan spasi persis struk kasir */
        pre {
            margin: 0;
            white-space: pre-wrap; 
            word-wrap: break-word;
            font-family: inherit;
        }
    </style>
</head>
<body>
<pre>
BPM MUTIARA BUNDA
Jl. Kopen-Janti, Beji, Kopen
Telp: (085)725594681
================================
HASIL PEMERIKSAAN
No : #{{ $pemeriksaan->id_pemeriksaan }}
Tgl: {{ \Carbon\Carbon::parse($pemeriksaan->tanggal_periksa)->format('d M Y, H:i') }}
================================
@php
    $alamatParts = array_filter([
        $pemeriksaan->pasien->alamat ?? null,
        (!empty($pemeriksaan->pasien?->dukuh) ? 'Dkh ' . $pemeriksaan->pasien->dukuh : null),
        (!empty($pemeriksaan->pasien?->rt) || !empty($pemeriksaan->pasien?->rw)) ? 'RT ' . ($pemeriksaan->pasien->rt ?? '-') . '/RW ' . ($pemeriksaan->pasien->rw ?? '-') : null,
        $pemeriksaan->pasien->desa ?? null,
    ]);
    $alamatLengkap = !empty($alamatParts) ? implode(', ', $alamatParts) : '-';
    
    $layanan = 'KONSULTASI UMUM';
    $jenisKunjungan = $jenisKunjungan ?? 'umum';
    if($jenisKunjungan == 'hamil') $layanan = 'PEMERIKSAAN IBU HAMIL';
    if($jenisKunjungan == 'anak') $layanan = 'PEMERIKSAAN ANAK';
    if($jenisKunjungan == 'imunisasi') $layanan = 'IMUNISASI';
    if($jenisKunjungan == 'kb') $layanan = 'KONSEPSI KB';
@endphp
Nama   : {{ $pemeriksaan->pasien->nama }}
Ident  : {{ $pemeriksaan->pasien->umur_lengkap }} | {{ $pemeriksaan->pasien->jenis_kelamin }}
Alamat : {{ $alamatLengkap }}
Layanan: {{ $layanan }}
Keluhan: {{ $pemeriksaan->diagnosa ?: '-' }}
--------------------------------
[VITAL STATS]
TD: {{ $pemeriksaan->tensi ?: '-' }} mmHg | Suhu: {{ $pemeriksaan->suhu ?: '-' }}C
TB: {{ $pemeriksaan->tinggi_badan ?: '-' }} cm | BB: {{ $pemeriksaan->berat_badan ?: '-' }} kg
--------------------------------
@if($jenisKunjungan === 'hamil' && $pemeriksaan->visit && $pemeriksaan->visit->pregnancyRecord)
[DATA KEBIDANAN / ANC]
GPA : {{ $pemeriksaan->visit->pregnancyRecord->gpa ?? '-' }}
HPHT: {{ $pemeriksaan->visit->pregnancyRecord->hpht ? \Carbon\Carbon::parse($pemeriksaan->visit->pregnancyRecord->hpht)->format('d/m/Y') : '-' }}
UK  : {{ $pemeriksaan->visit->pregnancyRecord->usia_kehamilan ? $pemeriksaan->visit->pregnancyRecord->usia_kehamilan . ' mg' : '-' }}
HPL : {{ $pemeriksaan->visit->pregnancyRecord->hpl ? \Carbon\Carbon::parse($pemeriksaan->visit->pregnancyRecord->hpl)->format('d/m/Y') : '-' }}
LILA: {{ $pemeriksaan->visit->pregnancyRecord->lila ? $pemeriksaan->visit->pregnancyRecord->lila . ' cm' : '-' }} ({{ ($pemeriksaan->visit->pregnancyRecord->lila && $pemeriksaan->visit->pregnancyRecord->lila < 23.5) ? 'KEK' : 'Normal' }})
TFU : {{ $pemeriksaan->visit->pregnancyRecord->tinggi_fundus ? $pemeriksaan->visit->pregnancyRecord->tinggi_fundus . ' cm' : '-' }}
DJJ : {{ $pemeriksaan->visit->pregnancyRecord->djj ?? '-' }}
@if($pemeriksaan->visit->pregnancyRecord->tindakan_saran && $pemeriksaan->visit->pregnancyRecord->tindakan_saran !== '-')
Saran: {{ $pemeriksaan->visit->pregnancyRecord->tindakan_saran }}
@endif
@else
[TINDAKAN / RESEP OBAT]
@if($pemeriksaan->catatan_medis)
Instruksi: {{ $pemeriksaan->catatan_medis }}
@endif
@if($pemeriksaan->obatPemeriksaan && $pemeriksaan->obatPemeriksaan->count() > 0)
Obat:
@foreach($pemeriksaan->obatPemeriksaan as $op)
- {{ $op->obat->nama ?? 'Obat' }} ({{ $op->jumlah }})
@endforeach
@endif
@endif
================================
Pemeriksa:


{{ $pemeriksaan->nama_pemeriksa }}



</pre>
</body>
</html>