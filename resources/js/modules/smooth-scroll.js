import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

/**
 * Initializes Lenis smooth scrolling with momentum/inertia synchronized with GSAP ScrollTrigger.
 * Respects user prefers-reduced-motion accessibility settings.
 */
export default {
    init() {
        window.gsap = gsap;
        window.ScrollTrigger = ScrollTrigger;

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReducedMotion) {
            return null;
        }

        const lenis = new Lenis({
            lerp: 0.08,
            duration: 1.2,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            smoothWheel: true,
            wheelMultiplier: 1,
            touchMultiplier: 1.5,
        });

        // Synchronize Lenis scroll events with GSAP ScrollTrigger
        lenis.on('scroll', ScrollTrigger.update);

        // Drive Lenis from GSAP's unified requestAnimationFrame ticker
        gsap.ticker.add((time) => {
            lenis.raf(time * 1000);
        });
        gsap.ticker.lagSmoothing(0);

        // Expose instance globally so Alpine components & anchor links can sync directly
        window.lenis = lenis;

        return lenis;
    },
};
