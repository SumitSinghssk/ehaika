const YOUTUBE_ID = /^[A-Za-z0-9_-]{11}$/;
const VIMEO_ID = /^\d{5,12}$/;
const FILE = /\.(mp4|webm|m4v|mov|ogg)(\?.*)?(#.*)?$/i;

export function parseVideo(value) {
    const raw = String(value ?? '').trim();
    if (!raw) return null;

    if (FILE.test(raw) && (/^https?:\/\//i.test(raw) || raw.startsWith('/'))) {
        return { kind: 'file', src: raw, label: 'Video file' };
    }

    let url;
    try {
        url = new URL(raw, 'https://example.invalid');
    } catch {
        return null;
    }
    if (!/^https?:$/.test(url.protocol)) return null;

    const host = url.hostname.replace(/^www\.|^m\./, '');
    const parts = url.pathname.split('/').filter(Boolean);

    if (host === 'youtu.be' && YOUTUBE_ID.test(parts[0] ?? '')) return { kind: 'youtube', id: parts[0], label: 'YouTube video' };
    if (host === 'youtube.com' || host === 'youtube-nocookie.com') {
        const id = url.searchParams.get('v') ?? (['embed', 'shorts', 'live', 'v'].includes(parts[0]) ? parts[1] : '');
        if (YOUTUBE_ID.test(id ?? '')) return { kind: 'youtube', id, label: 'YouTube video' };
    }

    if (host === 'vimeo.com' || host === 'player.vimeo.com') {
        const id = parts.find((part) => VIMEO_ID.test(part));
        if (id) return { kind: 'vimeo', id, label: 'Vimeo video' };
    }

    return null;
}

export function embedUrl(info) {
    if (info?.kind === 'youtube' && YOUTUBE_ID.test(info.id)) return `https://www.youtube-nocookie.com/embed/${info.id}?autoplay=1&rel=0`;
    if (info?.kind === 'vimeo' && VIMEO_ID.test(info.id)) return `https://player.vimeo.com/video/${info.id}?autoplay=1&dnt=1`;

    return null;
}
