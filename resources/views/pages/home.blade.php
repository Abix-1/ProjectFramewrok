<x-layouts.app title="Güss & Bjourdan | Portfolio">
    <x-sections.hero :featured="$featured" />

    <x-ui.surface-sheet>
        <div class="w-full min-h-screen flex flex-col md:flex-row relative">
            <x-layouts.sidebar />
            <x-portfolio.parallax-grid :columnA="$columnA" :columnB="$columnB" />
        </div>
    </x-ui.surface-sheet>

    @push('overlays')
        <x-ui.scroll-veil />
    @endpush
</x-layouts.app>
