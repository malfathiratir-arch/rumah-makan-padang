function lazyMount(selector, loader) {
    const el = document.querySelector(selector);
    if (!el || el.dataset.mounted === 'true') {
        return;
    }

    const start = () => {
        if (el.dataset.mounted === 'true') return;
        el.dataset.mounted = 'true';
        loader(el);
    };

    if (!('IntersectionObserver' in window)) {
        start();
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            if (entries.some((entry) => entry.isIntersecting)) {
                observer.disconnect();
                start();
            }
        },
        { rootMargin: '220px' }
    );

    observer.observe(el);
}

function bootKapauApp() {
    // 3D HANYA dimuat secara lazy-load pada section khusus "Dari Dapur Kami"
    lazyMount('[data-process-rendang-3d]', async (el) => {
        const { mountRendangProcess3D } = await import('./three/kitchen-process-3d.js');
        mountRendangProcess3D(el);
    });

    lazyMount('[data-process-beverage-3d]', async (el) => {
        const { mountBeverageProcess3D } = await import('./three/kitchen-process-3d.js');
        mountBeverageProcess3D(el);
    });

    // Animasi masuk & scroll editorial GSAP
    if (document.querySelector('[data-hero-photo], [data-hero-reveal], [data-reveal]')) {
        import('./animations.js').then(({ initEditorialAnimations }) => {
            initEditorialAnimations();
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootKapauApp, { once: true });
} else {
    bootKapauApp();
}
