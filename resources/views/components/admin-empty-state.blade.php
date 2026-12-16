@props([
    'title',
    'description' => null,
    'icon' => 'document-text'
])

<div class="admin-empty-state">
    <span class="admin-empty-icon">
        <x-heroicon name="{{ $icon }}" class="w-5 h-5" />
    </span>
    <h3>{{ $title }}</h3>
    @if($description)
        <p>{{ $description }}</p>
    @endif
    @if(trim($slot) !== '')
        <div class="mt-2">{!! $slot !!}</div>
    @endif
</div>
