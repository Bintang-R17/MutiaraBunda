@extends('adminlte::page')

@section('title', 'List Pasien')
@section('content_header')
@stop

@section('content')
    <div class="container">
    <h2>Form Pemeriksaan</h2>
    <form action="{{ route('administrasi.pemeriksaan.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Pasien</label>
            <input type="text" class="form-control" id="nama" name="nama" required>
        </div>
        <div class="mb-3">
            <label for="keluhan" class="form-label">Keluhan</label>
            <textarea class="form-control" id="keluhan" name="keluhan" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
