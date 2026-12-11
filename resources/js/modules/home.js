export function initHomePage({ onResetExternalSearch = null } = {}) {
    initHeroCarousel();
    initYouTubeFacade();
    return initCatalogFilter(onResetExternalSearch);
}

function initYouTubeFacade() {
    const facade = document.getElementById('company-youtube-facade');
    if (!facade) return;
    const playBtn = facade.querySelector('[data-play-youtube]');
    const videoId = facade.dataset.youtubeId;
    if (!playBtn || !videoId) return;

    playBtn.addEventListener('click', () => {
        const iframe = document.createElement('iframe');
        iframe.className = 'w-full h-full block';
        iframe.src = `https://www.youtube-nocookie.com/embed/${videoId}?autoplay=1&rel=0`;
        iframe.title = 'PT. Eka Maju Mesinindo — Company Profile Video';
        iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
        iframe.referrerPolicy = 'strict-origin-when-cross-origin';
        iframe.allowFullscreen = true;
        facade.innerHTML = '';
        facade.appendChild(iframe);
    }, { once: true });
}

function initHeroCarousel() {
    const heroCarousel = document.getElementById('hero-banner-carousel');
    const heroTrack = document.getElementById('hero-carousel-track');
    const heroTotal = heroTrack ? heroTrack.children.length : 0;
    if (!heroCarousel || heroTotal === 0) return;

    const heroDots = Array.from(heroCarousel.querySelectorAll('[data-hero-dot]'));
    const heroState = {
        current: 0,
        total: heroTotal,
        autoplay: true,
        isHovered: false,
        duration: 5000,
        elapsed: 0,
    };

    const updateHeroBanner = () => {
        if (heroTrack) heroTrack.style.transform = `translateX(-${heroState.current * 100}%)`;
        heroDots.forEach((dot, idx) => {
            const isActive = idx === heroState.current;
            if (isActive) {
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.removeAttribute('aria-current');
            }
            dot.classList.toggle('w-7', isActive);
            dot.classList.toggle('bg-primary', isActive);
            dot.classList.toggle('shadow-sm', isActive);
            dot.classList.toggle('w-2.5', !isActive);
            dot.classList.toggle('bg-white/80', !isActive);
            dot.classList.toggle('hover:bg-white', !isActive);
        });
    };

    const goToHeroSlide = (index) => {
        heroState.current = ((index % heroState.total) + heroState.total) % heroState.total;
        heroState.elapsed = 0;
        updateHeroBanner();
    };

    document.getElementById('hero-carousel-prev')?.addEventListener('click', () => goToHeroSlide(heroState.current - 1));
    document.getElementById('hero-carousel-next')?.addEventListener('click', () => goToHeroSlide(heroState.current + 1));
    heroDots.forEach((dot) => {
        dot.addEventListener('click', () => goToHeroSlide(Number(dot.dataset.heroDot || 0)));
    });

    heroCarousel.addEventListener('mouseenter', () => { heroState.isHovered = true; });
    heroCarousel.addEventListener('mouseleave', () => { heroState.isHovered = false; });
    heroCarousel.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') {
            e.preventDefault();
            goToHeroSlide(heroState.current + 1);
        } else if (e.key === 'ArrowLeft') {
            e.preventDefault();
            goToHeroSlide(heroState.current - 1);
        }
    });

    let heroTouchStartX = 0;
    heroCarousel.addEventListener('touchstart', (e) => {
        heroTouchStartX = e.touches[0].clientX;
    }, { passive: true });
    heroCarousel.addEventListener('touchend', (e) => {
        const diff = heroTouchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 40) {
            goToHeroSlide(diff > 0 ? heroState.current + 1 : heroState.current - 1);
        }
    }, { passive: true });

    updateHeroBanner();
    setInterval(() => {
        if (!heroState.autoplay || heroState.isHovered) return;
        heroState.elapsed += 100;
        if (heroState.elapsed >= heroState.duration) {
            goToHeroSlide(heroState.current + 1);
        }
    }, 100);
}

function initCatalogFilter(onResetExternalSearch) {
    const gridEl = document.getElementById('product-grid');
    if (!gridEl) return { setSearchQuery: () => { } };

    let activeCategory = 'all';
    let searchQuery = '';
    let catalogSkeletonTimer = null;

    const filterCatalog = () => {
        const cards = document.querySelectorAll('[data-machine-card]');
        const emptyState = document.getElementById('product-empty');
        const countEl = document.getElementById('catalog-result-count');
        if (!cards.length) return;

        const initialLimit = Number(gridEl.dataset.initialLimit || 6);
        const query = searchQuery.trim().toLowerCase();
        const shouldLimit = !query && initialLimit > 0;

        let matchedCount = 0;
        let visibleCount = 0;

        cards.forEach((card) => {
            const cat = card.dataset.category;
            const isPromo = card.dataset.promo === '1';
            const haystack = card.dataset.search || '';

            const matchCategory = activeCategory === 'all'
                ? true
                : activeCategory === 'promo'
                    ? isPromo
                    : cat === activeCategory;

            const matchQuery = !query || haystack.includes(query);
            const matched = matchCategory && matchQuery;

            if (matched) {
                matchedCount += 1;
                const withinLimit = !shouldLimit || matchedCount <= initialLimit;
                card.classList.toggle('hidden', !withinLimit);
                if (withinLimit) {
                    visibleCount += 1;
                    card.classList.add('is-revealed');
                }
            } else {
                card.classList.add('hidden');
            }
        });

        if (countEl) {
            const isEn = window.__EKAMAJU_I18N__?.locale === 'en';
            if (isEn) {
                countEl.textContent = matchedCount > visibleCount
                    ? `SHOWING ${visibleCount} OF ${matchedCount} UNITS`
                    : `SHOWING ${visibleCount} UNITS`;
            } else {
                countEl.textContent = matchedCount > visibleCount
                    ? `MENAMPILKAN ${visibleCount} DARI ${matchedCount} UNIT`
                    : `MENAMPILKAN ${visibleCount} UNIT`;
            }
        }
        if (emptyState) {
            emptyState.classList.toggle('hidden', matchedCount > 0);
        }
    };

    const filterCatalogWithSkeleton = () => {
        const catalogSkeleton = document.getElementById('catalog-skeleton');
        const emptyState = document.getElementById('product-empty');
        if (!catalogSkeleton) {
            filterCatalog();
            return;
        }

        clearTimeout(catalogSkeletonTimer);
        gridEl.classList.add('hidden');
        emptyState?.classList.add('hidden');
        catalogSkeleton.classList.remove('hidden');
        catalogSkeleton.classList.add('grid');

        catalogSkeletonTimer = setTimeout(() => {
            catalogSkeleton.classList.add('hidden');
            catalogSkeleton.classList.remove('grid');
            gridEl.classList.remove('hidden');
            filterCatalog();
        }, 320);
    };

    document.querySelectorAll('.cat-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.cat || 'all';
            document.querySelectorAll('.cat-btn').forEach((b) => {
                b.classList.remove('border-primary', 'bg-primary', 'text-on-primary');
                b.classList.add('border-outline-variant', 'dark:border-cad-dark-line', 'bg-surface', 'dark:bg-cad-dark-card', 'text-on-surface', 'dark:text-inverse-on-surface');
            });
            btn.classList.remove('border-outline-variant', 'dark:border-cad-dark-line', 'bg-surface', 'dark:bg-cad-dark-card', 'text-on-surface', 'dark:text-inverse-on-surface');
            btn.classList.add('border-primary', 'bg-primary', 'text-on-primary');
            filterCatalogWithSkeleton();
        });
    });

    document.getElementById('reset-filter-btn')?.addEventListener('click', () => {
        searchQuery = '';
        if (typeof onResetExternalSearch === 'function') onResetExternalSearch();
        document.querySelector('.cat-btn[data-cat="all"]')?.click();
    });

    filterCatalog();

    return {
        setSearchQuery: (q) => {
            searchQuery = q;
            filterCatalog();
        },
    };
}

