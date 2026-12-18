<x-layouts.app title="Manage Portfolio">
    <main class="min-h-screen px-6 py-8 sm:px-10 lg:px-12 lg:py-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-10">
            <x-admin.navigation />

            <section aria-labelledby="portfolio-heading">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="mb-3 font-mono text-[10px] uppercase tracking-[0.22em] text-[var(--color-muted)]">Studio administration</p>
                        <h1 id="portfolio-heading" class="font-serif text-5xl tracking-tight sm:text-6xl">Portfolio.</h1>
                        <p class="mt-4 text-sm text-[var(--color-muted)]">{{ $items->total() }} {{ \Illuminate\Support\Str::plural('project', $items->total()) }} in your collection</p>
                    </div>

                    <a href="{{ route('admin.portfolio.create') }}" class="inline-flex min-h-12 items-center justify-center gap-3 bg-[var(--color-text)] px-5 font-mono text-[10px] uppercase tracking-[0.16em] text-white transition hover:bg-neutral-700">
                        Add project <span aria-hidden="true">+</span>
                    </a>
                </div>

                @if (session('status'))
                    <p class="mt-7 border border-emerald-900/15 bg-emerald-900/5 px-4 py-3 text-sm text-emerald-900" role="status">{{ session('status') }}</p>
                @endif

                @if ($items->isEmpty())
                    <div class="mt-10 border border-dashed border-[var(--color-border)] px-6 py-16 text-center">
                        <h2 class="font-serif text-3xl">Your portfolio is ready for its first project.</h2>
                        <p class="mt-3 text-sm text-[var(--color-muted)]">Add a project with a photo, location, and year to publish it.</p>
                        <a href="{{ route('admin.portfolio.create') }}" class="mt-6 inline-flex font-mono text-xs uppercase tracking-[0.16em] underline underline-offset-4">Add your first project</a>
                    </div>
                @else
                    <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($items as $item)
                            <article class="overflow-hidden border border-[var(--color-border)] bg-white">
                                <div class="relative aspect-[4/3] bg-black/5">
                                    <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" class="h-full w-full object-cover" loading="lazy">
                                    @if ($item->is_featured)
                                        <span class="absolute left-3 top-3 bg-white px-3 py-1.5 font-mono text-[9px] uppercase tracking-[0.16em]">Featured</span>
                                    @endif
                                </div>

                                <div class="flex flex-col gap-5 p-5">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <h2 class="font-serif text-2xl leading-tight">{{ $item->title }}</h2>
                                            <p class="mt-2 font-mono text-[10px] uppercase tracking-[0.12em] text-[var(--color-muted)]">{{ $item->location }} <span aria-hidden="true">&bull;</span> {{ $item->year }}</p>
                                        </div>
                                        <span class="shrink-0 border border-[var(--color-border)] px-2 py-1 font-mono text-[9px] uppercase tracking-[0.1em] text-[var(--color-muted)]">Column {{ strtoupper($item->column) }}</span>
                                    </div>

                                    <div class="flex items-center justify-between border-t border-[var(--color-border)] pt-4">
                                        <a href="{{ route('admin.portfolio.edit', $item) }}" class="font-mono text-[10px] uppercase tracking-[0.16em] underline underline-offset-4">Edit project</a>
                                        <form method="POST" action="{{ route('admin.portfolio.destroy', $item) }}" onsubmit="return confirm('Delete this portfolio project?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-mono text-[10px] uppercase tracking-[0.16em] text-red-700 underline underline-offset-4">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($items->hasPages())
                        <div class="mt-8">{{ $items->links() }}</div>
                    @endif
                @endif
            </section>
        </div>
    </main>
</x-layouts.app>
