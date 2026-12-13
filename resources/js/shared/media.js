import { embedUrl, parseVideo } from './video-url';

const SAFE_FILE = /^(https?:\/\/|\/)[^\s"'<>]+\.(mp4|webm|m4v|mov|ogg)(\?[^\s"'<>]*)?$/i;

function playerFor(info, title) {
    const embed = embedUrl(info);
    if (embed) {
        const frame = document.createElement('iframe');
        frame.src = embed;
        frame.title = title;
        frame.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
        frame.allowFullscreen = true;
        frame.loading = 'lazy';

        return frame;
    }
    if (info?.kind === 'file' && SAFE_FILE.test(info.src)) {
        const video = document.createElement('video');
        video.src = info.src;
        video.controls = true;
        video.autoplay = true;
        video.playsInline = true;

        return video;
    }

    return null;
}

export function setupVideos(root = document) {
    root.querySelectorAll('.ps-content .ps-video-frame:not(.ps-video--ready)').forEach((frame) => {
        frame.classList.add('ps-video--ready');
        const button = frame.querySelector('.ps-video-play');
        if (!button) return;

        button.addEventListener('click', () => {
            const info = parseVideo(frame.dataset.videoUrl);
            const player = playerFor(info, button.getAttribute('aria-label') || 'Video');
            if (!player) return;

            frame.replaceChildren(player);
            player.focus?.();
        });
    });
}

export function setupBeforeAfter(root = document) {
    root.querySelectorAll('.ps-content .ps-ba-frame:not(.ps-ba--ready)').forEach((frame) => {
        frame.classList.add('ps-ba--ready');
        const range = frame.querySelector('.ps-ba-range');
        if (!range) return;

        const update = () => frame.style.setProperty('--pos', `${range.value}%`);
        range.addEventListener('input', update);
        update();
    });
}

let lightbox = null;

function buildLightbox() {
    const dialog = document.createElement('dialog');
    dialog.className = 'ps-lightbox';
    dialog.setAttribute('aria-label', 'Gallery viewer');
    dialog.innerHTML = `
        <div class="ps-lightbox-stage" data-stage></div>
        <p class="ps-lightbox-caption" data-caption></p>
        <p class="ps-lightbox-count" data-count></p>
        <button type="button" class="ps-lightbox-btn ps-lightbox-close" data-close aria-label="Close">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m4 4 8 8M12 4l-8 8"/></svg>
        </button>
        <button type="button" class="ps-lightbox-btn ps-lightbox-prev" data-step="-1" aria-label="Previous">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 3.5 5.5 8l4.5 4.5"/></svg>
        </button>
        <button type="button" class="ps-lightbox-btn ps-lightbox-next" data-step="1" aria-label="Next">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3.5 10.5 8 6 12.5"/></svg>
        </button>`;
    document.body.appendChild(dialog);

    const state = { items: [], index: 0, opener: null };
    const stage = dialog.querySelector('[data-stage]');
    const caption = dialog.querySelector('[data-caption]');
    const count = dialog.querySelector('[data-count]');
    let touchStartX = 0;

    const show = (index) => {
        state.index = (index + state.items.length) % state.items.length;
        const link = state.items[state.index];
        const kind = link.dataset.kind;
        const title = link.dataset.title || '';
        let node;

        if (kind === 'youtube') {
            node = playerFor(parseVideo(link.dataset.src), title || 'Video');
        } else if (kind === 'video') {
            node = playerFor({ kind: 'file', src: link.dataset.src }, title || 'Video');
        } else {
            node = document.createElement('img');
            node.src = link.dataset.src;
            node.alt = link.querySelector('img')?.alt ?? '';
        }

        stage.replaceChildren(...(node ? [node] : []));
        caption.textContent = link.dataset.caption || '';
        caption.hidden = !caption.textContent;
        count.textContent = state.items.length > 1 ? `${state.index + 1} / ${state.items.length}` : '';
        dialog.querySelectorAll('[data-step]').forEach((button) => (button.hidden = state.items.length < 2));
    };

    dialog.addEventListener('click', (event) => {
        const step = event.target.closest('[data-step]');
        if (step) return show(state.index + Number(step.dataset.step));
        if (event.target.closest('[data-close]') || event.target === dialog) dialog.close();
    });
    dialog.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowRight') show(state.index + 1);
        if (event.key === 'ArrowLeft') show(state.index - 1);
    });
    dialog.addEventListener('touchstart', (event) => {
        touchStartX = event.changedTouches[0]?.clientX ?? 0;
    }, { passive: true });
    dialog.addEventListener('touchend', (event) => {
        const endX = event.changedTouches[0]?.clientX ?? touchStartX;
        const distance = endX - touchStartX;
        if (Math.abs(distance) >= 50) show(state.index + (distance < 0 ? 1 : -1));
    }, { passive: true });
    dialog.addEventListener('close', () => {
        stage.replaceChildren();
        document.documentElement.classList.remove('ps-lightbox-open');
        state.opener?.focus?.();
    });

    return {
        open(items, index, opener) {
            state.items = items;
            state.opener = opener;
            show(index);
            document.documentElement.classList.add('ps-lightbox-open');
            dialog.showModal();
        },
    };
}

export function setupLightbox(root = document) {
    root.querySelectorAll('.ps-content .ps-gallery-grid[data-lightbox="1"]:not(.ps-lightbox--ready)').forEach((grid) => {
        grid.classList.add('ps-lightbox--ready');

        grid.addEventListener('click', (event) => {
            const link = event.target.closest('a.ps-gallery-open[data-src]');
            if (!link || event.metaKey || event.ctrlKey || event.shiftKey || typeof HTMLDialogElement !== 'function') return;
            event.preventDefault();

            lightbox ??= buildLightbox();
            const items = Array.from(grid.querySelectorAll('a.ps-gallery-open[data-src]'));
            lightbox.open(items, items.indexOf(link), link);
        });
    });
}

export function setupMedia(root = document) {
    setupVideos(root);
    setupBeforeAfter(root);
    setupLightbox(root);
}
