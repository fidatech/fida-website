const header = document.querySelector('[data-header]');
const progress = document.querySelector('[data-scroll-progress]');
const backToTop = document.querySelector('[data-back-to-top]');
const menuButton = document.querySelector('[data-menu-button]');
const mobileNav = document.querySelector('[data-mobile-nav]');
const languageSwitcher = document.querySelector('[data-language-switcher]');
const languageButton = document.querySelector('[data-language-button]');
const colorModeButton = document.querySelector('[data-color-mode-toggle]');
const navClusters = Array.from(document.querySelectorAll('[data-nav-cluster]'));
const mobileNavGroups = Array.from(document.querySelectorAll('.mobile-nav-group'));
const colorModeQuery = window.matchMedia('(prefers-color-scheme: light)');
const colorModeStorageKey = 'fida_color_mode';
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const readColorMode = () => {
    try {
        return window.localStorage.getItem(colorModeStorageKey);
    } catch {
        return null;
    }
};

const applyColorMode = (mode, remember = false) => {
    const nextMode = mode === 'light' ? 'light' : 'dark';
    document.documentElement.dataset.colorMode = nextMode;

    if (remember) {
        try {
            window.localStorage.setItem(colorModeStorageKey, nextMode);
        } catch {
            // The visual preference still works when storage is blocked.
        }
    }

    if (colorModeButton) {
        const nextLabel = nextMode === 'dark' ? colorModeButton.dataset.lightLabel : colorModeButton.dataset.darkLabel;
        colorModeButton.setAttribute('aria-label', nextLabel);
        colorModeButton.setAttribute('title', nextLabel);
        colorModeButton.setAttribute('aria-pressed', String(nextMode === 'light'));
    }

    const themeColor = document.querySelector('[data-theme-color]');
    themeColor?.setAttribute('content', nextMode === 'light' ? '#f4f7fa' : themeColor.dataset.darkColor);
};

applyColorMode(document.documentElement.dataset.colorMode || (colorModeQuery.matches ? 'light' : 'dark'));

colorModeButton?.addEventListener('click', () => {
    applyColorMode(document.documentElement.dataset.colorMode === 'light' ? 'dark' : 'light', true);
});

colorModeQuery.addEventListener?.('change', (event) => {
    if (readColorMode() === null) applyColorMode(event.matches ? 'light' : 'dark');
});

let scrollFrame = 0;

const updateScrollUI = () => {
    scrollFrame = 0;
    header?.classList.toggle('scrolled', window.scrollY > 18);

    if (backToTop) {
        const visible = window.scrollY > 520;
        backToTop.classList.toggle('is-visible', visible);
        backToTop.setAttribute('aria-hidden', String(!visible));
        backToTop.tabIndex = visible ? 0 : -1;
    }

    if (progress) {
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        const percentage = scrollable > 0 ? Math.min(100, (window.scrollY / scrollable) * 100) : 0;
        progress.style.width = `${percentage}%`;
    }
};

const requestScrollUpdate = () => {
    if (!scrollFrame) scrollFrame = window.requestAnimationFrame(updateScrollUI);
};

updateScrollUI();
window.addEventListener('scroll', requestScrollUpdate, { passive: true });

backToTop?.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: reduceMotion ? 'auto' : 'smooth',
    });
});

menuButton?.addEventListener('click', () => {
    const open = menuButton.getAttribute('aria-expanded') !== 'true';
    closeNavClusters();
    menuButton.setAttribute('aria-expanded', String(open));
    mobileNav?.classList.toggle('open', open);
});

mobileNav?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        menuButton?.setAttribute('aria-expanded', 'false');
        mobileNav.classList.remove('open');
    });
});

languageButton?.addEventListener('click', () => {
    const open = !languageSwitcher?.classList.contains('open');
    closeNavClusters();
    languageSwitcher?.classList.toggle('open', open);
    languageButton.setAttribute('aria-expanded', String(open));
});

function setNavClusterOpen(cluster, open) {
    cluster?.classList.toggle('open', open);
    cluster?.querySelector('[data-nav-cluster-button]')?.setAttribute('aria-expanded', String(open));
}

function closeNavClusters(except = null) {
    navClusters.forEach((cluster) => {
        if (cluster !== except) setNavClusterOpen(cluster, false);
    });
}

navClusters.forEach((cluster) => {
    const button = cluster.querySelector('[data-nav-cluster-button]');

    if (!button) return;

    button.addEventListener('click', () => {
        const open = !cluster.classList.contains('open');

        closeNavClusters(cluster);
        setNavClusterOpen(cluster, open);
    });
});

document.querySelector('.desktop-nav')?.addEventListener('focusin', (event) => {
    const focusedCluster = event.target instanceof Element
        ? event.target.closest('[data-nav-cluster]')
        : null;

    closeNavClusters(focusedCluster);
});

mobileNavGroups.forEach((group) => {
    group.addEventListener('toggle', () => {
        if (!group.open) return;

        mobileNavGroups.forEach((item) => {
            if (item !== group) item.removeAttribute('open');
        });
    });
});

document.addEventListener('click', (event) => {
    if (languageSwitcher && !languageSwitcher.contains(event.target)) {
        languageSwitcher.classList.remove('open');
        languageButton?.setAttribute('aria-expanded', 'false');
    }

    const clickedCluster = event.target instanceof Element
        ? event.target.closest('[data-nav-cluster]')
        : null;

    if (!clickedCluster) closeNavClusters();
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;

    languageSwitcher?.classList.remove('open');
    languageButton?.setAttribute('aria-expanded', 'false');
    mobileNav?.classList.remove('open');
    menuButton?.setAttribute('aria-expanded', 'false');
    closeNavClusters();
});

const revealItems = document.querySelectorAll('.reveal');

if ('IntersectionObserver' in window && !reduceMotion) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -35px' });

    revealItems.forEach((item, index) => {
        item.style.transitionDelay = `${Math.min((index % 4) * 55, 165)}ms`;
        observer.observe(item);
    });
} else {
    revealItems.forEach((item) => item.classList.add('visible'));
}

// Intentionally keep the marketing site lightweight. Interactive 3D tilt was removed
// because continuous pointer-driven transforms add paint/compositing work without
// improving the information architecture or conversion path.

const analyticsEndpoint = '/analytics/event';
const analyticsCsrf = document.querySelector('meta[name="csrf-token"]')?.content;

const recordFirstPartyEvent = (eventName, eventLabel = '') => {
    if (!analyticsCsrf) return;

    fetch(analyticsEndpoint, {
        method: 'POST',
        keepalive: true,
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': analyticsCsrf,
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            event_name: eventName,
            event_label: eventLabel,
            path: window.location.pathname,
        }),
    }).catch(() => {});
};

document.querySelectorAll('[data-track-event]').forEach((element) => {
    element.addEventListener('click', () => {
        recordFirstPartyEvent(element.dataset.trackEvent, element.dataset.trackLabel || '');
    });
});

document.querySelectorAll('a[href^="tel:"]').forEach((element) => {
    element.addEventListener('click', () => recordFirstPartyEvent('phone_click', element.getAttribute('href')));
});

document.querySelectorAll('a[href^="mailto:"]').forEach((element) => {
    element.addEventListener('click', () => recordFirstPartyEvent('email_click', element.getAttribute('href')));
});

document.querySelectorAll('a[href*="wa.me"], a[href*="whatsapp.com"]').forEach((element) => {
    element.addEventListener('click', () => recordFirstPartyEvent('whatsapp_click', element.getAttribute('href')));
});

const analyticsConfig = window.fidaAnalytics;

if (analyticsConfig?.tagManagerId || analyticsConfig?.measurementId) {
    const consentBanner = document.querySelector('[data-analytics-consent]');
    const acceptButton = document.querySelector('[data-analytics-accept]');
    const declineButton = document.querySelector('[data-analytics-decline]');
    const pendingEvents = [];
    const storageKey = 'fida_analytics_consent';
    let analyticsLoaded = false;

    const readConsent = () => {
        try {
            return window.localStorage.getItem(storageKey);
        } catch {
            return null;
        }
    };

    const writeConsent = (value) => {
        try {
            window.localStorage.setItem(storageKey, value);
        } catch {
            // A blocked storage API should not block the visitor from using the site.
        }
    };

    const sendAnalyticsEvent = (name, parameters = {}) => {
        if (analyticsConfig.tagManagerId) {
            window.dataLayer = window.dataLayer || [];
            window.dataLayer.push({
                event: name,
                ...parameters,
            });
            return;
        }

        if (typeof window.gtag === 'function') {
            window.gtag('event', name, parameters);
        }
    };

    const track = (name, parameters = {}) => {
        if (!analyticsLoaded) {
            pendingEvents.push([name, parameters]);
            return;
        }

        sendAnalyticsEvent(name, parameters);
    };

    const loadAnalytics = () => {
        if (analyticsLoaded) return;

        analyticsLoaded = true;
        window.dataLayer = window.dataLayer || [];

        if (analyticsConfig.tagManagerId) {
            window.dataLayer.push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js',
            });

            const script = document.createElement('script');
            script.async = true;
            script.src = `https://www.googletagmanager.com/gtm.js?id=${encodeURIComponent(analyticsConfig.tagManagerId)}`;
            document.head.append(script);
        } else if (analyticsConfig.measurementId) {
            window.gtag = function gtag() {
                window.dataLayer.push(arguments);
            };

            const script = document.createElement('script');
            script.async = true;
            script.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(analyticsConfig.measurementId)}`;
            document.head.append(script);

            window.gtag('js', new Date());
            window.gtag('config', analyticsConfig.measurementId);
        }

        pendingEvents.splice(0).forEach(([name, parameters]) => {
            sendAnalyticsEvent(name, parameters);
        });
    };

    document.querySelectorAll('[data-track-event]').forEach((element) => {
        element.addEventListener('click', () => {
            track(element.dataset.trackEvent, {
                event_label: element.dataset.trackLabel || '',
                page_path: window.location.pathname,
                language: document.documentElement.lang,
            });
        });
    });

    if (document.querySelector('[data-conversion="generate_lead"]')) {
        track('generate_lead', {
            method: 'website_form',
            page_path: window.location.pathname,
            language: document.documentElement.lang,
        });
    }

    const consent = readConsent();

    if (consent === 'granted' || !analyticsConfig.requireConsent) {
        loadAnalytics();
    } else if (consent !== 'denied' && consentBanner) {
        consentBanner.hidden = false;
    }

    acceptButton?.addEventListener('click', () => {
        writeConsent('granted');
        consentBanner.hidden = true;
        loadAnalytics();
    });

    declineButton?.addEventListener('click', () => {
        writeConsent('denied');
        pendingEvents.length = 0;
        consentBanner.hidden = true;
    });
}

// Spam check: record how long a lead form was open before it was sent. Bots usually send
// within a second of loading the page, or never run this script at all.
const formOpenedAt = performance.now();
document.querySelectorAll('[data-form-elapsed]').forEach((field) => {
    field.form?.addEventListener('submit', () => {
        field.value = String(Math.round(performance.now() - formOpenedAt));
    });
});

// Product screens: a click on a small screen shows it in the large frame. Without this script the
// small screens are plain links to the image.
document.querySelectorAll('[data-showcase-gallery]').forEach((gallery) => {
    const main = gallery.querySelector('[data-showcase-main]');
    gallery.querySelectorAll('[data-showcase-thumb]').forEach((thumb) => {
        thumb.addEventListener('click', (event) => {
            if (!main || event.metaKey || event.ctrlKey || event.shiftKey) return;
            event.preventDefault();
            main.srcset = thumb.dataset.srcset;
            main.src = thumb.dataset.src;
            main.alt = thumb.dataset.alt;
            gallery.querySelectorAll('[data-showcase-thumb]').forEach((other) => other.removeAttribute('aria-current'));
            thumb.setAttribute('aria-current', 'true');
        });
    });
});

// Hero slideshow: moves the systems along the curved wall. It moves by itself, and stops while the pointer or
// keyboard focus is on it, when it is off screen, with the pause button, and for people who ask for less motion.
document.querySelectorAll('[data-hero-slides]').forEach((root) => {
    const track = root.querySelector('[data-hs-track]');
    const items = [...root.querySelectorAll('[data-hs-item]')];
    const captions = [...root.querySelectorAll('[data-hs-caption]')];
    const captionBox = root.querySelector('[data-hs-captions]');
    const pause = root.querySelector('[data-hs-pause]');
    const count = items.length;
    if (count < 8 || !window.CSS?.supports('width', 'calc(1px * sin(1deg))')) return;

    const offsets = items.map((item) => Number(item.style.getPropertyValue('--i')));
    let active = 0;
    let stopped = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let held = false;
    let onScreen = true;

    const show = (index, byPerson = false) => {
        active = (index + count) % count;
        items.forEach((item, i) => {
            let offset = (i - active + count) % count;
            if (offset > count / 2 - 1) offset -= count;
            // A card that goes round the back changes sides out of sight.
            item.classList.toggle('is-jump', Math.abs(offset - offsets[i]) > count / 2);
            offsets[i] = offset;
            item.style.setProperty('--i', offset);
            item.classList.toggle('is-far', Math.abs(offset) > 3);
            const link = item.querySelector('a');
            link.tabIndex = offset === 0 ? 0 : -1;
            if (offset === 0) item.removeAttribute('aria-hidden');
            else item.setAttribute('aria-hidden', 'true');
        });
        captions.forEach((caption, i) => caption.classList.toggle('is-active', i === active));
        captionBox.setAttribute('aria-live', byPerson ? 'polite' : 'off');
    };
    const setStopped = (value) => {
        stopped = value;
        pause.setAttribute('aria-pressed', String(value));
    };

    root.querySelector('[data-hs-previous]').addEventListener('click', () => show(active - 1, true));
    root.querySelector('[data-hs-next]').addEventListener('click', () => show(active + 1, true));
    pause.addEventListener('click', () => setStopped(!stopped));
    root.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
        event.preventDefault();
        const onCard = track.contains(document.activeElement);
        show(active + (event.key === 'ArrowRight' ? 1 : -1), true);
        if (onCard) items[active].querySelector('a').focus({ preventScroll: true });
    });
    root.addEventListener('focusin', () => { held = true; });
    root.addEventListener('focusout', () => { held = false; });
    track.addEventListener('pointerenter', (event) => { if (event.pointerType === 'mouse') held = true; });
    track.addEventListener('pointerleave', () => { held = false; });

    // Drag or swipe: one card for each card width.
    let from = null;
    let dragged = false;
    track.addEventListener('pointerdown', (event) => {
        if (event.button === 0) { from = event.clientX; dragged = false; }
    });
    window.addEventListener('pointermove', (event) => {
        if (from === null) return;
        const step = items[0].offsetWidth * 0.6;
        if (Math.abs(event.clientX - from) < step) return;
        dragged = true;
        track.classList.add('is-dragging');
        show(active + (event.clientX < from ? 1 : -1), true);
        from = event.clientX;
    });
    const drop = () => { from = null; track.classList.remove('is-dragging'); };
    window.addEventListener('pointerup', drop);
    window.addEventListener('pointercancel', drop);
    track.addEventListener('click', (event) => {
        if (dragged) { event.preventDefault(); event.stopPropagation(); dragged = false; }
    }, true);

    new IntersectionObserver(([entry]) => { onScreen = entry.isIntersecting; }).observe(root);
    root.querySelector('[data-hs-controls]').hidden = false;
    setStopped(stopped);
    show(0);
    setInterval(() => {
        if (!stopped && !held && onScreen && !document.hidden && from === null) show(active + 1);
    }, 3200);
});

// Industries belt: a list that scrolls slowly by itself and can also be swiped. The copy that closes the loop is
// hidden from screen readers and the keyboard. It rests under the pointer, on focus, off screen and when paused.
document.querySelectorAll('[data-belt]').forEach((belt) => {
    const track = belt.querySelector('[data-belt-track]');
    const list = track.querySelector('ul');
    const pause = belt.querySelector('[data-belt-pause]');
    if (!list || list.scrollWidth <= track.clientWidth) return;

    const copy = list.cloneNode(true);
    copy.setAttribute('aria-hidden', 'true');
    copy.inert = true;
    track.append(copy);

    const direction = getComputedStyle(track).direction === 'rtl' ? -1 : 1;
    let stopped = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let held = false;
    let onScreen = false;
    let position = 0;
    let last = 0;

    const setStopped = (value) => { stopped = value; pause.setAttribute('aria-pressed', String(value)); };
    pause.addEventListener('click', () => setStopped(!stopped));
    track.addEventListener('pointerenter', () => { held = true; });
    track.addEventListener('pointerleave', () => { held = false; });
    track.addEventListener('touchend', () => { setTimeout(() => { held = false; }, 1500); });
    track.addEventListener('focusin', () => { held = true; });
    track.addEventListener('focusout', () => { held = false; });

    const move = (time) => {
        const passed = Math.min(time - last, 50);
        last = time;
        // Someone swiped: carry on from where they left it.
        if (Math.abs(track.scrollLeft * direction - position) > 2) position = track.scrollLeft * direction;
        if (!stopped && !held) position += passed * 0.04;
        if (position >= list.offsetWidth) position -= list.offsetWidth;
        if (!stopped && !held) track.scrollLeft = position * direction;
        if (onScreen) requestAnimationFrame(move);
    };
    new IntersectionObserver(([entry]) => {
        const start = entry.isIntersecting && !onScreen;
        onScreen = entry.isIntersecting;
        if (start) requestAnimationFrame((time) => { last = time; move(time); });
    }).observe(track);

    belt.querySelector('[data-belt-controls]').hidden = false;
    setStopped(stopped);
});
