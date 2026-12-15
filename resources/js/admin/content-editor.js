import { prepareImageForUpload } from './image-resize';
import {
    BANNER_COLOURS,
    BLOCK_GROUPS,
    BLOCK_INFO,
    BLOCK_ORDER,
    blockSummary,
    cleanInline,
    createBlock,
    cropStyle,
    defaultLayout,
    FIELD_ROLES,
    FIELD_TYPES,
    FORM_PRESETS,
    formPreset,
    imagesIn,
    LAYOUT_TYPES,
    newField,
    parse,
    parseVideo,
    plainText,
    RATIOS,
    registerSections,
    renderBlock,
    SECTION_COLOURS,
    SECTIONS,
    serialize,
    STYLE_DEFAULTS,
    STYLE_OPTIONS,
    TABLE_DESIGNS,
    TEMPLATES,
    uid,
} from './content-blocks';

const ICONS = {
    intro: '<path d="M6 12h12"/><path d="M6 20V4"/><path d="M18 20V4"/>',
    banner: '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M9 3v18"/>',
    features:
        '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
    team: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    tiles: '<path d="M18 22H4a2 2 0 0 1-2-2V6"/><path d="m22 13-1.296-1.296a2.41 2.41 0 0 0-3.408 0L11 18"/><circle cx="12" cy="8" r="2"/><rect width="16" height="16" x="6" y="2" rx="2"/>',
    wide: '<rect width="20" height="12" x="2" y="6" rx="2"/>',
    text: '<path d="M15 12H3"/><path d="M17 18H3"/><path d="M21 6H3"/>',
    quote: '<path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/>',
    note: '<circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/>',
    table: '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M3 15h18"/><path d="M9 3v18"/>',
    video: '<path d="m16 13 5.2 3.5a.5.5 0 0 0 .8-.4V7.9a.5.5 0 0 0-.8-.4L16 11"/><rect x="2" y="6" width="14" height="12" rx="2"/>',
    logos: '<rect width="7" height="5" x="2" y="9.5" rx="1"/><rect width="7" height="5" x="15" y="9.5" rx="1"/><path d="M11.5 12h1"/>',
    beforeafter: '<rect width="18" height="14" x="3" y="5" rx="2"/><path d="M12 3v18"/><path d="m8 12-2 0"/><path d="m18 12-2 0"/>',
    gallery: '<rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>',
    rich: '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>',
    cta: '<path d="M14 4.1 12 6"/><path d="m5.1 8-2.9-.8"/><path d="m6 12-1.9 2"/><path d="M7.2 2.2 8 5.1"/><path d="M9.037 9.69a.498.498 0 0 1 .653-.653l11 4.5a.5.5 0 0 1-.074.949l-4.349 1.041a1 1 0 0 0-.74.739l-1.04 4.35a.5.5 0 0 1-.95.074z"/>',
    faq: '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>',
    pricing:
        '<path d="M12.6 2.6A2 2 0 0 0 11.2 2H4a2 2 0 0 0-2 2v7.2a2 2 0 0 0 .6 1.4l8.7 8.7a2.4 2.4 0 0 0 3.4 0l6.6-6.6a2.4 2.4 0 0 0 0-3.4z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>',
    x: '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
    plus: '<path d="M5 12h14"/><path d="M12 5v14"/>',
    undo: '<path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 5.5 5.5a5.5 5.5 0 0 1-5.5 5.5H11"/>',
    redo: '<path d="m15 14 5-5-5-5"/><path d="M20 9H9.5A5.5 5.5 0 0 0 4 14.5A5.5 5.5 0 0 0 9.5 20H13"/>',
    monitor: '<rect width="20" height="14" x="2" y="3" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/>',
    tablet: '<rect width="16" height="20" x="4" y="2" rx="2"/><path d="M12 18h.01"/>',
    mobile: '<rect width="14" height="20" x="5" y="2" rx="2"/><path d="M12 18h.01"/>',
    list: '<path d="M21 12h-8"/><path d="M21 6H8"/><path d="M21 18h-8"/><path d="M3 6v4c0 1.1.9 2 2 2h3"/><path d="M3 10v6c0 1.1.9 2 2 2h3"/>',
    panel: '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M15 3v18"/>',
    up: '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>',
    down: '<path d="M12 5v14"/><path d="m19 12-7 7-7-7"/>',
    copy: '<rect width="14" height="14" x="8" y="8" rx="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>',
    trash: '<path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>',
    grip: '<circle cx="9" cy="12" r="1"/><circle cx="9" cy="5" r="1"/><circle cx="9" cy="19" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="5" r="1"/><circle cx="15" cy="19" r="1"/>',
    sparkles:
        '<path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/>',
    layout: '<rect width="18" height="7" x="3" y="3" rx="1"/><rect width="9" height="7" x="3" y="14" rx="1"/><rect width="5" height="7" x="16" y="14" rx="1"/>',
    check: '<path d="M20 6 9 17l-5-5"/>',
    save: '<path d="M15.2 3a2 2 0 0 1 1.4.6l3.8 3.8a2 2 0 0 1 .6 1.4V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z"/><path d="M17 21v-7a1 1 0 0 0-1-1H8a1 1 0 0 0-1 1v7"/><path d="M7 3v4a1 1 0 0 0 1 1h7"/>',
    upload: '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" x2="12" y1="3" y2="15"/>',
    images: '<path d="M18 22H4a2 2 0 0 1-2-2V6"/><path d="m22 13-1.296-1.296a2.41 2.41 0 0 0-3.408 0L11 18"/><circle cx="12" cy="8" r="2"/><rect width="16" height="16" x="6" y="2" rx="2"/>',
    image: '<rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"/>',
    bold: '<path d="M6 12h9a4 4 0 0 1 0 8H7a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h7a4 4 0 0 1 0 8"/>',
    italic: '<line x1="19" x2="10" y1="4" y2="4"/><line x1="14" x2="5" y1="20" y2="20"/><line x1="15" x2="9" y1="4" y2="20"/>',
    link: '<path d="M9 17H7A5 5 0 0 1 7 7h2"/><path d="M15 7h2a5 5 0 1 1 0 10h-2"/><line x1="8" x2="16" y1="12" y2="12"/>',
    chevron: '<path d="m6 9 6 6 6-6"/>',
    search: '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>',
    edit: '<path d="M12 22h6a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v10"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10.4 12.6a2 2 0 1 1 3 3L8 21l-4 1 1-4Z"/>',
};

ICONS.section = '<rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/>';

export const icon = (name, cls = 'h-4 w-4') =>
    `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" class="${cls}" aria-hidden="true">${ICONS[name] ?? (String(name).startsWith('s:') ? ICONS.section : '')}</svg>`;

const DEVICES = [
    { id: 'desktop', label: 'Desktop', icon: 'monitor', width: 'w-full max-w-[1280px]' },
    { id: 'tablet', label: 'Tablet', icon: 'tablet', width: 'w-[820px] max-w-full' },
    { id: 'mobile', label: 'Mobile', icon: 'mobile', width: 'w-[390px] max-w-full' },
];

const PREVIEW_WIDTHS = { intro: 520, text: 520, quote: 520, note: 460, rich: 460, faq: 560 };

const isTyping = (target) => target instanceof HTMLElement && (target.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(target.tagName));

const SECTION_POSITION = /#pos=([\d.]+),([\d.]+)$/;

/** How far a photo reaches past the frame it is cropped to, in pixels. */
const cropSpare = (natural, frame, zoom = 1) => {
    if (!natural?.w || !frame?.w) return { x: 0, y: 0 };
    const scale = Math.max(frame.w / natural.w, frame.h / natural.h) * zoom;
    const room = (size) => (size > 1 ? size : 0);

    return { x: room(natural.w * scale - frame.w), y: room(natural.h * scale - frame.h) };
};

/** The position a photo has after being dragged by dx, dy pixels. */
const dragCrop = (from, spare, dx, dy) => {
    const percent = (n) => Math.round(Math.min(100, Math.max(0, n)) * 10) / 10;

    return {
        x: percent(spare.x ? from.x - (dx / spare.x) * 100 : from.x),
        y: percent(spare.y ? from.y - (dy / spare.y) * 100 : from.y),
        zoom: from.zoom,
    };
};

const PHOTO_BLOCKS = ['features', 'team', 'tiles', 'banner', 'wide', 'video'];

const cardName = (item) =>
    plainText(String(item?.title || item?.name || item?.caption || item?.label || item?.q || ''))
        .trim()
        .slice(0, 40);

/** An element's place on screen, also when it is inside a section preview's frame. */
const boxOf = (el) => {
    const box = el.getBoundingClientRect();
    const frame = el.ownerDocument.defaultView?.frameElement?.getBoundingClientRect();

    return { left: box.left + (frame?.left ?? 0), top: box.top + (frame?.top ?? 0), width: box.width, height: box.height };
};

/** The frame a photo is shown in. A zoomed photo's own box is bigger than that, so it is worked back from the zoom. */
const photoFrame = (photo, zoom = 1) => {
    const box = photo.getBoundingClientRect();
    const [x, y] = getComputedStyle(photo)
        .transformOrigin.split(' ')
        .map((n) => parseFloat(n) || 0);

    return { left: box.left + x * (zoom - 1), top: box.top + y * (zoom - 1), width: box.width / zoom, height: box.height / zoom };
};

const keyItems = (block) => {
    if (!block) return block;
    block.style ??= {};
    if (block.type === 'section') {
        block.data ??= {};
        Object.values(block.data).forEach((value) => Array.isArray(value) && value.forEach((item) => item && typeof item === 'object' && (item._k ??= uid())));
    }
    if (LAYOUT_TYPES.includes(block.type)) block.layout = { ...defaultLayout(), ...(block.layout ?? {}) };
    if (Array.isArray(block.items)) block.items.forEach((item) => (item._k ??= uid()));
    if (Array.isArray(block.columns)) {
        block.columns.forEach((column) => {
            column._k ??= uid();
            column.key ??= uid();
        });
        block.items.forEach((row) => (row.cells ??= {}));
    }

    return block;
};

const clone = (value) => JSON.parse(JSON.stringify(value));

const withCurrentPlaceholder = (html, placeholder) => {
    const source = String(html ?? '');
    if (!placeholder) return source;

    return source.replace(/https?:\/\/[^"'\s()]+?\/images\/placeholder\.svg/g, (found) => (found === placeholder ? found : placeholder));
};

export default function registerContentEditor(Alpine) {
    Alpine.data('contentEditor', (config) => {
        if (config.kind !== 'blog') registerSections(config.sections || []);

        return {
        kind: config.kind === 'blog' ? 'blog' : 'page',
        sectionPreviewUrl: config.sectionPreviewUrl || '',

        blockInfo(block) {
            if (block?.type === 'section') {
                const def = SECTIONS[block.key];

                return { name: def?.label ?? 'Page section', description: def?.description ?? '' };
            }

            return BLOCK_INFO[block?.type] ?? { name: 'Block', description: '' };
        },

        sectionDef(block) {
            return SECTIONS[block?.key] ?? { label: 'Unknown section', fields: [] };
        },

        newSectionItem(field) {
            const item = { _k: uid() };
            field.fields.forEach((sub) => (item[sub.key] = sub.type === 'toggle' ? false : ['lines', 'paragraphs'].includes(sub.type) ? [] : ''));

            return item;
        },

        sectionItemTitle(item, field) {
            const value = item?.[field.summary] ?? item?.[field.fields[0]?.key];

            return String(Array.isArray(value) ? (value[0] ?? '') : (value ?? '')).trim();
        },

        joinText(value, type) {
            return (Array.isArray(value) ? value : [value ?? '']).join(type === 'paragraphs' ? '\n\n' : '\n');
        },

        splitText(text, type) {
            return String(text ?? '')
                .split(type === 'paragraphs' ? /\n\s*\n/ : /\n/)
                .map((line) => line.trim())
                .filter(Boolean);
        },

        sectionImageUrl(value) {
            const src = String(value ?? '')
                .replace(SECTION_POSITION, '')
                .trim();
            if (!src || /^(https?:)?\/\//i.test(src) || src.startsWith('data:')) return src;

            return `${(config.siteUrl || '').replace(/\/$/, '')}/${src.replace(/^\//, '')}`;
        },

        /** Designed sections keep an image as one string, so its position is stored on the end: photo.webp#pos=30,20 */
        sectionImagePosition(value, field) {
            const found = String(value ?? '').match(SECTION_POSITION);
            const src = this.sectionImageUrl(value);

            return found ? { src, x: Number(found[1]), y: Number(found[2]), zoom: 1 } : { src, defaultX: 50, defaultY: field.cropY ?? 50 };
        },

        placeSectionImage(value, pos) {
            const src = String(value ?? '').replace(SECTION_POSITION, '');

            return pos ? `${src}#pos=${pos.x},${pos.y}` : src;
        },

        placeImage(image, pos) {
            if (pos) Object.assign(image, pos);
            else ['x', 'y', 'zoom'].forEach((key) => delete image[key]);
        },

        async uploadSectionImage(event, target, key) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.sectionUploading = key;
            this.sectionError = '';
            try {
                target[key] = await this.upload(file);
            } catch (message) {
                this.sectionError = String(message);
            } finally {
                this.sectionUploading = null;
                event.target.value = '';
            }
        },

        sectionUploading: null,
        sectionError: '',
        label: config.label || 'Content',
        html: withCurrentPlaceholder(config.html, config.placeholder),
        initialHtml: withCurrentPlaceholder(config.html, config.placeholder),
        open: false,
        blocks: [],
        selectedId: null,
        insertAt: null,
        leftTab: 'add',
        device: 'desktop',
        panel: null,
        dropIndex: null,
        movingId: null,
        drag: null,
        cardDrag: null,
        cardMoved: false,
        cardHover: null,
        outlines: { clip: '', source: null, target: null, chip: null },
        past: [],
        future: [],
        snapshot: '[]',
        lastEditAt: 0,
        leaving: false,
        missing: false,
        untouched: false,
        starterHtml: '',
        form: null,
        paletteQuery: '',
        closedGroups: {},

        BLOCK_INFO,
        TABLE_DESIGNS,
        RATIOS,
        galleries: config.galleries || [],
        galleriesUrl: config.galleriesUrl || '',

        FIELD_TYPES,
        FIELD_ROLES,
        FORM_PRESETS,

        videoInfo(url) {
            return parseVideo(url);
        },

        newFormField() {
            return newField();
        },

        applyFormPreset(block, kind) {
            this.checkpoint();
            block.items = formPreset(kind).map((field) => ({ ...field, _k: uid() }));
        },

        fieldHasOptions(field) {
            return ['select', 'radio', 'checkboxes'].includes(field.type);
        },

        fieldHasLength(field) {
            return ['text', 'textarea'].includes(field.type);
        },

        galleryById(id) {
            return this.galleries.find((gallery) => String(gallery.id) === String(id)) ?? null;
        },
        BLOCK_ORDER,

        paletteGroups() {
            const words = this.paletteQuery.trim().toLowerCase().split(/\s+/).filter(Boolean);
            const matches = (type, group) => {
                const haystack = `${BLOCK_INFO[type].name} ${BLOCK_INFO[type].description} ${group.label}`.toLowerCase();

                return words.every((word) => haystack.includes(word));
            };

            return BLOCK_GROUPS.map((group) => ({ ...group, types: group.types.filter((type) => matches(type, group)) })).filter(
                (group) => group.types.length,
            );
        },

        toggleGroup(id) {
            this.closedGroups = { ...this.closedGroups, [id]: !this.closedGroups[id] };
        },

        groupOpen(id) {
            return this.paletteQuery.trim() !== '' || !this.closedGroups[id];
        },
        DEVICES,
        SECTION_COLOURS,
        BANNER_COLOURS,
        icon,

        init() {
            this.form = this.$root.closest('form');

            this.$watch('blocks', () => this.onBlocksChanged());

            if (config.prefill && this.isEmpty) {
                this.html = serialize(this.buildTemplate(this.templates[0].key));
                this.initialHtml = this.html;
                this.starterHtml = this.html;
            }

            this.form?.addEventListener('submit', (event) => {
                const untouched = this.starterHtml !== '' && this.html === this.starterHtml;
                if ((config.required && this.isEmpty) || untouched) {
                    event.preventDefault();
                    this.missing = !untouched;
                    this.untouched = untouched;
                    this.$root.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    this.$nextTick(() => {
                        const formData = Alpine.$data(this.form);
                        if (formData && 'submitting' in formData) formData.submitting = false;
                    });
                    return;
                }
                this.leaving = true;
            });

            window.addEventListener('beforeunload', (event) => {
                if (!this.leaving && this.changed) event.preventDefault();
            });

            window.addEventListener('keydown', (event) => this.onKey(event));

            window.addEventListener('admin-theme-changed', () => {
                if (this.selected?.type === 'rich') setTimeout(() => this.mountRich(), 50);
            });

            if (new URLSearchParams(window.location.search).get('editor') === 'content') this.openEditor();
        },

        get ctx() {
            const title = this.form?.querySelector('[name=title]')?.value?.trim() || config.title || '';
            const seen = new Set();
            const images = [...(config.images || []).map((src) => ({ src, alt: title })), ...imagesIn(this.html)].filter((image) => {
                if (!image.src || image.src === config.placeholder || seen.has(image.src)) return false;
                seen.add(image.src);
                return true;
            });

            return { title, images, siteUrl: config.siteUrl || '', placeholder: config.placeholder || '', galleries: config.galleries || [] };
        },

        get templates() {
            return TEMPLATES[this.kind];
        },

        get selected() {
            return this.blocks.find((block) => block.id === this.selectedId) ?? null;
        },

        get selectedList() {
            return this.selected ? [this.selected] : [];
        },

        get selectedIndex() {
            return this.selected ? this.blocks.indexOf(this.selected) : -1;
        },

        get summaryHtml() {
            if (!/ps-section-mount|ps-contactinfo-mount|ps-form-mount|data-gallery-items/.test(this.html)) return this.html;

            return parse(this.html)
                .map((block) => renderBlock(block, { preview: true, galleries: config.galleries || [], contact: config.contact || {} }))
                .join('\n');
        },

        get isEmpty() {
            return !plainText(this.html) && !/<img|ps-section-mount|ps-form-mount|ps-contactinfo-mount|data-gallery-items/i.test(this.html);
        },

        get changed() {
            return this.html !== this.initialHtml;
        },

        get outline() {
            return parse(this.html).map((block) => ({ name: this.blockInfo(block).name, summary: blockSummary(block), type: block.type }));
        },

        get deviceWidth() {
            return DEVICES.find((d) => d.id === this.device).width;
        },

        openEditor(template = null) {
            const blocks = (template ? this.buildTemplate(template) : parse(this.html)).map(keyItems);
            this.snapshot = JSON.stringify(blocks);
            this.blocks = blocks;
            this.past = [];
            this.future = [];
            this.selectedId = null;
            this.insertAt = null;
            this.panel = null;
            this.open = true;
            this.missing = false;
            document.documentElement.style.overflow = 'hidden';

            if (template) this.html = this.starterHtml = serialize(blocks);

            const url = new URL(window.location.href);
            url.searchParams.set('editor', 'content');
            window.history.replaceState(window.history.state, '', url);

            this.$nextTick(() => this.$refs.dialog?.focus({ preventScroll: true }));
        },

        closeEditor() {
            this.unmountRich();
            this.open = false;
            this.selectedId = null;
            document.documentElement.style.overflow = '';

            const url = new URL(window.location.href);
            url.searchParams.delete('editor');
            window.history.replaceState(window.history.state, '', url);
        },

        saveForm() {
            if (!this.form) return;
            this.syncRich();
            this.html = serialize(this.blocks);
            this.closeEditor();
            this.$nextTick(() => this.form.requestSubmit());
        },

        onBlocksChanged() {
            const next = JSON.stringify(this.blocks);
            if (next === this.snapshot) return;

            const now = Date.now();
            if (now - this.lastEditAt > 800) {
                this.past.push(this.snapshot);
                if (this.past.length > 100) this.past.shift();
            }
            this.future = [];
            this.lastEditAt = now;
            this.snapshot = next;
            this.html = serialize(this.blocks);
            if (!this.isEmpty) this.missing = false;
            this.untouched = false;
        },

        checkpoint() {
            this.lastEditAt = 0;
        },

        restore(json) {
            this.unmountRich();
            this.snapshot = json;
            this.lastEditAt = 0;
            this.blocks = JSON.parse(json);
            this.html = serialize(this.blocks);
            if (!this.blocks.some((block) => block.id === this.selectedId)) this.selectedId = null;
            this.$nextTick(() => this.selected?.type === 'rich' && this.mountRich());
        },

        undo() {
            const previous = this.past.pop();
            if (previous === undefined) return;
            this.future.push(this.snapshot);
            this.restore(previous);
        },

        redo() {
            const next = this.future.pop();
            if (next === undefined) return;
            this.past.push(this.snapshot);
            this.restore(next);
        },

        buildTemplate(key) {
            const template = this.templates.find((t) => t.key === key) ?? this.templates[0];

            return template.build(this.ctx).map(keyItems);
        },

        useTemplate(key) {
            this.checkpoint();
            this.unmountRich();
            this.blocks = this.buildTemplate(key);
            this.starterHtml = serialize(this.blocks);
            this.selectedId = null;
            this.panel = null;
            this.$refs.canvas?.scrollTo({ top: 0, behavior: 'smooth' });
        },

        clearAll() {
            this.checkpoint();
            this.unmountRich();
            this.blocks = [];
            this.selectedId = null;
        },

        scrollToBlock(id) {
            requestAnimationFrame(() =>
                this.$refs.canvas?.querySelector(`[data-block="${id}"]`)?.scrollIntoView({ behavior: 'smooth', block: 'center' }),
            );
        },

        select(id) {
            if (this.selectedId === id) return;
            this.unmountRich();
            this.selectedId = id;
            this.insertAt = null;
            if (this.selected?.type === 'rich') this.$nextTick(() => this.mountRich());
        },

        insertBlock(type, at = null) {
            const index = at ?? this.insertAt ?? (this.selectedIndex >= 0 ? this.selectedIndex + 1 : this.blocks.length);
            const block = keyItems(createBlock(type, this.ctx, this.blocks.filter((b) => b.type === type).length));
            this.checkpoint();
            this.blocks.splice(index, 0, block);
            this.insertAt = null;
            this.panel = null;
            this.select(block.id);
            this.scrollToBlock(block.id);
        },

        moveBlock(id, delta) {
            const from = this.blocks.findIndex((b) => b.id === id);
            const to = from + delta;
            if (from < 0 || to < 0 || to >= this.blocks.length) return;
            this.moveTo(from, to);
            this.scrollToBlock(id);
        },

        moveTo(from, to) {
            if (from === to) return;
            this.checkpoint();
            const [block] = this.blocks.splice(from, 1);
            this.blocks.splice(to, 0, block);
        },

        duplicateBlock(id) {
            const index = this.blocks.findIndex((b) => b.id === id);
            if (index < 0) return;
            this.syncRich();
            const copy = { ...clone(this.blocks[index]), id: uid() };
            this.checkpoint();
            this.blocks.splice(index + 1, 0, copy);
            this.select(copy.id);
            this.scrollToBlock(copy.id);
        },

        removeBlock(id) {
            const index = this.blocks.findIndex((b) => b.id === id);
            if (index < 0) return;
            this.unmountRich();
            this.checkpoint();
            this.blocks.splice(index, 1);
            this.selectedId = null;
            const next = this.blocks[Math.min(index, this.blocks.length - 1)];
            if (next) this.select(next.id);
        },

        addBelow(index) {
            this.insertAt = index + 1;
            this.leftTab = 'add';
            this.panel = 'left';
        },

        addItem(list, item, max = 30) {
            if (list.length >= max) return;
            this.checkpoint();
            list.push({ ...item, _k: uid() });
        },

        removeItem(list, index, min = 0) {
            if (list.length <= min) return;
            this.checkpoint();
            list.splice(index, 1);
        },

        newColumn() {
            return { key: uid(), label: 'New column', center: true };
        },

        newRow() {
            return { cells: {} };
        },

        rowTitle(block, row) {
            const first = block.columns?.[0];

            return first ? String(row.cells?.[first.key] ?? '').replace(/^(\+|x|~)\s*/i, '') : '';
        },

        reorderItem(list, from, to) {
            if (from === to || from < 0 || to < 0 || from >= list.length || to >= list.length) return;
            this.checkpoint();
            const [item] = list.splice(from, 1);
            list.splice(to, 0, item);
        },

        moveItem(list, index, delta) {
            const to = index + delta;
            if (to < 0 || to >= list.length) return;
            this.checkpoint();
            const [item] = list.splice(index, 1);
            list.splice(to, 0, item);
        },

        setListStyle(block, style) {
            block.listStyle = style;
            if (style !== 'none' && !block.items.length) block.items.push({ strong: '', text: '', _k: uid() });
        },

        hasStyle(option) {
            return this.selected ? STYLE_OPTIONS[this.selected.type].includes(option) : false;
        },

        styleValue(option) {
            const block = this.selected;
            if (!block) return '';

            return block.style?.[option] ?? STYLE_DEFAULTS[block.type][option];
        },

        setStyle(patch) {
            const block = this.selected;
            if (!block) return;
            block.style = { ...(block.style ?? {}), ...patch };
        },

        toggleBg(on) {
            this.setStyle({ bg: on ? SECTION_COLOURS[0] : '', light: on ? !!this.selected.style?.light : false });
        },

        render(block) {
            return renderBlock(block, { preview: true, galleries: config.galleries || [], contact: config.contact || {} });
        },

        summary(block) {
            return blockSummary(block);
        },

        previewMarkup(type) {
            const block = createBlock(type, this.ctx);
            if (block.type === 'rich') {
                block.html =
                    '<h2>Rich text</h2><p>Free-form writing with <strong>bold</strong> and <a href="#">links</a>.</p><ul><li>Bullet lists</li><li>Tables and images</li></ul>';
            }

            return renderBlock(block, { preview: true, galleries: config.galleries || [], contact: config.contact || {} });
        },

        templateMarkup(key) {
            return this.buildTemplate(key)
                .map((block) => renderBlock(block, { preview: true, galleries: config.galleries || [], contact: config.contact || {} }))
                .join('\n');
        },

        previewWidth(type) {
            return PREVIEW_WIDTHS[type] ?? 860;
        },

        fitPreview(frame, width, height = null) {
            const inner = frame.firstElementChild;
            const measure = () => {
                if (!frame.clientWidth) return;
                const scale = frame.clientWidth / width;
                inner.style.transform = `scale(${scale})`;
                if (height) {
                    const offset = inner.offsetHeight * scale < height ? (height - inner.offsetHeight * scale) / 2 : 0;
                    inner.style.transform = `translateY(${offset}px) scale(${scale})`;
                }
            };
            measure();
            new ResizeObserver(measure).observe(frame);
        },

        indexAt(clientY) {
            const els = Array.from(this.$refs.canvas?.querySelectorAll('[data-block]') ?? []);
            const i = els.findIndex((el) => {
                const rect = el.getBoundingClientRect();
                return clientY < rect.top + rect.height / 2;
            });

            return i === -1 ? els.length : i;
        },

        /** A click on a card opens it in the panel on the right, where its photo can be dragged into place. */
        openCard(event, block) {
            if (this.cardMoved) return;
            const card = this.findCard(event, block);
            if (card) this.openItemPanel(card.list, card.index);
        },

        openItemPanel(list, index) {
            const detail = { list, index };
            this.$nextTick(() => setTimeout(() => window.dispatchEvent(new CustomEvent('ps-open-item', { detail })), 0));
        },

        /** What is under the pointer. Designed sections are drawn in a frame, so look inside that. */
        elementUnder(event, block) {
            if (block.type !== 'section') return event.target;
            const frame = event.currentTarget?.querySelector?.('iframe') ?? document.querySelector(`[data-block="${block.id}"] iframe`);
            const box = frame?.getBoundingClientRect();

            return (box && frame.contentDocument?.elementFromPoint(event.clientX - box.left, event.clientY - box.top)) || null;
        },

        /** A designed section's list, filled in from the defaults when the page never changed it. */
        sectionList(block, key) {
            if (!Array.isArray(block.data[key])) {
                const list = SECTIONS[block.key]?.defaults?.[key];
                if (!Array.isArray(list)) return null;
                block.data[key] = clone(list).map((item) => ({ ...item, _k: uid() }));
            }

            return block.data[key];
        },

        /** The card under the pointer: its element, the list it belongs to and the other cards it can trade places with. */
        findCard(event, block) {
            const under = this.elementUnder(event, block);
            if (block.type === 'section') {
                const el = under?.closest('[data-ps-item]');
                if (!el) return null;
                const [key, index] = el.getAttribute('data-ps-item').split(':');
                const list = this.sectionList(block, key);

                return list && { el, key, list, index: Number(index), all: Array.from(el.ownerDocument.querySelectorAll(`[data-ps-item^="${key}:"]`)) };
            }
            const el = under?.closest('[data-ps-i]');
            if (!el || !Array.isArray(block.items)) return null;

            return {
                el,
                key: 'items',
                list: block.items,
                index: Number(el.getAttribute('data-ps-i')),
                all: Array.from(el.parentElement.children).filter((sibling) => sibling.hasAttribute('data-ps-i')),
            };
        },

        cardIndex(el) {
            return Number(el.getAttribute('data-ps-i') ?? el.getAttribute('data-ps-item').split(':')[1]);
        },

        cardNoun(block, key) {
            const nouns = { table: 'row', compare_rows: 'row', faq: 'question', pricing: 'plan', logos: 'logo', team: 'person', tiles: 'tile' };
            const sections = { tabs: 'tab', screens: 'tab', steps: 'step', stats: 'number', facts: 'fact' };
            if (block.type === 'section' && block.key === 'faq') return 'question';

            return nouns[key] ?? (block.type === 'section' ? sections[key] : nouns[block.type]) ?? 'card';
        },

        cardLabel(block, item) {
            return (block.type === 'table' ? this.rowTitle(block, item) : cardName(item)).slice(0, 40);
        },

        /** The cropped photo under the pointer, with what it can be dropped on and how to save it. */
        findPhoto(event, block) {
            if (block.type === 'section') {
                const photo = this.elementUnder(event, block)?.closest('[data-ps-photo]');
                if (!photo) return null;
                const field = photo.getAttribute('data-ps-photo');
                const value = (name) => block.data[name] ?? SECTIONS[block.key]?.defaults?.[name] ?? '';

                return {
                    photo,
                    src: this.sectionImageUrl(value(field)),
                    zoom: 1,
                    box: () => boxOf(photo.closest('figure, .overflow-hidden') ?? photo),
                    place: (pos) => (block.data[field] = this.placeSectionImage(value(field), pos)),
                    targets: Array.from(photo.ownerDocument.querySelectorAll('[data-ps-photo]'))
                        .filter((other) => other !== photo)
                        .map((other) => ({ el: other.closest('figure, .overflow-hidden') ?? other, photo: other })),
                    hint: 'Photos swap',
                    drop: (target) => {
                        const other = target.photo.getAttribute('data-ps-photo');
                        const pairs = [
                            [field, other],
                            [field.replace('image', 'alt'), other.replace('image', 'alt')],
                        ];
                        pairs.forEach(([a, b]) => ([block.data[a], block.data[b]] = [value(b), value(a)]));
                    },
                };
            }

            const photo = PHOTO_BLOCKS.includes(block.type) ? event.target.closest('img') : null;
            const card = photo && this.findCard(event, block);
            const image = card ? card.list[card.index]?.image : block.image;
            if (!photo || !image) return null;

            const found = {
                photo,
                card,
                name: card ? cardName(card.list[card.index]) : '',
                src: image.src,
                zoom: image.zoom ?? 1,
                box: () => photoFrame(photo, image.zoom),
                place: (pos) => this.placeImage(image, pos),
                targets: [],
            };
            if (block.type === 'banner') {
                found.targets = Array.from(photo.closest('.ps-banner')?.querySelectorAll('.ps-copy') ?? []).map((el) => ({ el }));
                found.hint = 'Image goes on this side';
                found.drop = () => (block.reverse = !block.reverse);
            } else if (card) {
                found.targets = card.all.filter((el) => el !== card.el).map((el) => ({ el }));
                found.hint = block.type === 'tiles' ? 'Tile goes here' : 'Photos swap';
                found.drop = ({ el }) => {
                    const { list, index } = card;
                    const to = this.cardIndex(el);
                    if (block.type === 'tiles') this.reorderItem(list, index, to);
                    else [list[index].image, list[to].image] = [list[to].image, list[index].image];

                    return to;
                };
            }

            return found;
        },

        /** A border drawn over the canvas around a card, photo or drop place. Blue is a card, green a photo. */
        outlineBox(what, kind, label) {
            const layer = this.$refs.outlineLayer.getBoundingClientRect();
            const box = what.nodeType ? boxOf(what) : what;

            return { kind, label, style: `left:${box.left - layer.left}px;top:${box.top - layer.top}px;width:${box.width}px;height:${box.height}px` };
        },

        showOutlines({ source = null, target = null, chip = null } = {}) {
            const layer = this.$refs.outlineLayer.getBoundingClientRect();
            const canvas = this.$refs.canvas.getBoundingClientRect();
            this.outlines = {
                source,
                target,
                chip: chip && { ...chip, style: `left:${Math.min(chip.x - layer.left + 16, layer.width - 230)}px;top:${Math.min(chip.y - layer.top + 16, layer.height - 60)}px` },
                clip: `clip-path:inset(${canvas.top - layer.top}px ${layer.right - canvas.right}px ${layer.bottom - canvas.bottom}px ${canvas.left - layer.left}px)`,
            };
        },

        leaveCard() {
            if (this.cardDrag) return;
            this.cardHover = null;
            this.showOutlines();
        },

        /** Shows what a drag from here would move, and puts the move handle on the card under the pointer. */
        hoverCard(event, block) {
            if (this.cardDrag) return;
            if (event.target.closest('[data-card-grip]')) {
                if (this.cardHover) this.showOutlines({ source: this.outlineBox(this.cardHover.el, 'card', `Whole ${this.cardHover.noun}`) });

                return;
            }
            const photo = this.findPhoto(event, block);
            const card = this.findCard(event, block);
            const movable = card && card.all.length > 1;

            if (photo) this.showOutlines({ source: this.outlineBox(photo.box(), 'photo', 'Photo') });
            else this.showOutlines(movable ? { source: this.outlineBox(card.el, 'card', '') } : {});

            if (!movable) {
                this.cardHover = null;

                return;
            }
            const box = boxOf(card.el);
            const block_ = event.currentTarget.getBoundingClientRect();
            // On a thin row the handle sits at its left end; above the row it would cover the one before it.
            const row = box.height < 120 && box.width > box.height * 3;
            this.cardHover = {
                ...card,
                blockId: block.id,
                noun: this.cardNoun(block, card.key),
                style: row
                    ? `left:${Math.max(box.left - block_.left, 22)}px;top:${box.top - block_.top + box.height / 2}px;translate:-50% -50%`
                    : `left:${box.left - block_.left + box.width / 2}px;top:${box.top - block_.top + 2}px;translate:-50% -100%`,
            };
        },

        /** Follows the pointer until it is let go. move runs once the pointer has really moved; end gets false when nothing did. */
        trackDrag(event, block, { move, end }) {
            let started = false;
            this.cardDrag = { blockId: block.id };

            const onMove = (e) => {
                if (!started) {
                    if (Math.hypot(e.clientX - event.clientX, e.clientY - event.clientY) < 5) return;
                    started = true;
                    this.select(block.id);
                    document.body.classList.add('ps-card-drag-active');
                }
                move(e);
            };
            const onEnd = (e) => {
                removeEventListener('pointermove', onMove);
                removeEventListener('pointerup', onEnd);
                removeEventListener('pointercancel', onEnd);
                document.body.classList.remove('ps-card-drag-active');
                this.cardDrag = null;
                if (started) {
                    this.cardHover = null;
                    this.showOutlines();
                    this.cardMoved = true;
                    setTimeout(() => (this.cardMoved = false), 0);
                }
                end(started && e.type === 'pointerup');
            };
            addEventListener('pointermove', onMove);
            addEventListener('pointerup', onEnd);
            addEventListener('pointercancel', onEnd);
        },

        /**
         * Drag a photo on the canvas: inside its own frame it moves into position, onto another card the two
         * photos swap (image tiles are all photo, so the tiles themselves change places), and a banner image
         * dropped on the text switches sides. Returns false when the press is not on such a photo.
         */
        photoPointerDown(event, block) {
            const found = this.findPhoto(event, block);
            if (!found) return false;

            const { photo, card, targets } = found;
            const shown = photo.ownerDocument.defaultView.getComputedStyle(photo).objectPosition.match(/([\d.]+)% ([\d.]+)%/);
            const from = { x: Number(shown?.[1] ?? 50), y: Number(shown?.[2] ?? 50), zoom: found.zoom };
            const spare = found.src
                ? cropSpare({ w: photo.naturalWidth, h: photo.naturalHeight }, { w: photo.offsetWidth, h: photo.offsetHeight }, from.zoom)
                : { x: 0, y: 0 };
            if (!targets.length && !spare.x && !spare.y) return false;

            const before = photo.getAttribute('style') ?? '';
            const frame = this.outlineBox(found.box(), 'photo', '');
            const photoName = found.name ? `${found.name}’s photo` : 'photo';
            let target = null;
            let position = null;

            this.trackDrag(event, block, {
                move: (e) => {
                    target = targets.find(({ el }) => {
                        const box = boxOf(el);

                        return e.clientX >= box.left && e.clientX <= box.left + box.width && e.clientY >= box.top && e.clientY <= box.top + box.height;
                    });
                    position = target || (!spare.x && !spare.y) ? null : dragCrop(from, spare, e.clientX - event.clientX, e.clientY - event.clientY);
                    photo.setAttribute('style', position ? cropStyle(position) : before);
                    photo.style.opacity = target ? '0.45' : '';

                    const other = target && card ? cardName(card.list[this.cardIndex(target.el)]) : '';
                    const text = target
                        ? block.type === 'banner'
                            ? 'Switching sides'
                            : block.type === 'tiles'
                              ? `Moving ${found.name || 'tile'}`
                              : `Swap with ${other || 'this photo'}`
                        : `${position ? 'Positioning' : 'Moving'} ${photoName}`;
                    this.showOutlines({
                        source: { ...frame, label: target ? '' : position ? 'Positioning photo' : 'Photo' },
                        target: target && this.outlineBox(target.el, 'photo', found.hint),
                        chip: { kind: 'photo', text, src: found.src, x: e.clientX, y: e.clientY },
                    });
                },
                end: (dropped) => {
                    if (!dropped || (!target && !position)) {
                        photo.setAttribute('style', before);

                        return;
                    }
                    let open = card?.index;
                    this.checkpoint();
                    if (target) open = found.drop(target) ?? open;
                    else found.place(position);
                    if (card) this.openItemPanel(card.list, open);
                },
            });

            return true;
        },

        /**
         * Drag a card (team member, feature card, plan, logo, FAQ, table row, or a card in a designed section)
         * to a new place right on the canvas.
         * Cards carry data-ps-i or data-ps-item (their place in the list) in the editor preview only.
         */
        cardPointerDown(event, block) {
            const grip = event.target.closest('[data-card-grip]');
            if (event.button > 0 || event.target.closest('input, select, textarea')) return;
            if (!grip && this.photoPointerDown(event, block)) return;

            const card = grip ? this.cardHover : this.findCard(event, block);
            if (!card || card.all.length < 2) return;

            const { el, list, index: from, all, key } = card;
            const noun = this.cardNoun(block, key);
            const name = this.cardLabel(block, list[from]);
            let drop = el;

            this.trackDrag(event, block, {
                move: (e) => {
                    el.style.opacity = '0.45';

                    // Nearest card by centre point, so it works for grids, rows and lists alike.
                    let nearest = Infinity;
                    all.forEach((other) => {
                        const box = boxOf(other);
                        const distance = Math.hypot(e.clientX - (box.left + box.width / 2), e.clientY - (box.top + box.height / 2));
                        if (distance < nearest) {
                            nearest = distance;
                            drop = other;
                        }
                    });
                    this.showOutlines({
                        source: this.outlineBox(el, 'card', `Moving this ${noun}`),
                        target: drop === el ? null : this.outlineBox(drop, 'card', `${noun[0].toUpperCase()}${noun.slice(1)} goes here`),
                        chip: { kind: 'card', text: `Moving ${name || noun}`, x: e.clientX, y: e.clientY },
                    });
                },
                end: (dropped) => {
                    el.style.opacity = '';
                    const to = this.cardIndex(drop);
                    if (!dropped || to === from) return;

                    // A logo dropped among another group's logos joins that group.
                    if (block.type === 'section' && key === 'logos') list[from].group = list[to].group;
                    this.reorderItem(list, from, to);

                    // Sections are redrawn by the server a moment later; show the new order right away.
                    if (block.type === 'section' && el.parentElement === drop.parentElement) drop[from < to ? 'after' : 'before'](el);
                    this.openItemPanel(list, to);
                },
            });
        },

        startDrag(event, drag) {
            if (this.cardDrag) {
                event.preventDefault();

                return;
            }
            this.drag = drag;
            event.dataTransfer.effectAllowed = drag.kind === 'new' ? 'copy' : 'move';
            event.dataTransfer.setData('text/plain', drag.type ?? drag.id);
            if (drag.kind === 'move') this.movingId = drag.id;
        },

        endDrag() {
            this.drag = null;
            this.dropIndex = null;
            this.movingId = null;
        },

        onCanvasDragOver(event) {
            if (!this.drag) return;
            event.preventDefault();
            event.dataTransfer.dropEffect = this.drag.kind === 'new' ? 'copy' : 'move';
            this.dropIndex = this.indexAt(event.clientY);
        },

        onCanvasDrop(event) {
            if (!this.drag) return;
            event.preventDefault();
            const index = this.indexAt(event.clientY);

            if (this.drag.kind === 'new') {
                this.insertBlock(this.drag.type, index);
            } else {
                const from = this.blocks.findIndex((b) => b.id === this.drag.id);
                const to = from < index ? index - 1 : index;
                if (from >= 0) this.moveTo(from, to);
                this.select(this.drag.id);
            }

            this.endDrag();
        },

        onOutlineDrop(event, index) {
            if (this.drag?.kind !== 'move') return;
            event.preventDefault();
            const from = this.blocks.findIndex((b) => b.id === this.drag.id);
            if (from >= 0) this.moveTo(from, index);
            this.endDrag();
        },

        async upload(file) {
            file = await prepareImageForUpload(file);
            const data = new FormData();
            data.append('file', file, file.name);

            try {
                const response = await window.axios.post(config.uploadUrl, data);

                return response.data.location;
            } catch (error) {
                const res = error.response;
                throw res?.data?.errors?.file?.[0] ?? (res?.status === 413 ? null : res?.data?.message) ?? 'Upload failed. Use a JPG, PNG or WebP image under 2 MB.';
            }
        },

        richId() {
            return this.selectedId ? `ps-rich-${this.selectedId}` : null;
        },

        mountRich() {
            const block = this.selected;
            const el = this.$refs.canvas?.querySelector(`[data-rich="${block?.id}"]`);
            if (!block || block.type !== 'rich' || !el || !window.tinymce) return;

            window.tinymce.get(this.richId())?.remove();
            el.id = this.richId();
            el.innerHTML = block.html;
            const isDark = document.documentElement.classList.contains('dark');

            window.tinymce.init({
                target: el,
                license_key: 'gpl',
                menubar: false,
                convert_urls: false,
                skin: isDark ? 'oxide-dark' : 'oxide',
                content_css: false,
                content_style:
                    'body{margin:12px 16px;font-family:ui-sans-serif,system-ui,sans-serif;font-size:15px;line-height:1.6;color:#47464a}' +
                    'h2,h3,h4{color:#1a1c1a;font-weight:700;line-height:1.25}h2{font-size:24px}h3{font-size:19px}a{color:inherit;text-decoration:underline}' +
                    'img{max-width:100%;height:auto}table{border-collapse:collapse;width:100%}td,th{border:1px solid #e6e4e0;padding:6px 10px}',
                plugins: ['lists', 'link', 'image', 'table', 'code', 'autoresize'],
                toolbar: 'undo redo | blocks | bold italic | bullist numlist | link image table | alignleft aligncenter alignright | code',
                autoresize_bottom_margin: 20,
                min_height: 260,
                images_upload_handler: (blobInfo) => this.upload(new File([blobInfo.blob()], blobInfo.filename())),
                setup: (editor) => {
                    const sync = () => {
                        if (this.selected?.id === block.id) block.html = editor.getContent();
                    };
                    editor.on('change input undo redo keyup', sync);
                },
            });
        },

        syncRich() {
            const editor = window.tinymce?.get(this.richId() ?? '');
            if (editor && this.selected?.type === 'rich') this.selected.html = editor.getContent();
        },

        unmountRich() {
            if (!window.tinymce) return;
            this.syncRich();
            window.tinymce.get(this.richId() ?? '')?.remove();
        },

        onKey(event) {
            if (!this.open) return;
            const mod = event.ctrlKey || event.metaKey;
            const key = event.key.toLowerCase();

            if (mod && key === 's') {
                event.preventDefault();
                this.saveForm();
            } else if (mod && !isTyping(event.target) && key === 'z') {
                event.preventDefault();
                event.shiftKey ? this.redo() : this.undo();
            } else if (mod && !isTyping(event.target) && key === 'y') {
                event.preventDefault();
                this.redo();
            } else if (event.key === 'Escape' && !document.querySelector('.tox-dialog, .tox-menu')) {
                if (this.panel) this.panel = null;
                else if (this.selectedId) this.select(null);
                else this.closeEditor();
            }
        },
    };
    });

    /*
     * Live preview of a designed section in the builder canvas: the server renders
     * the real section with the website's CSS into an iframe that sizes to fit.
     */
    Alpine.data('sectionFrame', (block, url) => ({
        srcdoc: '',
        height: 240,
        loading: false,
        timer: null,
        last: '',

        init() {
            this.$watch(() => JSON.stringify([block.key, block.data]), () => this.queue());
            this.load();
        },

        queue() {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.load(), 450);
        },

        async load() {
            if (!url) return;
            const payload = JSON.stringify([block.key, block.data]);
            if (payload === this.last) return;
            this.last = payload;
            this.loading = true;
            try {
                const { data } = await window.axios.post(url, { key: block.key, data: block.data }, { responseType: 'text' });
                this.srcdoc = data;
            } catch {
                this.srcdoc = '<p style="font:14px system-ui;padding:24px;color:#b91c1c">Preview unavailable. Save the page and view it on the site.</p>';
            } finally {
                this.loading = false;
            }
        },

        fit(frame) {
            const doc = frame.contentDocument;
            if (!doc?.documentElement) return;
            const measure = () => (this.height = Math.max(120, doc.documentElement.scrollHeight));
            measure();
            doc.querySelectorAll('img').forEach((img) => img.complete || img.addEventListener('load', measure, { once: true }));
            if (window.ResizeObserver) new ResizeObserver(measure).observe(doc.body);
        },
    }));

    Alpine.data('blockImage', () => ({
        uploading: false,
        error: '',
        picking: false,

        async uploadFile(event, image) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.error = '';
            this.uploading = true;

            try {
                image.src = await this.upload(file);
                this.placeImage(image, null);
            } catch (message) {
                this.error = String(message);
            } finally {
                this.uploading = false;
                event.target.value = '';
            }
        },
    }));

    Alpine.data('imageCrop', (read, write, defaultX, defaultY) => ({
        write,
        dragging: false,
        natural: null,
        frame: null,
        observer: null,

        init() {
            this.observer = new ResizeObserver(() => this.measure());
            this.observer.observe(this.$refs.frame);
        },

        destroy() {
            this.observer?.disconnect();
        },

        get value() {
            return read() ?? { src: '' };
        },

        get placed() {
            return this.value.x !== undefined || (this.value.zoom ?? 1) > 1;
        },

        get pos() {
            const { x, y, zoom } = this.value;

            return { x: x ?? this.value.defaultX ?? defaultX, y: y ?? this.value.defaultY ?? defaultY, zoom: zoom ?? 1 };
        },

        get style() {
            return cropStyle(this.pos);
        },

        /** How far the photo reaches past its frame on each axis, in pixels. */
        get spare() {
            return cropSpare(this.natural, this.frame, this.pos.zoom);
        },

        get canMove() {
            return this.spare.x > 0 || this.spare.y > 0;
        },

        measure() {
            const photo = this.$refs.photo;
            const frame = this.$refs.frame;
            if (!photo || !frame) return;
            this.natural = { w: photo.naturalWidth, h: photo.naturalHeight };
            this.frame = { w: frame.clientWidth, h: frame.clientHeight };
        },

        place(x, y, zoom = this.pos.zoom) {
            const percent = (n) => Math.round(Math.min(100, Math.max(0, n)) * 10) / 10;
            this.write({ x: percent(x), y: percent(y), zoom });
        },

        start(event) {
            if (event.button > 0) return;
            this.measure();
            if (!this.canMove) return;
            event.preventDefault();
            this.$refs.frame.focus({ preventScroll: true });
            this.checkpoint();
            this.dragging = true;

            const from = { ...this.pos };
            const spare = { ...this.spare };
            const move = (e) => this.write(dragCrop(from, spare, e.clientX - event.clientX, e.clientY - event.clientY));
            const stop = () => {
                removeEventListener('pointermove', move);
                removeEventListener('pointerup', stop);
                removeEventListener('pointercancel', stop);
                this.dragging = false;
            };
            addEventListener('pointermove', move);
            addEventListener('pointerup', stop);
            addEventListener('pointercancel', stop);
        },

        nudge(event) {
            const step = { ArrowLeft: [-2, 0], ArrowRight: [2, 0], ArrowUp: [0, -2], ArrowDown: [0, 2] }[event.key];
            if (!step || !this.canMove) return;
            event.preventDefault();
            this.place(this.pos.x + (this.spare.x ? step[0] : 0), this.pos.y + (this.spare.y ? step[1] : 0));
        },

        setZoom(value) {
            this.place(this.pos.x, this.pos.y, Number(value));
        },
    }));

    Alpine.data('inlineRich', (get, set) => ({
        last: null,
        linkUrl: null,
        range: null,
        needsSelection: false,
        active: { bold: false, italic: false, link: false },

        init() {
            this.$watch(get, (value) => this.load(value));
            this.load(get());
            this.onSelection = () => this.refresh();
            document.addEventListener('selectionchange', this.onSelection);
        },

        destroy() {
            document.removeEventListener('selectionchange', this.onSelection);
        },

        load(value) {
            if (value === this.last) return;
            this.$refs.box.innerHTML = String(value ?? '')
                .split(/\n\s*\n/)
                .map((part) => part.trim())
                .filter(Boolean)
                .map((part) => `<p>${part.replace(/\n/g, '<br>')}</p>`)
                .join('');
            this.last = value;
        },

        emit() {
            const next = cleanInline(this.$refs.box.innerHTML);
            this.last = next;
            set(next);
        },

        get empty() {
            return !String(get() ?? '').trim();
        },

        refresh() {
            const selection = document.getSelection();
            if (!selection?.anchorNode || !this.$refs.box?.contains(selection.anchorNode)) return;
            const el = selection.anchorNode.nodeType === Node.ELEMENT_NODE ? selection.anchorNode : selection.anchorNode.parentElement;
            this.active = { bold: document.queryCommandState('bold'), italic: document.queryCommandState('italic'), link: !!el?.closest('a') };
            if (!selection.isCollapsed) this.needsSelection = false;
        },

        command(name) {
            this.$refs.box.focus();
            document.execCommand('styleWithCSS', false, 'false');
            document.execCommand(name);
            this.emit();
            this.refresh();
        },

        anchorAt(node) {
            const el = node?.nodeType === Node.ELEMENT_NODE ? node : node?.parentElement;
            const anchor = el?.closest('a') ?? null;

            return anchor && this.$refs.box.contains(anchor) ? anchor : null;
        },

        openLink() {
            const selection = document.getSelection();
            if (!selection?.rangeCount || !this.$refs.box.contains(selection.anchorNode)) return (this.needsSelection = true);
            const anchor = this.anchorAt(selection.anchorNode);
            if (selection.isCollapsed && !anchor) return (this.needsSelection = true);

            const range = selection.getRangeAt(0).cloneRange();
            if (selection.isCollapsed && anchor) range.selectNodeContents(anchor);
            this.range = range;
            this.needsSelection = false;
            this.linkUrl = anchor?.getAttribute('href') ?? '';
            this.$nextTick(() => this.$refs.linkInput?.focus());
        },

        restoreSelection() {
            const selection = document.getSelection();
            if (!this.range || !selection) return;
            this.$refs.box.focus();
            selection.removeAllRanges();
            selection.addRange(this.range);
        },

        applyLink() {
            let href = String(this.linkUrl ?? '').trim();
            if (!href) return (this.linkUrl = null);
            if (!/^(https?:|mailto:|tel:|#|\/)/i.test(href)) href = `https://${href}`;
            this.restoreSelection();
            document.execCommand('createLink', false, href);
            this.linkUrl = null;
            this.emit();
        },

        removeLink() {
            this.restoreSelection();
            document.execCommand('unlink');
            this.linkUrl = null;
            this.emit();
        },

        paste(event) {
            event.preventDefault();
            document.execCommand('insertText', false, event.clipboardData.getData('text/plain'));
        },
    }));
}
