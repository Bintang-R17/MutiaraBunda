@extends('adminlte::page')

@section('title', 'Laporan Pasien Aktif')

@section('content_header')
    <h1><i class="fas fa-user-check"></i> Laporan Pasien Aktif & Follow-Up</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-filter"></i> Filter Laporan</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('administrasi.laporan.pasien-aktif') }}" method="GET">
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
                        <button type="button" class="btn btn-theme-outline" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Top 20 Pasien Aktif -->
<div class="card">
    <div class="card-header bg-theme-primary">
        <h3 class="card-title">
            <i class="fas fa-user-friends"></i> Top 20 Pasien Paling Aktif - {{ \Carbon\Carbon::create()->month($bulan)->translatedFormat('F') }} {{ $tahun }}
        </h3>
        <div class="card-tools">
            <span class="badge badge-light">{{ $pasienAktif->count() }} Pasien</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="pasienAktifTable">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">Rank</th>
                        <th width="20%">Nama Pasien</th>
                        <th width="15%">NIK</th>
                        <th width="20%">Nama KK</th>
                        <th width="15%">No. Telepon</th>
                        <th width="15%" class="text-center">Jumlah Kunjungan</th>
                        <th width="10%" class="text-center">Badge</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pasienAktif as $index => $item)
                        <tr>
                            <td class="text-center">
                                @if($index + 1 == 1)
                                    <i class="fas fa-trophy text-warning fa-2x"></i>
                                @elseif($index + 1 == 2)
                                    <i class="fas fa-medal text-secondary fa-2x"></i>
                                @elseif($index + 1 == 3)
                                    <i class="fas fa-award text-bronze fa-2x"></i>
                                @else
                                    <strong>{{ $index + 1 }}</strong>
                                @endif
                            </td>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td><small>{{ $item->nik_secure ?? '-' }}</small></td>
                            <td>{{ $item->nama_kk }}</td>
                            <td>{{ $item->no_telp ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge badge-theme-primary badge-lg">{{ $item->jumlah_kunjungan }}x</span>
                            </td>
                            <td class="text-center">
                                @if($item->jumlah_kunjungan >= 5)
                                    <span class="badge badge-danger">VIP</span>
                                @elseif($item->jumlah_kunjungan >= 3)
                                    <span class="badge badge-warning">Aktif</span>
                                @else
                                    <span class="badge badge-info">Regular</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>Tidak ada data pasien pada periode ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pasien yang Perlu Follow-Up -->
<div class="card">
    <div class="card-header bg-warning">
        <h3 class="card-title">
            <i class="fas fa-bell"></i> Pasien yang Perlu Follow-Up (Kunjungan Terakhir > 3 Bulan)
        </h3>
        <div class="card-tools">
            <span class="badge badge-light">{{ $pasienFollowUp->count() }} Pasien</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="followUpTable">
                <thead class="bg-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama Pasien</th>
                        <th width="15%">NIK</th>
                        <th width="20%">Nama KK</th>
                        <th width="15%">No. Telepon</th>
                        <th width="15%">Kunjungan Terakhir</th>
                        <th width="10%" class="text-center">Lama (Hari)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pasienFollowUp as $index => $item)
                        @php
                            $lastVisit = $item->visits->first();
                            $daysSince = $lastVisit ? \Carbon\Carbon::parse($lastVisit->waktu_datang)->diffInDays(\Carbon\Carbon::now()) : 0;
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td><small>{{ $item->nik_secure ?? '-' }}</small></td>
                            <td>{{ $item->nama_kk }}</td>
                            <td>
                                @if($item->no_telp)
                                    <a href="tel:{{ $item->no_telp }}" class="btn btn-theme-outline btn-sm">
                                        <i class="fas fa-phone"></i> {{ $item->no_telp }}
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($lastVisit)
                                    {{ \Carbon\Carbon::parse($lastVisit->waktu_datang)->translatedFormat('d F Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($daysSince > 180)
                                    <span class="badge badge-danger">{{ $daysSince }} hari</span>
                                @elseif($daysSince > 90)
                                    <span class="badge badge-warning">{{ $daysSince }} hari</span>
                                @else
                                    <span class="badge badge-info">{{ $daysSince }} hari</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-check-circle fa-3x mb-3 text-success"></i>
                                <p>Semua pasien sudah up-to-date!</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Info Cards -->
<div class="row">
    <div class="col-md-6">
        <div class="card bg-gradient-success">
            <div class="card-body">
                <h4><i class="fas fa-lightbulb"></i> Tips untuk Meningkatkan Patient Engagement</h4>
                <ul>
                    <li>Hubungi pasien VIP secara berkala untuk jadwal pemeriksaan rutin</li>
                    <li>Kirim reminder via SMS/WhatsApp untuk pasien yang perlu follow-up</li>
                    <li>Berikan program loyalitas untuk pasien dengan kunjungan rutin</li>
                    <li>Dokumentasikan riwayat kesehatan lengkap untuk pelayanan lebih baik</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card bg-gradient-info">
            <div class="card-body">
                <h4><i class="fas fa-chart-line"></i> Insight Pasien Aktif</h4>
                <ul>
                    <li><strong>Pasien VIP:</strong> {{ $pasienAktif->where('jumlah_kunjungan', '>=', 5)->count() }} pasien (≥5 kunjungan)</li>
                    <li><strong>Pasien Aktif:</strong> {{ $pasienAktif->whereBetween('jumlah_kunjungan', [3, 4])->count() }} pasien (3-4 kunjungan)</li>
                    <li><strong>Pasien Regular:</strong> {{ $pasienAktif->where('jumlah_kunjungan', '<', 3)->count() }} pasien (1-2 kunjungan)</li>
                    <li><strong>Follow-up Needed:</strong> {{ $pasienFollowUp->count() }} pasien perlu dihubungi</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@stop

@section('css')
<style>
    .text-bronze {
        color: #CD7F32;
    }
    @media print {
        .content-header, .card-header .btn, .no-print {
            display: none !important;
        }
        .card {
            border: 1px solid #ddd !important;
            box-shadow: none !important;
            page-break-inside: avoid;
        }
    }
</style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        $('#pasienAktifTable').DataTable({
            "paging": false,
            "lengthChange": false,
            "searching": true,
            "ordering": false,
            "info": false,
            "autoWidth": false,
            "responsive": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            }
        });

        $('#followUpTable').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "pageLength": 10,
            "order": [[6, 'desc']], // Sort by days since last visit
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            }
        });
    });
</script>
@stop
