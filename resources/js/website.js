import Alpine from 'alpinejs';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { setupCarousels } from './shared/carousel';
import { setupFaqs } from './shared/faq';
import { setupMedia } from './shared/media';
import { setupPricing } from './shared/pricing';

gsap.registerPlugin(ScrollTrigger);
window.Alpine = Alpine;

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const $ = (sel, root = document) => root.querySelector(sel);
const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
const cssPx = (name, fallback = 0) => parseFloat(getComputedStyle(document.documentElement).getPropertyValue(name)) || fallback;
const headerHeight = () => cssPx('--header-h', 72);

/** The light / dark switch. The choice is remembered, and the new theme opens out from the button. */
function setupTheme() {
    const root = document.documentElement;
    const buttons = $$('[data-theme-toggle]');
    const label = () => {
        const text = `Switch to ${root.classList.contains('theme-dark') ? 'light' : 'dark'} theme`;
        buttons.forEach((button) => {
            button.setAttribute('aria-label', text);
            button.title = text;
        });
    };
    label();
    new MutationObserver(label).observe(root, { attributeFilter: ['class'] });

    buttons.forEach((button) =>
        button.addEventListener('click', () => {
            const theme = root.classList.contains('theme-dark') ? 'light' : 'dark';
            try {
                localStorage.setItem('site-theme', theme);
            } catch {}
            const apply = () => window.siteTheme.apply(theme);
            if (reducedMotion || !document.startViewTransition) return apply();

            const box = button.getBoundingClientRect();
            const x = box.left + box.width / 2;
            const y = box.top + box.height / 2;
            const radius = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
            document.startViewTransition(apply).ready.then(
                () =>
                    root.animate(
                        { clipPath: [`circle(0 at ${x}px ${y}px)`, `circle(${radius}px at ${x}px ${y}px)`] },
                        { duration: 620, easing: 'cubic-bezier(0.22, 1, 0.36, 1)', pseudoElement: '::view-transition-new(root)' },
                    ),
                () => {},
            );
        }),
    );
}
setupTheme();

let lenis = null;
const reveal = (el) => {
    if (!el) return;
    const box = el.getBoundingClientRect();
    const top = headerHeight() + 16;
    const bottom = window.innerHeight - cssPx('--tabbar-h') - 16;
    if (box.top >= top && box.bottom <= bottom) return;
    if (lenis) lenis.scrollTo(el, { offset: -top, duration: 0.9 });
    else window.scrollTo({ top: box.top + window.scrollY - top, behavior: reducedMotion ? 'auto' : 'smooth' });
};

function setupScroll() {
    if (!reducedMotion) {
        lenis = new Lenis({ lerp: 0.1 });
        lenis.on('scroll', ScrollTrigger.update);
        gsap.ticker.add((t) => lenis.raf(t * 1000));
        gsap.ticker.lagSmoothing(0);
    }

    const go = (target, immediate = false) => {
        const offset = target.id === 'main' ? 0 : -headerHeight() - 16;
        if (lenis) lenis.scrollTo(target, { offset, duration: 1.3, immediate });
        else
            window.scrollTo({
                top: target.getBoundingClientRect().top + window.scrollY + offset,
                behavior: immediate || reducedMotion ? 'auto' : 'smooth',
            });
    };

    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href]');
        if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank') return;
        const url = new URL(a.href, location.href);
        const samePage = url.origin === location.origin && url.pathname.replace(/\/$/, '') === location.pathname.replace(/\/$/, '');
        if (!samePage) return;
        if (!url.hash) {
            e.preventDefault();
            history.replaceState(null, '', location.pathname);
            lenis ? lenis.scrollTo(0, { duration: 1.3 }) : window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }
        const target = document.getElementById(decodeURIComponent(url.hash.slice(1)));
        if (!target) return;
        e.preventDefault();
        if (url.hash !== '#main') history.replaceState(null, '', url.hash);
        go(target);
    });

    const landing =
        (location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)))) ||
        ($('#contact [aria-invalid="true"], #contact [role="status"]') && $('#contact'));
    if (landing) {
        requestAnimationFrame(() => go(landing, true));
        addEventListener('load', () => go(landing, true), { once: true });
    }
}

function setupHeader() {
    const header = $('#siteHeader');
    if (!header) return;
    let run = 0;
    let hidden = false;

    const apply = () => {
        if (window.scrollY < 120 || document.documentElement.classList.contains('menu-open')) {
            hidden = false;
            run = 0;
        }
        header.classList.toggle('is-hidden', hidden);
        header.classList.toggle('is-scrolled', window.scrollY > 4);
    };
    const intent = (d) => {
        if (!d) return;
        if (d > 0) {
            run = run > 0 ? run + d : d;
            if (run > 14) hidden = true;
        } else {
            run = run < 0 ? run + d : d;
            if (run < -6) hidden = false;
        }
        apply();
    };

    let touchY = null;
    addEventListener('wheel', (e) => intent(e.deltaMode ? e.deltaY * 16 : e.deltaY), { passive: true });
    addEventListener('touchstart', (e) => (touchY = e.touches[0].clientY), { passive: true });
    addEventListener(
        'touchmove',
        (e) => {
            if (touchY === null) return;
            const y = e.touches[0].clientY;
            intent(touchY - y);
            touchY = y;
        },
        { passive: true },
    );
    addEventListener('keydown', (e) => {
        if (e.target.closest('input, textarea, select')) return;
        if (['ArrowDown', 'PageDown', 'End', ' '].includes(e.key)) intent(40);
        else if (['ArrowUp', 'PageUp', 'Home'].includes(e.key)) intent(-40);
    });
    header.addEventListener('focusin', () => {
        hidden = false;
        apply();
    });
    addEventListener('scroll', apply, { passive: true });
    apply();
}

function setupDetails() {
    $$('details.faq').forEach((d) => {
        const summary = $('summary', d);
        const body = $('.faq-body', d);
        if (!summary || !body) return;
        summary.addEventListener('click', (e) => {
            if (reducedMotion) return;
            e.preventDefault();
            if (d.open) {
                gsap.to(body, {
                    height: 0,
                    opacity: 0,
                    duration: 0.35,
                    ease: 'power2.inOut',
                    onComplete: () => {
                        d.open = false;
                        gsap.set(body, { clearProps: 'all' });
                        ScrollTrigger.refresh();
                    },
                });
            } else {
                d.open = true;
                gsap.fromTo(
                    body,
                    { height: 0, opacity: 0 },
                    {
                        height: 'auto',
                        opacity: 1,
                        duration: 0.45,
                        ease: 'power2.out',
                        onComplete: () => {
                            gsap.set(body, { clearProps: 'all' });
                            ScrollTrigger.refresh();
                        },
                    },
                );
            }
        });
    });
}

function setupViewer() {
    $$('[data-viewer]').forEach(setupOneViewer);
}

function setupHeroVideo() {
    $$('[data-hero-video]').forEach((root) => {
        const video = $('video', root);
        const button = $('[data-hero-video-play]', root);
        const label = $('.hero-video__label', root);
        const status = $('[data-hero-video-status]', root);
        if (!video || !button || !label || !status) return;

        const setLoading = (loading) => {
            root.classList.toggle('is-loading', loading);
            button.disabled = loading;
            button.setAttribute('aria-label', loading ? 'Loading the Ethaika product video' : 'Play the Ethaika product video');
            label.textContent = loading ? 'Loading video…' : video.ended ? 'Replay the product video' : 'Watch the product video';
        };

        button.addEventListener('click', () => {
            if (video.ended) video.currentTime = 0;
            if (!video.src) {
                video.src = video.dataset.videoSrc;
                video.load();
            }
            video.controls = true;
            setLoading(true);
            status.textContent = 'Loading video…';
            video.play().catch(() => {
                setLoading(false);
                root.classList.remove('is-playing');
                root.classList.add('has-error');
                status.textContent = 'The video could not be played. Check your connection and try again.';
            });
        });

        video.addEventListener('loadeddata', () => video.classList.add('is-ready'));
        video.addEventListener('playing', () => {
            setLoading(false);
            root.classList.remove('has-error');
            root.classList.add('is-playing');
            status.textContent = 'Video playing.';
        });
        video.addEventListener('waiting', () => {
            setLoading(true);
            status.textContent = 'Loading video…';
        });
        video.addEventListener('pause', () => {
            if (video.ended) return;
            setLoading(false);
            root.classList.remove('is-playing');
            status.textContent = 'Video paused.';
        });
        video.addEventListener('ended', () => {
            setLoading(false);
            root.classList.remove('is-playing');
            label.textContent = 'Replay the product video';
            button.setAttribute('aria-label', 'Replay the Ethaika product video');
            status.textContent = 'Video ended.';
        });
        video.addEventListener('error', () => {
            setLoading(false);
            video.classList.remove('is-ready');
            video.controls = false;
            video.removeAttribute('src');
            video.load();
            root.classList.remove('is-playing');
            root.classList.add('has-error');
            status.textContent = 'The video could not be loaded. Check your connection and try again.';
        });
    });
}

function setupOneViewer(root) {
    const tabs = $$('.v-tab', root);
    const panels = $$('.v-panel', root);
    const strip = $('.v-tabs', root);
    let i = 0;
    let tween = null;
    let visible = false;
    const DURATION = 5;

    const centerTab = (tab) => {
        if (!strip || strip.scrollWidth <= strip.clientWidth) return;
        const left = tab.offsetLeft - (strip.clientWidth - tab.offsetWidth) / 2;
        strip.scrollTo({ left: Math.max(0, left), behavior: reducedMotion ? 'auto' : 'smooth' });
    };

    const show = (n, user = false) => {
        i = (n + tabs.length) % tabs.length;
        tabs.forEach((t, k) => t.setAttribute('aria-selected', String(k === i)));
        panels.forEach((p, k) => {
            p.classList.toggle('opacity-0', k !== i);
            p.classList.toggle('pointer-events-none', k !== i);
            p.toggleAttribute('inert', k !== i);
        });
        centerTab(tabs[i]);
        if (tween) tween.kill();
        tween = null;
        if (reducedMotion || user || !visible) return;
        tween = gsap.delayedCall(DURATION, () => show(i + 1));
    };
    tabs.forEach((t, k) => t.addEventListener('click', () => show(k, true)));
    root.addEventListener('keydown', (e) => {
        if (!e.target.classList.contains('v-tab')) return;
        if (e.key === 'ArrowRight') {
            show(i + 1, true);
            tabs[i].focus();
        }
        if (e.key === 'ArrowLeft') {
            show(i - 1, true);
            tabs[i].focus();
        }
    });
    ScrollTrigger.create({
        trigger: root,
        start: 'top 80%',
        end: 'bottom 20%',
        onToggle: (st) => {
            visible = st.isActive;
            if (visible && !tween) show(i);
            else if (!visible && tween) {
                tween.kill();
                tween = null;
            }
        },
    });
}

function setupForms() {
    $$('form[data-ajax]').forEach((form) => {
        const box = form.closest('[data-contact]');
        const button = $('button[type="submit"]', form);
        const alertBox = $('[data-form-error]', form);

        $$('[aria-describedby]', form).forEach((el) => {
            const own = el
                .getAttribute('aria-describedby')
                .split(/\s+/)
                .filter((id) => id && !id.endsWith('-e'))
                .join(' ');
            if (own) el.dataset.describedby = own;
        });

        const clearField = (field) => {
            const wrap = field.closest('.field');
            if (wrap) $$('.err', wrap).forEach((e) => e.remove());
            field.removeAttribute('aria-invalid');
            if (field.dataset.describedby) field.setAttribute('aria-describedby', field.dataset.describedby);
            else field.removeAttribute('aria-describedby');
        };
        const fieldFor = (name) => {
            const bracket = name.replace(/\.\d+$/, '').replace(/\.([^.]+)/g, '[$1]');
            const el = form.elements[name] ?? form.elements[bracket] ?? form.elements[`${bracket}[]`];

            return typeof RadioNodeList !== 'undefined' && el instanceof RadioNodeList ? el[0] : el;
        };
        const showError = (field, message) => {
            const wrap = field?.closest?.('.field');
            if (!wrap) return false;
            $$('.err', wrap).forEach((e) => e.remove());
            const id = (field.id || `err-${field.name}`) + '-e';
            const p = document.createElement('p');
            p.className = 'err';
            p.id = id;
            p.textContent = message;
            wrap.appendChild(p);
            field.setAttribute('aria-invalid', 'true');
            field.setAttribute('aria-describedby', [field.dataset.describedby, id].filter(Boolean).join(' '));

            return true;
        };
        const messageFor = (el) => {
            const v = el.validity;
            if (v.valueMissing)
                return el.type === 'checkbox'
                    ? 'Please tick this box to continue.'
                    : el.type === 'radio'
                      ? 'Please choose an option.'
                      : 'Please fill in this field.';
            if (v.typeMismatch && el.type === 'email') return 'Enter a valid email address, like name@company.com.';
            if (v.typeMismatch && el.type === 'url') return 'Enter a full web address starting with https://';
            if (v.patternMismatch && el.type === 'tel') return 'Enter a phone number using digits, spaces and + ( ) - only.';
            if (v.tooShort) return `Please write at least ${el.minLength} characters (you have ${el.value.length}).`;
            if (v.tooLong) return `Please keep it under ${el.maxLength} characters.`;
            if (v.rangeUnderflow) return `Enter ${el.min} or more.`;
            if (v.rangeOverflow) return `Enter ${el.max} or less.`;
            if (v.badInput) return el.type === 'number' ? 'Enter a number.' : 'Please check this answer.';

            return el.validationMessage || 'Please check this answer.';
        };
        const validate = () => {
            if (!form.hasAttribute('data-validate')) return null;
            let first = null;
            $$('.field', form).forEach((wrap) => {
                const group = $('fieldset[data-required="1"]', wrap);
                if (group) {
                    const input = $('input', group);
                    if (input && !$('input:checked', group)) {
                        showError(input, input.type === 'radio' ? 'Please choose an option.' : 'Please choose at least one option.');
                        first ??= input;
                    }
                    return;
                }
                const el = $('input:not([type=hidden]), select, textarea', wrap);
                if (el && !el.checkValidity()) {
                    showError(el, messageFor(el));
                    first ??= el;
                }
            });

            return first;
        };
        const clearErrors = () => {
            $$('[aria-invalid]', form).forEach(clearField);
            $$('.err', form).forEach((e) => e.remove());
            alertBox.hidden = true;
            alertBox.textContent = '';
            delete alertBox.dataset.server;
        };
        const busy = (on) => {
            button.disabled = on;
            form.setAttribute('aria-busy', on ? 'true' : 'false');
            $('[data-label]', button).hidden = on;
            $('[data-sending]', button).hidden = !on;
        };
        const fail = (text) => {
            alertBox.textContent = text;
            alertBox.dataset.server = '1';
            alertBox.hidden = false;
            reveal(alertBox);
        };
        const resetCaptcha = () => {
            try {
                window.turnstile?.reset?.();
                window.hcaptcha?.reset?.();
            } catch {
                return;
            }
        };

        form.addEventListener('input', (e) => {
            const wrap = e.target.closest?.('.field');
            if (wrap) $$('[aria-invalid="true"]', wrap).forEach(clearField);
            else if (e.target.getAttribute?.('aria-invalid') === 'true') clearField(e.target);
            if (!$('[aria-invalid="true"]', form) && !alertBox.dataset.server) alertBox.hidden = true;
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (button.disabled) return;
            clearErrors();
            const invalid = validate();
            if (invalid) {
                alertBox.textContent = 'Please check the highlighted answers and try again.';
                alertBox.hidden = false;
                invalid.focus({ preventScroll: true });
                reveal(invalid.closest('.field'));
                return;
            }
            busy(true);
            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    body: new FormData(form),
                    credentials: 'same-origin',
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok && data.ok) {
                    const done = $('template[data-success]', box).content.firstElementChild.cloneNode(true);
                    const nameSlot = $('[data-name]', done);
                    if (nameSlot) nameSlot.textContent = data.name ? `Thank you, ${data.name}.` : 'Thank you.';
                    const successSlot = $('[data-success-text]', done);
                    if (successSlot && data.message) successSlot.textContent = data.message;
                    [...box.children].forEach((el) => {
                        if (el.tagName !== 'TEMPLATE') el.hidden = true;
                    });
                    box.appendChild(done);
                    if (!reducedMotion) gsap.from(done.children, { y: 20, opacity: 0, duration: 0.7, ease: 'expo.out', stagger: 0.08 });
                    done.focus({ preventScroll: true });
                    reveal(done);
                    $('[data-again]', done).addEventListener('click', () => {
                        done.remove();
                        form.reset();
                        clearErrors();
                        [...box.children].forEach((el) => {
                            if (el.tagName !== 'TEMPLATE') el.hidden = false;
                        });
                        resetCaptcha();
                        $('input:not([type=hidden])', form)?.focus();
                    });
                    return;
                }

                resetCaptcha();

                if (res.status === 422 && data.errors) {
                    let first = null;
                    const other = [];
                    Object.entries(data.errors).forEach(([name, messages]) => {
                        const field = fieldFor(name);
                        if (!showError(field, messages[0])) {
                            other.push(messages[0]);
                            return;
                        }
                        first ??= field;
                    });
                    if (other.length) fail(other.join(' '));
                    else {
                        alertBox.textContent = 'Please check the highlighted fields and try again.';
                        alertBox.hidden = false;
                    }
                    if (first) {
                        first.focus({ preventScroll: true });
                        reveal(first.closest('.field'));
                    }
                    return;
                }
                if (res.status === 419) return fail('This page has been open for a while. Please refresh it and send your message again.');
                if (res.status === 429) return fail('Too many messages in a short time. Please wait a minute and try again.');
                fail('Something went wrong and your message was not sent. Please try again.');
            } catch {
                fail('Your message could not be sent. Please check your connection and try again.');
            } finally {
                busy(false);
            }
        });
    });
}

const rise = (targets, trigger, vars = {}) => {
    const els = typeof targets === 'string' ? $$(targets) : [].concat(targets).filter(Boolean);
    if (!els.length) return;
    els.forEach((el) => (el.dataset.risen = '1'));
    gsap.to(els, {
        opacity: 1,
        y: 0,
        duration: 1,
        ease: 'expo.out',
        stagger: 0.08,
        ...vars,
        scrollTrigger: { trigger: trigger || els[0], start: 'top 88%', once: true },
    });
};

function setupMotion() {
    window.__ethaikaMotion = true;

    if (reducedMotion) {
        gsap.set('.will-rise', { opacity: 1, y: 0 });
        return;
    }

    $$('h2').forEach((h) => {
        const lines = $$('.line > span', h);
        if (!lines.length) return;
        gsap.from(lines, {
            yPercent: 110,
            duration: 1.15,
            ease: 'expo.out',
            stagger: 0.1,
            scrollTrigger: { trigger: h, start: 'top 90%', once: true },
        });
    });

    $$('.hero-in').forEach((el) => (el.dataset.risen = '1'));
    const shot = $('.hero-shot');
    if (shot) {
        gsap.matchMedia().add('(min-width: 640px)', () => {
            gsap.fromTo(
                shot,
                { rotateX: 16, scale: 0.94 },
                { rotateX: 0, scale: 1, ease: 'none', scrollTrigger: { trigger: shot, start: 'top 95%', end: 'top 25%', scrub: true } },
            );
        });
    }

    rise('.why-card', '.why-card');
    rise('.why-in', '.why-in');
    $$('.count').forEach((el) => {
        const to = parseFloat(el.dataset.to);
        const o = { v: 0 };
        el.textContent = '0';
        gsap.to(o, {
            v: to,
            duration: 1.6,
            ease: 'power3.out',
            scrollTrigger: { trigger: el, start: 'top 92%', once: true },
            onUpdate: () => (el.textContent = Math.round(o.v)),
        });
    });

    rise('.rt-in', '#platform', { stagger: 0.1 });
    gsap.from('.viewer .shot', {
        y: 50,
        opacity: 0,
        duration: 1.2,
        ease: 'expo.out',
        scrollTrigger: { trigger: '.viewer', start: 'top 85%', once: true },
    });

    rise('.int-in', '#integrations');
    rise('.logo', '.int-grid', { stagger: 0.06, duration: 0.9 });

    rise('.feat', '#features .feat', { stagger: 0.08 });
    gsap.to('.feat-img', { scale: 1, ease: 'none', scrollTrigger: { trigger: '.feat-img', start: 'top bottom', end: 'bottom top', scrub: true } });
    rise('.cmp', '.cmp');
    gsap.from('.cmp-row', {
        opacity: 0,
        y: 14,
        duration: 0.7,
        ease: 'expo.out',
        stagger: 0.05,
        scrollTrigger: { trigger: '.cmp', start: 'top 80%', once: true },
    });

    rise('.faq-in', '#faq');
    rise('.faq', '#faq', { stagger: 0.06 });
    rise('.contact-in', '#contact', { stagger: 0.12 });

    gsap.from('.foot-rise', {
        opacity: 0,
        y: 24,
        duration: 1,
        ease: 'expo.out',
        stagger: 0.08,
        scrollTrigger: { trigger: '#siteFooter', start: 'top 85%', once: true },
    });
    gsap.from('.foot-mark .line > span', {
        yPercent: 100,
        duration: 1.2,
        ease: 'expo.out',
        scrollTrigger: { trigger: '.foot-mark', start: 'top 95%', once: true },
    });

    ScrollTrigger.batch(
        $$('.will-rise').filter((el) => !el.dataset.risen),
        {
            start: 'top 90%',
            once: true,
            onEnter: (batch) => gsap.to(batch, { opacity: 1, y: 0, duration: 0.9, ease: 'expo.out', stagger: 0.07 }),
        },
    );
    $$('.photo img').forEach((img) =>
        gsap.to(img, { scale: 1, ease: 'none', scrollTrigger: { trigger: img, start: 'top bottom', end: 'bottom top', scrub: true } }),
    );

    addEventListener('load', () => ScrollTrigger.refresh());
}

window.setupContentBlocks = (root) => {
    setupFaqs(root);
    setupPricing(root);
    setupCarousels(root);
    setupMedia(root);
};

function setupToTop() {
    const button = $('[data-to-top]');
    if (!button) return;
    const footer = $('#siteFooter');
    const desktop = window.matchMedia('(min-width: 769px)');
    let ticking = false;

    const update = () => {
        ticking = false;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const progress = max > 0 ? Math.min(1, window.scrollY / max) : 0;
        const footerInView = footer ? footer.getBoundingClientRect().top < window.innerHeight : false;
        const show = desktop.matches && progress >= 0.5 && !footerInView;
        button.classList.toggle('is-visible', show);
        button.style.setProperty('--progress', progress.toFixed(3));
        if (!show && document.activeElement === button) button.blur();
    };
    const queue = () => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(update);
    };

    button.addEventListener('click', () => {
        if (lenis) lenis.scrollTo(0, { duration: 1.2 });
        else window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
    });
    addEventListener('scroll', queue, { passive: true });
    addEventListener('resize', queue, { passive: true });
    desktop.addEventListener?.('change', queue);
    update();
}

function setupChips() {
    $$('.chip-strip').forEach((strip) => {
        const active = $('[aria-current="page"]', strip);
        if (active && strip.scrollWidth > strip.clientWidth) strip.scrollLeft = active.offsetLeft - (strip.clientWidth - active.offsetWidth) / 2;
    });
}

const boot = () => {
    [
        setupChips,
        setupToTop,
        setupForms,
        setupFaqs,
        setupPricing,
        setupCarousels,
        setupMedia,
        setupScroll,
        setupHeader,
        setupDetails,
        setupHeroVideo,
        setupViewer,
        setupMotion,
    ].forEach((setup) => {
        try {
            setup();
        } catch (error) {
            console.error(error);
        }
    });
};

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();

Alpine.start();
