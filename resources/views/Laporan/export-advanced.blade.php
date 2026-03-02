<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Export Laporan Advanced</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .info {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <h2>LAPORAN ADVANCED - BPM MUTIARA BUNDA</h2>
    
    <div class="info">
        <strong>Filter yang Diterapkan:</strong><br>
        @if($request->filled('tanggal_mulai'))
            Tanggal Mulai: {{ \Carbon\Carbon::parse($request->tanggal_mulai)->format('d/m/Y') }}<br>
        @endif
        @if($request->filled('tanggal_selesai'))
            Tanggal Selesai: {{ \Carbon\Carbon::parse($request->tanggal_selesai)->format('d/m/Y') }}<br>
        @endif
        @if($request->filled('jenis_kunjungan'))
            Jenis Kunjungan: {{ ucfirst($request->jenis_kunjungan) }}<br>
        @endif
        @if($request->filled('status'))
            Status: {{ ucfirst($request->status) }}<br>
        @endif
        @if($request->filled('pemeriksa'))
            Pemeriksa: {{ $request->pemeriksa }}<br>
        @endif
        Tanggal Export: {{ date('d/m/Y H:i:s') }}<br>
        Total Records: {{ count($data) }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">ID Pemeriksaan</th>
                <th width="12%">Tanggal</th>
                <th width="15%">Nama Pasien</th>
                <th width="8%">Umur</th>
                <th width="10%">Jenis Kunjungan</th>
                <th width="15%">Diagnosa</th>
                <th width="10%">Pemeriksa</th>
                <th width="10%" class="text-right">Total Harga</th>
                <th width="5%">Status</th>
            </tr>
        </thead>
        <tbody>
            @php $totalHarga = 0; @endphp
            @foreach($data as $index => $item)
                @php $totalHarga += $item->total_harga; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->id_pemeriksaan }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d/m/Y H:i') }}</td>
                    <td>{{ $item->pasien->nama ?? '-' }}</td>
                    <td class="text-center">{{ $item->umur }} tahun</td>
                    <td>{{ $item->visit ? ucfirst($item->visit->jenis_kunjungan) : '-' }}</td>
                    <td>{{ $item->diagnosa }}</td>
                    <td>{{ $item->nama_pemeriksa }}</td>
                    <td class="text-right">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $item->status }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="8" class="text-right">TOTAL PENDAPATAN:</th>
                <th class="text-right">Rp {{ number_format($totalHarga, 0, ',', '.') }}</th>
                <th></th>
            </tr>
            <tr>
                <th colspan="8" class="text-right">RATA-RATA PER TRANSAKSI:</th>
                <th class="text-right">Rp {{ count($data) > 0 ? number_format($totalHarga / count($data), 0, ',', '.') : 0 }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    @if($request->filled('harga_min') || $request->filled('harga_max'))
        <br>
        <div class="info">
            <strong>Filter Harga:</strong>
            @if($request->filled('harga_min'))
                Minimum: Rp {{ number_format($request->harga_min, 0, ',', '.') }}
            @endif
            @if($request->filled('harga_max'))
                Maximum: Rp {{ number_format($request->harga_max, 0, ',', '.') }}
            @endif
        </div>
    @endif

</body>
</html>
