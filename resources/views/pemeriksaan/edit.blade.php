@extends('adminlte::page')

@section('title', 'List Pasien')

@section('content_header')
    <h1>List Pasien</h1>
@stop

@section('content')
<h2>Edit Pemeriksaan</h2>
<form action="{{ route('pemeriksaan.update', $item->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nama Pasien</label>
    <input type="text" name="nama_pasien" value="{{ $item->nama_pasien }}" required><br>
    <label>Diagnosa</label>
    <input type="text" name="diagnosa" value="{{ $item->diagnosa }}" required><br>
    <label>Tanggal</label>
    <input type="date" name="tanggal" value="{{ $item->tanggal }}" required><br>
    <button type="submit">Update</button>
</form>
@endsection