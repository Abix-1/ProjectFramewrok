/**
 * CONTROLS ACTIVE SCROLLING STATE FOR THE PORTFOLIO BOTTOM VEIL
 * Activates .is-scrolling on <html> only while actively scrolling inside #surface-sheet.
 */
export default {
    init() {
        let scrollTimeout;
        const html = document.documentElement;
        const surfaceSheet = document.getElementById('surface-sheet');

        const handleScroll = () => {
            html.classList.add('is-actively-scrolling');

            const isInPortfolio = surfaceSheet
                ? surfaceSheet.getBoundingClientRect().top <= window.innerHeight * 0.35
                : window.scrollY > window.innerHeight;

            if (isInPortfolio) {
                html.classList.add('is-scrolling');
            } else {
                html.classList.remove('is-scrolling');
            }

            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                html.classList.remove('is-scrolling');
                html.classList.remove('is-actively-scrolling');
            }, 220);
        };

        if (window.lenis) {
            window.lenis.on('scroll', handleScroll);
            return;
        }

        let ticking = false;
        window.addEventListener('scroll', () => {
            if (!ticking) {
                window.requestAnimationFrame(() => {
                    handleScroll();
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });
    },
};
