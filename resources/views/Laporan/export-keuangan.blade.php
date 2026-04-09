<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - {{ $namaBulan }} {{ $tahun }}</title>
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
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    @php
        $labelJenis = match ($jenisPasien ?? null) {
            'umum' => 'Umum',
            'hamil' => 'Ibu Hamil',
            'anak' => 'Anak',
            'imunisasi' => 'Imunisasi',
            'kb' => 'KB',
            default => 'Semua Jenis Pasien',
        };
    @endphp

    <h3 style="margin: 0 0 6px 0;">Laporan Keuangan - {{ $labelJenis }}</h3>
    <p style="margin: 0 0 2px 0;">Periode: {{ $namaBulan }} {{ $tahun }}</p>
    <p style="margin: 0 0 14px 0;">Export: {{ now()->format('d/m/Y H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pasien</th>
                <th>Umur</th>
                <th>Pemeriksa</th>
                <th>Jenis</th>
                <th>Status</th>
                <th>Diagnosa</th>
                <th>Keluhan</th>
                <th>Obat/Alkes</th>
                <th class="text-right">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($detailTransaksi as $index => $trx)
                @php
                    $obat = $trx->obatPemeriksaan->map(function ($op) {
                        return ($op->obat->nama_obat ?? $op->obat->nama ?? 'N/A') . ' x' . ($op->jumlah ?? 0);
                    })->implode(', ');
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($trx->tanggal_periksa)->format('d/m/Y H:i') }}</td>
                    <td>{{ $trx->pasien->nama ?? '-' }}</td>
                    <td>{{ $trx->pasien?->umur_lengkap ?? '-' }}</td>
                    <td>{{ $trx->nama_pemeriksa ?? '-' }}</td>
                    <td>{{ strtoupper($trx->visit->jenis_kunjungan ?? 'N/A') }}</td>
                    <td>{{ strtoupper($trx->status ?? '-') }}</td>
                    <td>{{ $trx->diagnosa ?? '-' }}</td>
                    <td>{{ $trx->visit?->generalRecord?->keluhan ?? '-' }}</td>
                    <td>{{ $obat ?: '-' }}</td>
                    <td class="text-right">{{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center">Tidak ada transaksi completed pada periode ini</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="10" class="text-right">TOTAL SELURUH TRANSAKSI</th>
                <th class="text-right">Rp {{ number_format($totalBulanan ?? 0, 0, ',', '.') }}</th>
            </tr>
            <tr>
                <th colspan="10" class="text-right">JUMLAH TRANSAKSI</th>
                <th class="text-right">{{ number_format($totalTransaksi ?? 0, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
