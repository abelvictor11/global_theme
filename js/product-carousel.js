document.querySelectorAll('[data-product-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('.gp-product-grid');
    const controls = carousel.querySelector('.gp-product-carousel__controls');
    const previous = controls.querySelector('[data-previous]');
    const next = controls.querySelector('[data-next]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    function syncControls() {
        const max = track.scrollWidth - track.clientWidth;
        controls.hidden = max <= 2;
        previous.setAttribute('aria-disabled', String(track.scrollLeft <= 2));
        next.setAttribute('aria-disabled', String(track.scrollLeft >= max - 2));
    }

    function step(direction, button) {
        if (button.getAttribute('aria-disabled') === 'true') return;
        const first = track.children[0];
        const second = track.children[1];
        if (!first || !second) return;
        const distance = second.getBoundingClientRect().left - first.getBoundingClientRect().left;
        track.scrollBy({ left: distance * direction, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
    }

    previous.addEventListener('click', () => step(-1, previous));
    next.addEventListener('click', () => step(1, next));
    track.addEventListener('scroll', syncControls, { passive: true });
    new ResizeObserver(syncControls).observe(track);
    syncControls();
});
