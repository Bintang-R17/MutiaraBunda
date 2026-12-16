@extends('adminlte::page')

@section('title', 'Galeri Kegiatan')

@section('content_header')
<h1><i class="fas fa-images"></i> Galeri Kegiatan</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Foto yang tampil di bagian "Galeri kegiatan"</h3>
        <div class="card-tools">
            <a href="{{ route('management.gallery.create') }}" class="btn btn-theme-primary btn-sm"><i class="fas fa-upload"></i> Unggah Foto</a>
        </div>
    </div>
    <div class="card-body">
        @include('Admin.marketing._shared.alerts')

        <div class="row">
            @forelse($posts as $post)
            @php($url = \App\Support\Media::url($post->image))
            <div class="col-sm-6 col-lg-4 col-xl-3 mb-4">
                <div class="gallery-card {{ $post->is_active ? '' : 'is-hidden' }}">
                    <div class="gallery-card__img">
                        @if($url)
                        <img src="{{ $url }}" alt="{{ $post->title }}" loading="lazy">
                        @else
                        <span class="text-muted"><i class="far fa-image fa-2x" aria-hidden="true"></i><br><small>Foto belum diunggah</small></span>
                        @endif
                        <span class="badge badge-light gallery-card__cat">{{ $post->category }}</span>
                    </div>
                    <div class="p-2">
                        <div class="font-weight-bold text-truncate" title="{{ $post->title }}">{{ $post->title }}</div>
                        <small class="text-muted">{{ $post->taken_on ? $post->taken_on->translatedFormat('d F Y') : 'Tanpa tanggal' }}</small>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            @include('Admin.marketing._shared.status-badge', ['active' => $post->is_active])
                            @include('Admin.marketing._shared.row-actions', ['base' => 'management.gallery', 'model' => $post, 'label' => 'foto "' . $post->title . '"'])
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center text-muted py-5"><i class="fas fa-images fa-2x mb-2"></i><br>Belum ada foto di galeri.</div>
            @endforelse
        </div>
    </div>
    <div class="card-footer">{{ $posts->links('vendor.pagination.compact-four') }}</div>
</div>
@stop

@push('css')
<style>
    .gallery-card { border: 1px solid #e3e8ec; border-radius: 10px; overflow: hidden; background: #fff; height: 100%; }
    .gallery-card.is-hidden .gallery-card__img { opacity: .5; }
    .gallery-card__img { position: relative; aspect-ratio: 4 / 3; background: #f4f7f8; display: flex; align-items: center; justify-content: center; text-align: center; }
    .gallery-card__img img { width: 100%; height: 100%; object-fit: cover; }
    .gallery-card__cat { position: absolute; top: 8px; left: 8px; }
</style>
@endpush
