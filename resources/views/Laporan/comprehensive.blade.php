@extends('adminlte::page')

@section('title', 'Laporan Pemeriksaan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-0 px-2">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">
            <i class="fas fa-file-contract text-theme-primary mr-2"></i> Laporan Pemeriksaan
        </h1>
        <p class="text-muted mb-0 small ml-5">Pemeriksaan pasien terintegrasi untuk audit medis dan pendataan</p>
    </div>
    <div>
        <a href="{{ route('administrasi.laporan.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left mr-1"></i> Pusat Laporan
        </a>
    </div>
</div>
@stop

@section('content')

{{-- QUICK PRESETS & FILTERS --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center mb-4">
            <h6 class="font-weight-bold text-gray-700 mb-0 mr-3"><i class="fas fa-clock text-muted mr-1"></i> Preset Tanggal:</h6>
            <div class="btn-group shadow-sm">
                <a href="{{ route('administrasi.laporan.comprehensive', ['tanggal_mulai' => date('Y-m-d'), 'tanggal_selesai' => date('Y-m-d')]) }}" 
                   class="btn btn-white btn-sm px-3 {{ request('tanggal_mulai') == date('Y-m-d') ? 'active bg-light border-theme-primary' : '' }}">
                    Hari Ini
                </a>
                <a href="{{ route('administrasi.laporan.comprehensive', ['tanggal_mulai' => \Carbon\Carbon::now()->startOfWeek()->format('Y-m-d'), 'tanggal_selesai' => date('Y-m-d')]) }}" 
                   class="btn btn-white btn-sm px-3 {{ request('tanggal_mulai') == \Carbon\Carbon::now()->startOfWeek()->format('Y-m-d') ? 'active bg-light border-theme-primary' : '' }}">
                    Minggu Ini
                </a>
                <a href="{{ route('administrasi.laporan.comprehensive', ['tanggal_mulai' => \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d'), 'tanggal_selesai' => date('Y-m-d')]) }}" 
                   class="btn btn-white btn-sm px-3 {{ request('tanggal_mulai') == \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d') ? 'active bg-light border-theme-primary' : '' }}">
                    Bulan Ini
                </a>
            </div>
            
            <div class="ml-auto">
                <a href="{{ route('administrasi.laporan.comprehensive.export', request()->all()) }}" class="btn btn-success btn-sm px-4 shadow-sm">
                    <i class="fas fa-file-excel mr-1"></i> EXPORT EXCEL
                </a>
            </div>
        </div>

        <form action="{{ route('administrasi.laporan.comprehensive') }}" method="GET" class="row align-items-end border-top pt-4">
            <div class="col-md-3">
                <div class="form-group mb-0">
                    <label class="small font-weight-bold text-muted uppercase">Dari Tanggal</label>
                    <input type="date" name="tanggal_mulai" class="form-control form-control-sm border-gray" value="{{ request('tanggal_mulai') }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-0">
                    <label class="small font-weight-bold text-muted uppercase">Sampai Tanggal</label>
                    <input type="date" name="tanggal_selesai" class="form-control form-control-sm border-gray" value="{{ request('tanggal_selesai') }}">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group mb-0">
                    <label class="small font-weight-bold text-muted uppercase">Jenis Periksa</label>
                    <select name="jenis_kunjungan" class="form-control form-control-sm border-gray">
                        <option value="">-- Semua Jenis --</option>
                        <option value="umum" {{ request('jenis_kunjungan') == 'umum' ? 'selected' : '' }}>Umum</option>
                        <option value="hamil" {{ request('jenis_kunjungan') == 'hamil' ? 'selected' : '' }}>Ibu Hamil</option>
                        <option value="anak" {{ request('jenis_kunjungan') == 'anak' ? 'selected' : '' }}>Anak</option>
                        <option value="imunisasi" {{ request('jenis_kunjungan') == 'imunisasi' ? 'selected' : '' }}>Imunisasi</option>
                        <option value="kb" {{ request('jenis_kunjungan') == 'kb' ? 'selected' : '' }}>KB</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-theme-primary btn-sm btn-block shadow-sm py-2">
                    <i class="fas fa-filter mr-1"></i> TERAPKAN FILTER
                </button>
            </div>
        </form>
    </div>
</div>

{{-- DATA TABLE --}}
<div class="card border-0 shadow-sm overflow-hidden">
    <div class="card-body p-0">
        <div class="table-container">
            <table class="table table-hover table-bordered mb-0" style="font-size: 0.82rem;">
                <thead>
                    <tr class="bg-gray-900 text-white">
                        <th rowspan="2" class="text-center align-middle bg-dark border-0">No</th>
                        <th colspan="7" class="text-center bg-indigo border-0">I. IDENTITAS & KELUARGA</th>
                        <th colspan="4" class="text-center bg-rose border-0">II. VITAL STATS</th>
                        <th colspan="4" class="text-center bg-cyan border-0">III. DATA KLINIS</th>
                        <th colspan="2" class="text-center bg-emerald border-0">IV. FINANCE</th>
                    </tr>
                    <tr class="bg-gray-50 text-gray-700">
                        <th style="min-width: 160px; position: sticky; left: 0; z-index: 10;" class="bg-gray-50">Nama Pasien</th>
                        <th style="min-width: 140px;">Kepala Keluarga</th>
                        <th style="min-width: 150px;">NIK</th>
                        <th style="min-width: 90px;">Tgl Lahir</th>
                        <th style="min-width: 110px;">No. Telp</th>
                        <th style="min-width: 120px;">JK / Usia</th>
                        <th style="min-width: 260px;">Alamat Lengkap</th>
                        
                        <th style="min-width: 65px;" class="text-center">TB</th>
                        <th style="min-width: 65px;" class="text-center">BB</th>
                        <th style="min-width: 100px;" class="text-center">Tensi/Suhu</th>
                        <th style="min-width: 120px;" class="text-center">Waktu</th>

                        <th style="min-width: 100px;">Jenis</th>
                        <th style="min-width: 180px;">Diagnosa / Keluhan</th>
                        <th style="min-width: 220px;">Detail Khusus</th>
                        <th style="min-width: 120px;">Pemeriksa</th>

                        <th style="min-width: 180px;">Obat/Alkes</th>
                        <th style="min-width: 120px;" class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $items = $data->getCollection();
                        $groupedItems = [];
                        $currentGroup = null;
                        foreach ($items as $item) {
                            if ($currentGroup === null || $currentGroup['id_pasien'] !== $item->id_pasien) {
                                if ($currentGroup !== null) {
                                    $groupedItems[] = $currentGroup;
                                }
                                $currentGroup = [
                                    'id_pasien' => $item->id_pasien,
                                    'items' => collect(),
                                    'subtotal' => 0,
                                ];
                            }
                            $currentGroup['items']->push($item);
                            $currentGroup['subtotal'] += $item->total_harga;
                        }
                        if ($currentGroup !== null) {
                            $groupedItems[] = $currentGroup;
                        }
                        $rowNumber = $data->firstItem();
                    @endphp

                    @forelse($groupedItems as $gIdx => $group)
                        @foreach($group['items'] as $kIdx => $item)
                        <tr class="{{ $gIdx % 2 !== 0 ? 'group-shaded' : '' }}">
                            <td class="text-center text-muted">{{ $rowNumber++ }}</td>
                            <td style="position: sticky; left: 0; z-index: 5;" class="{{ $gIdx % 2 !== 0 ? 'group-shaded' : 'bg-white' }} font-weight-bold text-gray-900 border-right">
                                {{ $item->pasien->nama ?? '-' }}
                                @if($group['items']->count() > 1)
                                    <span class="badge badge-info ml-1" style="font-size: 0.6rem;">Ke-{{ $kIdx + 1 }}</span>
                                @endif
                            </td>
                            <td class="text-gray-600">{{ $item->pasien->nama_kk ?? '-' }}</td>
                            <td><code class="text-dark bg-light px-1">{{ $item->pasien->nik ?? '-' }}</code></td>
                            <td>{{ $item->pasien->tanggal_lahir ? $item->pasien->tanggal_lahir->format('d/m/y') : '-' }}</td>
                            <td>{{ $item->pasien->no_telp ?? '-' }}</td>
                            <td>
                                @php
                                    $jk = strtoupper((string) ($item->pasien->jenis_kelamin ?? '-'));
                                    if ($jk === 'L') { $jk = 'Laki-laki'; }
                                    if ($jk === 'P') { $jk = 'Perempuan'; }
                                    $usia = $item->pasien && $item->pasien->tanggal_lahir ? $item->pasien->umur_lengkap : '-';
                                @endphp
                                <span class="d-block">{{ $jk }}</span>
                                <small class="text-muted">{{ $usia }}</small>
                            </td>
                            <td class="xsmall text-gray-700">
                                @php
                                    $alamatLengkap = collect([
                                        $item->pasien->alamat ?? null,
                                        (!empty($item->pasien?->dukuh) ? 'Dukuh ' . $item->pasien->dukuh : null),
                                        (!empty($item->pasien?->rt) || !empty($item->pasien?->rw)) ? 'RT ' . ($item->pasien->rt ?? '-') . '/RW ' . ($item->pasien->rw ?? '-') : null,
                                        $item->pasien->desa ?? null,
                                        $item->pasien->kecamatan ?? null,
                                        $item->pasien->kabupaten ?? null,
                                    ])->filter()->implode(', ');
                                @endphp
                                {{ $alamatLengkap ?: '-' }}
                            </td>

                            <td class="text-center border-left font-weight-medium">{{ $item->tinggi_badan ?? '-' }} <small class="text-muted">cm</small></td>
                            <td class="text-center font-weight-medium">{{ $item->berat_badan ?? '-' }} <small class="text-muted">kg</small></td>
                            <td class="text-center">
                                <span class="d-block">{{ $item->tensi ?? '-' }} <small class="text-muted">mmHg</small></span>
                                <span class="d-block xsmall">{{ $item->suhu ?? '-' }} <small class="text-muted">°C</small></span>
                            </td>
                            <td class="text-center"><small class="text-muted">{{ \Carbon\Carbon::parse($item->tanggal_periksa)->format('d/m/y H:i') }}</small></td>

                            <td class="border-left">
                                <span class="badge badge-pill py-1 px-2 border border-secondary text-secondary xsmall" style="font-size: 0.65rem">
                                    {{ strtoupper($item->visit->jenis_kunjungan ?? 'N/A') }}
                                </span>
                            </td>
                            <td>
                                @if($item->visit && $item->visit->jenis_kunjungan == 'umum' && $item->visit->generalRecord)
                                    <p class="mb-0 xsmall text-theme-primary"><i class="fas fa-comment-medical pt-1 mr-1"></i>{{ $item->visit->generalRecord->keluhan }}</p>
                                @endif
                                <span class="text-gray-900">{{ \Illuminate\Support\Str::limit($item->diagnosa, 50) }}</span>
                            </td>
                            <td class="bg-gray-50 xsmall">
                                @if($item->visit)
                                    @php $rec = $item->visit; @endphp
                                    @if($rec->jenis_kunjungan == 'hamil' && $rec->pregnancyRecord)
                                        <div class="d-flex flex-wrap">
                                            <span class="mr-2"><b>HPHT:</b> {{ $rec->pregnancyRecord->hpht ? $rec->pregnancyRecord->hpht->format('d/m/y') : '-' }}</span>
                                            <span class="mr-2"><b>Usia:</b> {{ $rec->pregnancyRecord->usia_kehamilan }} mg</span>
                                            <span class="mr-2"><b>TFU:</b> {{ $rec->pregnancyRecord->tinggi_fundus ?? '-' }} </span>
                                        </div>
                                    @elseif($rec->jenis_kunjungan == 'imunisasi' && $rec->immunizationRecords->isNotEmpty())
                                        <span><b>Vaksin:</b> {{ $rec->immunizationRecords->map(fn ($record) => $record->jenis_imunisasi . ' (Ke-' . $record->dosis_ke . ')')->implode('; ') }}</span>
                                    @elseif($rec->jenis_kunjungan == 'kb' && $rec->kbRecord)
                                        <span><b>Metode:</b> {{ $rec->kbRecord->metode_kb }}</span>
                                    @else
                                        <span class="text-muted italic">N/A</span>
                                    @endif
                                @endif
                            </td>
                            <td class="text-muted small">{{ $item->nama_pemeriksa ?? '-' }}</td>

                            <td class="border-left">
                                @forelse($item->obatPemeriksaan as $op)
                                    <div class="xsmall mb-1"><i class="fas fa-caret-right text-gray-400"></i> {{ $op->obat->nama_obat ?? $op->obat->nama ?? 'N/A' }} <span class="text-muted">x{{ $op->jumlah }}</span></div>
                                @empty
                                    <span class="text-muted xsmall">-</span>
                                @endforelse
                            </td>
                            <td class="text-right border-left">
                                <div class="font-weight-bold text-gray-900">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</div>
                                <span class="badge {{ $item->status == 'completed' ? 'badge-success' : 'badge-light border' }} xsmall" style="font-size: 0.6rem">
                                    {{ strtoupper($item->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach

                        @if($group['items']->count() > 1)
                        <tr class="subtotal-row">
                            <td colspan="17" class="text-right font-weight-bold small py-1 pr-2">
                                <i class="fas fa-calculator text-muted mr-1"></i>
                                Subtotal <b>{{ $group['items']->first()->pasien->nama ?? '' }}</b>
                                ({{ $group['items']->count() }} kunjungan)
                            </td>
                            <td class="text-right font-weight-bold py-1 border-left subtotal-amount">
                                Rp {{ number_format($group['subtotal'], 0, ',', '.') }}
                            </td>
                        </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="18" class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x text-gray-200 mb-3 ml-12 d-block"></i>
                                <p class="text-muted">Oops! Tidak ada data ditemukan untuk filter ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($data->hasPages())
        <div class="card-footer bg-white py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                <p class="text-muted small mb-2 mb-md-0">Showing {{ $data->firstItem() }} to {{ $data->lastItem() }} of {{ $data->total() }} records</p>
                <div class="comprehensive-pagination">
                    {{ $data->appends(request()->query())->links('vendor.pagination.compact-four') }}
                </div>
            </div>
        </div>
    @endif
</div>

@stop

@push('css')
<style>
    /* Styling System - Soft Modern Table */
    .bg-indigo { background-color: #f1f5f9 !important; color: #475569 !important; }
    .bg-rose { background-color: #f1f5f9 !important; color: #475569 !important; }
    .bg-cyan { background-color: #f1f5f9 !important; color: #475569 !important; }
    .bg-emerald { background-color: #f1f5f9 !important; color: #475569 !important; }
    
    .table-container {
        max-height: 75vh;
        overflow-x: auto;
        overflow-y: auto;
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
    }
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        font-size: 0.72rem;
        white-space: nowrap;
    }

    .table thead tr:first-child th {
        background: #f8fafc !important;
        color: #64748b !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .table thead tr:last-child th {
        background: #ffffff !important;
        color: #475569 !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    
    .table-bordered th, .table-bordered td {
        border-color: var(--mb-gray-200, #e5e7eb) !important;
    }

    .table td {
        color: #334155;
        vertical-align: top;
    }

    .table-hover tbody tr:hover {
        background-color: #f8fafc !important;
    }
    
    .text-gray-900 { color: #0f172a !important; }
    .text-gray-700 { color: #334155 !important; }
    .text-gray-600 { color: #475569 !important; }
    .xsmall { font-size: 0.72rem; }
    
    .btn-white { background: #fff; color: #475569; border: 1px solid #e2e8f0; }
    .btn-white:hover { background: #f8fafc; color: #0f172a; }
    .btn-white.active { border-color: #4f46e5 !important; background: #f5f3ff !important; color: #4f46e5 !important; }
    
    .uppercase { text-transform: uppercase; letter-spacing: 0.5px; }

    /* Group shading for patients with multiple visits */
    .group-shaded { background-color: #f8fafc !important; }
    .group-shaded td { background-color: inherit !important; }
    
    /* Subtotal row */
    .subtotal-row { background-color: #fefce8 !important; }
    .subtotal-row td { background-color: #fefce8 !important; border-top: 1px solid #fde68a !important; border-bottom: 1px solid #fde68a !important; }
    .subtotal-amount { color: #a16207 !important; font-size: 0.85rem; }

    code.text-dark.bg-light {
        color: #0f172a !important;
        background-color: #f8fafc !important;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
    }

    /* Scrollbar */
    .table-container::-webkit-scrollbar { width: 6px; height: 6px; }
    .table-container::-webkit-scrollbar-track { background: #f8fafc; }
    .table-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

    /* Pagination in AdminLTE/Bootstrap style */
    .comprehensive-pagination .pagination {
        margin-bottom: 0;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    @media (max-width: 767.98px) {
        .comprehensive-pagination .pagination {
            justify-content: flex-start;
        }
    }
</style>
@endpush
