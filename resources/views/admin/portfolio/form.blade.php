<x-layouts.app :title="$portfolioItem ? 'Edit Project' : 'Add Project'">
    <main class="min-h-screen px-6 py-8 sm:px-10 lg:px-12 lg:py-10">
        <div class="mx-auto flex max-w-7xl flex-col gap-10">
            <x-admin.navigation />

            <section class="mx-auto w-full max-w-3xl" aria-labelledby="form-heading">
                <a href="{{ route('admin.portfolio.index') }}" class="font-mono text-[10px] uppercase tracking-[0.16em] text-[var(--color-muted)] hover:text-[var(--color-text)]">&larr; All projects</a>
                <p class="mb-3 mt-8 font-mono text-[10px] uppercase tracking-[0.22em] text-[var(--color-muted)]">Portfolio details</p>
                <h1 id="form-heading" class="font-serif text-5xl tracking-tight sm:text-6xl">{{ $portfolioItem ? 'Edit project.' : 'New project.' }}</h1>
                <p class="mt-4 text-sm leading-6 text-[var(--color-muted)]">Project details and images appear in the public portfolio. Mark one project as featured to show it in the hero.</p>

                @if ($errors->any())
                    <div class="mt-8 border border-red-900/20 bg-red-900/5 px-5 py-4 text-sm text-red-800" role="alert">
                        <p class="font-medium">Please check the highlighted fields.</p>
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ $portfolioItem ? route('admin.portfolio.update', $portfolioItem) : route('admin.portfolio.store') }}"
                    enctype="multipart/form-data"
                    class="mt-8 flex flex-col gap-7"
                >
                    @csrf
                    @if ($portfolioItem)
                        @method('PUT')
                    @endif

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="flex flex-col gap-2 sm:col-span-2">
                            <label for="title" class="font-mono text-[10px] uppercase tracking-[0.16em]">Project title</label>
                            <input id="title" name="title" type="text" value="{{ old('title', $portfolioItem?->title) }}" required maxlength="255" class="w-full border border-[var(--color-border)] bg-white px-4 py-3 text-sm outline-none focus:border-[var(--color-text)]" @error('title') aria-describedby="title-error" @enderror>
                            @error('title') <p id="title-error" class="text-xs text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="location" class="font-mono text-[10px] uppercase tracking-[0.16em]">Location</label>
                            <input id="location" name="location" type="text" value="{{ old('location', $portfolioItem?->location) }}" required maxlength="255" class="w-full border border-[var(--color-border)] bg-white px-4 py-3 text-sm outline-none focus:border-[var(--color-text)]" @error('location') aria-describedby="location-error" @enderror>
                            @error('location') <p id="location-error" class="text-xs text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="year" class="font-mono text-[10px] uppercase tracking-[0.16em]">Year</label>
                            <input id="year" name="year" type="number" min="1000" max="9999" step="1" value="{{ old('year', $portfolioItem?->year) }}" required class="w-full border border-[var(--color-border)] bg-white px-4 py-3 text-sm outline-none focus:border-[var(--color-text)]" @error('year') aria-describedby="year-error" @enderror>
                            @error('year') <p id="year-error" class="text-xs text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="column" class="font-mono text-[10px] uppercase tracking-[0.16em]">Gallery column</label>
                            <select id="column" name="column" required class="w-full border border-[var(--color-border)] bg-white px-4 py-3 text-sm outline-none focus:border-[var(--color-text)]">
                                <option value="a" @selected(old('column', $portfolioItem?->column ?? 'a') === 'a')>Column A</option>
                                <option value="b" @selected(old('column', $portfolioItem?->column ?? 'a') === 'b')>Column B</option>
                            </select>
                            @error('column') <p class="text-xs text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="aspect" class="font-mono text-[10px] uppercase tracking-[0.16em]">Image ratio</label>
                            <input id="aspect" name="aspect" type="text" value="{{ old('aspect', $portfolioItem?->aspect ?? '4/5') }}" placeholder="4/5" required class="w-full border border-[var(--color-border)] bg-white px-4 py-3 text-sm outline-none focus:border-[var(--color-text)]" @error('aspect') aria-describedby="aspect-error" @enderror>
                            @error('aspect') <p id="aspect-error" class="text-xs text-red-700">Use a ratio such as 4/5.</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="sort_order" class="font-mono text-[10px] uppercase tracking-[0.16em]">Display order</label>
                            <input id="sort_order" name="sort_order" type="number" min="0" step="1" value="{{ old('sort_order', $portfolioItem?->sort_order ?? '') }}" placeholder="Added to end" class="w-full border border-[var(--color-border)] bg-white px-4 py-3 text-sm outline-none focus:border-[var(--color-text)]" @error('sort_order') aria-describedby="sort-order-error" @enderror>
                            @error('sort_order') <p id="sort-order-error" class="text-xs text-red-700">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex flex-col gap-5 border-y border-[var(--color-border)] py-6">
                        <div class="flex flex-col gap-2">
                            <label for="image_file" class="font-mono text-[10px] uppercase tracking-[0.16em]">Upload a photo</label>
                            <input id="image_file" name="image_file" type="file" accept="image/jpeg,image/png,image/webp" class="w-full text-sm file:mr-4 file:border-0 file:bg-[var(--color-text)] file:px-4 file:py-3 file:font-mono file:text-[10px] file:uppercase file:tracking-[0.12em] file:text-white">
                            <p class="text-xs leading-5 text-[var(--color-muted)]">JPG, PNG, or WebP, up to 5 MB. Uploading a new photo replaces the current one.</p>
                            @error('image_file') <p class="text-xs text-red-700">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="image_url" class="font-mono text-[10px] uppercase tracking-[0.16em]">Or use an image URL</label>
                            <input id="image_url" name="image_url" type="url" value="{{ old('image_url', $imageUrl) }}" placeholder="https://example.com/photo.jpg" class="w-full border border-[var(--color-border)] bg-white px-4 py-3 text-sm outline-none focus:border-[var(--color-text)]" @error('image_url') aria-describedby="image-url-error" @enderror>
                            <p class="text-xs leading-5 text-[var(--color-muted)]">If both a file and URL are provided, the uploaded photo is used.</p>
                            @error('image_url') <p id="image-url-error" class="text-xs text-red-700">{{ $message }}</p> @enderror
                        </div>

                        @if ($portfolioItem)
                            <div class="flex flex-col gap-3">
                                <span class="font-mono text-[10px] uppercase tracking-[0.16em]">Current photo</span>
                                <img src="{{ $portfolioItem->imageUrl() }}" alt="{{ $portfolioItem->title }}" class="max-h-72 w-full border border-[var(--color-border)] object-cover object-center sm:w-2/3">
                            </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="flex flex-col gap-2">
                            <label for="credit" class="font-mono text-[10px] uppercase tracking-[0.16em]">Featured caption</label>
                            <input id="credit" name="credit" type="text" value="{{ old('credit', $portfolioItem?->credit) }}" maxlength="255" placeholder="Flagship Editorial" class="w-full border border-[var(--color-border)] bg-white px-4 py-3 text-sm outline-none focus:border-[var(--color-text)]">
                            <p class="text-xs text-[var(--color-muted)]">Shown above the hero title when this project is featured.</p>
                        </div>

                        <div class="flex flex-col gap-2">
                            <label for="coordinates" class="font-mono text-[10px] uppercase tracking-[0.16em]">Featured coordinates</label>
                            <input id="coordinates" name="coordinates" type="text" value="{{ old('coordinates', $portfolioItem?->coordinates) }}" maxlength="255" placeholder="48.8566° N, 2.3522° E" class="w-full border border-[var(--color-border)] bg-white px-4 py-3 text-sm outline-none focus:border-[var(--color-text)]">
                            <p class="text-xs text-[var(--color-muted)]">Optional location detail for the hero.</p>
                        </div>
                    </div>

                    <label for="is_featured" class="flex cursor-pointer items-start gap-3 border border-[var(--color-border)] p-4">
                        <input id="is_featured" name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $portfolioItem?->is_featured ?? false)) class="mt-0.5 size-4 accent-black">
                        <span>
                            <span class="block text-sm">Feature this project in the hero</span>
                            <span class="mt-1 block text-xs leading-5 text-[var(--color-muted)]">Only one project can be featured at a time.</span>
                        </span>
                    </label>

                    <div class="flex flex-col-reverse gap-4 border-t border-[var(--color-border)] pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('admin.portfolio.index') }}" class="font-mono text-[10px] uppercase tracking-[0.16em] text-[var(--color-muted)] hover:text-[var(--color-text)]">Cancel</a>
                        <button type="submit" class="inline-flex min-h-14 items-center justify-center gap-3 bg-[var(--color-text)] px-7 font-mono text-[10px] uppercase tracking-[0.18em] text-white transition hover:bg-neutral-700">
                            {{ $portfolioItem ? 'Save changes' : 'Create project' }} <span aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </main>
</x-layouts.app>
