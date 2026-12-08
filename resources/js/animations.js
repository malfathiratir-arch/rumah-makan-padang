import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initEditorialAnimations() {
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const heroPhoto = document.querySelector('[data-hero-photo]');
    if (heroPhoto) {
        gsap.fromTo(
            heroPhoto,
            { scale: 1.04 },
            { scale: 1.0, duration: 1.4, ease: 'power2.out' }
        );
    }

    document.querySelectorAll('[data-reveal]').forEach((el) => {
        gsap.fromTo(
            el,
            { opacity: 0, y: 18 },
            {
                opacity: 1,
                y: 0,
                duration: 0.75,
                ease: 'power2.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 90%',
                    once: true,
                },
            }
        );
    });

    // Parallax foto lembut untuk seksi cerita & dapur (tanpa efek berlebihan)
    document.querySelectorAll('[data-parallax-img]').forEach((img) => {
        gsap.fromTo(
            img,
            { yPercent: -4 },
            {
                yPercent: 4,
                ease: 'none',
                scrollTrigger: {
                    trigger: img.parentElement,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1,
                },
            }
        );
    });
}
