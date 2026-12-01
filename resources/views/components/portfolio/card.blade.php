@props([
    'item' => [],
    'column' => 'a',
])

<article
    class="portfolio-card group flex flex-col gap-3.5 w-full cursor-pointer will-change-transform"
    data-column="{{ $column }}"
    data-item-id="{{ $item['id'] ?? '' }}"
>
    <!-- Outer Elevation Shadow Shell (kept outside overflow-hidden/mask so shadow never clips) -->
    <div
        class="rounded-[var(--radius-image)] shadow-[0_18px_45px_-12px_rgba(17,17,17,0.16),0_4px_14px_-4px_rgba(17,17,17,0.08)] group-hover:shadow-[0_30px_70px_-14px_rgba(17,17,17,0.26),0_10px_24px_-6px_rgba(17,17,17,0.12)] group-hover:-translate-y-1.5 will-change-transform transition-[transform,box-shadow] duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]"
    >
        <div
            class="rounded-image-wrapper relative w-full overflow-hidden bg-black/5"
            style="aspect-ratio: {{ $item['aspect'] ?? '4/5' }};"
        >
            <img
                src="{{ $item['image'] ?? '' }}"
                alt="{{ $item['title'] ?? 'Portfolio Showcase' }}"
                class="portfolio-card-img w-full h-full object-cover scale-[1.14] will-change-transform transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-[1.18]"
                loading="lazy"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]"></div>
        </div>
    </div>

    <div class="flex justify-between items-baseline pt-1 px-0.5">
        <h3 class="font-serif text-lg md:text-xl text-[var(--color-text)] group-hover:text-[var(--color-muted)] transition-colors duration-300">
            {{ $item['title'] ?? 'Untitled Project' }}
        </h3>
        <div class="font-mono text-xs text-[var(--color-muted)] tracking-wider">
            <span>{{ $item['location'] ?? '' }}</span>
            <span class="mx-1">&bull;</span>
            <span>{{ $item['year'] ?? '' }}</span>
        </div>
    </div>
</article>
