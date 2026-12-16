@php($iconName = $name ?? 'steth')
@if ($iconName === 'wifi')
<svg class="i" aria-hidden="true"><use href="#i-wifi"/></svg>
@else
<svg class="hi" aria-hidden="true"><use href="#{{ ($filled ?? false) ? 'hf' : 'h' }}-{{ $iconName }}"/></svg>
@endif
