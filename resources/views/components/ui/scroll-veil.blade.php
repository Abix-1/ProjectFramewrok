<div
    id="scroll-veil"
    class="fixed bottom-0 left-0 right-0 pointer-events-none z-50 w-full"
    style="height: var(--veil-height);"
>
    <div
        class="absolute inset-0 z-10"
        style="background: linear-gradient(to top, var(--surface) 0%, var(--surface) 20%, transparent 100%);"
    ></div>

    <div
        class="absolute inset-0 z-20 hidden md:block"
        style="
            backdrop-filter: blur(var(--veil-blur));
            -webkit-backdrop-filter: blur(var(--veil-blur));
            mask-image: linear-gradient(to top, black 0%, transparent 100%);
            -webkit-mask-image: linear-gradient(to top, black 0%, transparent 100%);
        "
    ></div>
</div>
