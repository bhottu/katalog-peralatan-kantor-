<button type="button"
        x-data="{ theme: document.documentElement.dataset.theme }"
        @click="theme = toggleTheme()"
        @theme-changed.window="theme = $event.detail"
        :title="theme === 'dark' ? 'Mode Gelap aktif - klik untuk Mode Terang' : 'Mode Terang aktif - klik untuk Mode Gelap'"
        :aria-label="theme === 'dark' ? 'Ganti ke Light Mode' : 'Ganti ke Dark Mode'"
        {{ $attributes->merge(['class' => 'relative inline-flex h-8 w-8 items-center justify-center rounded-[2px] border border-line2 bg-elev text-t2 hover:text-t1 hover:bg-hov transition active:scale-90 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand/60']) }}>
    <span class="relative block h-4 w-4">
        <span x-show="theme === 'dark'" x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0 -rotate-90 scale-50"
              x-transition:enter-end="opacity-100 rotate-0 scale-100" x-transition:leave="transition duration-150" x-transition:leave-start="opacity-100"
              x-transition:leave-end="opacity-0 rotate-90 scale-50" class="absolute inset-0"><x-ui.icon name="moon" class="w-4 h-4" /></span>
        <span x-show="theme === 'light'" x-cloak x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0 rotate-90 scale-50"
              x-transition:enter-end="opacity-100 rotate-0 scale-100" x-transition:leave="transition duration-150" x-transition:leave-start="opacity-100"
              x-transition:leave-end="opacity-0 -rotate-90 scale-50" class="absolute inset-0"><x-ui.icon name="sun" class="w-4 h-4" /></span>
    </span>
</button>
