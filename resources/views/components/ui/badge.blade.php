@props([
    'variant' => 'neutral',
])

@php
    $classes = match ($variant) {
        'success', 'high' => 'bg-ok/[.12] text-ok border-ok/35',
        'info', 'medium', 'blue' => 'bg-brand/15 text-info border-brand/40',
        'warning', 'low' => 'bg-warn/[.12] text-warn border-warn/35',
        'danger', 'very_low', 'unavailable' => 'bg-danger/[.12] text-danger border-danger/35',
        'purple' => 'bg-purple/15 text-purple border-purple/35',
        default => 'bg-elev text-t3 border-line2',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2 py-0.5 rounded-[2px] border text-[11px] font-medium leading-tight whitespace-nowrap {$classes}"]) }}>
    {{ $slot }}
</span>

