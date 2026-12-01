@props(['columnA' => [], 'columnB' => []])

<main
    id="parallax-canvas-container"
    class="parallax-clip-wrapper w-full md:w-2/3 lg:w-3/4 px-6 py-10 md:px-12 md:py-16 lg:px-16 lg:py-20 relative bg-[var(--surface)] border-t md:border-t-0 border-[var(--color-border)]"
>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-14 items-start pb-16 md:pb-24">
        <!-- Column A: Grounded Left Editorial Track -->
        <div
            id="parallax-column-a"
            class="flex flex-col gap-12 md:gap-20 will-change-transform"
        >
            @foreach($columnA as $item)
                <x-portfolio.card :item="$item" column="a" />
            @endforeach
        </div>

        <!-- Column B: Offset Faster Right Parallax Track -->
        <div
            id="parallax-column-b"
            class="flex flex-col gap-12 md:gap-20 md:mt-36 lg:mt-44 will-change-transform"
        >
            @foreach($columnB as $item)
                <x-portfolio.card :item="$item" column="b" />
            @endforeach
        </div>
    </div>
</main>
