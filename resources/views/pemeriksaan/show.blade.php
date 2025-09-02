@extends('adminlte::page')

@section('title', 'List Pasien')

@section('content_header')
    <h1>List Pasien</h1>
@stop

@section('content')
<h2>Detail Pemeriksaan</h2>
<p><b>Nama Pasien:</b> {{ $item->nama_pasien }}</p>
<p><b>Diagnosa:</b> {{ $item->diagnosa }}</p>
<p><b>Tanggal:</b> {{ $item->tanggal }}</p>
<a href="{{ route('pemeriksaan.index') }}">Kembali</a>
@endsection