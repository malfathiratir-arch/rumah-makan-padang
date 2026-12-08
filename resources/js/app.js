function bootKapauApp() {
    if (document.querySelector('[data-hero-photo], [data-reveal], [data-parallax-img]')) {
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
