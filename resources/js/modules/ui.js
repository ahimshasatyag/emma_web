/**
 * Core UI Utilities:
 * - Toast Notification & Safe Clipboard Copy
 * - Animated Dark/Light Theme Toggle (Circular View Transition)
 * - Bi-Directional Scroll Reveal Engine
 * - Page Skeleton Screen Dismissal
 * - Smooth Page Navigation & Back-Button Scroll Restoration
 */

export function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const styles = {
        success: 'border-emerald-400/70 bg-emerald-50/95 dark:bg-emerald-950/90 text-emerald-900 dark:text-emerald-200',
        info: 'border-outline-variant dark:border-cad-dark-line bg-surface/95 dark:bg-cad-dark-card/95 text-on-surface dark:text-inverse-primary',
        warn: 'border-notification/60 bg-primary-container/90 dark:bg-secondary/90 text-on-primary-container dark:text-inverse-primary',
    };

    const toast = document.createElement('div');
    toast.className = `pointer-events-auto px-4 py-3 rounded-xl border shadow-lg backdrop-blur font-mono text-xs flex items-center justify-between gap-3 transition-all duration-300 opacity-0 translate-y-2 ${styles[type] || styles.info}`;
    toast.innerHTML = `
        <span class="leading-snug">${message}</span>
        <button type="button" class="opacity-60 hover:opacity-100 font-bold" aria-label="Tutup">&times;</button>
    `;

    const removeToast = () => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 250);
    };

    toast.querySelector('button').addEventListener('click', removeToast);
    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('opacity-0', 'translate-y-2');
    });

    setTimeout(removeToast, 3600);
}

function fallbackCopy(text) {
    try {
        const tempInput = document.createElement('textarea');
        tempInput.value = text;
        tempInput.setAttribute('readonly', '');
        tempInput.style.position = 'fixed';
        tempInput.style.left = '-9999px';
        document.body.appendChild(tempInput);
        tempInput.select();
        document.execCommand('copy');
        document.body.removeChild(tempInput);
        showToast(`DISALIN: ${text}`, 'success');
    } catch {
        showToast('Gagal menyalin teks secara otomatis.', 'warn');
    }
}

export function copyTextSafe(text) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text)
            .then(() => showToast(`DISALIN: ${text}`, 'success'))
            .catch(() => fallbackCopy(text));
        return;
    }
    fallbackCopy(text);
}

export function initCopyButtons() {
    document.querySelectorAll('.copy-btn').forEach((btn) => {
        btn.addEventListener('click', () => copyTextSafe(btn.dataset.copy));
    });
}

export function initThemeToggle() {
    const themeToggleBtn = document.getElementById('theme-toggle');
    if (!themeToggleBtn) return;

    themeToggleBtn.setAttribute('aria-pressed', String(document.documentElement.classList.contains('dark')));

    themeToggleBtn.addEventListener('click', (e) => {
        const applyTheme = () => {
            const isDark = document.documentElement.classList.toggle('dark');
            themeToggleBtn.setAttribute('aria-pressed', String(isDark));
            try {
                localStorage.setItem('ekamaju-theme', isDark ? 'dark' : 'light');
            } catch {
                // Abaikan jika storage diblokir
            }
        };

        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (typeof document.startViewTransition === 'function' && !prefersReduced && document.visibilityState === 'visible') {
            const rect = themeToggleBtn.getBoundingClientRect();
            const x = e.clientX || rect.left + rect.width / 2;
            const y = e.clientY || rect.top + rect.height / 2;
            const endRadius = Math.hypot(
                Math.max(x, window.innerWidth - x),
                Math.max(y, window.innerHeight - y),
            );

            try {
                const transition = document.startViewTransition(() => applyTheme());

                transition.ready
                    .then(() => {
                        document.documentElement.animate(
                            {
                                clipPath: [
                                    `circle(0px at ${x}px ${y}px)`,
                                    `circle(${endRadius}px at ${x}px ${y}px)`,
                                ],
                            },
                            {
                                duration: 520,
                                easing: 'cubic-bezier(0.22, 1, 0.36, 1)',
                                pseudoElement: '::view-transition-new(root)',
                            },
                        );
                    })
                    .catch(() => {
                        // Abaikan jika transisi dibatalkan oleh browser
                    });
            } catch {
                applyTheme();
            }
        } else {
            document.documentElement.classList.add('theme-transitioning');
            applyTheme();
            setTimeout(() => document.documentElement.classList.remove('theme-transitioning'), 450);
        }
    });
}

export function initScrollReveal() {
    const revealEls = document.querySelectorAll('[data-reveal]');
    if (!revealEls.length) return;

    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (prefersReduced || typeof IntersectionObserver === 'undefined') {
        revealEls.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    document.documentElement.classList.add('reveal-ready');

    let lastScrollY = window.scrollY;
    let scrollDir = 'down';
    window.addEventListener(
        'scroll',
        () => {
            const y = window.scrollY;
            if (Math.abs(y - lastScrollY) > 2) {
                scrollDir = y < lastScrollY ? 'up' : 'down';
                lastScrollY = y;
            }
        },
        { passive: true },
    );

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                const el = entry.target;

                if (entry.isIntersecting) {
                    if (scrollDir === 'up' && entry.boundingClientRect.top < window.innerHeight * 0.5) {
                        el.classList.add('reveal-from-top');
                    }
                    const delay = Number(el.dataset.revealDelay || 0);
                    el.style.transitionDelay = delay > 0 ? `${delay}ms` : '';
                    requestAnimationFrame(() => {
                        el.classList.add('is-revealed');
                    });

                    if (delay > 0) {
                        el.addEventListener(
                            'transitionend',
                            () => {
                                el.style.transitionDelay = '';
                            },
                            { once: true },
                        );
                    }
                } else {
                    el.style.transitionDelay = '';
                    el.classList.remove('is-revealed');
                    const exitedTop = entry.boundingClientRect.bottom <= 90 || entry.boundingClientRect.top < 0;
                    el.classList.toggle('reveal-from-top', exitedTop);
                }
            });
        },
        {
            threshold: 0.06,
            rootMargin: '-64px 0px -28px 0px',
        },
    );

    revealEls.forEach((el) => observer.observe(el));
}

export function initPageSkeleton() {
    const pageSkeleton = document.getElementById('page-skeleton');
    if (!pageSkeleton) return;

    const hidePageSkeleton = () => {
        if (pageSkeleton.dataset.dismissed) return;
        pageSkeleton.dataset.dismissed = '1';
        pageSkeleton.classList.add('opacity-0', 'pointer-events-none');
        setTimeout(() => pageSkeleton.remove(), 500);
    };

    let skeletonStarted = false;
    const startPageSkeletonCountdown = () => {
        if (skeletonStarted) return;
        skeletonStarted = true;

        const minShowTime = 750;
        const startTime = performance.now();

        const scheduleHide = () => {
            const elapsed = performance.now() - startTime;
            const remaining = Math.max(0, minShowTime - elapsed);
            setTimeout(hidePageSkeleton, remaining);
        };

        if (document.readyState === 'complete') {
            scheduleHide();
        } else {
            window.addEventListener('load', scheduleHide, { once: true });
            setTimeout(hidePageSkeleton, 2200);
        }
    };

    if (window.__ekamajuWelcomeActive) {
        window.addEventListener('ekamaju:welcome-done', startPageSkeletonCountdown, { once: true });
        setTimeout(startPageSkeletonCountdown, 3500);
    } else {
        startPageSkeletonCountdown();
    }
}

export function initSmoothNavigation() {
    const pageMain = document.getElementById('page-main');
    const pageBar = document.getElementById('page-transition-bar');
    let isNavigating = false;

    const getScrollStorageKey = () => `ekamaju_scroll_${window.location.pathname}${window.location.search}`;

    const saveCurrentScrollPosition = () => {
        try {
            sessionStorage.setItem(getScrollStorageKey(), String(Math.round(window.scrollY)));
        } catch {
            // Abaikan jika sessionStorage tidak tersedia
        }
    };

    const restorePreviousScrollIfRequested = () => {
        try {
            if (sessionStorage.getItem('ekamaju_restore_scroll') !== '1') return;
            sessionStorage.removeItem('ekamaju_restore_scroll');

            const rawY = sessionStorage.getItem(getScrollStorageKey());
            const savedY = rawY !== null ? Number(rawY) : NaN;
            if (!Number.isFinite(savedY) || savedY <= 0) return;

            const applyScroll = () => {
                const html = document.documentElement;
                const hadSmooth = html.classList.contains('scroll-smooth');
                if (hadSmooth) html.classList.remove('scroll-smooth');
                window.scrollTo(0, savedY);
                if (hadSmooth) {
                    requestAnimationFrame(() => html.classList.add('scroll-smooth'));
                }
            };

            applyScroll();
            requestAnimationFrame(applyScroll);
            setTimeout(applyScroll, 180);
            window.addEventListener('load', applyScroll, { once: true });
        } catch {
            // Abaikan jika sessionStorage tidak tersedia
        }
    };

    const resetPageTransition = () => {
        isNavigating = false;
        pageMain?.classList.remove('page-leaving');
        if (pageBar) {
            pageBar.style.opacity = '0';
            pageBar.style.width = '0%';
        }
    };

    const navigateSmoothly = (action) => {
        if (isNavigating) return;
        isNavigating = true;
        saveCurrentScrollPosition();

        if (pageBar) {
            pageBar.style.opacity = '1';
            pageBar.style.width = '75%';
        }

        action();
    };

    restorePreviousScrollIfRequested();
    window.addEventListener('pagehide', saveCurrentScrollPosition);
    window.addEventListener('pageshow', resetPageTransition);

    document.addEventListener('click', (e) => {
        const backBtn = e.target.closest('[data-history-back]');
        if (backBtn) {
            e.preventDefault();
            let targetUrl = backBtn.href;
            try {
                const hasSameOriginReferrer = Boolean(document.referrer)
                    && new URL(document.referrer).origin === window.location.origin
                    && document.referrer !== window.location.href;
                if (hasSameOriginReferrer) {
                    targetUrl = document.referrer;
                }
                sessionStorage.setItem('ekamaju_restore_scroll', '1');
            } catch {
                // Fallback ke href bawaan
            }
            if (targetUrl) {
                navigateSmoothly(() => {
                    window.location.href = targetUrl;
                });
            }
            return;
        }

        const anchor = e.target.closest('a[href]');
        if (
            anchor
            && !e.defaultPrevented
            && e.button === 0
            && !e.metaKey
            && !e.ctrlKey
            && !e.shiftKey
            && !e.altKey
            && !anchor.hasAttribute('download')
            && anchor.target !== '_blank'
            && !anchor.hasAttribute('data-nav-filter')
        ) {
            const rawHref = anchor.getAttribute('href') || '';
            if (
                rawHref
                && !rawHref.startsWith('#')
                && !rawHref.startsWith('mailto:')
                && !rawHref.startsWith('tel:')
                && !rawHref.startsWith('javascript:')
            ) {
                try {
                    const targetUrl = new URL(anchor.href, window.location.href);
                    const sameOrigin = targetUrl.origin === window.location.origin;
                    const samePageHash = targetUrl.pathname === window.location.pathname
                        && targetUrl.search === window.location.search;

                    if (sameOrigin && !samePageHash) {
                        e.preventDefault();
                        navigateSmoothly(() => {
                            window.location.href = targetUrl.href;
                        });
                    }
                } catch {
                    // Abaikan jika URL tidak valid
                }
            }
        }
    });
}

