@extends('adminlte::page')

@section('title', 'List Pasien')

@section('content_header')
@stop

@section('content')
<h2>Tambah Pemeriksaan</h2>
<form action="{{ route('pemeriksaan.store') }}" method="POST">
    @csrf
    <label>Nama Pasien</label>
    <input type="text" name="nama_pasien" required><br>
    <label>Diagnosa</label>
    <input type="text" name="diagnosa" required><br>
    <label>Tanggal</label>
    <input type="date" name="tanggal" required><br>
    <button type="submit">Simpan</button>
</form>
@endsection