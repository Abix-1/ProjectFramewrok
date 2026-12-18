<x-layouts.app title="Studio Login">
    <main class="mx-auto grid min-h-screen max-w-7xl grid-cols-1 gap-10 px-6 py-8 sm:px-10 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:gap-16 lg:px-12 lg:py-10">
        <section class="flex flex-col justify-between gap-14 py-2 sm:py-4" aria-labelledby="login-heading">
            <header class="flex items-center justify-between gap-6">
                <a href="{{ route('home') }}" class="font-serif text-xl tracking-tight text-[var(--color-text)] sm:text-2xl">
                    Güss &amp; Bjourdan.
                </a>
                <a href="{{ route('home') }}" class="font-mono text-[10px] uppercase tracking-[0.16em] text-[var(--color-muted)] transition-colors hover:text-[var(--color-text)] sm:text-xs">
                    &larr; Back to portfolio
                </a>
            </header>

            <div class="mx-auto w-full max-w-md">
                <p class="mb-5 font-mono text-[10px] uppercase tracking-[0.24em] text-[var(--color-muted)]">
                    Private studio access
                </p>
                <h1 id="login-heading" class="font-serif text-5xl leading-[1.02] tracking-tight text-[var(--color-text)] sm:text-6xl">
                    Welcome back.
                </h1>
                <p class="mt-5 max-w-sm text-sm leading-6 text-[var(--color-muted)] sm:text-base">
                    Sign in to continue to your Güss &amp; Bjourdan studio account.
                </p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-10 flex flex-col gap-6">
                    @csrf

                    <div class="flex flex-col gap-2">
                        <label for="email" class="font-mono text-[10px] uppercase tracking-[0.16em] text-[var(--color-text)]">
                            Email address
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            inputmode="email"
                            required
                            autofocus
                            aria-invalid="@error('email') true @else false @enderror"
                            @error('email') aria-describedby="email-error" @enderror
                            class="w-full rounded-sm border border-[var(--color-border)] bg-white px-4 py-3.5 text-sm text-[var(--color-text)] outline-none transition focus:border-[var(--color-text)] focus:ring-1 focus:ring-[var(--color-text)]"
                            placeholder="name@example.com"
                        >
                        @error('email')
                            <p id="email-error" class="text-xs leading-5 text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="password" class="font-mono text-[10px] uppercase tracking-[0.16em] text-[var(--color-text)]">
                            Password
                        </label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            autocomplete="current-password"
                            required
                            aria-invalid="@error('password') true @else false @enderror"
                            @error('password') aria-describedby="password-error" @enderror
                            class="w-full rounded-sm border border-[var(--color-border)] bg-white px-4 py-3.5 text-sm text-[var(--color-text)] outline-none transition focus:border-[var(--color-text)] focus:ring-1 focus:ring-[var(--color-text)]"
                            placeholder="Enter your password"
                        >
                        @error('password')
                            <p id="password-error" class="text-xs leading-5 text-red-700" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <label for="remember" class="flex w-fit cursor-pointer items-center gap-3 text-sm text-[var(--color-muted)]">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            value="1"
                            @checked(old('remember'))
                            class="size-4 accent-black"
                        >
                        Keep me signed in
                    </label>

                    <button type="submit" class="flex min-h-14 items-center justify-center gap-3 bg-[var(--color-text)] px-6 font-mono text-xs uppercase tracking-[0.18em] text-white transition hover:bg-neutral-700 focus-visible:outline-white">
                        Sign in
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </form>

                <p class="mt-8 border-t border-[var(--color-border)] pt-5 text-xs leading-5 text-[var(--color-muted)]">
                    Need help accessing your account? <a href="mailto:contact@gussbjourdan.com" class="text-[var(--color-text)] underline underline-offset-4">Contact the studio</a>.
                </p>
            </div>

            <p class="font-mono text-[10px] uppercase tracking-[0.16em] text-[var(--color-muted)]">
                Güss &amp; Bjourdan &middot; Paris / Jakarta
            </p>
        </section>

        <aside class="relative hidden min-h-[680px] flex-col justify-between overflow-hidden rounded-[var(--radius-image)] bg-[#171716] p-10 text-white sm:p-14 lg:flex" aria-label="Güss & Bjourdan studio">
            <div class="pointer-events-none absolute -right-10 -top-24 select-none font-serif text-[22rem] leading-none text-white/[0.035]" aria-hidden="true">G</div>
            <div class="relative flex items-center justify-between font-mono text-[10px] uppercase tracking-[0.2em] text-white/60">
                <span>Güss &amp; Bjourdan</span>
                <span>Private view</span>
            </div>

            <div class="relative max-w-xl">
                <p class="mb-6 font-mono text-[10px] uppercase tracking-[0.24em] text-white/55">Images with intention</p>
                <p class="font-serif text-5xl leading-[1.08] tracking-tight sm:text-6xl xl:text-7xl">
                    A considered eye changes everything.
                </p>
                <div class="mt-9 h-px w-20 bg-white/40"></div>
            </div>

            <div class="relative flex items-end justify-between gap-8 font-mono text-[10px] uppercase tracking-[0.18em] text-white/55">
                <span>Editorial photography<br>Visual direction</span>
                <span class="text-right">48&deg;51&prime; N<br>2&deg;21&prime; E</span>
            </div>
        </aside>
    </main>
</x-layouts.app>
