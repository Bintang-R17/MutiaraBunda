@extends('adminlte::page')

@section('title', 'Daftar Obat')

@section('content_header')
    <h1>Daftar Obat</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tabel Obat

            <a href="{{ route('obat.create') }}" class="btn btn-primary m-3">
            <i class="fas fa-plus"></i> Tambah Obat
        </a>
        </h3>
        <form action="{{ route('obat.index') }}" method="GET" class="form-inline mb-3">
            <input type="text" name="search" class="form-control mr-2" placeholder="Cari obat..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Obat</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($obat as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->nama }}</td>
                    <td>{{ $o->harga }}</td>
                    <td>
                    <a href="{{ route('obat.edit', $o->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('obat.destroy', $o->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer clearfix">
        {{ $obat->links('pagination::bootstrap-4') }}
    </div>
</div>
@stop
