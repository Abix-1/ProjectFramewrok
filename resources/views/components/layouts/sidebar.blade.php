<aside class="w-full md:w-1/3 lg:w-1/4 md:h-screen md:sticky md:top-0 p-8 md:p-12 flex flex-col justify-between border-b md:border-b-0 md:border-r border-[var(--color-border)] bg-[var(--surface)] z-30 shrink-0">
    <div>
        <h2 class="font-serif text-3xl md:text-4xl tracking-tight mb-2">
            Güss & <br>Bjourdan
        </h2>
        <p class="text-xs font-mono uppercase tracking-widest text-[var(--color-muted)] mb-10">
            VISUAL FIRST PORTFOLIO
        </p>

        <nav class="flex flex-col gap-3 font-mono text-sm tracking-wide" aria-label="Primary Navigation">
            <a
                href="{{ route('home') }}"
                @class([
                    'hover:opacity-60 transition-opacity',
                    'font-bold text-[var(--color-text)]' => request()->routeIs('home'),
                    'text-[var(--color-muted)]' => ! request()->routeIs('home'),
                ])
            >
                Portfolio
            </a>
            <a
                href="{{ route('founders') }}"
                @class([
                    'hover:opacity-60 transition-opacity',
                    'font-bold text-[var(--color-text)]' => request()->routeIs('founders'),
                    'text-[var(--color-muted)]' => ! request()->routeIs('founders'),
                ])
            >
                Founders
            </a>
        </nav>
    </div>

    <div class="hidden md:block font-mono text-xs text-[var(--color-muted)] pt-8">
        &copy; {{ date('Y') }} Güss & Bjourdan.<br>
        All rights reserved.
    </div>
</aside>
