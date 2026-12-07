export function initMediaPage() {
    const mediaGrid = document.getElementById('media-grid');
    if (!mediaGrid) return;

    const filterBtns = Array.from(document.querySelectorAll('.media-filter-btn'));
    const featuredLayout = document.getElementById('media-featured-layout');
    const featuredSlot = document.getElementById('media-featured-slot');
    const sideList = document.getElementById('media-side-list');
    const skeletonGrid = document.getElementById('media-filter-skeleton');
    const emptyBox = document.getElementById('media-empty');
    const countLabel = document.getElementById('media-count-label');

    const articles = Array.isArray(window.__EKAMAJU_MEDIA__) ? window.__EKAMAJU_MEDIA__ : [];
    const assetBase = window.__EKAMAJU_ASSET_BASE__ || '';
    const mediaBase = window.__EKAMAJU_MEDIA_BASE__ || '/media';
    let filterTimer = null;

    const getBadgeClass = (category) => {
        if (category === 'pameran') return 'bg-primary text-on-primary';
        if (category === 'mesin-baru') return 'bg-secondary text-on-secondary';
        return 'bg-on-secondary-container text-on-primary';
    };

    const getImgMode = (imagePosition) => {
        const pos = String(imagePosition || 'object-center');
        return pos.includes('object-contain') ? 'object-contain bg-white p-3 sm:p-4' : `object-cover ${pos}`;
    };

    const renderFeaturedHTML = (article) => {
        const url = `${mediaBase}/${article.id}`;
        return `
            <article data-media-card data-media-category="${article.category}" data-media-id="${article.id}" class="group flex flex-col gap-4">
                <a href="${url}"
                    class="relative block w-full aspect-video rounded-2xl overflow-hidden bg-surface dark:bg-cad-dark-card shadow-md shadow-on-surface/5 dark:shadow-black/30">
                    <img src="${assetBase}/${article.image}" alt="${article.title}" loading="lazy"
                        class="w-full h-full ${getImgMode(article.imagePosition)} transition-transform duration-500 ease-out group-hover:scale-105 select-none" />
                    <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full text-[11px] font-semibold tracking-wide shadow-sm ${getBadgeClass(article.category)}">
                        ${article.categoryLabel}
                    </span>
                </a>
                <div class="space-y-2">
                    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs font-medium text-outline dark:text-outline-variant">
                        <span>${article.date}</span>
                        <span>&bull;</span>
                        <span>${article.meta}</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-on-surface dark:text-white leading-snug group-hover:text-primary dark:group-hover:text-inverse-primary transition">
                        <a href="${url}" class="inline">
                            <span>${article.title}</span>
                            <span class="inline-block ml-1.5 font-normal text-primary dark:text-inverse-primary transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                        </a>
                    </h2>
                    <p class="text-sm text-on-surface-variant dark:text-outline-variant leading-relaxed line-clamp-2 max-w-2xl">
                        ${article.excerpt}
                    </p>
                </div>
            </article>
        `;
    };

    const renderCompactHTML = (article) => {
        const url = `${mediaBase}/${article.id}`;
        return `
            <article data-media-card data-media-category="${article.category}" data-media-id="${article.id}" class="group py-4 first:pt-0 last:pb-0 flex items-start gap-3.5 sm:gap-4">
                <a href="${url}"
                    class="relative shrink-0 w-32 sm:w-36 aspect-video rounded-xl overflow-hidden bg-surface dark:bg-cad-dark-card shadow-sm border border-outline-variant/40 dark:border-cad-dark-line">
                    <img src="${assetBase}/${article.image}" alt="${article.title}" loading="lazy"
                        class="w-full h-full ${getImgMode(article.imagePosition)} transition-transform duration-500 ease-out group-hover:scale-105 select-none" />
                    <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-full text-[9px] font-semibold tracking-wide shadow-sm ${getBadgeClass(article.category)}">
                        ${article.categoryLabel}
                    </span>
                </a>
                <div class="min-w-0 flex-1 space-y-1">
                    <div class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 text-[11px] font-medium text-outline dark:text-outline-variant">
                        <span>${article.date}</span>
                        <span>&bull;</span>
                        <span class="truncate">${article.meta}</span>
                    </div>
                    <h3 class="text-sm sm:text-[15px] font-extrabold tracking-tight text-on-surface dark:text-white leading-snug group-hover:text-primary dark:group-hover:text-inverse-primary transition line-clamp-2">
                        <a href="${url}" class="inline">
                            <span>${article.title}</span>
                            <span class="inline-block ml-1 font-normal text-primary dark:text-inverse-primary transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                        </a>
                    </h3>
                </div>
            </article>
        `;
    };

    const isEn = window.__EKAMAJU_I18N__?.locale === 'en';
    const applyMediaFilter = (slug) => {
        const matched = slug === 'all' ? articles : articles.filter((a) => a.category === slug);

        if (countLabel) {
            countLabel.textContent = isEn
                ? `Showing ${matched.length} articles`
                : `Menampilkan ${matched.length} informasi`;
        }

        if (matched.length === 0) {
            featuredLayout?.classList.add('hidden');
            emptyBox?.classList.remove('hidden');
            return;
        }

        emptyBox?.classList.add('hidden');
        featuredLayout?.classList.remove('hidden');

        if (featuredSlot) featuredSlot.innerHTML = renderFeaturedHTML(matched[0]);
        if (sideList) sideList.innerHTML = matched.slice(1, 5).map(renderCompactHTML).join('');
    };

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const slug = btn.dataset.mediaFilter || 'all';
            filterBtns.forEach((b) => {
                const active = b === btn;
                b.classList.toggle('border-primary', active);
                b.classList.toggle('bg-primary', active);
                b.classList.toggle('text-on-primary', active);
                b.classList.toggle('shadow-sm', active);
                b.classList.toggle('border-outline-variant/70', !active);
                b.classList.toggle('dark:border-cad-dark-line', !active);
                b.classList.toggle('bg-surface', !active);
                b.classList.toggle('dark:bg-cad-dark-card', !active);
                b.classList.toggle('text-on-surface', !active);
                b.classList.toggle('dark:text-inverse-on-surface', !active);
            });

            if (skeletonGrid) {
                clearTimeout(filterTimer);
                mediaGrid.classList.add('hidden');
                emptyBox?.classList.add('hidden');
                skeletonGrid.classList.remove('hidden');
                skeletonGrid.classList.add('grid');

                filterTimer = setTimeout(() => {
                    skeletonGrid.classList.add('hidden');
                    skeletonGrid.classList.remove('grid');
                    mediaGrid.classList.remove('hidden');
                    applyMediaFilter(slug);
                }, 340);
            } else {
                applyMediaFilter(slug);
            }
        });
    });
}

export function initMediaAllPage() {
    const allGrid = document.getElementById('media-all-grid');
    if (!allGrid) return;

    const filterBtns = Array.from(document.querySelectorAll('.media-all-filter-btn'));
    const cards = Array.from(allGrid.querySelectorAll('[data-media-card]'));
    const searchInput = document.getElementById('media-all-search');
    const skeleton = document.getElementById('media-all-skeleton');
    const paginationNav = document.getElementById('media-all-pagination');
    const emptyBox = document.getElementById('media-all-empty');
    const countEl = document.getElementById('media-all-count');
    const resetBtn = document.getElementById('media-all-reset');

    const isEn = window.__EKAMAJU_I18N__?.locale === 'en';
    const perPage = Math.max(1, Number(allGrid.dataset.perPage || 6));
    let activeSlug = 'all';
    let query = '';
    let currentPage = 1;
    let timer = null;

    const buildPageTokens = (current, total) => {
        if (total <= 6) return Array.from({ length: total }, (_, i) => i + 1);
        if (current <= 3) return [1, 2, 3, '...', total - 1, total];
        if (current >= total - 2) return [1, 2, '...', total - 2, total - 1, total];
        return [1, '...', current - 1, current, current + 1, '...', total];
    };

    const renderPagination = (totalItems) => {
        if (!paginationNav) return;
        const totalPages = Math.max(1, Math.ceil(totalItems / perPage));
        if (totalItems === 0) {
            paginationNav.innerHTML = '';
            paginationNav.classList.add('hidden');
            return;
        }
        paginationNav.classList.remove('hidden');

        const isFirst = currentPage <= 1;
        const isLast = currentPage >= totalPages;
        const baseBtn = 'min-w-[36px] h-9 px-2.5 rounded-xl border text-xs sm:text-sm font-semibold inline-flex items-center justify-center transition';
        const idleBtn = 'border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary hover:text-primary dark:hover:border-inverse-primary dark:hover:text-inverse-primary';
        const disabledBtn = 'border-outline-variant/40 dark:border-cad-dark-line/60 bg-elevation-1/60 dark:bg-cad-dark-card/40 text-outline/50 dark:text-outline-variant/40 cursor-not-allowed';
        const activeBtn = 'border-primary bg-primary text-on-primary shadow-sm';

        const tokens = buildPageTokens(currentPage, totalPages);
        const lblFirst = isEn ? 'First Page' : 'Halaman Pertama';
        const lblPrev = isEn ? 'Previous Page' : 'Halaman Sebelumnya';
        const lblNext = isEn ? 'Next Page' : 'Halaman Berikutnya';
        const lblLast = isEn ? 'Last Page' : 'Halaman Terakhir';
        const parts = [
            `<button type="button" data-page="1" ${isFirst ? 'disabled' : ''} aria-label="${lblFirst}" title="${lblFirst}" class="${baseBtn} ${isFirst ? disabledBtn : idleBtn}">&laquo;</button>`,
            `<button type="button" data-page="${Math.max(1, currentPage - 1)}" ${isFirst ? 'disabled' : ''} aria-label="${lblPrev}" title="${lblPrev}" class="${baseBtn} ${isFirst ? disabledBtn : idleBtn}">&lsaquo;</button>`,
        ];

        tokens.forEach((tok) => {
            if (tok === '...') {
                parts.push('<span class="px-1.5 text-xs sm:text-sm font-semibold text-outline dark:text-outline-variant select-none">&hellip;</span>');
            } else {
                const active = tok === currentPage;
                parts.push(`<button type="button" data-page="${tok}" ${active ? 'aria-current="page"' : ''} class="${baseBtn} ${active ? activeBtn : idleBtn}">${tok}</button>`);
            }
        });

        parts.push(
            `<button type="button" data-page="${Math.min(totalPages, currentPage + 1)}" ${isLast ? 'disabled' : ''} aria-label="${lblNext}" title="${lblNext}" class="${baseBtn} ${isLast ? disabledBtn : idleBtn}">&rsaquo;</button>`,
            `<button type="button" data-page="${totalPages}" ${isLast ? 'disabled' : ''} aria-label="${lblLast}" title="${lblLast}" class="${baseBtn} ${isLast ? disabledBtn : idleBtn}">&raquo;</button>`,
        );

        paginationNav.innerHTML = parts.join('');
    };

    const applyAllFilters = () => {
        const q = query.trim().toLowerCase();
        const matchedCards = [];

        cards.forEach((card) => {
            const matchCat = activeSlug === 'all' || card.dataset.mediaCategory === activeSlug;
            const haystack = (card.dataset.mediaSearch || '').toLowerCase();
            if (matchCat && (!q || haystack.includes(q))) {
                matchedCards.push(card);
            } else {
                card.classList.add('hidden');
            }
        });

        const totalItems = matchedCards.length;
        const totalPages = Math.max(1, Math.ceil(totalItems / perPage));
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIdx = (currentPage - 1) * perPage;
        const endIdx = startIdx + perPage;

        matchedCards.forEach((card, idx) => {
            const inPage = idx >= startIdx && idx < endIdx;
            card.classList.toggle('hidden', !inPage);
            if (inPage) card.classList.add('is-revealed');
        });

        if (countEl) {
            if (isEn) {
                countEl.textContent = totalItems === 0
                    ? 'Showing 0 articles'
                    : `Showing ${startIdx + 1}–${Math.min(totalItems, endIdx)} of ${totalItems} articles`;
            } else {
                countEl.textContent = totalItems === 0
                    ? 'Menampilkan 0 informasi'
                    : `Menampilkan ${startIdx + 1}–${Math.min(totalItems, endIdx)} dari ${totalItems} informasi`;
            }
        }
        if (emptyBox) emptyBox.classList.toggle('hidden', totalItems > 0);

        renderPagination(totalItems);
    };

    const runWithSkeleton = (callback, scrollToGrid = false) => {
        if (!skeleton) {
            callback();
            return;
        }
        clearTimeout(timer);
        allGrid.classList.add('hidden');
        emptyBox?.classList.add('hidden');
        skeleton.classList.remove('hidden');
        skeleton.classList.add('grid');

        if (scrollToGrid) {
            allGrid.parentElement?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        timer = setTimeout(() => {
            skeleton.classList.add('hidden');
            skeleton.classList.remove('grid');
            allGrid.classList.remove('hidden');
            callback();
        }, 260);
    };

    const setActiveBtn = (slug) => {
        filterBtns.forEach((b) => {
            const active = b.dataset.mediaAllFilter === slug;
            b.classList.toggle('border-primary', active);
            b.classList.toggle('bg-primary', active);
            b.classList.toggle('text-on-primary', active);
            b.classList.toggle('shadow-sm', active);
            b.classList.toggle('border-outline-variant/70', !active);
            b.classList.toggle('dark:border-cad-dark-line', !active);
            b.classList.toggle('bg-surface', !active);
            b.classList.toggle('dark:bg-cad-dark-card', !active);
            b.classList.toggle('text-on-surface', !active);
            b.classList.toggle('dark:text-inverse-on-surface', !active);
        });
    };

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            activeSlug = btn.dataset.mediaAllFilter || 'all';
            currentPage = 1;
            setActiveBtn(activeSlug);
            runWithSkeleton(applyAllFilters, false);
        });
    });

    paginationNav?.addEventListener('click', (e) => {
        const btn = e.target.closest('button[data-page]');
        if (!btn || btn.disabled) return;
        const nextPage = Number(btn.dataset.page);
        if (!nextPage || nextPage === currentPage) return;
        currentPage = nextPage;
        runWithSkeleton(applyAllFilters, true);
    });

    searchInput?.addEventListener('input', (e) => {
        query = e.target.value;
        currentPage = 1;
        applyAllFilters();
    });

    resetBtn?.addEventListener('click', () => {
        activeSlug = 'all';
        query = '';
        currentPage = 1;
        if (searchInput) searchInput.value = '';
        setActiveBtn('all');
        applyAllFilters();
    });

    applyAllFilters();
}

