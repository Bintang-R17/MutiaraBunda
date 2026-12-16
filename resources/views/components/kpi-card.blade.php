@props([
    'title',
    'value',
    'icon' => null,
    'tone' => 'primary',
    'color' => null,
    'subtitle' => null
])

@php
    $tone = $color ?? $tone;
    $toneClass = [
        'primary' => 'text-theme-primary',
        'success' => 'text-success',
        'danger' => 'text-danger',
        'warning' => 'text-warning',
        'info' => 'text-info',
    ][$tone] ?? 'text-theme-primary';
@endphp

<div class="col-lg-3 col-6 mb-3">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <span class="admin-stat-label">{{ $title }}</span>
                @if($icon)
                    <span class="admin-stat-icon">
                        <x-heroicon name="{{ $icon }}" class="w-4 h-4" />
                    </span>
                @endif
            </div>
            <p class="admin-stat-value {{ $toneClass }}">{{ $value }}</p>
            @if(trim($slot) !== '')
                <div class="mt-2 small text-muted">{!! $slot !!}</div>
            @elseif($subtitle)
                <p class="mt-2 mb-0 small text-muted">{{ $subtitle }}</p>
            @endif
        </div>
    </div>
</div>
