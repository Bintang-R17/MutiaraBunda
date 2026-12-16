@extends('adminlte::page')

@php($editing = $visit->exists)
@php($time = fn ($value) => $value ? substr($value, 0, 5) : '')

@section('title', $editing ? 'Edit Jadwal Dokter' : 'Tambah Jadwal Dokter')

@section('content_header')
<h1><i class="fas fa-{{ $editing ? 'edit' : 'plus' }}"></i> {{ $editing ? 'Edit' : 'Tambah' }} Jadwal Dokter</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $editing ? 'Ubah jadwal kunjungan' : 'Jadwal kunjungan baru' }}</h3>
        <div class="card-tools">
            <a href="{{ route('management.doctor-visits.index') }}" class="btn btn-theme-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
    <form action="{{ $editing ? route('management.doctor-visits.update', $visit) : route('management.doctor-visits.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="card-body">
            @include('Admin.marketing._shared.alerts')

            @if(! $editing && $visit->doctor_name)
            <div class="callout callout-info py-2">
                <small>Data dokter diisi otomatis dari jadwal terakhir. Cukup ganti tanggalnya bila dokternya sama.</small>
            </div>
            @endif

            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="visit_date">Tanggal praktik <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('visit_date') is-invalid @enderror" id="visit_date" name="visit_date"
                                   value="{{ old('visit_date', optional($visit->visit_date)->format('Y-m-d')) }}" required>
                            @error('visit_date')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-6 col-md-3 form-group">
                            <label for="start_time">Mulai</label>
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time"
                                   value="{{ old('start_time', $time($visit->start_time)) }}">
                            @error('start_time')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-6 col-md-3 form-group">
                            <label for="end_time">Selesai</label>
                            <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time"
                                   value="{{ old('end_time', $time($visit->end_time)) }}">
                            @error('end_time')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="doctor_name">Nama dokter <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('doctor_name') is-invalid @enderror" id="doctor_name" name="doctor_name"
                                   value="{{ old('doctor_name', $visit->doctor_name) }}" placeholder="dr. Nama Dokter, Sp.OG" required>
                            @error('doctor_name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="doctor_title">Keterangan dokter</label>
                            <input type="text" class="form-control @error('doctor_title') is-invalid @enderror" id="doctor_title" name="doctor_title"
                                   value="{{ old('doctor_title', $visit->doctor_title) }}" placeholder="Dokter spesialis kandungan">
                            @error('doctor_title')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="services">Layanan saat kunjungan</label>
                        <input type="text" class="form-control @error('services') is-invalid @enderror" id="services" name="services"
                               value="{{ old('services', $visit->services) }}" placeholder="USG kehamilan, konsultasi kandungan">
                        @error('services')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="note">Catatan untuk pengunjung</label>
                        <input type="text" class="form-control @error('note') is-invalid @enderror" id="note" name="note"
                               value="{{ old('note', $visit->note) }}" placeholder="Contoh: Datang langsung, antre sesuai kedatangan">
                        @error('note')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="col-md-4">
                    @include('Admin.marketing._shared.image-field', [
                        'name' => 'photo',
                        'label' => 'Foto dokter',
                        'path' => $visit->photo,
                        'help' => 'Opsional. Foto potret, JPG/PNG/WebP maks. 4 MB.',
                    ])
                    @if(! $editing && $visit->photo)
                    <input type="hidden" name="copy_photo" value="{{ $visit->photo }}">
                    @endif

                    @include('Admin.marketing._shared.settings-card', ['model' => $visit, 'order' => false])
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-theme-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="{{ route('management.doctor-visits.index') }}" class="btn btn-theme-outline"><i class="fas fa-times"></i> Batal</a>
        </div>
    </form>
</div>
@stop
