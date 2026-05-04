@extends('adminlte::page')

@section('title', 'Data Kunjungan')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="m-0">Data Kunjungan</h1>
        <a href="{{ route('administrasi.kunjungan.select-patient') }}" class="btn btn-success">
            <x-heroicon name="plus" class="mr-1"/>
            Kunjungan Baru
        </a>
    </div>
@stop

@section('content')
<!-- Filter Card -->
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('administrasi.kunjungan.index') }}" method="GET" class="form-inline">
            <div class="form-group mr-2 mb-2">
                <label for="jenis" class="mr-2">Jenis:</label>
                <select name="jenis" id="jenis" class="form-control">
                    <option value="">Semua</option>
                    <option value="hamil" {{ request('jenis') === 'hamil' ? 'selected' : '' }}>Ibu Hamil</option>
                    <option value="anak" {{ request('jenis') === 'anak' ? 'selected' : '' }}>Pemeriksaan Anak</option>
                    <option value="imunisasi" {{ request('jenis') === 'imunisasi' ? 'selected' : '' }}>Imunisasi</option>
                    <option value="umum" {{ request('jenis') === 'umum' ? 'selected' : '' }}>Konsultasi Umum</option>
                </select>
            </div>

            <div class="form-group mr-2 mb-2">
                <label for="status" class="mr-2">Status:</label>
                <select name="status" id="status" class="form-control">
                    <option value="">Semua</option>
                    <option value="waiting" {{ request('status') === 'waiting' ? 'selected' : '' }}>Menunggu</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>Sedang Diperiksa</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="form-group mr-2 mb-2">
                <label for="tanggal" class="mr-2">Tanggal:</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ request('tanggal') }}">
            </div>

            <button type="submit" class="btn btn-primary mb-2 mr-2">
                <x-heroicon name="magnifying-glass" class="mr-1"/>
                Filter
            </button>

            @if(request()->hasAny(['jenis', 'status', 'tanggal']))
            <a href="{{ route('administrasi.kunjungan.index') }}" class="btn btn-secondary mb-2">
                Reset
            </a>
            @endif
        </form>
    </div>
</div>

<!-- Visits Table -->
<div class="card shadow-sm">
    <div class="card-header">
        <h3 class="card-title">Daftar Kunjungan</h3>
        <div class="card-tools">
            <span class="badge badge-primary">{{ $visits->total() }} total</span>
        </div>
    </div>
    <div class="card-body p-0">
        @if($visits->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th width="80">ID</th>
                            <th>Pasien</th>
                            <th>Jenis</th>
                            <th>Waktu Datang</th>
                            <th>Bidan</th>
                            <th width="110">Status</th>
                            <th width="100" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($visits as $visit)
                        <tr>
                            <td>#{{ $visit->id }}</td>
                            <td>
                                <strong>{{ $visit->patient->nama }}</strong><br>
                                <small class="text-muted">
                                    {{ $visit->patient->jenis_kelamin }} • {{ $visit->patient->umur_lengkap }}
                                </small>
                            </td>
                            <td>
                                @php
                                    $badges = [
                                        'hamil' => ['text' => 'Ibu Hamil', 'color' => 'danger'],
                                        'anak' => ['text' => 'Pemeriksaan Anak', 'color' => 'primary'],
                                        'imunisasi' => ['text' => 'Imunisasi', 'color' => 'success'],
                                        'umum' => ['text' => 'Konsultasi Umum', 'color' => 'info'],
                                    ];
                                    $badge = $badges[$visit->jenis_kunjungan] ?? ['text' => 'Umum', 'color' => 'secondary'];
                                @endphp
                                <span class="badge badge-{{ $badge['color'] }}">{{ $badge['text'] }}</span>
                            </td>
                            <td>
                                {{ $visit->waktu_datang->format('d M Y') }}<br>
                                <small class="text-muted">{{ $visit->waktu_datang->format('H:i') }}</small>
                            </td>
                            <td>{{ $visit->bidan->name ?? '-' }}</td>
                            <td>
                                @if($visit->status === 'completed')
                                    <span class="badge badge-success">Selesai</span>
                                @elseif($visit->status === 'in_progress')
                                    <span class="badge badge-warning">Sedang Diperiksa</span>
                                @else
                                    <span class="badge badge-secondary">Menunggu</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('administrasi.kunjungan.show', $visit->id) }}" 
                                   class="btn btn-sm btn-info"
                                   title="Lihat Detail">
                                    <x-heroicon name="eye"/>
                                </a>
                                <a href="{{ route('administrasi.kunjungan.edit', $visit->id) }}" 
                                   class="btn btn-sm btn-primary"
                                   title="Edit">
                                    <x-heroicon name="pencil"/>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <x-heroicon name="clipboard-document-list" class="text-muted mb-3" style="width: 64px; height: 64px;"/>
                <p class="text-muted mb-3">
                    @if(request()->hasAny(['jenis', 'status', 'tanggal']))
                        Tidak ada kunjungan ditemukan dengan filter tersebut
                    @else
                        Belum ada data kunjungan
                    @endif
                </p>
                <a href="{{ route('administrasi.kunjungan.select-patient') }}" class="btn btn-success">
                    <x-heroicon name="plus" class="mr-1"/>
                    Tambah Kunjungan Pertama
                </a>
            </div>
        @endif
    </div>
    @if($visits->hasPages())
    <div class="card-footer">
        {{ $visits->appends(request()->query())->links('vendor.pagination.compact-four') }}
    </div>
    @endif
</div>
@stop
