export function initProductCategoryPage() {
    const root = document.getElementById('product-category-page');
    const grid = document.getElementById('product-cat-grid');
    if (!root || !grid) return;

    const items = Array.from(grid.querySelectorAll('[data-product-item]'));
    const subSelect = document.getElementById('product-cat-sub-select');
    const searchInput = document.getElementById('product-cat-search');
    const countLabel = document.getElementById('product-cat-count');
    const emptyBox = document.getElementById('product-cat-empty');
    const resetBtn = document.getElementById('product-cat-reset');
    const skeleton = document.getElementById('product-cat-skeleton');

    const isEn = window.__EKAMAJU_I18N__?.locale === 'en';
    let activeSub = subSelect?.value || root.dataset.initialSub || 'all';
    let query = '';
    let timer = null;

    const applyFilters = () => {
        const q = query.trim().toLowerCase();
        let visible = 0;

        items.forEach((el) => {
            const sub = el.dataset.subcategory || '';
            const haystack = el.dataset.search || '';
            const matchSub = activeSub === 'all' || activeSub === '' || sub === activeSub;
            const matchQuery = !q || haystack.includes(q);
            const show = matchSub && matchQuery;

            el.classList.toggle('hidden', !show);
            if (show) {
                visible += 1;
                el.classList.add('is-revealed');
            }
        });

        if (countLabel) {
            countLabel.textContent = isEn
                ? `SHOWING ${visible} UNITS`
                : `MENAMPILKAN ${visible} UNIT`;
        }
        if (emptyBox) emptyBox.classList.toggle('hidden', visible > 0);
    };

    const runWithSkeleton = (cb) => {
        if (!skeleton) {
            cb();
            return;
        }
        clearTimeout(timer);
        grid.classList.add('hidden');
        emptyBox?.classList.add('hidden');
        skeleton.classList.remove('hidden');
        skeleton.classList.add('grid');

        timer = setTimeout(() => {
            skeleton.classList.add('hidden');
            skeleton.classList.remove('grid');
            grid.classList.remove('hidden');
            cb();
        }, 220);
    };

    subSelect?.addEventListener('change', (e) => {
        activeSub = e.target.value || 'all';
        runWithSkeleton(applyFilters);
    });

    searchInput?.addEventListener('input', (e) => {
        query = e.target.value;
        applyFilters();
    });

    resetBtn?.addEventListener('click', () => {
        activeSub = 'all';
        query = '';
        if (searchInput) searchInput.value = '';
        if (subSelect) subSelect.value = 'all';
        applyFilters();
    });

    applyFilters();
}

