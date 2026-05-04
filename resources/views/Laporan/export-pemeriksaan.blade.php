<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Pemeriksaan - {{ $namaBulan }} {{ $tahun }}</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>BPM MUTIARA BUNDA</h2>
        <h3>LAPORAN PEMERIKSAAN BULANAN</h3>
        <h4>Periode: {{ $namaBulan }} {{ $tahun }}</h4>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pemeriksaan</th>
                <th>Tanggal</th>
                <th>Nama Pasien</th>
                <th>NIK</th>
                <th>Nama KK</th>
                <th>Alamat</th>
                <th>Dukuh</th>
                <th>RT</th>
                <th>RW</th>
                <th>Desa</th>
                <th>Kecamatan</th>
                <th>No. Telepon</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Kunjungan Ke-</th>
                <th>Jenis Kunjungan</th>
                <th>Tensi</th>
                <th>Suhu (°C)</th>
                <th>Tinggi Badan (cm)</th>
                <th>Berat Badan (kg)</th>
                <th>Nama Pemeriksa</th>
                <th>Diagnosa</th>
                <th>Tindakan</th>
                <th>Obat-obatan</th>
                <th>Total Biaya (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pemeriksaan as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->id_pemeriksaan }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d/m/Y') }}</td>
                    <td>{{ $item->visit->patient->nama }}</td>
                    <td>{{ $item->visit->patient->nik_secure ?? '-' }}</td>
                    <td>{{ $item->visit->patient->nama_kk }}</td>
                    <td>{{ $item->visit->patient->alamat }}</td>
                    <td>{{ $item->visit->patient->dukuh ?? '-' }}</td>
                    <td>{{ $item->visit->patient->rt ?? '-' }}</td>
                    <td>{{ $item->visit->patient->rw ?? '-' }}</td>
                    <td>{{ $item->visit->patient->desa ?? '-' }}</td>
                    <td>{{ $item->visit->patient->kecamatan ?? '-' }}</td>
                    <td>{{ $item->visit->patient->no_telp ?? '-' }}</td>
                    <td>{{ $item->visit->patient->tanggal_lahir ? \Carbon\Carbon::parse($item->visit->patient->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ $item->visit->patient->jenis_kelamin }}</td>
                    <td class="text-center">{{ $item->kunjungan_ke }}</td>
                    <td>{{ $item->visit->jenis_kunjungan }}</td>
                    <td>{{ $item->tensi ?? '-' }}</td>
                    <td class="text-center">{{ $item->suhu ?? '-' }}</td>
                    <td class="text-center">{{ $item->tinggi_badan ?? '-' }}</td>
                    <td class="text-center">{{ $item->berat_badan ?? '-' }}</td>
                    <td>{{ $item->nama_pemeriksa ?? '-' }}</td>
                    <td>{{ $item->diagnosa ?? '-' }}</td>
                    <td>{{ $item->tindakan ?? '-' }}</td>
                    <td>
                        @if($item->obatPemeriksaan->count() > 0)
                            @foreach($item->obatPemeriksaan as $obat)
                                • {{ $obat->obat->nama_obat ?? $obat->obat->nama ?? 'N/A' }} ({{ $obat->jumlah }}x)
                                @if(!$loop->last), @endif
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td class="text-right">{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $item->status === 'completed' ? 'Selesai' : 'Pending' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="27" class="text-center">Tidak ada data pemeriksaan pada periode ini</td>
                </tr>
            @endforelse
        </tbody>
        @if($pemeriksaan->count() > 0)
            <tfoot>
                <tr>
                    <th colspan="25" class="text-right">TOTAL PENDAPATAN:</th>
                    <th class="text-right">{{ number_format($pemeriksaan->sum('total_harga'), 0, ',', '.') }}</th>
                    <th></th>
                </tr>
            </tfoot>
        @endif
    </table>

    <br><br>
    <table style="border: none; width: 100%;">
        <tr style="border: none;">
            <td style="border: none; width: 50%;"></td>
            <td style="border: none; width: 50%; text-align: center;">
                <p>Dicetak tanggal: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</p>
                <br><br><br>
                <p>_______________________</p>
                <p>Petugas</p>
            </td>
        </tr>
    </table>
</body>
</html>
