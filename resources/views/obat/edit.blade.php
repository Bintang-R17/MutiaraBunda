@extends('adminlte::page')

@section('title', 'Edit Obat')

@section('content_header')
    <h1>Edit Obat</h1>
@stop

@section('content')
<div class="container">
    <h1>Edit Obat</h1>
    <form action="{{ route('obat.update', $obat->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Obat</label>
            <input type="text" name="nama" value="{{ $obat->nama }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" id="harga" class="form-control" placeholder="Masukkan harga obat" required{{ $obat->harga }}>
        </div>
        <div class="form-group">
            <label for="jenis_obat">Jenis Obat</label>
            <input type="text" name="jenis_obat" id="jenis_obat" class="form-control" placeholder="Masukkan jenis obat" required {{ $obat->jenis_obat }}>
        </div>
        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection