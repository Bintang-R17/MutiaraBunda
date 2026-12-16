@extends('adminlte::page')

@section('title', 'Kelola Section Contact')

@section('content_header')
<h1><i class="fas fa-address-card"></i> Kelola Section Contact</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Section Contact</h3>
        <div class="card-tools">
            <a href="{{ route('management.contact.create') }}" class="btn btn-theme-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Section
            </a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="20%">Judul</th>
                        <th width="25%">Kontak Info</th>
                        <th width="10%">Status</th>
                        <th width="15%">Terakhir Update</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contactSections as $index => $contact)
                    <tr>
                        <td>{{ $contactSections->firstItem() + $index }}</td>
                        <td>{{ $contact->title }}</td>
                        <td>
                            <small>
                                <i class="fas fa-phone"></i> {{ $contact->phone }}<br>
                                <i class="fas fa-envelope"></i> {{ $contact->email }}
                            </small>
                        </td>
                        <td>
                            @if($contact->is_active)
                            <span class="badge badge-success">
                                <i class="fas fa-check-circle"></i> Aktif
                            </span>
                            @else
                            <span class="badge badge-secondary">
                                <i class="fas fa-times-circle"></i> Tidak Aktif
                            </span>
                            @endif
                        </td>
                        <td>{{ $contact->updated_at->diffForHumans() }}</td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('management.contact.show', $contact) }}" class="btn btn-flat btn-flat-blue btn-sm" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('management.contact.edit', $contact) }}" class="btn btn-flat btn-flat-amber btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('management.contact.toggle-active', $contact) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-toggle btn-sm"
                                            aria-pressed="{{ $contact->is_active ? 'true' : 'false' }}"
                                            aria-label="{{ $contact->is_active ? 'Nonaktifkan' : 'Aktifkan' }} kontak"
                                            title="{{ $contact->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="fas fa-{{ $contact->is_active ? 'toggle-off' : 'toggle-on' }}" aria-hidden="true"></i>
                                    </button>
                                </form>
                                <form action="{{ route('management.contact.destroy', $contact) }}" method="POST" class="d-inline" 
                                      data-confirm="Apakah Anda yakin ingin menghapus section ini?" data-loading>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-flat btn-flat-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            <i class="fas fa-info-circle"></i> Belum ada data section contact.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $contactSections->links('vendor.pagination.compact-four') }}
    </div>
</div>
@stop

@section('css')
<style>
    .table td {
        vertical-align: middle;
    }
</style>
@stop
