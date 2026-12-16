@extends('adminlte::page')

@php($editing = $post->exists)

@section('title', $editing ? 'Edit Foto Galeri' : 'Unggah Foto Galeri')

@section('content_header')
<h1><i class="fas fa-{{ $editing ? 'edit' : 'upload' }}"></i> {{ $editing ? 'Edit Foto Galeri' : 'Unggah Foto Galeri' }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $editing ? $post->title : 'Foto baru' }}</h3>
        <div class="card-tools">
            <a href="{{ route('management.gallery.index') }}" class="btn btn-theme-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
    <form action="{{ $editing ? route('management.gallery.update', $post) : route('management.gallery.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="card-body">
            @include('Admin.marketing._shared.alerts')

            <div class="row">
                <div class="col-md-5">
                    @include('Admin.marketing._shared.image-field', [
                        'name' => 'image',
                        'label' => 'Foto',
                        'path' => $post->image,
                        'required' => true,
                        'removable' => false,
                        'help' => 'Wajib. JPG, PNG, atau WebP, maks. 4 MB. Foto mendatar (landscape) paling rapi.',
                    ])
                </div>
                <div class="col-md-7">
                    <div class="form-group">
                        <label for="title">Judul / keterangan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title"
                               value="{{ old('title', $post->title) }}" placeholder="Contoh: Kelas yoga hamil bersama Bidan Erni" required>
                        @error('title')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="category">Kategori <span class="text-danger">*</span></label>
                            <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                                @foreach($categories as $cat)
                                <option value="{{ $cat }}" @selected(old('category', $post->category) === $cat)>{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="taken_on">Tanggal kegiatan</label>
                            <input type="date" class="form-control @error('taken_on') is-invalid @enderror" id="taken_on" name="taken_on"
                                   value="{{ old('taken_on', optional($post->taken_on)->format('Y-m-d')) }}">
                            @error('taken_on')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    @include('Admin.marketing._shared.settings-card', ['model' => $post, 'order' => false])
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-theme-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="{{ route('management.gallery.index') }}" class="btn btn-theme-outline"><i class="fas fa-times"></i> Batal</a>
        </div>
    </form>
</div>
@stop
