@extends('adminlte::page')

@section('title', 'Daftar Obat')

@section('content_header')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-900 font-weight-bold">Data Obat</h1>
        <p class="text-muted mb-0 small">Manajemen obat dan harga</p>
    </div>
    <a href="{{ route('administrasi.obat.create') }}" class="btn btn-theme-primary btn-sm">
        <x-heroicon name="beaker" class="w-4 h-4 inline-block" /> Tambah Obat
    </a>
</div>
@stop

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="card-title font-weight-semibold mb-0">
                <x-heroicon name="beaker" class="w-5 h-5 inline-block text-gray-400" /> Tabel Obat
            </h3>
            <form action="{{ route('administrasi.obat.index') }}" method="GET" class="form-inline">
                <div class="input-group input-group-sm" style="width: 280px;">
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Cari obat..." 
                           value="{{ request('search') }}">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-outline-secondary">
                            <x-heroicon name="magnifying-glass" class="w-4 h-4 inline-block" />
                        </button>
                        @if(request('search'))
                            <a href="{{ route('administrasi.obat.index') }}" class="btn btn-outline-secondary">
                                <x-heroicon name="x-mark" class="w-4 h-4 inline-block" />
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th width="10%">ID</th>
                                    <th width="40%">Nama Obat</th>
                                    <th width="25%">Harga</th>
                                    <th width="25%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($obat as $o)
                                <tr>
                                    <td>{{ $o->id }}</td>
                                    <td>{{ $o->nama }}</td>
                                    <td>Rp {{ number_format($o->harga, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center align-items-center" style="gap: 0.35rem;">
                                            <!-- Edit: Amber Tonal Button -->
                                            <a href="{{ route('administrasi.obat.edit', $o->id) }}" 
                                               class="btn btn-sm border-0 d-flex align-items-center justify-content-center"
                                               style="background-color: rgba(245, 158, 11, 0.12); color: #d97706; width: 32px; height: 32px; padding: 0;"
                                               data-toggle="tooltip"
                                               title="Edit">
                                                <x-heroicon name="pencil" class="w-4 h-4" />
                                            </a>
                                            
                                            <!-- Delete: Red Tonal Button -->
                                            <form action="{{ route('administrasi.obat.destroy', $o->id) }}" 
                                                  method="POST" 
                                                  class="m-0 p-0"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus obat ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm border-0 d-flex align-items-center justify-content-center shadow-none"
                                                        style="background-color: rgba(239, 68, 68, 0.12); color: #ef4444; width: 32px; height: 32px; padding: 0;"
                                                        data-toggle="tooltip"
                                                        title="Hapus">
                                                    <x-heroicon name="trash" class="w-4 h-4" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <x-heroicon name="beaker" class="w-12 h-12 inline-block mb-2 text-gray-400" /><br>
                                        Tidak ada data obat yang tersedia
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                @if($obat->hasPages())
                <div class="card-footer" style="background-color: var(--mb-gray-50, #f9fafb);">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            {{ $obat->firstItem() }} – {{ $obat->lastItem() }} / {{ $obat->total() }}
                        </small>
                        {{ $obat->links('vendor.pagination.compact-four') }}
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
    .text-gray-900 { color: var(--mb-gray-900, #111827) !important; }
    .text-gray-400 { color: var(--mb-gray-400, #9ca3af) !important; }
    
    /* Card Enhancements */
    .card.border-0 { border: none !important; }
    .card.shadow-sm { box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06) !important; }
    .card-header.border-bottom { border-bottom: 1px solid var(--mb-gray-200, #e5e7eb) !important; }
    
    /* Typography */
    .font-weight-medium { font-weight: 500; }
    .font-weight-semibold { font-weight: 600; }
    
    /* Table */
    .table-hover tbody tr:hover { background-color: var(--mb-gray-50, #f9fafb); }
    
    /* Button Outline Danger */
    .btn-outline-danger { color: var(--mb-danger, #ef4444); border-color: var(--mb-danger, #ef4444); }
    .btn-outline-danger:hover { background-color: var(--mb-danger, #ef4444); color: white; }
</style>
@endpush

@push('js')
<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
    
    // Flash message auto hide
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 3000);
</script>
@endpush