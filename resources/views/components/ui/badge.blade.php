@props([
    'variant' => 'neutral',
])

@php
    $classes = match ($variant) {
        'success', 'high' => 'bg-[#69D6D0]/12 text-[#69D6D0] border-[#69D6D0]/35',
        'info', 'medium', 'blue' => 'bg-[#0089E8]/15 text-[#52B5FF] border-[#0089E8]/40',
        'warning', 'low' => 'bg-[#F4A58E]/12 text-[#F4A58E] border-[#F4A58E]/35',
        'danger', 'very_low', 'unavailable' => 'bg-[#E85B64]/12 text-[#E85B64] border-[#E85B64]/35',
        'purple' => 'bg-[#A98BEA]/15 text-[#A98BEA] border-[#A98BEA]/35',
        default => 'bg-[#292929] text-[#A3A3A3] border-[#383838]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2 py-0.5 rounded-[2px] border text-[11px] font-medium leading-tight whitespace-nowrap {$classes}"]) }}>
    {{ $slot }}
</span>

