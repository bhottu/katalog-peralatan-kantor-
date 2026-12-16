@props([
    'title' => null,
    'subtitle' => null,
    'padded' => true,
    'headerIcon' => false,
])

<section {{ $attributes->merge(['class' => 'ops-panel overflow-hidden']) }}>
    @if($title || isset($actions))
        <div class="ops-panel-header">
            <div class="min-w-0 flex items-center gap-2">
                @if($headerIcon)
                    <svg class="w-3.5 h-3.5 text-[#A3A3A3] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    <span class="text-[#383838]">|</span>
                @endif
                <div class="min-w-0">
                    @if($title)
                        <h2 class="ops-panel-title truncate">{{ $title }}</h2>
                    @endif
                    @if($subtitle)
                        <p class="text-[11px] text-[#777777] mt-0.5 truncate">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @if(isset($actions))
                <div class="flex items-center gap-2 shrink-0">{{ $actions }}</div>
            @else
                <span class="text-[#777777] select-none text-xs leading-none" aria-hidden="true">&#8942;</span>
            @endif
        </div>
    @endif

    <div class="{{ $padded ? 'p-4' : '' }}">
        {{ $slot }}
    </div>
</section>

