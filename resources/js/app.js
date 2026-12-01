import Alpine from 'alpinejs';
import 'lenis/dist/lenis.css';

import smoothScroll from './modules/smooth-scroll';
import heroReveal from './modules/hero-reveal';
import parallaxGallery from './modules/parallax';
import entryFade from './modules/entry-fade';

window.Alpine = Alpine;

// Boot Lenis + GSAP ScrollTrigger modules so all scroll physics share one 60fps loop
document.addEventListener('DOMContentLoaded', () => {
    smoothScroll.init();
    heroReveal.init();
    parallaxGallery.init();
    entryFade.init();
    Alpine.start();
});
