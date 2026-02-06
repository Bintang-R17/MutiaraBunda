<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Riwayat Pemeriksaan - {{ $pasien->nama }}</title>
</head>
<body>

<font size="1">

<center>
    <b>RIWAYAT PEMERIKSAAN</b><br>
    Klinik Mutiara Bunda
</center>

<hr>

<b>{{ $pasien->nama }}</b><br>
Umur: {{ $pasien->tanggal_lahir ? \Carbon\Carbon::parse($pasien->tanggal_lahir)->age : '-' }} th<br>
JK: {{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}<br>
Telp: {{ $pasien->no_telp ?? '-' }}

<br><br>

<table width="100%" border="1" cellspacing="0" cellpadding="2">
    <thead>
        <tr>
            <th>Tgl</th>
            <th>Vital</th>
            <th>Diagnosa</th>
            <th>Tindakan / Obat</th>
            <th>Rp</th>
        </tr>
    </thead>
    <tbody>
        @foreach($history as $item)
        <tr>
            <td>
                {{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d/m/y') }}<br>
                {{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('H:i') }}<br>
                {{ $item->nama_pemeriksa }}
            </td>
            <td>
                @if($item->tensi && $item->tensi != '-') TD: {{ $item->tensi }}<br>@endif
                @if($item->suhu && $item->suhu > 0) S: {{ $item->suhu }}°C<br>@endif
                @if($item->tinggi_badan && $item->tinggi_badan > 0) TB: {{ $item->tinggi_badan }}<br>@endif
                @if($item->berat_badan && $item->berat_badan > 0) BB: {{ $item->berat_badan }}@endif
            </td>
            <td>
                {{ $item->diagnosa }}
            </td>
            <td>
                @if($item->tindakan && $item->tindakan != '-')
                    T: {{ $item->tindakan }}<br>
                @endif

                @if($item->obatPemeriksaan && $item->obatPemeriksaan->count() > 0)
                    O:
                    @foreach($item->obatPemeriksaan as $obatItem)
                        {{ $obatItem->obat->nama ?? 'N/A' }}
                        ({{ $obatItem->jumlah }}){{ !$loop->last ? ', ' : '' }}
                    @endforeach
                @endif
            </td>
            <td align="right">
                @if($item->total_harga && $item->total_harga > 0)
                    {{ number_format($item->total_harga, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<br>

Print: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}

</font>

</body>
</html>
