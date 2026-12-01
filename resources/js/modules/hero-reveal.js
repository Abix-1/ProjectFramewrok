import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/**
 * FRENCH EDITORIAL HERO -> PORTFOLIO CURTAIN TRANSITION
 * Synced with Lenis via GSAP ScrollTrigger (scrub: 1.2):
 * 1. Hero exhibition frame expands smoothly to full-bleed with 3D parallax & typography exit.
 * 2. As #surface-sheet glides up over the Hero, a depth scrim gently dims the Hero behind it,
 *    the sheet's sculptural rounded corners fluidly flatten as it docks to the top,
 *    and the portfolio content settles organically into view.
 */
export default {
    init() {
        const section = document.getElementById('hero-section');
        const frame = document.getElementById('hero-frame');
        const image = document.getElementById('hero-image');

        if (!section || !frame || !image) return;

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion) return;

        const mm = gsap.matchMedia();

        mm.add('(min-width: 768px)', () => {
            const headline = document.getElementById('hero-headline');
            const ui = document.getElementById('hero-ui');
            const indexEl = document.getElementById('hero-index-current');
            const progressBar = document.getElementById('hero-progress-bar');
            const depthScrim = document.getElementById('hero-depth-scrim');
            const surfaceSheet = document.getElementById('surface-sheet');
            const sheetInner = document.getElementById('surface-sheet-inner');

            gsap.set(frame, {
                clipPath: 'inset(24px round 22px)',
            });
            gsap.set(image, {
                scale: 1.18,
                yPercent: -3,
                force3D: true,
            });

            // Timeline 1: Hero Exhibition Frame Expansion & Parallax
            const heroTl = gsap.timeline({
                scrollTrigger: {
                    trigger: section,
                    start: 'top top',
                    end: 'bottom bottom',
                    scrub: 1.2,
                    onUpdate: (self) => {
                        if (!indexEl) return;
                        const p = self.progress;
                        const step = p < 0.34 ? '01' : p < 0.68 ? '02' : '03';
                        if (indexEl.textContent !== step) {
                            indexEl.textContent = step;
                        }
                    },
                },
            });

            heroTl.to(frame, {
                clipPath: 'inset(0px round 0px)',
                duration: 0.7,
                ease: 'power2.inOut',
            }, 0);

            heroTl.to(image, {
                scale: 1.10,
                yPercent: 3,
                duration: 1.0,
                ease: 'none',
                force3D: true,
            }, 0);

            if (headline) {
                heroTl.to(headline, {
                    y: -52,
                    opacity: 0,
                    duration: 0.58,
                    ease: 'power2.out',
                    force3D: true,
                }, 0.08);
            }

            if (ui) {
                heroTl.to(ui, {
                    opacity: 0,
                    duration: 0.45,
                    ease: 'power2.out',
                }, 0.52);
            }

            if (progressBar) {
                heroTl.to(progressBar, {
                    scaleX: 1,
                    duration: 0.9,
                    ease: 'none',
                }, 0);
            }

            // Timeline 2: Tactile Curtain Reveal as #surface-sheet rises over the Hero
            if (surfaceSheet) {
                const sheetTl = gsap.timeline({
                    scrollTrigger: {
                        trigger: surfaceSheet,
                        start: 'top bottom',
                        end: 'top top',
                        scrub: 1.2,
                    },
                });

                // Dim the Hero smoothly behind the rising sheet for realistic 3D depth
                if (depthScrim) {
                    sheetTl.to(depthScrim, {
                        opacity: 0.42,
                        ease: 'none',
                    }, 0);
                }

                // Sculptural rounded corners fluidly flatten as the sheet docks to top-0
                sheetTl.fromTo(
                    surfaceSheet,
                    { borderTopLeftRadius: '48px', borderTopRightRadius: '48px' },
                    { borderTopLeftRadius: '0px', borderTopRightRadius: '0px', ease: 'power2.inOut' },
                    0
                );

                // Portfolio content settles smoothly upward as the sheet rises
                if (sheetInner) {
                    sheetTl.fromTo(
                        sheetInner,
                        { y: 36 },
                        { y: 0, ease: 'power2.out', force3D: true },
                        0
                    );
                }
            }
        });
    },
};
