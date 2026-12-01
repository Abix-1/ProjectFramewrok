<div
    id="surface-sheet"
    class="relative z-20 w-full bg-[var(--surface)] rounded-t-[28px] md:rounded-t-[48px] -mt-10 md:-mt-16 shadow-[0_-30px_90px_rgba(17,17,17,0.18)] overflow-x-clip will-change-transform"
>
    <!-- Minimalist French Editorial Transition Bar -->
    <div class="w-full px-6 md:px-12 pt-5 pb-4 border-b border-[var(--color-border)] flex items-center justify-between font-mono text-[10px] md:text-[11px] uppercase tracking-[0.22em] text-[var(--color-muted)]">
        <div class="flex items-center gap-3">
            <span class="inline-block w-1.5 h-1.5 rounded-full bg-[var(--color-text)]"></span>
            <span>Selected Works</span>
        </div>
        <div class="hidden sm:block text-[var(--color-text)]/60">
            Paris &bull; Berlin &bull; Tokyo &bull; Iceland
        </div>
        <div>
            Archive &mdash; 2023/26
        </div>
    </div>

    <div id="surface-sheet-inner" class="will-change-transform">
        {{ $slot }}
    </div>
</div>
