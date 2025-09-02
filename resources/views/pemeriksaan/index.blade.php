@extends('adminlte::page')

@section('title', 'List Pasien')

@section('content_header')
    <h1>List Pasien</h1>
@stop

@section('content')
<h2>Daftar Pemeriksaan</h2>
<a href="{{ route('pemeriksaan.create') }}">Tambah Data</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nama Pasien</th>
        <th>Diagnosa</th>
        <th>Tanggal</th>
        <th>Aksi</th>
    </tr>
    @foreach($data as $item)
    <tr>
        <td>{{ $item->id }}</td>
        <td>{{ $item->nama_pasien }}</td>
        <td>{{ $item->diagnosa }}</td>
        <td>{{ $item->tanggal }}</td>
        <td>
            <a href="{{ route('pemeriksaan.show', $item->id) }}">Lihat</a>
            <a href="{{ route('pemeriksaan.edit', $item->id) }}">Edit</a>
            <form action="{{ route('pemeriksaan.destroy', $item->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection