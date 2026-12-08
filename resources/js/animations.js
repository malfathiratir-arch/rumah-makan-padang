import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initEditorialAnimations() {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    // Hero foto: zoom-out super halus & elegan
    const heroPhoto = document.querySelector('[data-hero-photo]');
    if (heroPhoto) {
        gsap.fromTo(
            heroPhoto,
            { scale: 1.07 },
            { scale: 1.0, duration: 1.8, ease: 'power2.out' }
        );
    }

    // Hero tipografi entrance tenang
    const heroItems = document.querySelectorAll('[data-hero-reveal]');
    if (heroItems.length > 0) {
        gsap.fromTo(
            heroItems,
            { opacity: 0, y: 20 },
            {
                opacity: 1,
                y: 0,
                duration: 0.95,
                stagger: 0.12,
                ease: 'power3.out',
                clearProps: 'transform',
            }
        );
    }

    // Reveal seksi editorial
    document.querySelectorAll('[data-reveal]').forEach((el) => {
        gsap.fromTo(
            el,
            { opacity: 0, y: 26 },
            {
                opacity: 1,
                y: 0,
                duration: 0.85,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 86%',
                    once: true,
                },
            }
        );
    });
}
