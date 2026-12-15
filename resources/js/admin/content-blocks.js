export const STYLE_OPTIONS = {
    intro: ['align', 'size', 'width', 'bg', 'space'],
    banner: ['align', 'space'],
    features: ['align', 'bg', 'space'],
    team: ['align', 'bg', 'space'],
    tiles: ['align', 'space'],
    wide: ['align', 'space'],
    text: ['align', 'size', 'width', 'bg', 'space'],
    quote: ['align', 'size', 'width', 'bg', 'space'],
    note: ['align', 'width', 'bg', 'space'],
    rich: ['width', 'bg', 'space'],
    cta: ['align', 'size', 'width', 'space'],
    faq: ['align', 'width', 'bg', 'space'],
    pricing: ['align', 'bg', 'space'],
    table: ['align', 'bg', 'space'],
    video: ['align', 'bg', 'space'],
    logos: ['align', 'bg', 'space'],
    beforeafter: ['align', 'bg', 'space'],
    gallery: ['align', 'bg', 'space'],
    form: ['align', 'width', 'bg', 'space'],
    contactinfo: ['align', 'bg', 'space'],
    announce: ['space'],
    section: [],
};

export const STYLE_DEFAULTS = {
    intro: { align: 'center', width: 'narrow', space: 'normal', size: 'md' },
    banner: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    features: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    team: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    tiles: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    wide: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    text: { align: 'left', width: 'narrow', space: 'normal', size: 'md' },
    quote: { align: 'center', width: 'narrow', space: 'normal', size: 'md' },
    note: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    rich: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    cta: { align: 'center', width: 'full', space: 'normal', size: 'md' },
    faq: { align: 'left', width: 'wide', space: 'normal', size: 'md' },
    pricing: { align: 'center', width: 'full', space: 'normal', size: 'md' },
    table: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    video: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    logos: { align: 'center', width: 'full', space: 'normal', size: 'md' },
    beforeafter: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    gallery: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    form: { align: 'left', width: 'narrow', space: 'normal', size: 'md' },
    contactinfo: { align: 'left', width: 'full', space: 'normal', size: 'md' },
    announce: { align: 'center', width: 'full', space: 'normal', size: 'md' },
    section: { align: 'left', width: 'full', space: 'normal', size: 'md' },
};

export const SECTION_COLOURS = ['#ffffff', '#f6f7fb', '#eef3ff', '#1e40af', '#0b1220'];
export const BANNER_COLOURS = ['#f6f7fb', '#eef3ff', '#ffffff', '#1e40af', '#0b1220'];

import { parseVideo } from '../shared/video-url';

export { parseVideo };

export const BLOCK_INFO = {
    intro: { name: 'Intro', description: 'Centred headline with a short lead.' },
    banner: { name: 'Image + text banner', description: 'Big photo beside bold copy, on a colour.' },
    features: { name: 'Feature cards', description: 'Two to four short highlights.' },
    team: { name: 'Team', description: 'Photo, name, role and a short bio for each person.' },
    tiles: { name: 'Image tiles', description: 'Two to four photos with captions.' },
    wide: { name: 'Wide image', description: 'Full-width photo with text over it.' },
    text: { name: 'Text', description: 'Heading and paragraphs.' },
    quote: { name: 'Quote', description: 'A pull quote or testimonial.' },
    note: { name: 'Note', description: 'A highlighted tip or key takeaway.' },
    rich: { name: 'Rich text', description: 'Free-form editor: lists, links, tables.' },
    cta: { name: 'Call to action', description: 'Headline with one or two buttons.' },
    faq: { name: 'FAQ', description: 'Questions that open to show the answer.' },
    pricing: { name: 'Pricing plans', description: 'Plan cards with prices, features and buttons.' },
    table: { name: 'Table', description: 'Rows and columns: comparisons, specs, schedules.' },
    video: { name: 'Video', description: 'YouTube, Vimeo or a video file with a play button.' },
    logos: { name: 'Logo strip', description: 'Partner or customer logos, as a grid or scrolling row.' },
    beforeafter: { name: 'Before / after', description: 'Drag a slider to compare two images.' },
    gallery: { name: 'Gallery', description: 'Shows one of your admin galleries, with a full-screen viewer.' },
    form: { name: 'Form', description: 'Contact or custom form. Answers arrive in Enquiries.' },
    contactinfo: { name: 'Location & contact details', description: 'Address with a map, email, phone and social links, always taken from Settings.' },
    announce: { name: 'Announcement bar', description: 'A slim coloured strip with a short message and link.' },
    section: { name: 'Page section', description: 'A designed section from the site’s own pages.' },
};

/*
 * Designed sections (App\Support\Sections): the original hand-built page sections,
 * editable through a schema. Each shows in the palette as type "s:<key>" and is
 * stored as { type: 'section', key, data }.
 */
export const SECTIONS = {};

export function registerSections(list = []) {
    if (!list.length || BLOCK_GROUPS.some((group) => group.id === 'sections')) return;

    const types = [];
    list.forEach((def) => {
        SECTIONS[def.key] = def;
        const type = `s:${def.key}`;
        BLOCK_INFO[type] = { name: def.label, description: def.description || '' };
        types.push(type);
    });

    BLOCK_GROUPS.unshift({ id: 'sections', label: 'Page sections', types });
    BLOCK_ORDER.unshift(...types);
}

const cloneData = (value) => JSON.parse(JSON.stringify(value ?? {}));

export function sectionSummary(block) {
    const def = SECTIONS[block.key];
    const value = block.data?.[def?.summary ?? 'title'];
    const text = Array.isArray(value) ? value[0] : value;

    return String(text ?? '').trim() || def?.label || 'Page section';
}

export const BLOCK_GROUPS = [
    { id: 'text', label: 'Headings & text', types: ['intro', 'text', 'rich', 'note', 'quote'] },
    { id: 'media', label: 'Images & media', types: ['banner', 'wide', 'tiles', 'video', 'beforeafter', 'logos'] },
    { id: 'cards', label: 'Cards & grids', types: ['features', 'team'] },
    { id: 'tables', label: 'Pricing & tables', types: ['pricing', 'table'] },
    { id: 'actions', label: 'Calls to action', types: ['cta', 'form', 'announce'] },
    { id: 'contact', label: 'Contact & location', types: ['contactinfo'] },
];

export const BLOCK_ORDER = BLOCK_GROUPS.flatMap((group) => group.types);

export const LAYOUT_TYPES = ['features', 'team', 'tiles', 'pricing', 'logos'];

const LAYOUT_AUTO = {
    logos: { desktop: 6, tablet: 4, mobile: 2 },
    gallery: { desktop: 3, tablet: 2, mobile: 1 },
};

export const LAYOUT_LIMITS = { desktop: 6, tablet: 4, mobile: 2 };

export const defaultLayout = () => ({ desktop: 'auto', tablet: 'auto', mobile: 'auto', swipeDesktop: false, swipeMobile: false });

export const uid = () => Math.random().toString(36).slice(2, 10);

export const FIELD_TYPES = {
    text: 'Short text',
    email: 'Email',
    tel: 'Phone',
    textarea: 'Long text',
    number: 'Number',
    url: 'Website link',
    date: 'Date',
    select: 'Dropdown',
    radio: 'Choose one',
    checkboxes: 'Choose several',
    checkbox: 'Tick box',
};

export const FIELD_ROLES = {
    other: 'Other answer',
    name: 'Name',
    email: 'Email',
    phone: 'Phone',
    company: 'Company',
    subject: 'Subject',
    message: 'Message',
};

export const newField = (patch = {}) => ({
    name: `f_${uid()}`,
    label: 'New question',
    type: 'text',
    role: 'other',
    required: false,
    placeholder: '',
    help: '',
    options: '',
    width: 'full',
    min: '',
    max: '',
    ...patch,
});

export const FORM_PRESETS = {
    contact: 'Contact',
    callback: 'Call back',
    demo: 'Book a demo',
    event: 'Event sign-up',
    blank: 'Blank',
};

export function formPreset(kind) {
    const name = newField({ label: 'Full name', role: 'name', required: true, width: 'half', placeholder: 'Your name', max: '120' });
    const email = newField({ label: 'Work email', type: 'email', role: 'email', required: true, width: 'half', placeholder: 'you@company.com' });
    const phone = (required = false) =>
        newField({ label: 'Phone', type: 'tel', role: 'phone', required, width: 'half', placeholder: '+91 98765 43210' });
    const company = newField({ label: 'Company', role: 'company', width: 'half' });
    const message = (label = 'Message', required = true) =>
        newField({ label, type: 'textarea', role: 'message', required, min: required ? '10' : '', max: '5000' });

    switch (kind) {
        case 'callback':
            return [
                name,
                phone(true),
                newField({ label: 'Best time to call', type: 'select', options: 'Morning\nAfternoon\nEvening', width: 'half' }),
                message('Anything we should know?', false),
            ];
        case 'demo':
            return [
                name,
                email,
                company,
                newField({ label: 'Team size', type: 'select', options: '1–10\n11–50\n51–200\n201–1000\n1000+', width: 'half', required: true }),
                newField({
                    label: 'What would you like to see?',
                    type: 'checkboxes',
                    options: 'Simulation engine\nEvaluation reports\nGovernance dashboard',
                }),
                message('Tell us about your use case', false),
                newField({ label: 'I agree to be contacted about my request', type: 'checkbox', required: true }),
            ];
        case 'event':
            return [
                name,
                email,
                company,
                newField({ label: 'Will you attend in person?', type: 'radio', options: 'Yes, in person\nOnline only', required: true }),
                newField({ label: 'Dietary needs', placeholder: 'Optional' }),
            ];
        case 'blank':
            return [newField({ label: 'Your question', required: true })];
        default:
            return [name, email, company, phone(), message()];
    }
}

const dummy = (ctx) => ({ src: ctx.placeholder || '', alt: '' });
const url = (ctx, path) => `${(ctx.siteUrl || '').replace(/\/$/, '')}${path}`;

export function createBlock(type, ctx, n = 0) {
    const id = uid();

    if (String(type).startsWith('s:')) {
        const key = type.slice(2);

        return { id, type: 'section', key, data: cloneData(SECTIONS[key]?.defaults) };
    }

    switch (type) {
        case 'intro':
            return {
                id,
                type,
                eyebrow: '',
                heading: ctx.title || 'Your headline',
                lead: 'Sum it up in one or two sentences: what this is about and why it matters.',
            };
        case 'banner':
            return {
                id,
                type,
                image: dummy(ctx),
                eyebrow: '',
                heading: 'A bold headline',
                text: 'Describe the main idea in a sentence or two. Keep it short: the picture does most of the talking.',
                listStyle: 'none',
                items: [],
                reverse: n % 2 === 1,
                background: BANNER_COLOURS[n % 2],
                light: false,
            };
        case 'features':
            return {
                id,
                type,
                heading: 'At a glance',
                items: [
                    { title: 'First point', text: 'A short supporting line.', image: dummy(ctx) },
                    { title: 'Second point', text: 'A short supporting line.', image: dummy(ctx) },
                    { title: 'Third point', text: 'A short supporting line.', image: dummy(ctx) },
                ],
            };
        case 'team':
            return {
                id,
                type,
                eyebrow: '',
                heading: 'Meet the team',
                intro: '',
                items: [
                    { image: dummy(ctx), name: 'Full name', role: 'Role or title', bio: 'One or two lines about their experience.', url: '' },
                    { image: dummy(ctx), name: 'Full name', role: 'Role or title', bio: 'One or two lines about their experience.', url: '' },
                    { image: dummy(ctx), name: 'Full name', role: 'Role or title', bio: 'One or two lines about their experience.', url: '' },
                ],
            };
        case 'tiles':
            return {
                id,
                type,
                heading: '',
                items: [
                    { image: dummy(ctx), caption: 'Caption one' },
                    { image: dummy(ctx), caption: 'Caption two' },
                ],
            };
        case 'wide':
            return { id, type, image: dummy(ctx), heading: 'A moment worth sharing', text: 'A line or two over the photo.' };
        case 'text':
            return {
                id,
                type,
                eyebrow: '',
                heading: 'A section heading',
                body: 'Write a paragraph here.\n\nStart a new paragraph with an empty line.',
            };
        case 'quote':
            return { id, type, text: 'A short line from a happy client, a team member or an expert.', by: 'Name, City' };
        case 'note':
            return { id, type, label: 'Good to know', text: 'A helpful tip readers should not miss.' };
        case 'rich':
            return { id, type, html: '<p>Write anything here, with headings, lists, links, tables and images.</p>' };
        case 'cta':
            return {
                id,
                type,
                eyebrow: '',
                heading: 'Ready to get started?',
                text: 'A short line that gives people a reason to click.',
                primary: { label: 'Book Your Demo', url: url(ctx, '/contact-us') },
                secondary: { label: '', url: '' },
                background: '#eef3ff',
                light: false,
            };
        case 'pricing':
            return {
                id,
                type,
                eyebrow: '',
                heading: 'Choose your plan',
                intro: 'Simple, transparent pricing. Change or cancel at any time.',
                toggle: false,
                labelA: 'Monthly',
                labelB: 'Yearly',
                saveB: 'Save 20%',
                note: 'Prices exclude taxes.',
                items: [
                    pricingPlan(
                        ctx,
                        'Starter',
                        'For small teams getting started.',
                        ['$29', '$39', 'Save 25%'],
                        ['$24', '$29', 'Save 17%'],
                        ['1 project', 'Basic reports', 'Email support', '- Priority support'],
                        false,
                    ),
                    pricingPlan(
                        ctx,
                        'Business',
                        'For growing teams that need more.',
                        ['$79', '$99', 'Save 20%'],
                        ['$63', '$79', 'Save 20%'],
                        ['10 projects', 'Advanced reports', 'Priority support', 'Team roles'],
                        true,
                    ),
                    pricingPlan(
                        ctx,
                        'Enterprise',
                        'For large organisations.',
                        ['Custom', '', ''],
                        ['Custom', '', ''],
                        ['Unlimited projects', 'Custom reports', 'Dedicated manager', 'On-premise option'],
                        false,
                    ),
                ],
            };
        case 'form':
            return {
                id,
                type,
                eyebrow: '',
                heading: 'Get in touch',
                intro: 'Tell us a little about what you need and we will get back to you.',
                formKey: uid(),
                title: 'Contact form',
                submit: 'Send message',
                success: 'Thank you! Your message has been sent. We will get back to you soon.',
                card: true,
                thanks: true,
                items: formPreset('contact'),
            };
        case 'contactinfo':
            return {
                id,
                type,
                heading: 'Contact us',
                intro: '',
                show: { email: true, phone: true, address: true, social: true, map: true },
                design: 'cards',
            };
        case 'announce':
            return {
                id,
                type,
                badge: 'New',
                text: 'Read our latest report on responsible AI.',
                link: { label: 'Read more', url: url(ctx, '/blog') },
                background: '#1e40af',
                light: true,
            };
        case 'video':
            return {
                id,
                type,
                eyebrow: '',
                heading: 'See it in action',
                intro: '',
                caption: '',
                url: '',
                image: { src: '', alt: '' },
                ratio: '16x9',
                autoplay: false,
            };
        case 'logos':
            return {
                id,
                type,
                heading: 'Trusted by teams at',
                display: 'grid',
                grey: true,
                boxed: false,
                size: 'md',
                items: [1, 2, 3, 4, 5, 6].map((n) => ({ image: dummy(ctx), name: `Partner ${n}`, url: '' })),
            };
        case 'beforeafter':
            return {
                id,
                type,
                eyebrow: '',
                heading: 'Before and after',
                intro: '',
                caption: '',
                before: dummy(ctx),
                after: dummy(ctx),
                beforeLabel: 'Before',
                afterLabel: 'After',
                start: 50,
                ratio: '16x9',
            };
        case 'gallery':
            return {
                id,
                type,
                eyebrow: '',
                heading: 'Gallery',
                intro: '',
                galleryId: String(ctx.galleries?.[0]?.id ?? ''),
                limit: 0,
                captions: true,
                lightbox: true,
            };
        case 'table': {
            const columns = ['Feature', 'Starter', 'Business', 'Enterprise'].map((label, i) => ({ key: uid(), label, center: i > 0 }));
            const row = (...cells) => ({ cells: Object.fromEntries(columns.map((column, i) => [column.key, cells[i] ?? ''])) });

            return {
                id,
                type,
                eyebrow: '',
                heading: 'Compare plans',
                intro: '',
                note: '',
                design: 'compare',
                highlight: columns[2].key,
                rowHeads: true,
                sticky: true,
                mobile: 'scroll',
                columns,
                items: [
                    row('Projects', '1', '10', 'Unlimited'),
                    row('Advanced reports', 'x', '+', '+'),
                    row('Priority support', 'x', '+', '+'),
                    row('On-premise option', 'x', '~ Add-on', '+'),
                ],
            };
        }
        case 'faq':
            return {
                id,
                type,
                heading: 'Frequently asked questions',
                intro: '',
                items: [
                    { q: 'What is the first question people ask?', a: 'Answer it clearly in a sentence or two.' },
                    { q: 'What do people often want to know next?', a: 'Keep answers short and link to more detail if needed.' },
                    { q: 'How can people get more help?', a: 'Tell them how to contact you.' },
                ],
            };
    }

    return null;
}

function pricingPlan(ctx, name, text, [price, oldPrice, save], [price2, oldPrice2, save2], features, featured) {
    const custom = price === 'Custom';

    return {
        name,
        badge: featured ? 'Most popular' : '',
        text,
        price,
        oldPrice,
        period: custom ? '' : '/mo',
        save,
        price2,
        oldPrice2,
        period2: custom ? '' : '/mo, billed yearly',
        save2,
        features: features.join('\n'),
        button: { label: custom ? 'Contact sales' : 'Choose plan', url: url(ctx, '/contact-us') },
        featured,
    };
}

const with_ = (ctx, type, patch, n = 0) => ({ ...createBlock(type, ctx, n), ...patch });

const items3 = (ctx, rows) => rows.map(([title, text]) => ({ title, text, image: dummy(ctx) }));
const demo = (ctx, heading, text) =>
    with_(ctx, 'cta', {
        heading,
        text,
        primary: { label: 'Book Your Demo', url: url(ctx, '/contact-us') },
        secondary: { label: 'See the Platform', url: url(ctx, '/platform') },
    });

export const TEMPLATES = {
    page: [
        {
            key: 'standard',
            name: 'Standard page',
            description: 'Headline, overview, three highlights, an image section, details and a demo call to action.',
            build: (ctx) => [
                with_(ctx, 'intro', {
                    eyebrow: '',
                    lead: 'Sum up the page in one or two sentences: what it covers and why it matters to teams shipping AI.',
                }),
                with_(ctx, 'text', {
                    heading: 'Overview',
                    body: 'Introduce the topic in a paragraph or two.\n\nStart a new paragraph with an empty line.',
                }),
                with_(ctx, 'features', {
                    heading: 'At a glance',
                    items: items3(ctx, [
                        ['First highlight', 'One short line that explains it.'],
                        ['Second highlight', 'One short line that explains it.'],
                        ['Third highlight', 'One short line that explains it.'],
                    ]),
                }),
                with_(
                    ctx,
                    'banner',
                    {
                        eyebrow: '',
                        heading: 'A clear headline for the main idea',
                        text: 'Explain the main idea in two or three sentences. Use a product screenshot or a photo on the left.',
                    },
                    0,
                ),
                with_(ctx, 'text', {
                    heading: 'Details',
                    body: 'Add the full details here.\n\nKeep paragraphs short: two to four sentences read best.',
                }),
                demo(
                    ctx,
                    'Ready to Optimize Your Enterprise AI Decisions?',
                    'See how Ethaika helps you choose the best models, architectures, and workflows before committing spend.',
                ),
            ],
        },
        {
            key: 'product',
            name: 'Product / feature page',
            description: 'Feature headline, screenshot, key benefits, how it works in steps, proof points and a demo call to action.',
            build: (ctx) => [
                with_(ctx, 'intro', { eyebrow: '', lead: 'Say what this feature does and who it is for, in one or two sentences.' }),
                with_(ctx, 'wide', { heading: '', text: '' }),
                with_(ctx, 'features', {
                    heading: 'Why teams use it',
                    items: items3(ctx, [
                        ['Non-intrusive', 'No changes to your existing AI stack or agent code.'],
                        ['Vendor-neutral', 'Compare models and platforms on the same evidence.'],
                        ['Enterprise ready', 'VPC and on-prem ready, with a full audit trail.'],
                    ]),
                }),
                with_(
                    ctx,
                    'banner',
                    {
                        eyebrow: '',
                        heading: 'From setup to decision in three steps',
                        text: '',
                        listStyle: 'steps',
                        items: [
                            { strong: 'Connect.', text: 'Point Ethaika at your AI endpoints through a secured config.' },
                            { strong: 'Simulate and evaluate.', text: 'Run realistic load and score every response.' },
                            { strong: 'Decide.', text: 'Compare quality, cost and latency side by side.' },
                        ],
                    },
                    0,
                ),
                with_(
                    ctx,
                    'banner',
                    {
                        eyebrow: '',
                        heading: 'Evidence, not guesswork',
                        text: 'Describe the result teams get from this feature.',
                        listStyle: 'points',
                        items: [
                            { strong: 'Quality:', text: 'judge scores and pass rates per platform' },
                            { strong: 'Cost:', text: 'token usage and the estimated cost of the next run' },
                            { strong: 'Risk:', text: 'hallucination and safety signals before rollout' },
                        ],
                    },
                    1,
                ),
                createBlock('quote', ctx),
                demo(ctx, 'See it on your own AI workflows', 'Book a demo and we will walk through it with your models and data.'),
            ],
        },
        {
            key: 'about',
            name: 'About / company',
            description: 'Mission, your story, what you stand for, the team, a quote and a call to action.',
            build: (ctx) => [
                with_(ctx, 'intro', { eyebrow: '', lead: 'Who you are and why you exist, in one or two sentences.' }),
                with_(
                    ctx,
                    'banner',
                    {
                        eyebrow: '',
                        heading: 'Why we built Ethaika',
                        text: 'Tell the story: the problem you saw, when you started and what has changed since.',
                    },
                    0,
                ),
                with_(ctx, 'features', {
                    heading: 'What we stand for',
                    items: items3(ctx, [
                        ['Transparency by design', 'AI systems should never be a black box.'],
                        ['Built for real-world complexity', 'Made for variability and edge cases, not happy-path demos.'],
                        ['Practical, not theoretical', 'Tooling that makes AI testable and production-ready.'],
                    ]),
                }),
                with_(
                    ctx,
                    'banner',
                    {
                        eyebrow: '',
                        heading: 'Built by practitioners',
                        text: 'Introduce the people behind Ethaika and what they have shipped before.',
                        listStyle: 'points',
                        items: [
                            { strong: 'QA teams', text: 'validating AI behaviour' },
                            { strong: 'Developers', text: 'debugging agent logic' },
                            { strong: 'Product teams', text: 'ensuring safe releases' },
                        ],
                    },
                    1,
                ),
                createBlock('quote', ctx),
                demo(
                    ctx,
                    'Let’s build trustworthy AI together',
                    'Tell us about your AI use case and we will get back to you with practical next steps.',
                ),
            ],
        },
        {
            key: 'landing',
            name: 'Landing / campaign',
            description: 'Bold headline, four benefits, a big image, steps, photo tiles, a quote and a call to action.',
            build: (ctx) => [
                with_(ctx, 'intro', { eyebrow: '', lead: 'The one-line promise of this campaign. Who it is for and what they get.' }),
                with_(ctx, 'features', {
                    heading: 'What you get',
                    items: items3(ctx, [
                        ['Benefit one', 'A short supporting line.'],
                        ['Benefit two', 'A short supporting line.'],
                        ['Benefit three', 'A short supporting line.'],
                        ['Benefit four', 'A short supporting line.'],
                    ]),
                }),
                with_(ctx, 'wide', { heading: 'A headline over a big image', text: 'One line that adds to the picture.' }),
                with_(
                    ctx,
                    'banner',
                    {
                        eyebrow: '',
                        heading: 'Up and running in days',
                        text: '',
                        listStyle: 'steps',
                        items: [
                            { strong: 'Book a demo.', text: 'Tell us about your AI systems.' },
                            { strong: 'Run a pilot.', text: 'Evaluate on your own workflows.' },
                            { strong: 'Roll out.', text: 'Make AI decisions on evidence.' },
                        ],
                    },
                    1,
                ),
                with_(ctx, 'tiles', {
                    heading: 'In action',
                    items: [
                        { image: dummy(ctx), caption: 'Simulation Engine' },
                        { image: dummy(ctx), caption: 'Decision Dashboard' },
                        { image: dummy(ctx), caption: 'Run Review' },
                    ],
                }),
                createBlock('quote', ctx),
                demo(ctx, 'Ready to get started?', 'It only takes a minute to book your demo.'),
            ],
        },
        {
            key: 'legal',
            name: 'Policy / legal',
            description: 'Plain, readable numbered sections for privacy, terms or other policies.',
            build: (ctx) => [
                with_(ctx, 'intro', { eyebrow: '', lead: 'A one-line summary of what this policy covers.' }),
                with_(ctx, 'note', { label: 'Last updated', text: 'Write the date this policy last changed.' }),
                with_(ctx, 'text', { heading: '1. Introduction', body: 'Explain who you are and what this policy is for.' }),
                with_(ctx, 'text', {
                    heading: '2. What this covers',
                    body: 'Describe the information, services or situations this policy applies to.',
                }),
                with_(ctx, 'text', { heading: '3. How we use information', body: 'Explain what you do with it and why.' }),
                with_(ctx, 'text', { heading: '4. Your rights', body: 'List what people can ask for and how to do it.' }),
                with_(ctx, 'text', { heading: '5. Contact us', body: 'Tell people how to reach you with questions about this policy.' }),
            ],
        },
        {
            key: 'team',
            name: 'Team page',
            description: 'Headline, the core team with photos and roles, a short story and a call to action.',
            build: (ctx) => [
                with_(ctx, 'intro', {
                    eyebrow: '',
                    heading: 'The people behind Ethaika',
                    lead: 'Engineers and practitioners who have shipped production AI systems, building the tools we wished existed.',
                }),
                with_(ctx, 'team', {
                    heading: 'Core team',
                    items: [1, 2, 3].map(() => ({ image: dummy(ctx), name: 'Full name', role: 'Role or title', bio: 'One or two lines about their experience.', url: '' })),
                }),
                with_(ctx, 'text', {
                    heading: 'How we work',
                    body: 'Tell visitors what drives the team and how you work with customers.\n\nStart a new paragraph with an empty line.',
                }),
                demo(
                    ctx,
                    'Ready to Optimize Your Enterprise AI Decisions?',
                    'See how Ethaika helps you choose the best models, architectures, and workflows before committing spend.',
                ),
            ],
        },
    ],
    blog: [
        {
            key: 'article',
            name: 'Article',
            description: 'Opening, two main ideas with an image, a pull quote and a key takeaway.',
            build: (ctx) => [
                with_(ctx, 'text', {
                    heading: '',
                    body: 'Open with a short paragraph that tells readers what this post is about and why it matters to teams building with AI.\n\nKeep paragraphs short: two to four sentences read best on a phone.',
                }),
                with_(ctx, 'text', {
                    heading: 'The first big idea',
                    body: 'Explain your first point. Use an example from a real AI system where you can.',
                }),
                with_(ctx, 'wide', { heading: '', text: '' }),
                with_(ctx, 'text', { heading: 'The second big idea', body: 'Go deeper, or share practical steps readers can use straight away.' }),
                with_(ctx, 'quote', { text: 'A line worth remembering: an insight, a statistic or a quote from an expert.', by: 'Name, Role' }),
                with_(ctx, 'text', {
                    heading: 'What this means for your team',
                    body: 'Bring it back to the reader: what should they do differently?',
                }),
                with_(ctx, 'note', { label: 'Key takeaway', text: 'Sum up the post in one sentence readers will remember.' }),
            ],
        },
        {
            key: 'how-to',
            name: 'How-to guide',
            description: 'What readers will achieve, what they need, step-by-step instructions and tips.',
            build: (ctx) => [
                with_(ctx, 'text', { heading: '', body: 'Say what readers will be able to do by the end of this guide, and how long it takes.' }),
                with_(ctx, 'note', { label: 'You will need', text: 'List the tools, accounts or data needed before starting.' }),
                with_(
                    ctx,
                    'banner',
                    {
                        eyebrow: '',
                        heading: 'How to do it',
                        text: '',
                        listStyle: 'steps',
                        items: [
                            { strong: 'First,', text: 'describe the first step.' },
                            { strong: 'Next,', text: 'describe the second step.' },
                            { strong: 'Then,', text: 'describe the third step.' },
                            { strong: 'Finally,', text: 'check the result.' },
                        ],
                        background: BANNER_COLOURS[0],
                    },
                    0,
                ),
                with_(ctx, 'text', { heading: 'Tips for better results', body: 'Share the small things that make a big difference.' }),
                with_(ctx, 'note', { label: 'Key takeaway', text: 'Sum up the guide in one sentence.' }),
            ],
        },
        {
            key: 'list',
            name: 'List post',
            description: 'A short intro, numbered highlights as cards and a closing recommendation.',
            build: (ctx) => [
                with_(ctx, 'text', { heading: '', body: 'Introduce the list: what it covers and who it is for.' }),
                with_(ctx, 'features', {
                    heading: 'The list',
                    items: items3(ctx, [
                        ['1. First item', 'Why it made the list.'],
                        ['2. Second item', 'Why it made the list.'],
                        ['3. Third item', 'Why it made the list.'],
                        ['4. Fourth item', 'Why it made the list.'],
                    ]),
                }),
                with_(ctx, 'text', { heading: 'Our pick', body: 'If readers only try one thing from this list, which should it be and why?' }),
                with_(ctx, 'note', { label: 'Key takeaway', text: 'Sum up the list in one sentence.' }),
            ],
        },
        {
            key: 'case-study',
            name: 'Case study',
            description: 'The challenge, the approach in steps, the results, a customer quote and the lesson.',
            build: (ctx) => [
                with_(ctx, 'text', { eyebrow: '', heading: '', body: 'Introduce the team or company and what they were trying to achieve with AI.' }),
                with_(ctx, 'text', { heading: 'The challenge', body: 'What was going wrong, and what was it costing them?' }),
                with_(
                    ctx,
                    'banner',
                    {
                        eyebrow: '',
                        heading: 'How they used Ethaika',
                        text: '',
                        listStyle: 'steps',
                        items: [
                            { strong: 'Simulated', text: 'real user load against their agents.' },
                            { strong: 'Evaluated', text: 'every response across frameworks.' },
                            { strong: 'Compared', text: 'quality, cost and latency per model.' },
                        ],
                        background: BANNER_COLOURS[1],
                    },
                    0,
                ),
                with_(ctx, 'features', {
                    heading: 'The results',
                    items: [
                        { title: '5× faster', text: 'evaluation cycles', image: { src: '', alt: '' } },
                        { title: '30% lower', text: 'inference cost', image: { src: '', alt: '' } },
                        { title: '0 code changes', text: 'to their AI stack', image: { src: '', alt: '' } },
                    ],
                }),
                with_(ctx, 'quote', { text: 'A line from the customer about what changed for them.', by: 'Name, Role, Company' }),
                with_(ctx, 'note', { label: 'The lesson', text: 'What other teams can take from this story.' }),
            ],
        },
        {
            key: 'news',
            name: 'News / announcement',
            description: 'The news up front, an image, the details and what it means for readers.',
            build: (ctx) => [
                with_(ctx, 'text', { eyebrow: '', heading: '', body: 'Lead with the news in one or two sentences: what is happening and when.' }),
                with_(ctx, 'wide', { heading: '', text: '' }),
                with_(ctx, 'text', { heading: 'The details', body: 'Explain the full story: who, what, where and why.' }),
                with_(ctx, 'text', { heading: 'What it means for you', body: 'Tell readers how this affects them and what to do next.' }),
            ],
        },
    ],
};

const esc = (value) =>
    String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

const paragraphs = (text) =>
    String(text ?? '')
        .split(/\n\s*\n/)
        .map((part) => part.trim())
        .filter(Boolean)
        .map((part) => `<p>${part.replace(/\n/g, '<br />')}</p>`)
        .join('\n');

const PLACEHOLDER_IMG =
    'data:image/svg+xml,' +
    encodeURIComponent(
        '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="1000" viewBox="0 0 800 1000"><rect width="800" height="1000" fill="#e9e7e3"/><g fill="none" stroke="#a8a49d" stroke-width="14" stroke-linecap="round" stroke-linejoin="round" transform="translate(320 420)"><rect x="0" y="0" width="160" height="130" rx="18"/><circle cx="52" cy="46" r="16"/><path d="M0 110l50-46 40 34 30-24 40 36"/></g><text x="400" y="640" text-anchor="middle" font-family="Arial, sans-serif" font-size="34" fill="#8a867f">Add an image</text></svg>',
    );

export const MAX_ZOOM = 3;

const between = (value, min, max, fallback, digits) => {
    const n = value === '' || value === null || value === undefined ? NaN : Number(value);

    return Number.isFinite(n) ? Number(Math.min(max, Math.max(min, n)).toFixed(digits)) : fallback;
};

/**
 * Inline style for the part of a cropped photo the editor chose: x and y in percent, zoom from 1 to 3.
 * The clip keeps a zoomed photo inside its own frame, so no extra wrapper element is needed.
 */
export function cropStyle(image) {
    const zoom = between(image?.zoom, 1, MAX_ZOOM, 1, 2);
    const placed = [image?.x, image?.y].some((v) => v !== undefined && v !== null && v !== '');
    if (!placed && zoom === 1) return '';

    const x = between(image.x, 0, 100, 50, 1);
    const y = between(image.y, 0, 100, 50, 1);
    if (zoom === 1) return `object-position:${x}% ${y}%`;

    const inset = (side) => `${Number((side * (1 - 1 / zoom)).toFixed(3))}%`;

    return [
        `object-position:${x}% ${y}%`,
        `transform:scale(${zoom})`,
        `transform-origin:${x}% ${y}%`,
        `clip-path:inset(${inset(y)} ${inset(100 - x)} ${inset(100 - y)} ${inset(x)} round calc(var(--ps-crop-radius, 0px) / ${zoom}))`,
    ].join(';');
}

const img = (image, opts) => {
    const src = image?.src || (opts.preview ? PLACEHOLDER_IMG : '');
    if (!src) return '';
    const style = image?.src ? cropStyle(image) : '';

    return `<img src="${esc(src)}" alt="${esc(image?.alt ?? '')}"${style ? ` style="${style}"` : ''} />`;
};

const optional = (tag, text, cls = '') =>
    String(text ?? '').trim() ? `<${tag}${cls ? ` class="${cls}"` : ''}>${esc(String(text).trim())}</${tag}>` : '';

const optionalHtml = (tag, html, cls = '') =>
    String(html ?? '').trim() ? `<${tag}${cls ? ` class="${cls}"` : ''}>${String(html).trim().replace(/\n+/g, '<br />')}</${tag}>` : '';

const listHtml = (style, items) => {
    const rows = (items ?? []).filter((item) => item.strong.trim() || item.text.trim());
    if (style === 'none' || !rows.length) return '';
    const tag = style === 'steps' ? 'ol' : 'ul';
    const lis = rows
        .map(
            (item) =>
                `<li>${item.strong.trim() ? `<strong>${esc(item.strong.trim())}</strong> ` : ''}${item.text.trim().replace(/\n+/g, '<br />')}</li>`,
        )
        .join('\n');

    return `<${tag} class="ps-${style}">\n${lis}\n</${tag}>`;
};

const cols = (count) => `ps-grid ps-cols-${Math.min(4, Math.max(2, count))}`;

/** Editor preview only: tags each card with its place in block.items so it can be dragged on the canvas. Never saved. */
const mark = (opts, i) => (opts?.preview ? ` data-ps-i="${i}"` : '');

const memberLink = (url, name) => {
    const href = String(url ?? '').trim();
    if (!href) return '';
    const label = /linkedin\.com/i.test(href) ? 'LinkedIn' : /^mailto:/i.test(href) ? 'Email' : 'Profile';

    return `<p class="ps-member-links"><a class="ps-member-link" href="${esc(href)}" target="_blank" rel="noopener" aria-label="${esc(`${name || 'Team member'} on ${label}`)}">${label}</a></p>`;
};

const isCustomLayout = (layout) =>
    !!layout && (['desktop', 'tablet', 'mobile'].some((key) => (layout[key] ?? 'auto') !== 'auto') || !!layout.swipeDesktop || !!layout.swipeMobile);

function gridClasses(block, count, legacy) {
    const layout = block.layout;
    if (!isCustomLayout(layout)) return legacy;

    const pick = (key, fallback) => {
        const value = layout[key];
        const n = value === 'auto' || !value ? fallback : Number(value);

        return Math.min(LAYOUT_LIMITS[key], Math.max(1, Number.isFinite(n) ? n : fallback));
    };
    const auto = LAYOUT_AUTO[block.type] ?? { desktop: 4, tablet: 2, mobile: 1 };
    const desktop = pick('desktop', Math.min(auto.desktop, Math.max(1, count)));
    const tablet = pick('tablet', Math.min(auto.tablet, desktop));
    const mobile = pick('mobile', Math.min(auto.mobile, desktop));

    return [
        legacy.split(' ')[0],
        'ps-layout',
        `ps-d-${desktop}`,
        `ps-t-${tablet}`,
        `ps-m-${mobile}`,
        (layout.desktop ?? 'auto') === 'auto' ? 'ps-auto-d' : '',
        (layout.tablet ?? 'auto') === 'auto' ? 'ps-auto-t' : '',
        (layout.mobile ?? 'auto') === 'auto' ? 'ps-auto-m' : '',
        layout.swipeDesktop ? 'ps-swipe-d' : '',
        layout.swipeMobile ? 'ps-swipe-m' : '',
    ]
        .filter(Boolean)
        .join(' ');
}

function layoutFrom(grid) {
    if (!grid?.classList.contains('ps-layout')) return defaultLayout();
    const read = (short) => {
        if (grid.classList.contains(`ps-auto-${short}`)) return 'auto';
        const found = Array.from(grid.classList).find((cls) => cls.startsWith(`ps-${short}-`));

        return found ? found.slice(`ps-${short}-`.length) : 'auto';
    };

    return {
        desktop: read('d'),
        tablet: read('t'),
        mobile: read('m'),
        swipeDesktop: grid.classList.contains('ps-swipe-d'),
        swipeMobile: grid.classList.contains('ps-swipe-m'),
    };
}

const linkHtml = (link, cls) => (link?.label?.trim() ? `<a class="${cls}" href="${esc(link.url.trim() || '#')}">${esc(link.label.trim())}</a>` : '');

const join = (parts) => parts.filter(Boolean).join('\n');

function styleAttrs(block) {
    const style = block.style ?? {};
    const options = STYLE_OPTIONS[block.type];
    const defaults = STYLE_DEFAULTS[block.type];
    const classes = [];
    const css = [];

    if (options.includes('align') && style.align && style.align !== defaults.align) classes.push(`ps-align-${style.align}`);
    if (options.includes('width') && style.width && style.width !== defaults.width) classes.push(`ps-w-${style.width}`);
    if (options.includes('size') && style.size && style.size !== defaults.size) classes.push(`ps-size-${style.size}`);
    if (options.includes('space') && style.space && style.space !== defaults.space) classes.push(`ps-space-${style.space}`);
    if (options.includes('bg') && style.bg) {
        classes.push('ps-has-bg');
        if (style.light) classes.push('ps-light');
        css.push(`background-color:${style.bg}`);
    }

    return { classes, css };
}

function decorate(html, block) {
    const { classes, css } = styleAttrs(block);
    if (!classes.length && !css.length) return html;

    return html.replace(/^<div class="([^"]*)"(?: style="([^"]*)")?/, (_m, cls, existing) => {
        const style = [existing?.replace(/;$/, ''), ...css].filter(Boolean).join(';');

        return `<div class="${[cls, ...classes].join(' ')}"${style ? ` style="${esc(style)};"` : ''}`;
    });
}

export const RATIOS = { '16x9': '16:9', '4x3': '4:3', '1x1': '1:1', '9x16': '9:16' };

const ratioClass = (ratio) => `ps-ratio-${RATIOS[ratio] ? ratio : '16x9'}`;
const ratioFrom = (el) => Object.keys(RATIOS).find((ratio) => el?.classList.contains(`ps-ratio-${ratio}`)) ?? '16x9';

const PLAY_ICON =
    '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5.8a1 1 0 0 1 1.52-.85l10.1 6.2a1 1 0 0 1 0 1.7l-10.1 6.2A1 1 0 0 1 8 18.2V5.8Z"/></svg>';

const sectionHead = (block, introClass) =>
    join([optional('p', block.eyebrow, 'ps-eyebrow'), optional('h2', block.heading, 'ps-heading'), optionalHtml('p', block.intro, introClass)]);

function logoItem(item, hidden, attrs = '') {
    const name = String(item.name ?? '').trim();
    const src = String(item.image?.src ?? '').trim();
    const inner = src ? `<img src="${esc(src)}" alt="${esc(item.image?.alt || name)}" />` : `<span class="ps-logo-name">${esc(name)}</span>`;
    const link = String(item.url ?? '').trim();
    const body = link ? `<a href="${esc(link)}" target="_blank" rel="noopener"${hidden ? ' tabindex="-1"' : ''}>${inner}</a>` : inner;

    return `<div class="ps-logo"${src && name ? ` data-name="${esc(name)}"` : ''}${attrs}>${body}</div>`;
}

function galleryPreview(block, opts) {
    const gallery = (opts.galleries ?? []).find((item) => String(item.id) === String(block.galleryId));
    const limit = Number(block.limit) || 0;
    const items = gallery ? (limit ? gallery.items.slice(0, limit) : gallery.items) : [];
    const shown = items.length
        ? items
        : [1, 2, 3].map(() => ({ thumb: PLACEHOLDER_IMG, title: gallery ? 'This gallery has no photos yet' : 'Choose a gallery', type: 'image' }));

    return shown
        .map((item) =>
            join([
                `<figure class="ps-gallery-item">`,
                `<span class="ps-gallery-open"><img src="${esc(item.thumb || PLACEHOLDER_IMG)}" alt="" />${item.type === 'image' ? '' : `<span class="ps-gallery-play">${PLAY_ICON}</span>`}</span>`,
                block.captions && (item.caption || item.title)
                    ? `<figcaption class="ps-gallery-caption">${esc(item.caption || item.title)}</figcaption>`
                    : '',
                `</figure>`,
            ]),
        )
        .join('\n');
}

const cleanNumber = (value) => (String(value ?? '').trim() === '' || !Number.isFinite(Number(value)) ? '' : String(Number(value)));

export function formDefinition(block) {
    const fields = (block.items ?? [])
        .filter((field) => String(field.label ?? '').trim())
        .map((field) => ({
            name: /^f_[a-z0-9]+$/i.test(field.name ?? '') ? field.name : `f_${uid()}`,
            label: String(field.label).trim(),
            type: FIELD_TYPES[field.type] ? field.type : 'text',
            role: FIELD_ROLES[field.role] ? field.role : 'other',
            required: !!field.required,
            placeholder: String(field.placeholder ?? '').trim(),
            help: String(field.help ?? '').trim(),
            options: ['select', 'radio', 'checkboxes'].includes(field.type)
                ? String(field.options ?? '')
                      .split('\n')
                      .map((option) => option.trim())
                      .filter(Boolean)
                : [],
            width: field.width === 'half' ? 'half' : 'full',
            min: cleanNumber(field.min),
            max: cleanNumber(field.max),
        }));

    return {
        title: String(block.title ?? '').trim() || 'Website form',
        submit: String(block.submit ?? '').trim() || 'Send',
        success: String(block.success ?? '').trim() || 'Thank you! Your message has been sent.',
        thanks: !!block.thanks,
        fields,
    };
}

function formPreview(def) {
    const fields = def.fields
        .map((field) => {
            const star = field.required ? ' <span class="ps-form-req">*</span>' : '';
            const label = `<span class="ps-form-label">${esc(field.label)}${star}</span>`;
            let control;
            if (field.type === 'textarea') control = `<span class="ps-form-control ps-form-control--area">${esc(field.placeholder)}</span>`;
            else if (field.type === 'checkbox')
                return `<div class="ps-form-field ps-form-field--full"><span class="ps-form-check"><span class="ps-form-box"></span>${esc(field.label)}${star}</span></div>`;
            else if (['radio', 'checkboxes'].includes(field.type))
                control = field.options
                    .map(
                        (option) =>
                            `<span class="ps-form-check"><span class="ps-form-box${field.type === 'radio' ? ' ps-form-box--round' : ''}"></span>${esc(option)}</span>`,
                    )
                    .join('');
            else if (field.type === 'select') control = `<span class="ps-form-control">${esc(field.options[0] ?? 'Choose…')}</span>`;
            else control = `<span class="ps-form-control">${esc(field.placeholder)}</span>`;

            return `<div class="ps-form-field ps-form-field--${field.width === 'half' ? 'half' : 'full'}">${label}${control}${field.help ? `<span class="ps-form-help">${esc(field.help)}</span>` : ''}</div>`;
        })
        .join('');

    return `<div class="ps-form-grid">${fields}</div><p class="ps-form-actions"><span class="ps-btn">${esc(def.submit)}</span></p>`;
}

const CONTACT_ICONS = {
    Email: '<rect x="3" y="5" width="18" height="14" rx="2.5" /><path d="m3.5 7 8.5 6 8.5-6" />',
    Phone: '<path d="M5 4.5h3.2l1.6 4-2 1.3a10.5 10.5 0 0 0 6.4 6.4l1.3-2 4 1.6V19a1.5 1.5 0 0 1-1.6 1.5A15.5 15.5 0 0 1 3.5 6.1 1.5 1.5 0 0 1 5 4.5Z" />',
    Address: '<path d="M12 21s-6.5-5.6-6.5-11a6.5 6.5 0 0 1 13 0c0 5.4-6.5 11-6.5 11Z" /><circle cx="12" cy="10" r="2.4" />',
};

// Builder preview with the real values from Settings, so people see the finished block.
function contactPreview(show, contact) {
    const rows = [];
    const card = (kind, label, value, missing = false) =>
        `<li><div class="ps-contact-item"${missing ? ' style="border-style:dashed"' : ''}><span class="ps-contact-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round">${CONTACT_ICONS[kind]}</svg></span><span class="ps-contact-text"><span class="ps-contact-label">${esc(label)}</span><span class="ps-contact-value"${missing ? ' style="font-weight:500;color:var(--ps-muted)"' : ''}>${esc(value)}</span></span></div></li>`;

    if (show.includes('email')) {
        contact.emails?.length
            ? contact.emails.forEach((email) => rows.push(card('Email', 'Email', email)))
            : rows.push(card('Email', 'Email', 'Add an email in Settings → Business profile', true));
    }
    if (show.includes('phone')) {
        contact.phones?.length
            ? contact.phones.forEach((phone) => rows.push(card('Phone', 'Phone', phone)))
            : rows.push(card('Phone', 'Phone', 'Add a phone number in Settings → Business profile', true));
    }
    if (show.includes('address')) {
        contact.addressList?.length
            ? contact.addressList.forEach((address) => rows.push(card('Address', address.label || 'Address', address.text)))
            : contact.addresses?.length
              ? contact.addresses.forEach((address) => rows.push(card('Address', 'Address', address)))
              : rows.push(card('Address', 'Address', 'Add an address in Settings → Business profile', true));
    }

    const social =
        show.includes('social') && contact.socials?.length
            ? `<p class="ps-contact-social">${contact.socials.map((item) => `<span class="ps-contact-chip">${esc(item)}</span>`).join('')}</p>`
            : '';
    const details = rows.length || social ? `<div class="ps-contact-details"><ul class="ps-contact-grid">${rows.join('')}</ul>${social}</div>` : '';

    let map = '';
    if (show.includes('map')) {
        map = contact.map
            ? `<figure class="ps-contact-map"><iframe src="${esc(contact.map)}" title="Map" loading="lazy" tabindex="-1"></iframe></figure>`
            : '<figure class="ps-contact-map ps-contact-map-empty">Add a Google Maps embed to an address in Settings → Business profile to show a map here.</figure>';
    }

    return `<div class="ps-contact-layout${map && details ? ' ps-contact-layout--map' : ''}">${details}${map}</div>`;
}

export const TABLE_DESIGNS = { clean: 'Clean', striped: 'Striped', bordered: 'Bordered', compare: 'Compare', dark: 'Dark head' };

const MARKS = { '+': ['yes', 'Yes'], x: ['no', 'No'], '✓': ['yes', 'Yes'], '✗': ['no', 'No'], '~': ['part', 'Partly'] };

function tableCell(value) {
    const raw = String(value ?? '').trim();
    const match = raw.match(/^(\+|✓|✗|~|x(?=\s|$))\s*([\s\S]*)$/i);
    const text = (match ? match[2] : raw).replace(/\n+/g, '\n');
    const body = esc(text).replace(/\n/g, '<br />');
    if (!match) return body;

    const [kind, label] = MARKS[match[1].toLowerCase()] ?? MARKS[match[1]];

    return `<span class="ps-mark ps-mark--${kind}" role="img" aria-label="${label}"></span>${body ? ` <span>${body}</span>` : ''}`;
}

function tableCellText(cell) {
    const mark = cell.querySelector(':scope > .ps-mark');
    const clone = cell.cloneNode(true);
    clone.querySelector(':scope > .ps-mark')?.remove();
    const rest = text(clone);
    if (!mark) return rest;
    const symbol = mark.classList.contains('ps-mark--yes') ? '+' : mark.classList.contains('ps-mark--no') ? 'x' : '~';

    return rest ? `${symbol} ${rest}` : symbol;
}

function pricingAmount(plan, suffix, period) {
    const amount = String(plan[`price${suffix}`] ?? '').trim();
    if (!amount) return '';
    const per = String(plan[`period${suffix}`] ?? '').trim();

    return join([
        `<div class="ps-plan-pricing"${period ? ` data-billing-for="${period}"` : ''}>`,
        optional('p', plan[`oldPrice${suffix}`], 'ps-plan-old'),
        `<p class="ps-plan-price"><span class="ps-price-amount">${esc(amount)}</span>${per ? `<span class="ps-price-period">${esc(per)}</span>` : ''}</p>`,
        optional('p', plan[`save${suffix}`], 'ps-plan-save'),
        `</div>`,
    ]);
}

function renderInner(block, opts) {
    switch (block.type) {
        case 'intro':
            return join([
                `<div class="ps-intro">`,
                optional('p', block.eyebrow, 'ps-eyebrow'),
                optional('h2', block.heading),
                optionalHtml('p', block.lead, 'ps-lead'),
                `</div>`,
            ]);

        case 'banner': {
            const style = [`background-color:${block.background || '#f4f3f1'}`, block.light ? 'color:#ffffff' : ''].filter(Boolean).join(';');
            const media = img(block.image, opts);

            return join([
                `<div class="ps-banner${block.reverse ? ' ps-banner--reverse' : ''}" style="${esc(style)};">`,
                media ? `<div class="ps-media">${media}</div>` : '',
                `<div class="ps-copy">`,
                optional('p', block.eyebrow, 'ps-eyebrow'),
                optional('h2', block.heading),
                paragraphs(block.text),
                listHtml(block.listStyle, block.items),
                `</div>`,
                `</div>`,
            ]);
        }

        case 'features': {
            const items = block.items
                .map((item, i) =>
                    join([
                        `<div class="ps-feature"${mark(opts, i)}>`,
                        img(item.image, { preview: false }),
                        optional('p', item.title, 'ps-feature-title'),
                        paragraphs(item.text),
                        `</div>`,
                    ]),
                )
                .join('\n');

            return join([
                `<div class="ps-features">`,
                optional('h2', block.heading, 'ps-heading'),
                `<div class="${gridClasses(block, block.items.length, cols(block.items.length))}">`,
                items,
                `</div>`,
                `</div>`,
            ]);
        }

        case 'team': {
            const members = (block.items ?? [])
                .map((member, i) => {
                    const name = String(member.name ?? '').trim();
                    const photo = img({ ...member.image, alt: member.image?.alt || name }, opts);
                    const bio = paragraphs(member.bio);

                    return join([
                        `<div class="ps-member"${mark(opts, i)}>`,
                        photo ? `<div class="ps-member-photo">${photo}</div>` : '',
                        optional('h3', member.name, 'ps-member-name'),
                        optional('p', member.role, 'ps-member-role'),
                        bio ? `<div class="ps-member-bio">\n${bio}\n</div>` : '',
                        memberLink(member.url, name),
                        `</div>`,
                    ]);
                })
                .join('\n');

            return join([
                `<div class="ps-team">`,
                sectionHead(block, 'ps-team-intro'),
                members ? `<div class="${gridClasses(block, (block.items ?? []).length, `ps-grid ps-cols-${Math.min(4, Math.max(2, (block.items ?? []).length))} ps-team-grid`)}">\n${members}\n</div>` : '',
                `</div>`,
            ]);
        }

        case 'tiles': {
            const items = block.items
                .map((item, i) => join([`<div class="ps-tile"${mark(opts, i)}>`, img(item.image, opts), optional('p', item.caption, 'ps-caption'), `</div>`]))
                .join('\n');

            return join([
                `<div class="ps-tiles">`,
                optional('h2', block.heading, 'ps-heading'),
                `<div class="${gridClasses(block, block.items.length, cols(block.items.length))}">`,
                items,
                `</div>`,
                `</div>`,
            ]);
        }

        case 'wide': {
            const copy =
                block.heading.trim() || block.text.trim()
                    ? join([`<div class="ps-wide-copy">`, optional('h2', block.heading), paragraphs(block.text), `</div>`])
                    : '';

            return join([`<div class="ps-wide">`, img(block.image, opts), copy, `</div>`]);
        }

        case 'text':
            return join([
                `<div class="ps-text">`,
                optional('p', block.eyebrow, 'ps-eyebrow'),
                optional('h2', block.heading),
                paragraphs(block.body),
                `</div>`,
            ]);

        case 'quote':
            return join([`<div class="ps-quote">`, optional('p', block.text, 'ps-quote-text'), optional('p', block.by, 'ps-quote-by'), `</div>`]);

        case 'note': {
            const label = block.label.trim() ? `<strong>${esc(block.label.trim().replace(/:$/, ''))}:</strong> ` : '';

            return `<div class="ps-note">\n<p>${label}${block.text.trim().replace(/\n+/g, '<br />')}</p>\n</div>`;
        }

        case 'rich':
            return `<div class="ps-rich">\n${block.html.trim()}\n</div>`;

        case 'cta': {
            const actions = [linkHtml(block.primary, 'ps-btn'), linkHtml(block.secondary, 'ps-btn ps-btn--outline')].filter(Boolean).join('');

            return join([
                `<div class="ps-cta${block.light ? ' ps-light' : ''}" style="background-color:${esc(block.background || '#f4f3f1')};">`,
                optional('p', block.eyebrow, 'ps-eyebrow'),
                optional('h2', block.heading),
                paragraphs(block.text),
                actions ? `<p class="ps-actions">${actions}</p>` : '',
                `</div>`,
            ]);
        }

        case 'pricing': {
            const toggle = !!block.toggle;
            const plans = (block.items ?? [])
                .map((plan, i) => {
                    const features = String(plan.features ?? '')
                        .split('\n')
                        .map((line) => line.trim())
                        .filter(Boolean)
                        .map((line) => (line.startsWith('-') ? `<li class="ps-off">${esc(line.slice(1).trim())}</li>` : `<li>${esc(line)}</li>`))
                        .join('\n');
                    const action = linkHtml(plan.button, plan.featured ? 'ps-btn' : 'ps-btn ps-btn--outline');

                    return join([
                        `<div class="ps-plan${plan.featured ? ' ps-plan--featured' : ''}"${mark(opts, i)}>`,
                        optional('p', plan.badge, 'ps-plan-badge'),
                        optional('h3', plan.name, 'ps-plan-name'),
                        optional('p', plan.text, 'ps-plan-desc'),
                        pricingAmount(plan, '', toggle ? 'a' : ''),
                        toggle ? pricingAmount(plan, '2', 'b') : '',
                        action ? `<p class="ps-plan-action">${action}</p>` : '',
                        features ? `<ul class="ps-plan-features">\n${features}\n</ul>` : '',
                        `</div>`,
                    ]);
                })
                .join('\n');
            const save = String(block.saveB ?? '').trim();
            const billing = toggle
                ? join([
                      `<div class="ps-billing" role="group" aria-label="Billing period">`,
                      `<button type="button" class="ps-billing-opt" data-billing-opt="a" aria-pressed="true">${esc(block.labelA || 'Monthly')}</button>`,
                      `<button type="button" class="ps-billing-opt" data-billing-opt="b" aria-pressed="false">${esc(block.labelB || 'Yearly')}${save ? ` <span class="ps-billing-save">${esc(save)}</span>` : ''}</button>`,
                      `</div>`,
                  ])
                : '';

            return join([
                `<div class="ps-pricing"${toggle ? ' data-billing="a"' : ''}>`,
                optional('p', block.eyebrow, 'ps-eyebrow'),
                optional('h2', block.heading, 'ps-heading'),
                optionalHtml('p', block.intro, 'ps-pricing-intro'),
                billing,
                plans
                    ? `<div class="${gridClasses(block, (block.items ?? []).length, `ps-plans ps-cols-${Math.min(4, Math.max(1, (block.items ?? []).length))}`)}">\n${plans}\n</div>`
                    : '',
                optional('p', block.note, 'ps-pricing-note'),
                `</div>`,
            ]);
        }

        case 'form': {
            const def = formDefinition(block);
            const key = /^[a-z0-9]+$/i.test(block.formKey ?? '') ? block.formKey : 'form';
            const mount = `<div class="ps-form-mount" data-form-key="${key}" data-form-def="${esc(JSON.stringify(def))}">`;

            return join([
                `<div class="ps-form${block.card ? ' ps-form--card' : ''}">`,
                sectionHead(block, 'ps-form-intro'),
                opts.preview ? `${mount}\n${formPreview(def)}\n</div>` : `${mount}</div>`,
                `</div>`,
            ]);
        }

        case 'contactinfo': {
            const show = Object.entries(block.show ?? {})
                .filter(([, on]) => on)
                .map(([part]) => part)
                .filter((part) => ['email', 'phone', 'address', 'social', 'map'].includes(part));
            const design = block.design === 'inline' ? 'inline' : 'cards';
            const mount = `<div class="ps-contactinfo-mount" data-show="${show.join(',')}">`;

            return join([
                `<div class="ps-contactinfo ps-contactinfo--${design}">`,
                sectionHead(block, 'ps-contactinfo-intro'),
                opts.preview ? `${mount}\n${contactPreview(show, opts.contact ?? {})}\n</div>` : `${mount}</div>`,
                `</div>`,
            ]);
        }

        case 'announce': {
            const style = [`background-color:${block.background || '#1e40af'}`, block.light ? 'color:#ffffff' : ''].filter(Boolean).join(';');
            const link = block.link?.label?.trim()
                ? `<a class="ps-announce-link" href="${esc(block.link.url?.trim() || '#')}">${esc(block.link.label.trim())}</a>`
                : '';

            return join([
                `<div class="ps-announce${block.light ? ' ps-light' : ''}" style="${esc(style)};">`,
                `<p class="ps-announce-text">${optional('span', block.badge, 'ps-announce-badge')}${block.text?.trim() ? `<span class="ps-announce-msg">${esc(block.text.trim())}</span>` : ''}${link}</p>`,
                `</div>`,
            ]);
        }

        case 'video': {
            const info = parseVideo(block.url);
            const autoplay = info?.kind === 'file' && !!block.autoplay;
            const cover = img(block.image, { preview: false });
            const auto =
                !cover && info?.kind === 'youtube'
                    ? `<img class="ps-video-auto" src="https://i.ytimg.com/vi/${info.id}/hqdefault.jpg" alt="" />`
                    : '';
            const title = String(block.heading ?? '').trim() || 'video';
            const data = info
                ? ` data-video-url="${esc(block.url.trim())}" data-video-kind="${info.kind}"${info.id ? ` data-video-id="${esc(info.id)}"` : ''}${info.src ? ` data-video-src="${esc(info.src)}"` : ''}`
                : '';
            const inside = autoplay
                ? `<video class="ps-video-file" src="${esc(info.src)}" autoplay muted loop playsinline></video>`
                : join([
                      cover ? cover.replace('<img ', '<img class="ps-video-cover" ') : auto,
                      info ? `<button type="button" class="ps-video-play" aria-label="Play ${esc(title)}">${PLAY_ICON}</button>` : '',
                      !info && opts.preview ? `<p class="ps-video-empty">Paste a YouTube, Vimeo or .mp4 link in the panel on the right.</p>` : '',
                  ]);

            return join([
                `<div class="ps-video">`,
                sectionHead(block, 'ps-video-intro'),
                `<div class="ps-video-frame ${ratioClass(block.ratio)}${autoplay ? ' ps-video--autoplay' : ''}"${data}>`,
                inside,
                `</div>`,
                optional('p', block.caption, 'ps-video-caption'),
                `</div>`,
            ]);
        }

        case 'logos': {
            const items = block.items ?? [];
            const marquee = block.display === 'marquee';
            const list = (hidden) => items.map((item, i) => logoItem(item, hidden, hidden ? '' : mark(opts, i))).join('\n');
            const classes = [
                'ps-logos',
                `ps-logos--${marquee ? 'marquee' : 'grid'}`,
                block.grey ? 'ps-logos--grey' : '',
                block.boxed ? 'ps-logos--boxed' : '',
                `ps-logos--${['sm', 'md', 'lg'].includes(block.size) ? block.size : 'md'}`,
            ];

            return join([
                `<div class="${classes.filter(Boolean).join(' ')}">`,
                optional('h2', block.heading, 'ps-heading'),
                marquee
                    ? join([
                          `<div class="ps-logo-marquee">`,
                          `<div class="ps-logo-track">\n${list(false)}\n</div>`,
                          `<div class="ps-logo-track" aria-hidden="true">\n${list(true)}\n</div>`,
                          `</div>`,
                      ])
                    : `<div class="${gridClasses(block, items.length, 'ps-logo-grid')}">\n${list(false)}\n</div>`,
                `</div>`,
            ]);
        }

        case 'beforeafter': {
            const start = Math.min(100, Math.max(0, Number(block.start) || 50));
            const before = img(block.before, opts);
            const after = img(block.after, opts);

            return join([
                `<div class="ps-ba">`,
                sectionHead(block, 'ps-ba-intro'),
                `<div class="ps-ba-frame ${ratioClass(block.ratio)}" style="--pos:${start}%">`,
                after ? after.replace('<img ', '<img class="ps-ba-after" ') : '',
                before ? `<div class="ps-ba-before">${before}</div>` : '',
                optional('span', block.beforeLabel, 'ps-ba-label ps-ba-label--before'),
                optional('span', block.afterLabel, 'ps-ba-label ps-ba-label--after'),
                `<span class="ps-ba-handle" aria-hidden="true"></span>`,
                `<input type="range" class="ps-ba-range" min="0" max="100" value="${start}" aria-label="${esc(`Compare ${String(block.beforeLabel || 'before').toLowerCase()} and ${String(block.afterLabel || 'after').toLowerCase()}`)}" />`,
                `</div>`,
                optional('p', block.caption, 'ps-ba-caption'),
                `</div>`,
            ]);
        }

        case 'gallery': {
            const id = /^\d+$/.test(String(block.galleryId ?? '')) ? String(block.galleryId) : '';
            const limit = Math.max(0, Math.floor(Number(block.limit) || 0));
            const gallery = (opts.galleries ?? []).find((item) => String(item.id) === id);
            const count = gallery ? (limit ? Math.min(limit, gallery.items.length) : gallery.items.length) : 3;
            const grid = gridClasses(block, Math.max(1, count), 'ps-gallery-grid');
            const attrs = `data-gallery-items="${id}" data-limit="${limit}" data-captions="${block.captions ? 1 : 0}" data-lightbox="${block.lightbox ? 1 : 0}"`;

            return join([
                `<div class="ps-gallery">`,
                sectionHead(block, 'ps-gallery-intro'),
                opts.preview ? `<div class="${grid}" ${attrs}>\n${galleryPreview(block, opts)}\n</div>` : `<div class="${grid}" ${attrs}></div>`,
                `</div>`,
            ]);
        }

        case 'table': {
            const columns = block.columns ?? [];
            if (!columns.length) return '';
            const design = TABLE_DESIGNS[block.design] ? block.design : 'clean';
            const classes = [
                'ps-table',
                `ps-table--${design}`,
                block.mobile === 'stack' ? 'ps-table--stack' : '',
                block.sticky ? 'ps-table--sticky' : '',
                block.rowHeads ? 'ps-table--row-heads' : '',
            ].filter(Boolean);
            const cellClass = (column) => {
                const names = [column.key === block.highlight ? 'ps-hl' : '', column.center ? 'ps-c' : ''].filter(Boolean).join(' ');

                return names ? ` class="${names}"` : '';
            };
            const head = columns.map((column) => `<th scope="col"${cellClass(column)}>${esc(column.label)}</th>`).join('');
            const rows = (block.items ?? [])
                .map((row, i) => ({ row, i }))
                .filter(({ row }) => columns.some((column) => String(row.cells?.[column.key] ?? '').trim()))
                .map(({ row, i }) => {
                    const cells = columns
                        .map((column, i) => {
                            const tag = i === 0 && block.rowHeads ? 'th' : 'td';
                            const scope = tag === 'th' ? ' scope="row"' : '';

                            return `<${tag}${scope}${cellClass(column)} data-label="${esc(column.label)}">${tableCell(row.cells?.[column.key])}</${tag}>`;
                        })
                        .join('');

                    return `<tr${mark(opts, i)}>${cells}</tr>`;
                })
                .join('\n');
            const label = String(block.heading ?? '').trim() || 'Table';

            return join([
                `<div class="${classes.join(' ')}">`,
                optional('p', block.eyebrow, 'ps-eyebrow'),
                optional('h2', block.heading, 'ps-heading'),
                optionalHtml('p', block.intro, 'ps-table-intro'),
                `<div class="ps-table-scroll" role="region" aria-label="${esc(label)}" tabindex="0">`,
                `<table style="--ps-table-cols:${columns.length}">`,
                `<thead><tr>${head}</tr></thead>`,
                `<tbody>\n${rows}\n</tbody>`,
                `</table>`,
                `</div>`,
                optional('p', block.note, 'ps-table-note'),
                `</div>`,
            ]);
        }

        case 'faq': {
            const items = block.items
                .map((item, i) => ({ item, i }))
                .filter(({ item }) => item.q.trim())
                .map(({ item, i }) =>
                    join([
                        `<div class="ps-faq-item"${mark(opts, i)}>`,
                        optional('p', item.q, 'ps-faq-q'),
                        `<div class="ps-faq-a"><div>`,
                        paragraphs(item.a),
                        `</div></div>`,
                        `</div>`,
                    ]),
                )
                .join('\n');

            return join([
                `<div class="ps-faq">`,
                optional('h2', block.heading, 'ps-heading'),
                optionalHtml('p', block.intro, 'ps-faq-intro'),
                items ? `<div class="ps-faq-list">\n${items}\n</div>` : '',
                `</div>`,
            ]);
        }
    }

    return '';
}

function sectionPreview(block) {
    const def = SECTIONS[block.key];
    const d = block.data ?? {};
    const lines = [d.title, d.line1, d.note, d.label].filter((v) => typeof v === 'string' && v.trim());
    const text = [d.text, d.intro].map((v) => (Array.isArray(v) ? v[0] : v)).find((v) => typeof v === 'string' && v.trim());

    return `<div class="ps-section-card"><span class="ps-section-tag">${esc(def?.label ?? 'Page section')}</span>${
        lines[0] ? `<h2>${esc(lines[0])}</h2>` : ''
    }${text ? `<p>${esc(text)}</p>` : ''}</div>`;
}

export function renderBlock(block, opts = {}) {
    if (block.type === 'section') {
        if (opts.preview) return sectionPreview(block);

        return `<div class="ps-section-mount" data-section="${esc(block.key)}" data-props="${esc(JSON.stringify(block.data ?? {}, (key, value) => (key === '_k' ? undefined : value)))}"></div>`;
    }

    return decorate(renderInner(block, opts), block);
}

export function isEmptyBlock(block) {
    if (block.type === 'section') return !block.key;
    if (block.type === 'gallery' && /^\d+$/.test(String(block.galleryId ?? ''))) return false;
    if (block.type === 'form' && (block.items ?? []).some((field) => String(field.label ?? '').trim())) return false;
    if (block.type === 'contactinfo' && Object.values(block.show ?? {}).some(Boolean)) return false;
    if (block.type === 'video' && parseVideo(block.url)) return false;

    return (
        renderBlock(block)
            .replace(/<img[^>]*>/g, 'IMG')
            .replace(/<[^>]+>/g, '')
            .trim() === ''
    );
}

export function serialize(blocks) {
    const visible = blocks.filter((block) => !isEmptyBlock(block));

    if (visible.length && visible.every((block) => block.type === 'rich' && !styleAttrs(block).classes.length)) {
        return visible.map((block) => block.html.trim()).join('\n\n');
    }

    return visible.map((block) => renderBlock(block)).join('\n\n');
}

const escText = (value) => value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
const INLINE_TAGS = { STRONG: 'strong', B: 'strong', EM: 'em', I: 'em', U: 'u' };

export function cleanInline(html) {
    const doc = new DOMParser().parseFromString(`<body>${html}</body>`, 'text/html');

    const walk = (node) => {
        if (node.nodeType === Node.TEXT_NODE) return escText((node.textContent ?? '').replace(/ /g, ' ').replace(/\s*\n\s*/g, ' '));
        if (node.nodeType !== Node.ELEMENT_NODE) return '';

        const inner = Array.from(node.childNodes).map(walk).join('');

        if (node.tagName === 'BR') return '\n';
        if (/^(P|DIV|LI|H[1-6]|BLOCKQUOTE)$/.test(node.tagName)) return `${inner}\n\n`;
        if (!inner) return '';

        const tag = INLINE_TAGS[node.tagName];
        if (tag) return `<${tag}>${inner}</${tag}>`;

        if (node.tagName === 'A') {
            const href = (node.getAttribute('href') ?? '').trim();

            return /^(https?:|mailto:|tel:|\/|#)/i.test(href) ? `<a href="${esc(href)}">${inner}</a>` : inner;
        }

        return inner;
    };

    return Array.from(doc.body.childNodes)
        .map(walk)
        .join('')
        .replace(/[ \t]+\n/g, '\n')
        .replace(/\n{3,}/g, '\n\n')
        .trim();
}

export const plainText = (html) =>
    String(html ?? '')
        .replace(/<[^>]+>/g, '')
        .replace(/&lt;/g, '<')
        .replace(/&gt;/g, '>')
        .replace(/&amp;/g, '&')
        .replace(/\s+/g, ' ')
        .trim();

const text = (el) => {
    if (!el) return '';
    const clone = el.cloneNode(true);
    clone.querySelectorAll('br').forEach((br) => br.replaceWith('\n'));

    return (clone.textContent ?? '').replace(/[ \t]+\n/g, '\n').trim();
};

/** Pages saved before photos could be dragged into place used a top / middle / bottom class instead. */
const OLD_FOCUS = { top: 0, center: 50, bottom: 100 };

const imageFrom = (node) => {
    const image = { src: node?.getAttribute('src') ?? '', alt: node?.getAttribute('alt') ?? '' };
    const style = node?.getAttribute('style') ?? '';
    const position = style.match(/object-position\s*:\s*([\d.]+)%\s+([\d.]+)%/i);
    const focus = (node?.getAttribute('class') ?? '').match(/ps-focus-(top|center|bottom)/)?.[1];

    if (position) {
        const zoom = Number(style.match(/scale\(([\d.]+)\)/i)?.[1] ?? 1);

        return { ...image, x: Number(position[1]), y: Number(position[2]), zoom };
    }

    return focus ? { ...image, x: 50, y: OLD_FOCUS[focus], zoom: 1 } : image;
};

const imgOf = (el) => imageFrom(el?.querySelector('img'));

const styleValue = (el, prop) => (el.getAttribute('style') ?? '').match(new RegExp(`(?:^|;)\\s*${prop}\\s*:\\s*([^;]+)`, 'i'))?.[1]?.trim() ?? '';

const directChildren = (el, selector) => Array.from(el.children).filter((child) => child.matches(selector));

const inlineOf = (el) => (el ? cleanInline(el.innerHTML) : '');

const leadingBold = (el) => {
    const first = Array.from(el.childNodes).find((node) => node.nodeType === Node.ELEMENT_NODE || node.textContent?.trim());

    return first && first.nodeType === Node.ELEMENT_NODE && /^(STRONG|B)$/.test(first.tagName) ? first : null;
};

const bodyParagraphs = (els) =>
    els
        .map((p) => inlineOf(p))
        .filter(Boolean)
        .join('\n\n');

const listItems = (list) =>
    list
        ? Array.from(list.querySelectorAll(':scope > li')).map((li) => {
              const lead = text(leadingBold(li));
              const clone = li.cloneNode(true);
              leadingBold(clone)?.remove();

              return { strong: lead, text: inlineOf(clone) };
          })
        : [];

const isLight = (colour) => /^(#fff(fff)?|white|rgb\(\s*255\s*,\s*255\s*,\s*255\s*\))$/i.test(colour.replace(/\s*!important/, ''));

const linkFrom = (a) => ({ label: text(a), url: a?.getAttribute('href') ?? '' });

function styleFrom(el) {
    const cls = el.className;
    const match = (re) => cls.match(re)?.[1];
    const style = {};

    const align = match(/\bps-align-(left|center|right)\b/);
    const width = match(/\bps-w-(narrow|wide|full)\b/);
    const size = match(/\bps-size-(sm|md|lg)\b/);
    const space = match(/\bps-space-(tight|normal|roomy|xl)\b/);

    if (align) style.align = align;
    if (width) style.width = width;
    if (size) style.size = size;
    if (space) style.space = space;
    if (el.classList.contains('ps-has-bg')) {
        style.bg = styleValue(el, 'background-color');
        style.light = el.classList.contains('ps-light');
    }

    return style;
}

function parseBlock(el) {
    const has = (cls) => el.classList.contains(cls);
    const id = uid();

    if (has('ps-section-mount')) {
        let data = {};
        try {
            data = JSON.parse(el.getAttribute('data-props') || '{}');
        } catch {}

        return { id, type: 'section', key: el.getAttribute('data-section') || '', data };
    }

    if (has('ps-intro')) {
        return {
            id,
            type: 'intro',
            eyebrow: text(el.querySelector('.ps-eyebrow')),
            heading: text(el.querySelector('h2, h3')),
            lead: inlineOf(el.querySelector('.ps-lead')),
        };
    }

    if (has('ps-banner')) {
        const copy = el.querySelector('.ps-copy') ?? el;
        const list = copy.querySelector('ul, ol');

        return {
            id,
            type: 'banner',
            image: imgOf(el.querySelector('.ps-media')),
            eyebrow: text(copy.querySelector('.ps-eyebrow')),
            heading: text(copy.querySelector('h2, h3')),
            text: bodyParagraphs(directChildren(copy, 'p:not(.ps-eyebrow)')),
            listStyle: list ? (list.tagName === 'OL' ? 'steps' : 'points') : 'none',
            items: listItems(list),
            reverse: has('ps-banner--reverse'),
            background: styleValue(el, 'background-color') || '#f4f3f1',
            light: isLight(styleValue(el, 'color')),
        };
    }

    if (has('ps-features')) {
        return {
            id,
            type: 'features',
            heading: text(el.querySelector('.ps-heading')),
            layout: layoutFrom(el.querySelector('.ps-grid')),
            items: Array.from(el.querySelectorAll('.ps-feature')).map((item) => ({
                title: text(item.querySelector('.ps-feature-title')),
                text: bodyParagraphs(directChildren(item, 'p:not(.ps-feature-title)')),
                image: imgOf(item),
            })),
        };
    }

    if (has('ps-team')) {
        return {
            id,
            type: 'team',
            eyebrow: text(el.querySelector(':scope > .ps-eyebrow')),
            heading: text(el.querySelector(':scope > .ps-heading')),
            intro: inlineOf(el.querySelector(':scope > .ps-team-intro')),
            layout: layoutFrom(el.querySelector('.ps-grid')),
            items: Array.from(el.querySelectorAll('.ps-member')).map((member) => {
                const name = text(member.querySelector('.ps-member-name'));
                const image = imgOf(member);

                // The photo's alt text falls back to the name when saved; keep it empty so it follows name changes.
                return {
                    image: image.alt === name ? { ...image, alt: '' } : image,
                    name,
                    role: text(member.querySelector('.ps-member-role')),
                    bio: bodyParagraphs(Array.from(member.querySelectorAll('.ps-member-bio > p'))),
                    url: member.querySelector('.ps-member-link')?.getAttribute('href') ?? '',
                };
            }),
        };
    }

    if (has('ps-tiles')) {
        return {
            id,
            type: 'tiles',
            heading: text(el.querySelector('.ps-heading')),
            layout: layoutFrom(el.querySelector('.ps-grid')),
            items: Array.from(el.querySelectorAll('.ps-tile')).map((item) => ({
                image: imgOf(item),
                caption: text(item.querySelector('.ps-caption')),
            })),
        };
    }

    if (has('ps-wide')) {
        const copy = el.querySelector('.ps-wide-copy');

        return {
            id,
            type: 'wide',
            image: imgOf(el),
            heading: text(copy?.querySelector('h2, h3')),
            text: copy ? bodyParagraphs(directChildren(copy, 'p')) : '',
        };
    }

    if (has('ps-text')) {
        return {
            id,
            type: 'text',
            eyebrow: text(el.querySelector('.ps-eyebrow')),
            heading: text(el.querySelector('h2, h3')),
            body: bodyParagraphs(directChildren(el, 'p:not(.ps-eyebrow)')),
        };
    }

    if (has('ps-quote')) {
        return { id, type: 'quote', text: text(el.querySelector('.ps-quote-text')), by: text(el.querySelector('.ps-quote-by')) };
    }

    if (has('ps-note')) {
        const p = el.querySelector('p') ?? el;
        const lead = leadingBold(p);
        const isLabel = !!lead && text(lead).endsWith(':');
        const clone = p.cloneNode(true);
        if (isLabel) leadingBold(clone)?.remove();

        return { id, type: 'note', label: isLabel ? text(lead).replace(/:$/, '') : '', text: inlineOf(clone) };
    }

    if (has('ps-cta')) {
        const links = el.querySelectorAll('.ps-actions a');

        return {
            id,
            type: 'cta',
            eyebrow: text(el.querySelector('.ps-eyebrow')),
            heading: text(el.querySelector('h2, h3')),
            text: bodyParagraphs(directChildren(el, 'p:not(.ps-eyebrow):not(.ps-actions)')),
            primary: linkFrom(links[0]),
            secondary: linkFrom(links[1]),
            background: styleValue(el, 'background-color') || '#f4f3f1',
            light: has('ps-light'),
        };
    }

    if (has('ps-faq')) {
        return {
            id,
            type: 'faq',
            heading: text(el.querySelector('.ps-heading')),
            intro: inlineOf(el.querySelector('.ps-faq-intro')),
            items: Array.from(el.querySelectorAll('.ps-faq-item')).map((item) => ({
                q: text(item.querySelector('.ps-faq-q')),
                a: bodyParagraphs(Array.from(item.querySelectorAll('.ps-faq-a p'))),
            })),
        };
    }

    if (has('ps-pricing')) {
        const options = el.querySelectorAll('.ps-billing-opt');
        const labelB = options[1]?.cloneNode(true);
        labelB?.querySelector('.ps-billing-save')?.remove();
        const amount = (box) => ({
            price: text(box?.querySelector('.ps-price-amount')),
            oldPrice: text(box?.querySelector('.ps-plan-old')),
            period: text(box?.querySelector('.ps-price-period')),
            save: text(box?.querySelector('.ps-plan-save')),
        });

        return {
            id,
            type: 'pricing',
            eyebrow: text(el.querySelector(':scope > .ps-eyebrow')),
            heading: text(el.querySelector(':scope > .ps-heading')),
            intro: inlineOf(el.querySelector('.ps-pricing-intro')),
            toggle: options.length > 0,
            labelA: text(options[0]) || 'Monthly',
            labelB: text(labelB) || 'Yearly',
            saveB: text(el.querySelector('.ps-billing-save')),
            note: text(el.querySelector('.ps-pricing-note')),
            layout: layoutFrom(el.querySelector('.ps-plans')),
            items: Array.from(el.querySelectorAll('.ps-plan')).map((plan) => {
                const a = amount(plan.querySelector('.ps-plan-pricing:not([data-billing-for="b"])'));
                const b = amount(plan.querySelector('.ps-plan-pricing[data-billing-for="b"]'));

                return {
                    name: text(plan.querySelector('.ps-plan-name')),
                    badge: text(plan.querySelector('.ps-plan-badge')),
                    text: text(plan.querySelector('.ps-plan-desc')),
                    ...a,
                    price2: b.price,
                    oldPrice2: b.oldPrice,
                    period2: b.period,
                    save2: b.save,
                    features: Array.from(plan.querySelectorAll('.ps-plan-features li'))
                        .map((li) => (li.classList.contains('ps-off') ? `- ${text(li)}` : text(li)))
                        .join('\n'),
                    button: linkFrom(plan.querySelector('.ps-plan-action a')),
                    featured: plan.classList.contains('ps-plan--featured'),
                };
            }),
        };
    }

    if (has('ps-form')) {
        const mount = el.querySelector('.ps-form-mount');
        let def = {};
        try {
            def = JSON.parse(mount?.dataset.formDef ?? '{}');
        } catch {
            def = {};
        }

        return {
            id,
            type: 'form',
            eyebrow: text(el.querySelector(':scope > .ps-eyebrow')),
            heading: text(el.querySelector(':scope > .ps-heading')),
            intro: inlineOf(el.querySelector('.ps-form-intro')),
            formKey: mount?.dataset.formKey || uid(),
            title: def.title ?? 'Website form',
            submit: def.submit ?? 'Send',
            success: def.success ?? '',
            card: has('ps-form--card'),
            thanks: def.thanks !== false,
            items: (def.fields ?? []).map((field) =>
                newField({
                    ...field,
                    options: Array.isArray(field.options) ? field.options.join('\n') : '',
                    min: field.min ?? '',
                    max: field.max ?? '',
                }),
            ),
        };
    }

    if (has('ps-contactinfo')) {
        const show = (el.querySelector('.ps-contactinfo-mount')?.dataset.show ?? '').split(',').filter(Boolean);

        return {
            id,
            type: 'contactinfo',
            heading: text(el.querySelector(':scope > .ps-heading')),
            intro: inlineOf(el.querySelector('.ps-contactinfo-intro')),
            show: Object.fromEntries(['email', 'phone', 'address', 'social', 'map'].map((part) => [part, show.includes(part)])),
            design: has('ps-contactinfo--inline') ? 'inline' : 'cards',
        };
    }

    if (has('ps-announce')) {
        const link = el.querySelector('.ps-announce-link');

        return {
            id,
            type: 'announce',
            badge: text(el.querySelector('.ps-announce-badge')),
            text: text(el.querySelector('.ps-announce-msg')),
            link: { label: text(link), url: link?.getAttribute('href') ?? '' },
            background: styleValue(el, 'background-color') || '#1e40af',
            light: has('ps-light'),
        };
    }

    if (has('ps-video')) {
        const frame = el.querySelector('.ps-video-frame');
        const cover = frame?.querySelector('img.ps-video-cover');

        return {
            id,
            type: 'video',
            eyebrow: text(el.querySelector(':scope > .ps-eyebrow')),
            heading: text(el.querySelector(':scope > .ps-heading')),
            intro: inlineOf(el.querySelector('.ps-video-intro')),
            caption: text(el.querySelector('.ps-video-caption')),
            url: frame?.dataset.videoUrl ?? '',
            image: imageFrom(cover),
            ratio: ratioFrom(frame),
            autoplay: !!frame?.classList.contains('ps-video--autoplay'),
        };
    }

    if (has('ps-logos')) {
        const list = el.querySelector('.ps-logo-grid, .ps-logo-track');
        const size = ['sm', 'md', 'lg'].find((name) => has(`ps-logos--${name}`)) ?? 'md';

        return {
            id,
            type: 'logos',
            heading: text(el.querySelector(':scope > .ps-heading')),
            display: has('ps-logos--marquee') ? 'marquee' : 'grid',
            grey: has('ps-logos--grey'),
            boxed: has('ps-logos--boxed'),
            size,
            layout: layoutFrom(el.querySelector('.ps-logo-grid')),
            items: Array.from(list?.querySelectorAll(':scope > .ps-logo') ?? []).map((logo) => {
                const image = logo.querySelector('img');
                const name = text(logo.querySelector('.ps-logo-name')) || logo.dataset.name || image?.getAttribute('alt') || '';
                const alt = image?.getAttribute('alt') ?? '';

                return {
                    image: { src: image?.getAttribute('src') ?? '', alt: alt === name ? '' : alt },
                    name,
                    url: logo.querySelector('a')?.getAttribute('href') ?? '',
                };
            }),
        };
    }

    if (has('ps-ba')) {
        const frame = el.querySelector('.ps-ba-frame');

        return {
            id,
            type: 'beforeafter',
            eyebrow: text(el.querySelector(':scope > .ps-eyebrow')),
            heading: text(el.querySelector(':scope > .ps-heading')),
            intro: inlineOf(el.querySelector('.ps-ba-intro')),
            caption: text(el.querySelector('.ps-ba-caption')),
            before: imageFrom(frame?.querySelector('.ps-ba-before img')),
            after: imageFrom(frame?.querySelector('img.ps-ba-after')),
            beforeLabel: text(frame?.querySelector('.ps-ba-label--before')),
            afterLabel: text(frame?.querySelector('.ps-ba-label--after')),
            start: Number(frame?.querySelector('.ps-ba-range')?.getAttribute('value') ?? 50),
            ratio: ratioFrom(frame),
        };
    }

    if (has('ps-gallery')) {
        const grid = el.querySelector('[data-gallery-items]');

        return {
            id,
            type: 'gallery',
            eyebrow: text(el.querySelector(':scope > .ps-eyebrow')),
            heading: text(el.querySelector(':scope > .ps-heading')),
            intro: inlineOf(el.querySelector('.ps-gallery-intro')),
            galleryId: grid?.dataset.galleryItems ?? '',
            limit: Number(grid?.dataset.limit ?? 0),
            captions: grid?.dataset.captions !== '0',
            lightbox: grid?.dataset.lightbox !== '0',
            layout: layoutFrom(grid),
        };
    }

    if (has('ps-table')) {
        const heads = Array.from(el.querySelectorAll('thead th'));
        const columns = heads.map((th) => ({ key: uid(), label: text(th), center: th.classList.contains('ps-c') }));
        const highlighted = heads.findIndex((th) => th.classList.contains('ps-hl'));
        const design = Object.keys(TABLE_DESIGNS).find((name) => has(`ps-table--${name}`)) ?? 'clean';

        return {
            id,
            type: 'table',
            eyebrow: text(el.querySelector(':scope > .ps-eyebrow')),
            heading: text(el.querySelector(':scope > .ps-heading')),
            intro: inlineOf(el.querySelector('.ps-table-intro')),
            note: text(el.querySelector('.ps-table-note')),
            design,
            highlight: highlighted >= 0 ? columns[highlighted].key : '',
            rowHeads: has('ps-table--row-heads'),
            sticky: has('ps-table--sticky'),
            mobile: has('ps-table--stack') ? 'stack' : 'scroll',
            columns,
            items: Array.from(el.querySelectorAll('tbody tr')).map((tr) => ({
                cells: Object.fromEntries(Array.from(tr.children).map((cell, i) => [columns[i]?.key ?? uid(), tableCellText(cell)])),
            })),
        };
    }

    if (has('ps-rich')) {
        return { id, type: 'rich', html: el.innerHTML.trim() };
    }

    return null;
}

export function parse(html) {
    if (!String(html ?? '').trim()) return [];

    const doc = new DOMParser().parseFromString(`<body>${html}</body>`, 'text/html');
    const blocks = [];
    let loose = [];

    const flush = () => {
        const joined = loose.join('\n').trim();
        if (joined) blocks.push({ id: uid(), type: 'rich', html: joined });
        loose = [];
    };

    doc.body.childNodes.forEach((node) => {
        if (node.nodeType === Node.ELEMENT_NODE) {
            const block = parseBlock(node);
            if (block) {
                block.style = styleFrom(node);
                flush();
                blocks.push(block);
                return;
            }
            loose.push(node.outerHTML);
        } else if (node.nodeType === Node.TEXT_NODE && node.textContent?.trim()) {
            loose.push(`<p>${esc(node.textContent.trim())}</p>`);
        }
    });

    flush();

    return blocks;
}

export function blockSummary(block) {
    switch (block.type) {
        case 'section':
            return sectionSummary(block);
        case 'announce':
            return block.text || 'Announcement bar';
        case 'form':
            return block.heading || block.title || 'Form';
        case 'quote':
            return plainText(block.text) || 'Quote';
        case 'note':
            return block.label || plainText(block.text) || 'Note';
        case 'cta':
            return block.heading || 'Call to action';
        case 'faq':
            return block.heading || 'FAQ';
        case 'rich':
            return plainText(block.html).slice(0, 60) || 'Rich text';
        default:
            return block.heading || BLOCK_INFO[block.type].name;
    }
}

export const imagesIn = (html) =>
    Array.from(String(html ?? '').matchAll(/<img[^>]+src="([^"]+)"/g), (m) => ({ src: m[1], alt: '' })).filter((i) => !i.src.startsWith('data:'));

export { setupFaqs } from '../shared/faq';
