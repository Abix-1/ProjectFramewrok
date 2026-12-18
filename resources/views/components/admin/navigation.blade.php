<header class="flex flex-col gap-5 border-b border-[var(--color-border)] pb-6 sm:flex-row sm:items-center sm:justify-between">
    <a href="{{ route('admin.portfolio.index') }}" class="font-serif text-2xl tracking-tight text-[var(--color-text)]">
        Güss &amp; Bjourdan <span class="font-sans text-sm text-[var(--color-muted)]">/ Studio</span>
    </a>

    <nav class="flex items-center gap-5 font-mono text-[10px] uppercase tracking-[0.16em] sm:text-xs" aria-label="Admin navigation">
        <a href="{{ route('home') }}" class="text-[var(--color-muted)] transition-colors hover:text-[var(--color-text)]">View site &rarr;</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-[var(--color-muted)] transition-colors hover:text-[var(--color-text)]">Log out</button>
        </form>
    </nav>
</header>
