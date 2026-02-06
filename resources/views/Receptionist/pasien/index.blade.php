@extends('adminlte::page')

@section('title', 'List Pasien')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Data Pasien</h1>
        <p class="text-muted mb-0 small">Manajemen data pasien klinik</p>
    </div>
    <a href="{{ route('administrasi.pasien.create') }}" class="btn btn-primary btn-sm">
        <x-heroicon name="user-plus" class="w-4 h-4 inline-block" /> Tambah Pasien
    </a>
</div>
@stop

@section('content')

{{-- ================= INFO CARD ================= --}}
<div class="row mb-4">
    <div class="col-md-4 col-sm-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="text-uppercase text-muted small font-weight-medium" style="font-size: 11px; letter-spacing: 0.5px;">Total Pasien</span>
                    <x-heroicon name="users" class="w-5 h-5 text-gray-400" />
                </div>
                <h2 class="mb-1 font-weight-bold text-gray-900" style="font-size: 2rem;">
                    {{ $pasien->total() }}
                </h2>
                <p class="text-muted small mb-0">Data keseluruhan</p>
            </div>
        </div>
    </div>
</div>

{{-- ================= TABLE CARD ================= --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white border-bottom">
        <h3 class="card-title font-weight-semibold mb-0">
            <x-heroicon name="user" class="w-5 h-5 inline-block text-gray-400" /> Data Pasien
        </h3>
        <div class="card-tools">
            <form action="{{ route('administrasi.pasien.index') }}" method="GET">
                <div class="input-group input-group-sm" style="width: 280px;">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari pasien..."
                           value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary">
                            <x-heroicon name="magnifying-glass" class="w-4 h-4 inline-block" />
                        </button>
                        @if(request('search'))
                            <a href="{{ route('administrasi.pasien.index') }}" class="btn btn-outline-secondary">
                                <x-heroicon name="x-mark" class="w-4 h-4 inline-block" />
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th width="50">#</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No. Telp</th>
                    <th>Tgl Lahir</th>
                    <th>Usia</th>
                    <th>JK</th>
                    <th width="120" class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
            @forelse($pasien as $p)
                <tr>
                    <td>{{ $p->id }}</td>

                    <td>
                        <strong>{{ $p->nama }}</strong>
                    </td>

                    <td>
                        {{ \Illuminate\Support\Str::limit($p->alamat, 40) }}
                    </td>

                    <td>{{ $p->no_telp }}</td>

                    <td>
                        {{ \Carbon\Carbon::parse($p->tanggal_lahir)->format('d/m/Y') }}
                    </td>

                    <td>
                        {{ \Carbon\Carbon::parse($p->tanggal_lahir)->age }} th
                    </td>

                    <td>
                        @if(in_array($p->jenis_kelamin, ['L','Laki-laki']))
                            <span class="badge" style="background-color: #eff6ff; color: #2563eb;">
                                L
                            </span>
                        @else
                            <span class="badge" style="background-color: #fef2f2; color: #ef4444;">
                                P
                            </span>
                        @endif
                    </td>

                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('administrasi.pasien.show',$p->id) }}"
                               class="btn btn-outline-secondary"
                               data-toggle="tooltip"
                               title="Detail">
                                <x-heroicon name="eye" class="w-4 h-4 inline-block" />
                            </a>
                            <a href="{{ route('administrasi.pasien.edit',$p->id) }}"
                               class="btn btn-outline-secondary"
                               data-toggle="tooltip"
                               title="Edit">
                                <x-heroicon name="pencil" class="w-4 h-4 inline-block" />
                            </a>
                            <form action="{{ route('administrasi.pasien.destroy',$p->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus pasien {{ $p->nama }}?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger"
                                        data-toggle="tooltip"
                                        title="Hapus">
                                    <x-heroicon name="trash" class="w-4 h-4 inline-block" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <x-heroicon name="user" class="w-12 h-12 inline-block mb-2 text-gray-400" /><br>
                        @if(request('search'))
                            Data pasien tidak ditemukan
                        @else
                            Belum ada data pasien
                        @endif
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if($pasien->hasPages())
<div class="card-footer" style="background-color: #f9fafb;">
    <div class="d-flex justify-content-between align-items-center">
        <small class="text-muted">
            {{ $pasien->firstItem() }}–{{ $pasien->lastItem() }} / {{ $pasien->total() }}
        </small>

        {{ $pasien->appends(request()->query())->links('pagination::bootstrap-4') }}
    </div>
</div>
@endif
</div>

@stop

@push('css')
<style>
    /* Icon Utilities */
    .inline-block { display: inline-block; vertical-align: middle; }
    .w-4 { width: 1rem; }
    .h-4 { height: 1rem; }
    .w-5 { width: 1.25rem; }
    .h-5 { height: 1.25rem; }
    .w-12 { width: 3rem; }
    .h-12 { height: 3rem; }
    .mb-2 { margin-bottom: 0.5rem; }
    
    /* Color System */
    .text-gray-900 { color: #111827 !important; }
    .text-gray-400 { color: #9ca3af !important; }
    
    /* Card Enhancements */
    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important; }
    .card-header.border-bottom { border-bottom: 1px solid #e5e7eb !important; }
    
    /* Typography */
    .font-weight-medium { font-weight: 500; }
    .font-weight-semibold { font-weight: 600; }
    
    /* Table */
    .table-hover tbody tr:hover { background-color: #f9fafb; }
    
    /* Button Outline Danger */
    .btn-outline-danger { color: #ef4444; border-color: #ef4444; }
    .btn-outline-danger:hover { background-color: #ef4444; color: white; }
</style>
@endpush

@push('js')
<script>
$(function () {
    $('[data-toggle="tooltip"]').tooltip();
});
</script>
@endpush
