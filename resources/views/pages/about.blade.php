<x-layouts.app title="Güss & Bjourdan | Founders">
    <div class="relative z-20 flex flex-col md:flex-row w-full bg-[var(--surface)] min-h-screen">
        <x-layouts.sidebar />

        <main class="w-full md:w-2/3 lg:w-3/4 p-6 md:p-12 lg:p-16 relative bg-[var(--surface)]">
            <div class="max-w-4xl mx-auto">
                <header class="mb-16 md:mb-24">
                    <h1 class="font-serif text-5xl md:text-7xl tracking-tight mb-6">The Founders</h1>
                    <p class="text-[var(--color-muted)] max-w-lg font-mono text-sm leading-relaxed">
                        Visual storytellers and studio directors behind Güss & Bjourdan.
                    </p>
                </header>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
                    @foreach($founders as $index => $founder)
                        <article class="relative group {{ $index % 2 !== 0 ? 'md:mt-24' : '' }}">
                            <div class="relative overflow-hidden w-full aspect-square bg-gray-200 border border-[var(--color-border)] mb-4">
                                <img
                                    src="{{ $founder['image'] }}"
                                    alt="{{ $founder['name'] }}"
                                    class="object-cover w-full h-full grayscale group-hover:grayscale-0 group-hover:scale-[1.03] will-change-transform transition-[transform,filter] duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]"
                                >
                            </div>
                            <h2 class="font-serif text-3xl mb-1">{{ $founder['name'] }}</h2>
                            <div class="font-mono text-xs uppercase tracking-widest text-[var(--color-muted)]">
                                {{ $founder['role'] }}
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </main>
    </div>
</x-layouts.app>
