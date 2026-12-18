<footer
    id="site-footer"
    class="relative z-40 w-full bg-[var(--surface)] text-[var(--color-text)] border-t border-[var(--color-border)] py-16 px-6 md:px-12 lg:px-24"
    aria-labelledby="footer-heading"
>
    <h2 id="footer-heading" class="sr-only">Site Footer</h2>

    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-4 gap-10 md:gap-16 items-start">
        <div class="md:col-span-2 flex flex-col justify-between">
            <div>
                <span class="font-serif text-3xl md:text-4xl tracking-tight block mb-3">
                    Güss & Bjourdan
                </span>
                <p class="font-mono text-xs text-[var(--color-muted)] uppercase tracking-widest max-w-sm leading-relaxed mb-6">
                    Editorial photography & visual direction studio bridging brutalist structure with high fashion typography.
                </p>
            </div>

            <a
                href="mailto:contact@gussbjourdan.com"
                class="font-mono text-sm tracking-wide text-[var(--color-text)] underline underline-offset-4 hover:text-[var(--color-muted)] transition-colors inline-block w-fit"
                aria-label="Send an email to Güss & Bjourdan at contact@gussbjourdan.com"
            >
                contact@gussbjourdan.com
            </a>
        </div>

        <div>
            <span class="font-mono text-xs uppercase tracking-[0.2em] text-[var(--color-muted)] block mb-4">
                Navigation
            </span>
            <nav aria-label="Footer Navigation">
                <ul class="flex flex-col gap-2.5 font-mono text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="hover:text-[var(--color-muted)] transition-colors">Portfolio</a>
                    </li>
                    <li>
                        <a href="{{ route('founders') }}" class="hover:text-[var(--color-muted)] transition-colors">Founders</a>
                    </li>
                    @auth
                        <li>
                            <a href="{{ route('admin.portfolio.index') }}" class="hover:text-[var(--color-muted)] transition-colors">Manage portfolio</a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="hover:text-[var(--color-muted)] transition-colors">Log out</button>
                            </form>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}" class="hover:text-[var(--color-muted)] transition-colors">Studio login</a>
                        </li>
                    @endauth
                    <li>
                        <a href="#archive" class="hover:text-[var(--color-muted)] transition-colors">Archive</a>
                    </li>
                    <li>
                        <a href="#colophon" class="hover:text-[var(--color-muted)] transition-colors">Colophon</a>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="flex flex-col justify-between h-full">
            <div>
                <span class="font-mono text-xs uppercase tracking-[0.2em] text-[var(--color-muted)] block mb-4">
                    Social
                </span>
                <ul class="flex flex-col gap-2.5 font-mono text-sm">
                    <li>
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--color-muted)] transition-colors">
                            Instagram &rarr;
                        </a>
                    </li>
                    <li>
                        <a href="https://behance.net" target="_blank" rel="noopener noreferrer" class="hover:text-[var(--color-muted)] transition-colors">
                            Behance &rarr;
                        </a>
                    </li>
                </ul>
            </div>

            <div class="mt-8 md:mt-0 pt-4">
                <a
                    href="#main-top"
                    class="font-mono text-xs uppercase tracking-widest text-[var(--color-muted)] hover:text-[var(--color-text)] transition-colors flex items-center gap-1 w-fit"
                    onclick="if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){ event.preventDefault(); window.lenis ? window.lenis.scrollTo(0) : window.scrollTo({top: 0, behavior: 'smooth'}); }"
                >
                    &uarr; Back to top
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto mt-16 pt-8 border-t border-[var(--color-border)] flex flex-col sm:flex-row justify-between items-start sm:items-center font-mono text-xs text-[var(--color-muted)] gap-4">
        <div>
            &copy; {{ date('Y') }} Güss & Bjourdan Studio. All rights reserved.
        </div>
        <div>
            Designed with Laravel {{ app()->version() }} &bull; Tailwind CSS
        </div>
    </div>
</footer>
