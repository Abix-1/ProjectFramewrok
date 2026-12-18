@props([
    'featured' => [],
])

@php
    $hero = array_merge([
        'title' => 'Noir & Light',
        'location' => 'Paris',
        'year' => '2026',
        'credit' => 'Flagship Editorial',
        'coordinates' => '48.8566° N, 2.3522° E',
        'image' => 'https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=2000&q=80',
    ], $featured ?? []);
@endphp

<section
    id="hero-section"
    class="relative w-full z-10 bg-[var(--surface)] md:h-[155vh]"
>
    <div class="relative md:sticky md:top-0 w-full h-screen overflow-hidden bg-[var(--surface)]">
        <!--
            EXHIBITION CARD HERO FRAME
            Initial state: inset card with rounded corners (GPU-composited clip-path).
            On scroll: expands smoothly to full-bleed while inner image scales 1.08 -> 1.0 with gentle parallax.
        -->
        <div
            id="hero-frame"
            class="hero-exhibition-frame relative w-full h-full overflow-hidden will-change-transform"
        >
            <!-- Hero Photography -->
            <div class="absolute inset-0 overflow-hidden">
                <img
                    id="hero-image"
                    src="{{ $hero['image'] }}"
                    alt="{{ $hero['title'] }}"
                    class="w-full h-full object-cover scale-[1.18] will-change-transform"
                    fetchpriority="high"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/15 to-black/25"></div>
                <!-- Depth scrim that gently darkens the Hero as the portfolio sheet glides over it -->
                <div id="hero-depth-scrim" class="pointer-events-none absolute inset-0 bg-black opacity-0 will-change-[opacity]"></div>
            </div>

            <!-- Minimalist French Editorial UI Chrome -->
            <div
                id="hero-ui"
                class="relative z-10 flex flex-col justify-between h-full p-7 sm:p-10 md:p-14 text-white will-change-transform"
            >
                <!-- Top Bar -->
                <header class="flex items-center justify-between">
                    <a href="{{ route('home') }}" class="font-serif text-xl md:text-2xl tracking-tight text-white/95">
                        Güss &amp; Bjourdan.
                    </a>
                    @auth
                        <nav class="flex items-center gap-2" aria-label="Studio navigation">
                            <a href="{{ route('admin.portfolio.index') }}" class="border border-white/60 px-3 py-2 font-mono text-[10px] uppercase tracking-[0.16em] text-white transition-colors hover:bg-white hover:text-black sm:px-5 sm:py-2.5">
                                Manage portfolio
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="px-2 py-2 font-mono text-[10px] uppercase tracking-[0.16em] text-white/80 transition-colors hover:text-white sm:px-3">Log out</button>
                            </form>
                        </nav>
                    @else
                        <nav class="flex items-center gap-2" aria-label="Studio navigation">
                            <a
                                href="{{ route('founders') }}"
                                class="inline-flex items-center rounded-full bg-black/80 px-3 py-2 font-mono text-[10px] uppercase tracking-[0.16em] text-white/95 backdrop-blur-md transition-colors hover:bg-black sm:px-5 sm:text-[11px] sm:tracking-[0.18em]"
                            >
                                Studio
                            </a>
                            <a href="{{ route('login') }}" class="border border-white/45 px-3 py-2 font-mono text-[10px] uppercase tracking-[0.16em] text-white/90 transition-colors hover:border-white hover:bg-white hover:text-black sm:px-5 sm:py-2.5 sm:tracking-[0.18em]">
                                Login
                            </a>
                        </nav>
                    @endauth
                </header>

                <!-- Center Display Title -->
                <div id="hero-headline" class="my-auto text-center px-4 will-change-transform">
                    <p class="font-mono text-[11px] uppercase tracking-[0.32em] text-white/75 mb-4">
                        {{ $hero['credit'] }}
                    </p>
                    <h1 class="font-serif text-5xl sm:text-7xl md:text-8xl lg:text-[7.5rem] leading-[0.95] tracking-tight text-white drop-shadow-[0_6px_30px_rgba(0,0,0,0.28)]">
                        {{ $hero['title'] }}.
                    </h1>
                </div>

                <!-- Bottom Bar: Editorial Index & Coordinates -->
                <footer class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="flex items-baseline gap-1 font-sans">
                            <span id="hero-index-current" class="text-2xl md:text-3xl font-semibold tracking-tight text-white">01</span>
                            <span class="font-mono text-xs text-white/60">/ 03</span>
                        </div>
                        <div class="hidden sm:block w-24 h-px bg-white/25 overflow-hidden">
                            <div id="hero-progress-bar" class="h-full w-full bg-white origin-left scale-x-0 will-change-transform"></div>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 font-mono text-[11px] uppercase tracking-[0.18em] text-white/80">
                        <span>{{ $hero['coordinates'] }}</span>
                        <span class="text-white/40">&bull;</span>
                        <span>{{ $hero['location'] }}, {{ $hero['year'] }}</span>
                    </div>
                </footer>
            </div>
        </div>
    </div>
</section>
