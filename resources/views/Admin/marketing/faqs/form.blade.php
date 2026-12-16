@extends('adminlte::page')

@php($editing = $faq->exists)

@section('title', $editing ? 'Edit FAQ' : 'Tambah FAQ')

@section('content_header')
<h1><i class="fas fa-{{ $editing ? 'edit' : 'plus' }}"></i> {{ $editing ? 'Edit' : 'Tambah' }} Pertanyaan</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ $editing ? 'Ubah pertanyaan' : 'Pertanyaan baru' }}</h3>
        <div class="card-tools">
            <a href="{{ route('management.faqs.index') }}" class="btn btn-theme-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
    <form action="{{ $editing ? route('management.faqs.update', $faq) : route('management.faqs.store') }}" method="POST">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="card-body">
            @include('Admin.marketing._shared.alerts')

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label for="question">Pertanyaan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('question') is-invalid @enderror" id="question" name="question"
                               value="{{ old('question', $faq->question) }}" placeholder="Contoh: Apakah perlu daftar dulu?" required>
                        @error('question')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="answer">Jawaban <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('answer') is-invalid @enderror" id="answer" name="answer" rows="5" required
                                  placeholder="Jawab singkat dan ramah, seperti membalas chat">{{ old('answer', $faq->answer) }}</textarea>
                        @error('answer')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    @include('Admin.marketing._shared.settings-card', ['model' => $faq])
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-theme-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="{{ route('management.faqs.index') }}" class="btn btn-theme-outline"><i class="fas fa-times"></i> Batal</a>
        </div>
    </form>
</div>
@stop
