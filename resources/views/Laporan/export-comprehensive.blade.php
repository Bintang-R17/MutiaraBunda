<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Terintegrasi</title>
    <style>
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .header-cell { background-color: #f3f4f6; border: 1px solid #000; }
        .border { border: 1px solid #000; }
        .bg-identity { background-color: #e0e7ff; }
        .bg-vital { background-color: #fce7f3; }
        .bg-clinical { background-color: #cffafe; }
        .bg-finance { background-color: #d1fae5; }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th colspan="19" class="text-center font-bold" style="font-size: 16px;">LAPORAN TERINTEGRASI MUTIARA BUNDA (CONSOLIDATED)</th>
            </tr>
            <tr>
                <th colspan="19" class="text-center">Periode: {{ request('tanggal_mulai', 'Semua') }} s/d {{ request('tanggal_selesai', 'Semua') }} | Jenis: {{ request('jenis_kunjungan', 'Semua') }}</th>
            </tr>
            <tr>
                <th colspan="19" class="text-center small">Tanggal Export: {{ date('d/m/Y H:i') }}</th>
            </tr>
            <tr></tr>
            <tr>
                <th rowspan="2" class="header-cell border text-center">No</th>
                <th colspan="5" class="header-cell border text-center bg-identity">Identitas Pasien & Keluarga</th>
                <th colspan="4" class="header-cell border text-center bg-vital">Vital Stats</th>
                <th colspan="7" class="header-cell border text-center bg-clinical">Data Klinis & Sub-Records Khusus</th>
                <th colspan="2" class="header-cell border text-center bg-finance">Biaya & Status</th>
            </tr>
            <tr>
                <th class="header-cell border">Nama Pasien</th>
                <th class="header-cell border">Kepala Keluarga</th>
                <th class="header-cell border">NIK</th>
                <th class="header-cell border">Tgl Lahir</th>
                <th class="header-cell border">No. Telp</th>
                
                <th class="header-cell border">TB (cm)</th>
                <th class="header-cell border">BB (kg)</th>
                <th class="header-cell border">Tensi (mmHg)</th>
                <th class="header-cell border">Suhu (&deg;C)</th>

                <th class="header-cell border">Waktu Periksa</th>
                <th class="header-cell border">Jenis</th>
                <th class="header-cell border">Diagnosa / Keluhan Utama</th>
                
                {{-- KHUSUS COLUMNS --}}
                <th class="header-cell border">Detail Khusus (Hamil/Pemeriksaan/KB)</th>
                <th class="header-cell border">HPHT (Hamil)</th>
                <th class="header-cell border">Usia Hamil (mg)</th>
                
                <th class="header-cell border">Pemeriksa</th>

                <th class="header-cell border">Obat & Alkes</th>
                <th class="header-cell border">Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @php
                $groupedExport = [];
                $curGroup = null;
                foreach ($data as $item) {
                    if ($curGroup === null || $curGroup['id_pasien'] !== $item->id_pasien) {
                        if ($curGroup !== null) { $groupedExport[] = $curGroup; }
                        $curGroup = ['id_pasien' => $item->id_pasien, 'items' => collect(), 'subtotal' => 0];
                    }
                    $curGroup['items']->push($item);
                    $curGroup['subtotal'] += $item->total_harga;
                }
                if ($curGroup !== null) { $groupedExport[] = $curGroup; }
                $rowNum = 1;
            @endphp
            @foreach($groupedExport as $gIdx => $group)
            @foreach($group['items'] as $kIdx => $item)
                <tr style="{{ $gIdx % 2 !== 0 ? 'background-color: #f1f5f9;' : '' }}">
                    <td class="border text-center">{{ $rowNum++ }}</td>
                    <td class="border">{{ $item->pasien->nama ?? '-' }}{{ $group['items']->count() > 1 ? ' (Ke-'.($kIdx+1).')' : '' }}</td>
                    <td class="border">{{ $item->pasien->nama_kk ?? '-' }}</td>
                    <td class="border" style="mso-number-format:'\@';">{{ $item->pasien->nik_secure ?? '-' }}</td>
                    <td class="border">{{ $item->pasien->tanggal_lahir ? \Carbon\Carbon::parse($item->pasien->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                    <td class="border" style="mso-number-format:'\@';">{{ $item->pasien->no_telp ?? '-' }}</td>

                    <td class="border text-center">{{ $item->tinggi_badan ?? '-' }}</td>
                    <td class="border text-center">{{ $item->berat_badan ?? '-' }}</td>
                    <td class="border text-center">{{ $item->tensi ?? '-' }}</td>
                    <td class="border text-center">{{ $item->suhu ?? '-' }}</td>

                    <td class="border">{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d/m/Y H:i') }}</td>
                    <td class="border">{{ ucfirst($item->visit->jenis_kunjungan ?? 'N/A') }}</td>
                    <td class="border">
                        @if($item->visit && $item->visit->jenis_kunjungan == 'umum' && $item->visit->generalRecord)
                            [Keluhan: {{ $item->visit->generalRecord->keluhan }}] 
                        @endif
                        {{ $item->diagnosa }}
                    </td>
                    
                    {{-- DYNAMIC DATA FOR EXCEL --}}
                    <td class="border">
                        @if($item->visit)
                            @php $v = $item->visit; @endphp
                            @if($v->jenis_kunjungan == 'hamil' && $v->pregnancyRecord)
                                LILA: {{ $v->pregnancyRecord->lila ?? '-' }}cm; TFU: {{ $v->pregnancyRecord->tinggi_fundus ?? '-' }}cm;
                            @elseif($v->jenis_kunjungan == 'imunisasi' && $v->immunizationRecords->isNotEmpty())
                                Vaksin: {{ $v->immunizationRecords->map(fn ($record) => $record->jenis_imunisasi . ' (Ke-' . $record->dosis_ke . ')')->implode('; ') }};
                            @elseif($v->jenis_kunjungan == 'kb' && $v->kbRecord)
                                Metode: {{ $v->kbRecord->metode_kb }}; Detail: {{ $v->kbRecord->jenis_detail }};
                            @else
                                -
                            @endif
                        @else
                            -
                        @endif
                    </td>
                    <td class="border">
                        @php
                            $hpht = ($item->visit && $item->visit->jenis_kunjungan == 'hamil' && $item->visit->pregnancyRecord)
                                ? $item->visit->pregnancyRecord->hpht
                                : null;
                        @endphp
                        {{ $hpht ? \Carbon\Carbon::parse($hpht)->format('d/m/Y') : '-' }}
                    </td>
                    <td class="border">
                        {{ ($item->visit && $item->visit->jenis_kunjungan == 'hamil' && $item->visit->pregnancyRecord) ? $item->visit->pregnancyRecord->usia_kehamilan : '-' }}
                    </td>

                    <td class="border">{{ $item->nama_pemeriksa ?? '-' }}</td>

                    <td class="border">
                        @if($item->obatPemeriksaan->count() > 0)
                            @foreach($item->obatPemeriksaan as $op)
                                {{ $op->obat->nama_obat ?? $op->obat->nama ?? 'N/A' }} ({{ $op->jumlah }});
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                    <td class="border text-right">{{ $item->total_harga }}</td>
                </tr>
            @endforeach
            @if($group['items']->count() > 1)
                <tr style="background-color: #fffbeb; font-weight: bold;">
                    <td colspan="18" class="border text-right" style="border-top: 2px solid var(--mb-warning, #f59e0b);">Subtotal {{ $group['items']->first()->pasien->nama ?? '' }} ({{ $group['items']->count() }} kunjungan)</td>
                    <td class="border text-right" style="border-top: 2px solid var(--mb-warning, #f59e0b);">{{ $group['subtotal'] }}</td>
                </tr>
            @endif
            @endforeach
        </tbody>
    </table>
</body>
</html>
