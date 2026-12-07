const FOCUSABLE_SELECTOR = [
    'a[href]',
    'button:not([disabled])',
    'input:not([disabled]):not([type="hidden"])',
    'select:not([disabled])',
    'textarea:not([disabled])',
    '[tabindex]:not([tabindex="-1"])',
].join(', ');

export function announceToScreenReader(message) {
    const announcer = document.getElementById('sr-announcer');
    if (!announcer || !message) return;
    announcer.textContent = '';
    requestAnimationFrame(() => {
        announcer.textContent = String(message);
    });
}

export function initAccessibility() {
    window.__EKAMAJU_ANNOUNCE__ = announceToScreenReader;

    // 1. Cross-device dynamic viewport height fallback (--app-dvh)
    const updateViewportVar = () => {
        const vh = (window.visualViewport?.height || window.innerHeight) * 0.01;
        document.documentElement.style.setProperty('--app-dvh', `${vh}px`);
    };
    updateViewportVar();
    window.addEventListener('resize', updateViewportVar, { passive: true });
    window.visualViewport?.addEventListener('resize', updateViewportVar, { passive: true });

    // 2. Skip-to-content fokus yang mulus
    const skipLink = document.querySelector('.skip-to-content');
    const pageMain = document.getElementById('page-main');
    skipLink?.addEventListener('click', () => {
        if (pageMain) {
            pageMain.focus({ preventScroll: false });
        }
    });

    // 3. Focus Trap untuk RFQ Cart Drawer (#cart-drawer)
    const drawerBackdrop = document.getElementById('cart-drawer-backdrop');
    const drawerPanel = document.getElementById('cart-drawer');
    if (!drawerBackdrop || !drawerPanel) return;

    let lastFocusedBeforeDrawer = null;

    const isDrawerOpen = () => !drawerBackdrop.classList.contains('invisible')
        && !drawerBackdrop.classList.contains('pointer-events-none');

    const observer = new MutationObserver(() => {
        if (isDrawerOpen()) {
            lastFocusedBeforeDrawer = document.activeElement instanceof HTMLElement
                ? document.activeElement
                : null;
            const firstFocusable = drawerPanel.querySelector(FOCUSABLE_SELECTOR);
            if (firstFocusable instanceof HTMLElement) {
                requestAnimationFrame(() => firstFocusable.focus());
            }
            announceToScreenReader(window.__EKAMAJU_I18N__?.cart?.opened_sr || 'Keranjang Penawaran dibuka.');
        } else if (lastFocusedBeforeDrawer) {
            const target = lastFocusedBeforeDrawer;
            lastFocusedBeforeDrawer = null;
            if (document.contains(target)) {
                target.focus();
            }
            announceToScreenReader(window.__EKAMAJU_I18N__?.cart?.closed_sr || 'Keranjang Penawaran ditutup.');
        }
    });

    observer.observe(drawerBackdrop, { attributes: true, attributeFilter: ['class'] });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Tab' || !isDrawerOpen()) return;

        const focusables = Array.from(drawerPanel.querySelectorAll(FOCUSABLE_SELECTOR))
            .filter((el) => el instanceof HTMLElement && el.offsetParent !== null);
        if (!focusables.length) return;

        const first = focusables[0];
        const last = focusables[focusables.length - 1];

        if (e.shiftKey && document.activeElement === first) {
            e.preventDefault();
            last.focus();
        } else if (!e.shiftKey && document.activeElement === last) {
            e.preventDefault();
            first.focus();
        }
    });
}
