@extends('adminlte::page')

@section('title', 'Laporan Pemeriksaan Bulanan')

@section('content_header')
    <h1><i class="fas fa-file-medical"></i> Laporan Pemeriksaan Bulanan</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-filter"></i> Filter Laporan</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('administrasi.laporan.pemeriksaan') }}" method="GET">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Bulan</label>
                        <select name="bulan" class="form-control">
                            @for($i = 1; $i <= 12; $i++)
                                <option value="{{ sprintf('%02d', $i) }}" {{ $bulan == sprintf('%02d', $i) ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Tahun</label>
                        <select name="tahun" class="form-control">
                            @for($y = date('Y'); $y >= date('Y') - 5; $y--)
                                <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <label>&nbsp;</label>
                    <div>
                        <button type="submit" class="btn btn-theme-primary">
                            <i class="fas fa-search"></i> Tampilkan
                        </button>
                        <a href="{{ route('administrasi.laporan.pemeriksaan.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card" id="printable-area">
    <div class="card-header bg-theme-primary">
        <h3 class="card-title">
            <i class="fas fa-table"></i> 
            Laporan Pemeriksaan - {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
        </h3>
        <div class="card-tools">
            <span class="badge badge-light">{{ $pemeriksaan->count() }} Pemeriksaan</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered" id="laporanTable" style="white-space: nowrap;">
                <thead class="bg-light">
                    <tr>
                        <th width="2%">No</th>
                        <th width="6%">ID Pemeriksaan</th>
                        <th width="6%">Tanggal</th>
                        <th width="8%">Nama Pasien</th>
                        <th width="8%">NIK</th>
                        <th width="8%">Nama KK</th>
                        <th width="10%">Alamat Lengkap</th>
                        <th width="4%">Dukuh</th>
                        <th width="3%">RT</th>
                        <th width="3%">RW</th>
                        <th width="6%">Desa</th>
                        <th width="6%">Kecamatan</th>
                        <th width="6%">No. Telepon</th>
                        <th width="6%">Tgl Lahir</th>
                        <th width="4%">L/P</th>
                        <th width="4%">Kunjungan Ke-</th>
                        <th width="8%">Jenis Kunjungan</th>
                        <th width="5%">Tensi</th>
                        <th width="4%">Suhu</th>
                        <th width="4%">TB (cm)</th>
                        <th width="4%">BB (kg)</th>
                        <th width="8%">Pemeriksa</th>
                        <th width="12%">Diagnosa</th>
                        <th width="12%">Tindakan</th>
                        <th width="10%">Obat</th>
                        <th width="6%">Biaya</th>
                        <th width="5%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pemeriksaan as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $item->id_pemeriksaan }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d/m/Y') }}</td>
                            <td><strong>{{ $item->visit->patient->nama }}</strong></td>
                            <td><small>{{ $item->visit->patient->nik_secure ?? '-' }}</small></td>
                            <td>{{ $item->visit->patient->nama_kk }}</td>
                            <td>{{ $item->visit->patient->alamat }}</td>
                            <td>{{ $item->visit->patient->dukuh ?? '-' }}</td>
                            <td>{{ $item->visit->patient->rt ?? '-' }}</td>
                            <td>{{ $item->visit->patient->rw ?? '-' }}</td>
                            <td>{{ $item->visit->patient->desa ?? '-' }}</td>
                            <td>{{ $item->visit->patient->kecamatan ?? '-' }}</td>
                            <td>{{ $item->visit->patient->no_telp ?? '-' }}</td>
                            <td>{{ $item->visit->patient->tanggal_lahir ? \Carbon\Carbon::parse($item->visit->patient->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                            <td class="text-center">
                                @if($item->visit->patient->jenis_kelamin == 'L')
                                    <span class="badge badge-theme-primary">L</span>
                                @else
                                    <span class="badge badge-pink">P</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info">{{ $item->kunjungan_ke }}</span>
                            </td>
                            <td><small>{{ $item->visit->jenis_kunjungan }}</small></td>
                            <td>{{ $item->tensi ?? '-' }}</td>
                            <td>{{ $item->suhu ?? '-' }}</td>
                            <td class="text-center">{{ $item->tinggi_badan ?? '-' }}</td>
                            <td class="text-center">{{ $item->berat_badan ?? '-' }}</td>
                            <td>{{ $item->nama_pemeriksa ?? '-' }}</td>
                            <td><small>{{ $item->diagnosa ?? '-' }}</small></td>
                            <td><small>{{ $item->tindakan ?? '-' }}</small></td>
                            <td>
                                @if($item->obatPemeriksaan->count() > 0)
                                    <ul class="list-unstyled mb-0" style="font-size: 0.85em;">
                                        @foreach($item->obatPemeriksaan as $obat)
                                            <li>
                                                • {{ $obat->obat->nama_obat ?? $obat->obat->nama ?? 'N/A' }} 
                                                <span class="text-muted">({{ $obat->jumlah }}x)</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <small class="text-muted">-</small>
                                @endif
                            </td>
                            <td class="text-right">
                                <strong>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</strong>
                            </td>
                            <td>
                                @if($item->status === 'completed')
                                    <span class="badge badge-success">Selesai</span>
                                @else
                                    <span class="badge badge-warning">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="27" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>Tidak ada data pemeriksaan pada periode ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($pemeriksaan->count() > 0)
                    <tfoot class="bg-light">
                        <tr>
                            <th colspan="25" class="text-right">TOTAL PENDAPATAN:</th>
                            <th class="text-right">
                                Rp {{ number_format($pemeriksaan->sum('total_harga'), 0, ',', '.') }}
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- Ringkasan Statistik -->
@if($pemeriksaan->count() > 0)
<div class="row">
    <div class="col-md-3">
        <div class="info-box bg-info">
            <span class="info-box-icon"><i class="fas fa-file-medical"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Pemeriksaan</span>
                <span class="info-box-number">{{ $pemeriksaan->count() }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-success">
            <span class="info-box-icon"><i class="fas fa-money-bill-wave"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Pendapatan</span>
                <span class="info-box-number">Rp {{ number_format($pemeriksaan->sum('total_harga'), 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-warning">
            <span class="info-box-icon"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Jumlah Pasien</span>
                <span class="info-box-number">{{ $pemeriksaan->pluck('visit.patient_id')->unique()->count() }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="info-box bg-purple">
            <span class="info-box-icon"><i class="fas fa-calculator"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Rata-rata Biaya</span>
                <span class="info-box-number">Rp {{ number_format($pemeriksaan->avg('total_harga'), 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
@endif

@stop

@section('js')
<script>
    $(document).ready(function() {
        $('#laporanTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "pageLength": 25,
            "order": [[2, 'desc']], // Sort by tanggal
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            }
        });
    });
</script>
@stop
