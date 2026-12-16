{{-- Props: $path, $alt, optional $size (px) --}}
@php($thumbUrl = \App\Support\Media::url($path ?? null))
@php($thumbSize = $size ?? 56)
@if($thumbUrl)
<img src="{{ $thumbUrl }}" alt="{{ $alt ?? '' }}" class="admin-thumb" loading="lazy"
     style="width: {{ $thumbSize }}px; height: {{ $thumbSize }}px;">
@else
<span class="admin-thumb admin-thumb--empty" style="width: {{ $thumbSize }}px; height: {{ $thumbSize }}px;" title="Belum ada foto">
    <i class="far fa-image" aria-hidden="true"></i>
</span>
@endif

@once
@push('css')
<style>
    .admin-thumb { display: inline-flex; align-items: center; justify-content: center; object-fit: cover; border-radius: 8px; border: 1px solid #e3e8ec; background: #f4f7f8; color: #9aa7ae; }
    .admin-thumb--empty { font-size: 1.1rem; }
    .table td { vertical-align: middle; }
</style>
@endpush
@endonce
