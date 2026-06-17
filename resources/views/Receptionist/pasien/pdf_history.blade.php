<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Riwayat Pemeriksaan - {{ $pasien->nama }}</title>
    <style>
        @page {
            margin: 0;
        }

        body {
            margin: 0;
            padding: 4mm;
            width: 105mm;
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.35;
            color: #000;
            background: #fff;
        }

        pre {
            margin: 0;
            white-space: pre-wrap;
            word-wrap: break-word;
            font-family: inherit;
        }
    </style>
</head>
<body>

@php
    $line = str_repeat('=', 42);
    $dash = str_repeat('-', 42);
@endphp

<pre>RIWAYAT PEMERIKSAAN
BPM Mutiara Bunda
{{ $line }}
Nama : {{ $pasien->nama }}
Umur : {{ $pasien->tanggal_lahir ? $pasien->umur_lengkap : '-' }}
JK   : {{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
Telp : {{ $pasien->no_telp ?? '-' }}
{{ $line }}
@forelse($history as $item)
Tgl  : {{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d/m/y H:i') }}
Pet  : {{ $item->nama_pemeriksa }}
Vital:
@if($item->tensi && $item->tensi != '-') TD : {{ $item->tensi }}
@endif
@if($item->suhu && $item->suhu > 0) Suhu: {{ $item->suhu }} C
@endif
@if($item->tinggi_badan && $item->tinggi_badan > 0) TB  : {{ $item->tinggi_badan }}
@endif
@if($item->berat_badan && $item->berat_badan > 0) BB  : {{ $item->berat_badan }}
@endif
Dx   : {{ $item->diagnosa ?: '-' }}
Tdk  : {{ $item->tindakan && $item->tindakan != '-' ? $item->tindakan : '-' }}
Obat :
@if($item->obatPemeriksaan && $item->obatPemeriksaan->count() > 0)
@foreach($item->obatPemeriksaan as $obatItem)
- {{ $obatItem->obat->nama ?? 'N/A' }} ({{ $obatItem->jumlah }})
@endforeach
@else
-
@endif
Harga: {{ $item->total_harga && $item->total_harga > 0 ? number_format($item->total_harga, 0, ',', '.') : '-' }}
{{ $dash }}
@empty
Tidak ada riwayat pemeriksaan.
{{ $dash }}
@endforelse
Print: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</pre>

</body>
</html>
