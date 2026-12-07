/**
 * Navbar Interactions:
 * - Animated Floating Mobile Menu (Hamburger -> X)
 * - Floating Mobile Search Panel
 * - Desktop Live Search Results Dropdown
 */
export function initNavbar({ machines = [], onSearchChange = null } = {}) {
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileSearchPanel = document.getElementById('mobile-search-panel');
    const mobileSearchInput = document.getElementById('mobile-search-input');
    const mobileSearchClear = document.getElementById('mobile-search-clear');
    const mobileSearchResults = document.getElementById('mobile-search-results');
    const mobileSearchBtn = document.getElementById('mobile-search-btn');

    const navSearchWrapper = document.getElementById('nav-search-wrapper');
    const navSearchInput = document.getElementById('nav-search-input');
    const navSearchClear = document.getElementById('nav-search-clear');
    const navSearchPanel = document.getElementById('nav-search-panel');
    const navSearchResults = document.getElementById('nav-search-results');

    let mobileSearchOpen = false;
    let searchQuery = '';

    const setMobileSearchOpen = (open) => {
        if (!mobileSearchPanel) return;
        mobileSearchOpen = open;
        mobileSearchPanel.classList.toggle('opacity-100', open);
        mobileSearchPanel.classList.toggle('translate-y-0', open);
        mobileSearchPanel.classList.toggle('scale-100', open);
        mobileSearchPanel.classList.toggle('opacity-0', !open);
        mobileSearchPanel.classList.toggle('invisible', !open);
        mobileSearchPanel.classList.toggle('-translate-y-2', !open);
        mobileSearchPanel.classList.toggle('scale-95', !open);
        mobileSearchPanel.classList.toggle('pointer-events-none', !open);
    };

    const setMobileMenuOpen = (open) => {
        if (!mobileMenu || !mobileMenuBtn) return;
        mobileMenuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        mobileMenuBtn.setAttribute('aria-label', open ? 'Tutup Menu' : 'Buka Menu');
        mobileMenu.classList.toggle('opacity-100', open);
        mobileMenu.classList.toggle('translate-y-0', open);
        mobileMenu.classList.toggle('scale-100', open);
        mobileMenu.classList.toggle('opacity-0', !open);
        mobileMenu.classList.toggle('invisible', !open);
        mobileMenu.classList.toggle('-translate-y-2', !open);
        mobileMenu.classList.toggle('scale-95', !open);
        mobileMenu.classList.toggle('pointer-events-none', !open);
    };

    const closeNavSearchPanel = () => {
        navSearchPanel?.classList.add('hidden');
    };

    const renderNavSearchResults = () => {
        const targets = [navSearchResults, mobileSearchResults].filter(Boolean);
        if (!targets.length) return;
        const query = searchQuery.trim().toLowerCase();

        const matched = machines.filter((m) => {
            const haystack = `${m.code} ${m.name} ${m.brand} ${m.categoryLabel} ${m.shortDesc}`.toLowerCase();
            return !query || haystack.includes(query);
        });

        const html = matched.length === 0
            ? `
                <div class="p-4 text-center text-xs text-outline dark:text-outline-variant">
                    Tidak ada mesin yang cocok dengan pencarian Anda.
                </div>
            `
            : matched
                .slice(0, 6)
                .map((m) => {
                    const detailHref = `/product/${m.category}/${m.slug || m.id}`;
                    return `
                        <div class="px-3 py-2.5 hover:bg-elevation-1 dark:hover:bg-cad-dark-bg/70 flex items-center justify-between gap-2 transition">
                            <a href="${detailHref}" class="min-w-0 flex-1 text-left">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-[11px] font-semibold text-primary dark:text-inverse-primary">${m.code}</span>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-elevation-2 dark:bg-cad-dark-bg text-on-surface-variant dark:text-outline-variant">${m.categoryLabel}</span>
                                </div>
                                <div class="text-xs font-medium text-on-surface dark:text-white truncate mt-0.5">${m.name}</div>
                            </a>
                            <button type="button" data-add-rfq="${m.id}"
                                class="shrink-0 px-2 py-1 rounded-lg bg-primary text-on-primary text-[10px] font-semibold hover:bg-secondary transition">
                                + RFQ
                            </button>
                        </div>
                    `;
                })
                .join('');

        targets.forEach((el) => {
            el.innerHTML = html;
        });
    };

    const syncSearchValue = (value, source) => {
        searchQuery = value;
        if (navSearchInput && source !== navSearchInput) navSearchInput.value = value;
        if (mobileSearchInput && source !== mobileSearchInput) mobileSearchInput.value = value;
        if (navSearchClear) navSearchClear.classList.toggle('hidden', value.length === 0);
        if (mobileSearchClear) mobileSearchClear.classList.toggle('hidden', value.length === 0);
        if (typeof onSearchChange === 'function') onSearchChange(value);
        renderNavSearchResults();
    };

    mobileMenuBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
        setMobileSearchOpen(false);
        setMobileMenuOpen(!isOpen);
    });

    document.querySelectorAll('.mobile-nav-link').forEach((link) => {
        link.addEventListener('click', () => setMobileMenuOpen(false));
    });

    mobileSearchBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        setMobileMenuOpen(false);
        const nextOpen = !mobileSearchOpen;
        if (nextOpen) renderNavSearchResults();
        setMobileSearchOpen(nextOpen);
        if (nextOpen) {
            setTimeout(() => mobileSearchInput?.focus(), 80);
        }
    });

    mobileSearchClear?.addEventListener('click', () => {
        syncSearchValue('', null);
        mobileSearchInput?.focus();
    });

    mobileSearchInput?.addEventListener('input', (e) => {
        syncSearchValue(e.target.value, mobileSearchInput);
    });

    mobileSearchInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            setMobileSearchOpen(false);
            document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
        }
    });

    navSearchInput?.addEventListener('focus', () => {
        renderNavSearchResults();
        navSearchPanel?.classList.remove('hidden');
    });

    navSearchInput?.addEventListener('input', (e) => {
        syncSearchValue(e.target.value, navSearchInput);
        navSearchPanel?.classList.remove('hidden');
    });

    navSearchInput?.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            e.preventDefault();
            closeNavSearchPanel();
            document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
        }
    });

    navSearchClear?.addEventListener('click', () => {
        syncSearchValue('', null);
        navSearchInput?.focus();
    });

    document.addEventListener('click', (e) => {
        if (
            mobileMenuBtn?.getAttribute('aria-expanded') === 'true'
            && mobileMenu
            && !mobileMenu.contains(e.target)
            && !mobileMenuBtn.contains(e.target)
        ) {
            setMobileMenuOpen(false);
        }
        if (
            mobileSearchOpen
            && mobileSearchPanel
            && !mobileSearchPanel.contains(e.target)
            && !mobileSearchBtn?.contains(e.target)
        ) {
            setMobileSearchOpen(false);
        }
        if (navSearchWrapper && !navSearchWrapper.contains(e.target)) {
            closeNavSearchPanel();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (mobileMenuBtn?.getAttribute('aria-expanded') === 'true') setMobileMenuOpen(false);
            if (mobileSearchOpen) setMobileSearchOpen(false);
            closeNavSearchPanel();
        }
    });

    return {
        resetSearch: () => syncSearchValue('', null),
    };
}

