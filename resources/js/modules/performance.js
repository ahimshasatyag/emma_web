export function initInstantPrefetch() {
    const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
    if (conn?.saveData || /^(slow-2g|2g)$/i.test(conn?.effectiveType || '')) {
        return;
    }

    const prefetched = new Set([window.location.href]);
    window.__EKAMAJU_PREFETCHED__ = prefetched;
    const hoverTimers = new WeakMap();

    const canPrefetch = (anchor) => {
        if (!anchor || anchor.hasAttribute('download') || anchor.target === '_blank') return false;
        const rawHref = anchor.getAttribute('href') || '';
        if (
            !rawHref
            || rawHref.startsWith('#')
            || rawHref.startsWith('mailto:')
            || rawHref.startsWith('tel:')
            || rawHref.startsWith('javascript:')
        ) {
            return false;
        }
        try {
            const url = new URL(anchor.href, window.location.href);
            if (url.origin !== window.location.origin) return false;
            if (url.pathname === window.location.pathname && url.search === window.location.search) {
                return false;
            }
            return !prefetched.has(url.href);
        } catch {
            return false;
        }
    };

    const prefetchUrl = (anchor) => {
        if (!canPrefetch(anchor)) return;
        const url = new URL(anchor.href, window.location.href).href;
        if (prefetched.has(url)) return;
        prefetched.add(url);

        const link = document.createElement('link');
        link.rel = 'prefetch';
        link.as = 'document';
        link.href = url;
        document.head.appendChild(link);
    };

    document.addEventListener(
        'pointerenter',
        (e) => {
            const anchor = e.target instanceof Element ? e.target.closest('a[href]') : null;
            if (!canPrefetch(anchor)) return;
            const timer = setTimeout(() => prefetchUrl(anchor), 65);
            hoverTimers.set(anchor, timer);
        },
        { capture: true, passive: true },
    );

    document.addEventListener(
        'pointerleave',
        (e) => {
            const anchor = e.target instanceof Element ? e.target.closest('a[href]') : null;
            if (!anchor) return;
            const timer = hoverTimers.get(anchor);
            if (timer) {
                clearTimeout(timer);
                hoverTimers.delete(anchor);
            }
        },
        { capture: true, passive: true },
    );

    document.addEventListener(
        'touchstart',
        (e) => {
            const anchor = e.target instanceof Element ? e.target.closest('a[href]') : null;
            if (anchor) prefetchUrl(anchor);
        },
        { capture: true, passive: true },
    );

    document.addEventListener(
        'focusin',
        (e) => {
            const anchor = e.target instanceof Element ? e.target.closest('a[href]') : null;
            if (anchor) prefetchUrl(anchor);
        },
        { passive: true },
    );
}

export function initSmoothImages() {
    const imgs = document.querySelectorAll('img');
    if (!imgs.length) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const viewportThreshold = window.innerHeight * 1.15;

    imgs.forEach((img) => {
        if (!img.hasAttribute('decoding')) {
            img.decoding = 'async';
        }

        // Jangan tunda gambar yang sudah selesai dimuat atau berada di atas layar (LCP)
        const rect = img.getBoundingClientRect();
        const isBelowFold = rect.top > viewportThreshold;

        if (isBelowFold && !img.hasAttribute('loading')) {
            img.loading = 'lazy';
        }

        if (prefersReduced || img.complete) {
            return;
        }

        if (isBelowFold) {
            img.setAttribute('data-smooth-img', '');
            const markLoaded = () => {
                requestAnimationFrame(() => img.classList.add('is-loaded'));
            };
            img.addEventListener('load', markLoaded, { once: true });
            img.addEventListener('error', markLoaded, { once: true });
        }
    });
}

export function initMicroInteractions() {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced) return;

    const RIPPLE_SELECTOR = 'button:not([disabled]):not([data-no-ripple]), a.bg-primary, a[data-ripple]';

    document.addEventListener(
        'pointerdown',
        (e) => {
            if (e.button !== 0) return;
            const target = e.target instanceof Element ? e.target.closest(RIPPLE_SELECTOR) : null;
            if (!target || target.id === 'open-cart-btn' || target.querySelector('#cart-badge')) return;

            const rect = target.getBoundingClientRect();
            if (rect.width < 24 || rect.height < 24) return;

            const style = window.getComputedStyle(target);
            if (style.position === 'static') {
                target.classList.add('micro-ripple-host');
            } else if (style.overflow !== 'hidden') {
                target.style.overflow = 'hidden';
            }

            const size = Math.max(rect.width, rect.height) * 2.1;
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            const wave = document.createElement('span');
            wave.className = 'micro-ripple-wave';
            wave.style.width = `${size}px`;
            wave.style.height = `${size}px`;
            wave.style.left = `${x}px`;
            wave.style.top = `${y}px`;
            wave.setAttribute('aria-hidden', 'true');

            target.appendChild(wave);
            wave.addEventListener('animationend', () => wave.remove(), { once: true });
        },
        { passive: true },
    );
}
