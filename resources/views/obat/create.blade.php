@extends('adminlte::page')

@section('title', 'Tambah Obat')

@section('content_header')
    <h1>Tambah Obat</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('obat.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama">Nama Obat</label>
                <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama obat" required>
            </div>

            <div class="form-group">
                <label for="jenis_obat">Jenis Obat</label>
                <input type="text" name="jenis_obat" id="jenis_obat" class="form-control" placeholder="Masukkan jenis obat" required>
            </div>

            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="number" name="harga" id="harga" class="form-control" placeholder="Masukkan harga obat" required>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@stop
