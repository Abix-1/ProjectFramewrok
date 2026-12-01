import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/**
 * ASYMMETRIC EDITORIAL PARALLAX GALLERY (GSAP ScrollTrigger + Lenis)
 * - Dual-speed column parallax with silky scrub inertia (never overlaps footer).
 * - Distinct scroll-triggered entrance choreography for left vs. right column cards.
 * - Subtle internal image window parallax inside every portfolio card.
 */
export default {
    init() {
        const container = document.getElementById('parallax-canvas-container');
        if (!container) return;

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion) return;

        const colA = document.getElementById('parallax-column-a');
        const colB = document.getElementById('parallax-column-b');
        const cards = gsap.utils.toArray('.portfolio-card');

        const mm = gsap.matchMedia();

        // Desktop: Pronounced dual-speed asymmetric column parallax
        mm.add('(min-width: 768px)', () => {
            if (colA) {
                gsap.fromTo(
                    colA,
                    { y: -24 },
                    {
                        y: 36,
                        ease: 'none',
                        force3D: true,
                        scrollTrigger: {
                            trigger: container,
                            start: 'top bottom',
                            end: 'bottom top',
                            scrub: 1.35,
                        },
                    }
                );
            }

            if (colB) {
                gsap.fromTo(
                    colB,
                    { y: 72 },
                    {
                        y: -96,
                        ease: 'none',
                        force3D: true,
                        scrollTrigger: {
                            trigger: container,
                            start: 'top bottom',
                            end: 'bottom top',
                            scrub: 1.65,
                        },
                    }
                );
            }
        });

        // All viewports: Distinct asymmetric card reveal & living inner-image parallax
        cards.forEach((card) => {
            const isRight = card.dataset.column === 'b';
            const img = card.querySelector('.portfolio-card-img');

            // Smooth scrubbed entrance: left column glides subtly from bottom-left, right from bottom-right
            gsap.fromTo(
                card,
                {
                    y: isRight ? 76 : 52,
                    x: isRight ? 14 : -14,
                    opacity: 0.2,
                    scale: 0.96,
                },
                {
                    y: 0,
                    x: 0,
                    opacity: 1,
                    scale: 1,
                    ease: 'power3.out',
                    force3D: true,
                    scrollTrigger: {
                        trigger: card,
                        start: 'top 94%',
                        end: 'top 52%',
                        scrub: 1.15,
                    },
                }
            );

            // Inner photo subtle vertical pan inside its rounded frame
            if (img) {
                gsap.fromTo(
                    img,
                    { yPercent: isRight ? -6 : -4 },
                    {
                        yPercent: isRight ? 6 : 4,
                        ease: 'none',
                        force3D: true,
                        scrollTrigger: {
                            trigger: card,
                            start: 'top bottom',
                            end: 'bottom top',
                            scrub: 1.25,
                        },
                    }
                );
            }
        });
    },
};
