import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('holdingNav', () => ({
    scrolled: false,
    menuOpen: false,
    scrollHandler: null,
    init() {
        this.scrollHandler = () => {
            this.scrolled = window.scrollY > 20;
        };

        this.scrollHandler();
        window.addEventListener('scroll', this.scrollHandler, { passive: true });
    },
    toggleMenu() {
        this.menuOpen = !this.menuOpen;
    },
}));

Alpine.start();

const revealElements = document.querySelectorAll('[data-reveal]');

if (revealElements.length > 0) {
    document.documentElement.classList.add('reveal-ready');

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, currentObserver) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            });
        }, {
            threshold: 0.2,
            rootMargin: '0px 0px -40px 0px',
        });

        revealElements.forEach((element) => {
            observer.observe(element);
        });
    } else {
        revealElements.forEach((element) => {
            element.classList.add('is-visible');
        });
    }
}
