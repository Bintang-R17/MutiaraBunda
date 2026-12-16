@extends('adminlte::page')

@section('title', 'Detail Hero Section')

@section('content_header')
    <h1>Detail Hero Section</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Hero Section</h3>
                <div class="card-tools">
                    <a href="{{ route('management.hero.edit', $hero->id) }}" class="btn btn-sm btn-flat btn-flat-amber">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="{{ route('management.hero.index') }}" class="btn btn-sm btn-theme-outline">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        @if($hero->hero_image)
                        <div class="mb-4">
                            <img src="{{ \App\Support\Media::url($hero->hero_image) }}" alt="Hero Image" class="img-fluid rounded">
                        </div>
                        @endif

                        <table class="table table-bordered">
                            <tr>
                                <th width="200">Judul Utama</th>
                                <td>{{ $hero->title }}</td>
                            </tr>
                            @if($hero->highlighted_text)
                            <tr>
                                <th>Teks Highlight</th>
                                <td><span class="text-primary font-weight-bold">{{ $hero->highlighted_text }}</span></td>
                            </tr>
                            @endif
                            <tr>
                                <th>Deskripsi</th>
                                <td>{{ $hero->description }}</td>
                            </tr>
                            <tr>
                                <th>Tombol Primary</th>
                                <td>
                                    <strong>{{ $hero->primary_button_text }}</strong><br>
                                    <small class="text-muted">Link: {{ $hero->primary_button_link }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Tombol Secondary</th>
                                <td>
                                    <strong>{{ $hero->secondary_button_text }}</strong><br>
                                    <small class="text-muted">Link: {{ $hero->secondary_button_link ?? '-' }}</small>
                                </td>
                            </tr>
                            <tr>
                                <th>Badge 1</th>
                                <td>{{ $hero->badge_1_text ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Badge 2</th>
                                <td>{{ $hero->badge_2_text ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Pengalaman BPM</th>
                                <td>{{ $hero->clinic_experience ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah Bidan</th>
                                <td>{{ $hero->doctors_count }}+</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    @if($hero->is_active)
                                        <span class="badge badge-success">Aktif</span>
                                    @else
                                        <span class="badge badge-danger">Tidak Aktif</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Dibuat</th>
                                <td>{{ $hero->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Diupdate</th>
                                <td>{{ $hero->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
