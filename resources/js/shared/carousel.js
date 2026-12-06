const ARROW = {
    prev: '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3.5 5.5 8l4.5 4.5"/></svg>',
    next: '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3.5 10.5 8 6 12.5"/></svg>',
};

export function setupCarousels(root = document) {
    root.querySelectorAll('.ps-content .ps-layout.ps-swipe-d:not(.ps-swipe--ready)').forEach((track) => {
        const nav = document.createElement('div');
        nav.className = 'ps-swipe-nav';
        nav.innerHTML = `<button type="button" data-dir="-1" aria-label="Previous">${ARROW.prev}</button><button type="button" data-dir="1" aria-label="Next">${ARROW.next}</button>`;
        track.after(nav);

        const [prev, next] = nav.querySelectorAll('button');
        const step = () => {
            const first = track.children[0];
            const gap = parseFloat(getComputedStyle(track).columnGap) || 0;

            return first ? first.getBoundingClientRect().width + gap : track.clientWidth;
        };
        const update = () => {
            const max = track.scrollWidth - track.clientWidth;
            nav.hidden = max <= 2;
            prev.disabled = track.scrollLeft <= 2;
            next.disabled = track.scrollLeft >= max - 2;
        };

        nav.addEventListener('click', (event) => {
            const button = event.target.closest('button[data-dir]');
            if (!button) return;
            track.scrollBy({ left: step() * Number(button.dataset.dir), behavior: 'smooth' });
        });
        track.addEventListener('scroll', update, { passive: true });
        if ('ResizeObserver' in window) new ResizeObserver(update).observe(track);
        else addEventListener('resize', update, { passive: true });

        track.classList.add('ps-swipe--ready');
        update();
    });
}
