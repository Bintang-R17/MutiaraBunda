@props([
    'src' => null,
    'scene' => 'room',
    'alt' => '',
    'portrait' => false,
    'tag' => 'figure',
])

{{-- Foto dari CMS; bila belum diunggah, tampil ilustrasi pengganti yang senada. --}}
<{{ $tag }} {{ $attributes->class(['ph']) }}>
    @if ($src)
        <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" decoding="async">
    @else
        <svg viewBox="{{ $portrait ? '0 0 400 400' : '0 0 600 400' }}" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><use href="#s-{{ $portrait ? 'portrait' : $scene }}"/></svg>
    @endif
    {{ $slot }}
</{{ $tag }}>
