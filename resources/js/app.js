import './bootstrap';

/*************************************************************************
 * 1. UTILITAS: TOAST NOTIFICATION & SAFE CLIPBOARD COPY
 *************************************************************************/
function showToast(message, type = 'info') {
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

function copyTextSafe(text) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text)
            .then(() => showToast(`DISALIN: ${text}`, 'success'))
            .catch(() => fallbackCopy(text));
        return;
    }
    fallbackCopy(text);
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

/*************************************************************************
 * 2. GENERATOR SVG BLUEPRINT SKEMATIS PER DIVISI MESIN
 *************************************************************************/
function getCategoryWireframeSVG(category) {
    const commonAttrs =
        'class="w-full h-36 text-secondary dark:text-inverse-primary" viewBox="0 0 260 120" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round"';

    if (category === 'grafika') {
        return `
            <svg ${commonAttrs}>
                <line x1="16" y1="102" x2="244" y2="102" stroke-dasharray="3 3" opacity="0.45"></line>
                <rect x="24" y="64" width="52" height="38" rx="3"></rect>
                <line x1="28" y1="74" x2="72" y2="74" stroke-dasharray="2 2"></line>
                <line x1="28" y1="84" x2="72" y2="84" stroke-dasharray="2 2"></line>
                <rect x="86" y="22" width="88" height="80" rx="4"></rect>
                <rect x="98" y="34" width="64" height="22" rx="2" stroke-width="1.8"></rect>
                <line x1="112" y1="56" x2="112" y2="72"></line>
                <line x1="148" y1="56" x2="148" y2="72"></line>
                <rect x="96" y="72" width="68" height="10" rx="1.5"></rect>
                <circle cx="130" cy="45" r="5"></circle>
                <rect x="184" y="54" width="50" height="48" rx="3"></rect>
                <path d="M76 74 H86 M174 74 H184"></path>
                <path d="M192 66 H226 M192 76 H226 M192 86 H226" opacity="0.65"></path>
                <text x="90" y="16" fill="currentColor" stroke="none" font-family="Poppins, sans-serif" font-size="8" opacity="0.7">DIE-CUTTING PLATEN UNIT</text>
            </svg>
        `;
    }

    if (category === 'pengemas') {
        return `
            <svg ${commonAttrs}>
                <line x1="16" y1="102" x2="244" y2="102" stroke-dasharray="3 3" opacity="0.45"></line>
                <rect x="30" y="58" width="200" height="44" rx="4"></rect>
                <circle cx="96" cy="58" r="26"></circle>
                <circle cx="96" cy="58" r="10" stroke-dasharray="3 2"></circle>
                <circle cx="164" cy="58" r="22"></circle>
                <circle cx="164" cy="58" r="8"></circle>
                <path d="M52 24 H70 L66 46 H56 Z"></path>
                <path d="M188 26 H208 L204 48 H192 Z"></path>
                <line x1="96" y1="32" x2="96" y2="84" opacity="0.35"></line>
                <line x1="70" y1="58" x2="122" y2="58" opacity="0.35"></line>
                <rect x="44" y="70" width="32" height="18" rx="2"></rect>
                <text x="112" y="16" fill="currentColor" stroke="none" font-family="Poppins, sans-serif" font-size="8" opacity="0.7">ROTARY FORMING TURRET</text>
            </svg>
        `;
    }

    if (category === 'plastik') {
        return `
            <svg ${commonAttrs}>
                <line x1="16" y1="102" x2="244" y2="102" stroke-dasharray="3 3" opacity="0.45"></line>
                <rect x="24" y="76" width="212" height="26" rx="3"></rect>
                <rect x="32" y="34" width="14" height="42" rx="2"></rect>
                <rect x="82" y="34" width="14" height="42" rx="2"></rect>
                <rect x="112" y="38" width="14" height="38" rx="2"></rect>
                <line x1="46" y1="42" x2="112" y2="42"></line>
                <line x1="46" y1="68" x2="112" y2="68"></line>
                <path d="M46 55 L64 46 L82 55 L64 64 Z" opacity="0.8"></path>
                <rect x="134" y="49" width="84" height="12" rx="2"></rect>
                <path d="M186 24 H210 L202 49 H194 Z"></path>
                <circle cx="156" cy="55" r="3"></circle>
                <rect x="218" y="44" width="14" height="22" rx="2"></rect>
                <text x="128" y="16" fill="currentColor" stroke="none" font-family="Poppins, sans-serif" font-size="8" opacity="0.7">CLAMPING &amp; INJECTION AXIS</text>
            </svg>
        `;
    }

    return `
        <svg ${commonAttrs}>
            <line x1="16" y1="102" x2="244" y2="102" stroke-dasharray="3 3" opacity="0.45"></line>
            <rect x="22" y="54" width="44" height="48" rx="3"></rect>
            <rect x="74" y="46" width="54" height="56" rx="3"></rect>
            <rect x="136" y="46" width="48" height="56" rx="3"></rect>
            <rect x="192" y="58" width="46" height="44" rx="3"></rect>
            <line x1="22" y1="66" x2="238" y2="66" stroke-width="1.8"></line>
            <circle cx="88" cy="56" r="5"></circle>
            <circle cx="114" cy="56" r="5"></circle>
            <circle cx="152" cy="56" r="5"></circle>
            <circle cx="170" cy="56" r="5"></circle>
            <path d="M88 30 L102 22 L116 30 L102 38 Z"></path>
            <path d="M152 30 L166 22 L180 30 L166 38 Z" stroke-dasharray="2 2"></path>
            <text x="72" y="16" fill="currentColor" stroke="none" font-family="Poppins, sans-serif" font-size="8" opacity="0.7">CORRUGATED &amp; FOLDER GLUER LINE</text>
        </svg>
    `;
}

/*************************************************************************
 * 3. INISIALISASI APLIKASI FRONTEND
 *************************************************************************/
document.addEventListener('DOMContentLoaded', () => {
    const data = window.__EKAMAJU_DATA__ || { machines: [], slidesCount: 0 };
    const machines = data.machines || [];

    let activeCategory = 'all';
    let searchQuery = '';
    let rfqCart = [];
    let selectedTenor = 36;
    let currentModalMachineId = null;

    // 4A. Hydrate semua slot SVG Wireframe Skematis
    document.querySelectorAll('[data-wireframe-svg]').forEach((el) => {
        el.innerHTML = getCategoryWireframeSVG(el.dataset.wireframeSvg);
    });

    // 4B. Filter Katalog Real-Time (Server-rendered cards)
    let showAllProducts = false;

    function filterCatalog() {
        const gridEl = document.getElementById('product-grid');
        const cards = document.querySelectorAll('[data-machine-card]');
        const emptyState = document.getElementById('product-empty');
        const countEl = document.getElementById('catalog-result-count');
        const toggleWrap = document.getElementById('toggle-all-products-wrap');
        const toggleLabel = document.getElementById('toggle-all-products-label');
        const toggleIcon = document.getElementById('toggle-all-products-icon');
        if (!cards.length) return;

        const initialLimit = Number(gridEl?.dataset.initialLimit || 6);
        const query = searchQuery.trim().toLowerCase();
        const shouldLimit = !showAllProducts && !query && initialLimit > 0;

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
            countEl.textContent =
                matchedCount > visibleCount
                    ? `MENAMPILKAN ${visibleCount} DARI ${matchedCount} UNIT`
                    : `MENAMPILKAN ${visibleCount} UNIT`;
        }
        if (emptyState) {
            emptyState.classList.toggle('hidden', matchedCount > 0);
        }
        if (toggleWrap) {
            const hasOverflow = !query && matchedCount > initialLimit;
            toggleWrap.classList.toggle('hidden', !hasOverflow);
            if (toggleLabel) {
                toggleLabel.textContent = showAllProducts
                    ? 'Tampilkan Lebih Sedikit'
                    : 'Lihat Semua Produk';
            }
            if (toggleIcon) {
                toggleIcon.classList.toggle('rotate-180', showAllProducts);
            }
        }
    }

    // 4C. Navigasi ke Halaman Detail Produk (Modal Detail Produk sudah dihapus)
    function openMachineModal(machineId) {
        const machine = machines.find((m) => m.id === machineId);
        if (!machine) return;
        const slug = machine.slug || machine.id;
        window.location.href = `/product/${machine.category}/${slug}`;
    }

    function closeMachineModal() {
        // Modal detail produk telah dihapus; detail dibuka di halaman /product/{category}/{slug}
    }

    // 4D. Keranjang Permintaan Penawaran (RFQ Cart)
    function updateCartUI() {
        const badge = document.getElementById('cart-count-badge');
        const list = document.getElementById('cart-items-list');
        const form = document.getElementById('rfq-checkout-form');

        const totalUnits = rfqCart.reduce((acc, item) => acc + item.qty, 0);
        if (badge) badge.textContent = String(totalUnits);
        if (!list) return;

        if (rfqCart.length === 0) {
            const productUrl = list.dataset.productUrl || '/product';
            list.innerHTML = `
                <div class="p-6 rounded-2xl border border-dashed border-outline-variant dark:border-cad-dark-line text-center space-y-3">
                    <div class="font-mono text-xs text-outline dark:text-outline-variant">KERANJANG MASIH KOSONG</div>
                    <p class="text-xs text-on-surface-variant dark:text-outline-variant">Pilih mesin yang Anda inginkan.</p>
                    <div class="pt-1">
                        <a href="${productUrl}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-secondary dark:hover:bg-tertiary shadow-md shadow-primary/20 transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                            <span>Product</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>
                </div>
            `;
            if (form) form.classList.add('hidden');
            return;
        }

        list.innerHTML = rfqCart
            .map((entry) => {
                const machine = machines.find((m) => m.id === entry.id);
                if (!machine) return '';
                return `
                    <div class="p-3.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-elevation-1/70 dark:bg-cad-dark-bg/60 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-mono text-[11px] text-primary dark:text-inverse-primary font-semibold">${machine.code}</div>
                            <div class="text-xs font-medium text-on-surface dark:text-white truncate">${machine.name}</div>
                            <div class="font-mono text-[10px] text-outline dark:text-outline-variant mt-0.5">${machine.categoryLabel}</div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" data-cart-dec="${entry.id}" class="w-7 h-7 rounded-lg border border-outline-variant dark:border-cad-dark-line font-mono text-xs hover:border-primary">-</button>
                            <span class="w-6 text-center font-mono text-xs font-semibold">${entry.qty}</span>
                            <button type="button" data-cart-inc="${entry.id}" class="w-7 h-7 rounded-lg border border-outline-variant dark:border-cad-dark-line font-mono text-xs hover:border-primary">+</button>
                            <button type="button" data-cart-rem="${entry.id}" class="ml-1 p-1.5 text-outline hover:text-notification" aria-label="Hapus">&times;</button>
                        </div>
                    </div>
                `;
            })
            .join('');

        if (form) form.classList.remove('hidden');
    }

    function addToCart(machineId) {
        const machine = machines.find((m) => m.id === machineId);
        if (!machine) return;

        const existing = rfqCart.find((item) => item.id === machineId);
        if (existing) {
            existing.qty += 1;
        } else {
            rfqCart.push({ id: machineId, qty: 1 });
        }

        const successBox = document.getElementById('rfq-success-box');
        const itemsList = document.getElementById('cart-items-list');
        if (successBox && !successBox.classList.contains('hidden')) {
            successBox.classList.add('hidden');
            if (itemsList) itemsList.classList.remove('hidden');
        }

        updateCartUI();
        showToast(`+ ${machine.code} ditambahkan ke Keranjang RFQ`, 'success');
    }

    // Delegasi klik global untuk tombol kembali, machine modal, RFQ cart, & slide secondary action
    const pageMain = document.getElementById('page-main');
    const pageBar = document.getElementById('page-transition-bar');
    const prefersReducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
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

            // Terapkan segera di balik skeleton screen & ulangi setelah layout/gambar selesai
            applyScroll();
            requestAnimationFrame(applyScroll);
            setTimeout(applyScroll, 180);
            window.addEventListener('load', applyScroll, { once: true });
        } catch {
            // Abaikan jika sessionStorage tidak tersedia
        }
    };

    restorePreviousScrollIfRequested();
    window.addEventListener('pagehide', saveCurrentScrollPosition);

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

        // Langsung berpindah agar hanya 1 skeleton screen milik halaman tujuan yang tampil
        action();
    };

    // Reset state saat halaman dikembalikan dari bfcache (tombol Back/Forward browser)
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
                // Fallback ke href bawaan jika referrer tidak valid
            }
            if (targetUrl) {
                navigateSmoothly(() => {
                    window.location.href = targetUrl;
                });
            }
            return;
        }

        // Smooth page transition untuk semua tautan internal antar-halaman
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
                        return;
                    }
                } catch {
                    // Abaikan jika URL tidak valid
                }
            }
        }

        const openBtn = e.target.closest('[data-open-machine]');
        if (openBtn) {
            openMachineModal(openBtn.dataset.openMachine);
            return;
        }

        const addBtn = e.target.closest('[data-add-rfq]');
        if (addBtn) {
            addToCart(addBtn.dataset.addRfq);
            return;
        }

        const decBtn = e.target.closest('[data-cart-dec]');
        if (decBtn) {
            const item = rfqCart.find((i) => i.id === decBtn.dataset.cartDec);
            if (item) {
                item.qty -= 1;
                if (item.qty <= 0) rfqCart = rfqCart.filter((i) => i.id !== item.id);
                updateCartUI();
            }
            return;
        }

        const incBtn = e.target.closest('[data-cart-inc]');
        if (incBtn) {
            const item = rfqCart.find((i) => i.id === incBtn.dataset.cartInc);
            if (item) {
                item.qty += 1;
                updateCartUI();
            }
            return;
        }

        const remBtn = e.target.closest('[data-cart-rem]');
        if (remBtn) {
            rfqCart = rfqCart.filter((i) => i.id !== remBtn.dataset.cartRem);
            updateCartUI();
            return;
        }

        const slideAction = e.target.closest('[data-slide-action-type]');
        if (slideAction) {
            const type = slideAction.dataset.slideActionType;
            const val = slideAction.dataset.slideActionValue;
            if (type === 'filter') {
                const catBtn = document.querySelector(`.cat-btn[data-cat="${val}"]`);
                if (catBtn) catBtn.click();
                document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
            }
        }
    });

    // 4E-0. Hero Partner Banner Carousel
    const heroCarousel = document.getElementById('hero-banner-carousel');
    const heroTrack = document.getElementById('hero-carousel-track');
    const heroTotal = heroTrack ? heroTrack.children.length : 0;
    if (heroCarousel && heroTotal > 0) {
        const heroState = {
            current: 0,
            total: heroTotal,
            autoplay: true,
            isHovered: false,
            elapsed: 0,
            duration: 5000,
            touchStartX: 0,
            touchDeltaX: 0,
        };

        const heroDots = Array.from(heroCarousel.querySelectorAll('[data-hero-dot]'));

        const updateHeroBanner = () => {
            if (heroTrack) heroTrack.style.transform = `translateX(-${heroState.current * 100}%)`;
            heroDots.forEach((dot, idx) => {
                const isActive = idx === heroState.current;
                dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
                dot.classList.toggle('w-7', isActive);
                dot.classList.toggle('bg-primary', isActive);
                dot.classList.toggle('shadow-sm', isActive);
                dot.classList.toggle('w-2.5', !isActive);
                dot.classList.toggle('bg-white/70', !isActive);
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
            if (e.key === 'ArrowLeft') goToHeroSlide(heroState.current - 1);
            if (e.key === 'ArrowRight') goToHeroSlide(heroState.current + 1);
        });

        heroCarousel.addEventListener('touchstart', (e) => {
            if (e.touches.length === 1) {
                heroState.touchStartX = e.touches[0].clientX;
                heroState.touchDeltaX = 0;
            }
        }, { passive: true });
        heroCarousel.addEventListener('touchmove', (e) => {
            if (e.touches.length === 1) {
                heroState.touchDeltaX = e.touches[0].clientX - heroState.touchStartX;
            }
        }, { passive: true });
        heroCarousel.addEventListener('touchend', () => {
            if (Math.abs(heroState.touchDeltaX) > 45) {
                goToHeroSlide(heroState.current + (heroState.touchDeltaX < 0 ? 1 : -1));
            }
            heroState.touchDeltaX = 0;
        });

        updateHeroBanner();
        setInterval(() => {
            if (!heroState.autoplay || heroState.isHovered) return;
            heroState.elapsed += 100;
            if (heroState.elapsed >= heroState.duration) {
                goToHeroSlide(heroState.current + 1);
            }
        }, 100);
    }

    // 4E. Showcase Carousel Engine
    const carouselContainer = document.getElementById('showcase-carousel');
    if (carouselContainer && data.slidesCount > 0) {
        const carouselState = {
            current: 0,
            total: data.slidesCount,
            autoplay: true,
            isHovered: false,
            elapsed: 0,
            duration: 6000,
            touchStartX: 0,
            touchDeltaX: 0,
        };

        const track = document.getElementById('carousel-track');
        const counter = document.getElementById('carousel-counter');
        const progress = document.getElementById('carousel-progress-bar');

        function updateCarouselPosition() {
            if (track) track.style.transform = `translateX(-${carouselState.current * 100}%)`;
            if (counter) counter.textContent = `0${carouselState.current + 1} / 0${carouselState.total}`;
            if (progress) progress.style.width = '0%';

            document.querySelectorAll('.carousel-tab-btn').forEach((btn, idx) => {
                const active = idx === carouselState.current;
                btn.classList.toggle('bg-surface', active);
                btn.classList.toggle('dark:bg-cad-dark-card', active);
                btn.classList.toggle('border-t-2', active);
                btn.classList.toggle('border-t-primary', active);
                btn.classList.toggle('dark:border-t-inverse-primary', active);
            });
        }

        function goToSlide(index) {
            carouselState.current = ((index % carouselState.total) + carouselState.total) % carouselState.total;
            carouselState.elapsed = 0;
            updateCarouselPosition();
        }

        document.querySelectorAll('.carousel-tab-btn').forEach((btn) => {
            btn.addEventListener('click', () => goToSlide(Number(btn.dataset.slideIdx)));
        });

        document.getElementById('carousel-prev-btn')?.addEventListener('click', () => goToSlide(carouselState.current - 1));
        document.getElementById('carousel-next-btn')?.addEventListener('click', () => goToSlide(carouselState.current + 1));

        const autoBtn = document.getElementById('carousel-autoplay-btn');
        autoBtn?.addEventListener('click', () => {
            carouselState.autoplay = !carouselState.autoplay;
            autoBtn.textContent = carouselState.autoplay ? 'Auto: ON' : 'Auto: OFF';
            if (!carouselState.autoplay && progress) progress.style.width = '0%';
        });

        carouselContainer.addEventListener('mouseenter', () => { carouselState.isHovered = true; });
        carouselContainer.addEventListener('mouseleave', () => { carouselState.isHovered = false; });
        carouselContainer.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') goToSlide(carouselState.current - 1);
            if (e.key === 'ArrowRight') goToSlide(carouselState.current + 1);
        });

        carouselContainer.addEventListener('touchstart', (e) => {
            if (e.touches.length === 1) {
                carouselState.touchStartX = e.touches[0].clientX;
                carouselState.touchDeltaX = 0;
            }
        }, { passive: true });
        carouselContainer.addEventListener('touchmove', (e) => {
            if (e.touches.length === 1) {
                carouselState.touchDeltaX = e.touches[0].clientX - carouselState.touchStartX;
            }
        }, { passive: true });
        carouselContainer.addEventListener('touchend', () => {
            if (Math.abs(carouselState.touchDeltaX) > 45) {
                goToSlide(carouselState.current + (carouselState.touchDeltaX < 0 ? 1 : -1));
            }
            carouselState.touchDeltaX = 0;
        });

        updateCarouselPosition();
        setInterval(() => {
            if (!carouselState.autoplay || carouselState.isHovered) return;
            carouselState.elapsed += 100;
            if (progress) progress.style.width = `${Math.min(100, (carouselState.elapsed / carouselState.duration) * 100)}%`;
            if (carouselState.elapsed >= carouselState.duration) {
                goToSlide(carouselState.current + 1);
            }
        }, 100);
    }

    // 4F. Simulator Pembiayaan Mesin
    function formatRupiah(amount) {
        return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
    }

    function recalcFinancing() {
        const priceInput = document.getElementById('sim-price');
        const dpInput = document.getElementById('sim-dp');
        if (!priceInput || !dpInput) return;

        const totalPrice = Number(priceInput.value) * 1000000;
        const dpPct = Number(dpInput.value);
        const dpAmount = totalPrice * (dpPct / 100);
        const principal = totalPrice - dpAmount;
        const monthlyInstallment = (principal / selectedTenor) + (principal * 0.0072);

        document.getElementById('sim-price-val').textContent = formatRupiah(totalPrice);
        document.getElementById('sim-dp-val').textContent = `${dpPct}%`;
        document.getElementById('sim-dp-rp').textContent = formatRupiah(dpAmount);
        document.getElementById('sim-monthly-rp').textContent = formatRupiah(monthlyInstallment);
    }

    document.getElementById('sim-price')?.addEventListener('input', recalcFinancing);
    document.getElementById('sim-dp')?.addEventListener('input', recalcFinancing);
    document.querySelectorAll('.tenor-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedTenor = Number(btn.dataset.tenor);
            document.querySelectorAll('.tenor-btn').forEach((b) => {
                b.className = 'tenor-btn py-2 rounded-xl border border-outline-variant dark:border-cad-dark-line font-mono text-xs text-on-surface dark:text-inverse-on-surface hover:border-primary transition';
            });
            btn.className = 'tenor-btn py-2 rounded-xl border border-primary bg-primary font-mono text-xs text-on-primary transition';
            recalcFinancing();
        });
    });

    // 4G. Filter Kategori & Search Listeners (dengan Shimmer Skeleton transisi)
    const productGrid = document.getElementById('product-grid');
    const catalogSkeleton = document.getElementById('catalog-skeleton');
    let catalogSkeletonTimer = null;

    function filterCatalogWithSkeleton() {
        if (!productGrid || !catalogSkeleton) {
            filterCatalog();
            return;
        }

        clearTimeout(catalogSkeletonTimer);
        productGrid.classList.add('hidden');
        document.getElementById('product-empty')?.classList.add('hidden');
        catalogSkeleton.classList.remove('hidden');
        catalogSkeleton.classList.add('grid');

        catalogSkeletonTimer = setTimeout(() => {
            catalogSkeleton.classList.add('hidden');
            catalogSkeleton.classList.remove('grid');
            productGrid.classList.remove('hidden');
            filterCatalog();
        }, 450);
    }

    document.querySelectorAll('.cat-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            activeCategory = btn.dataset.cat;
            document.querySelectorAll('.cat-btn').forEach((b) => {
                b.classList.remove('border-primary', 'bg-primary', 'text-on-primary');
                b.classList.add('border-outline-variant', 'dark:border-cad-dark-line', 'bg-surface', 'dark:bg-cad-dark-card', 'text-on-surface', 'dark:text-inverse-on-surface');
            });
            btn.classList.remove('border-outline-variant', 'dark:border-cad-dark-line', 'bg-surface', 'dark:bg-cad-dark-card', 'text-on-surface', 'dark:text-inverse-on-surface');
            btn.classList.add('border-primary', 'bg-primary', 'text-on-primary');
            filterCatalogWithSkeleton();
        });
    });

    document.getElementById('product-search')?.addEventListener('input', (e) => {
        searchQuery = e.target.value;
        filterCatalog();
    });

    document.getElementById('toggle-all-products-btn')?.addEventListener('click', () => {
        showAllProducts = !showAllProducts;
        filterCatalogWithSkeleton();
    });

    document.getElementById('reset-filter-btn')?.addEventListener('click', () => {
        activeCategory = 'all';
        searchQuery = '';
        showAllProducts = false;
        ['product-search', 'nav-search-input', 'mobile-search-input'].forEach((id) => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });
        document.getElementById('nav-search-clear')?.classList.add('hidden');
        document.querySelector('.cat-btn[data-cat="all"]')?.click();
    });

    // 4H. Animated Theme Toggle (Circular Reveal + Icon Morph + Persistence)
    const themeToggleBtn = document.getElementById('theme-toggle');
    if (themeToggleBtn) {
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

            // Gunakan View Transitions API (efek gelombang melingkar dari posisi tombol)
            if (typeof document.startViewTransition === 'function' && !prefersReduced) {
                const rect = themeToggleBtn.getBoundingClientRect();
                const x = e.clientX || rect.left + rect.width / 2;
                const y = e.clientY || rect.top + rect.height / 2;
                const endRadius = Math.hypot(
                    Math.max(x, window.innerWidth - x),
                    Math.max(y, window.innerHeight - y),
                );

                const transition = document.startViewTransition(() => {
                    applyTheme();
                });

                transition.ready.then(() => {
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
                });
            } else {
                // Fallback halus untuk browser tanpa View Transitions API
                document.documentElement.classList.add('theme-transitioning');
                applyTheme();
                setTimeout(() => document.documentElement.classList.remove('theme-transitioning'), 450);
            }
        });
    }

    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileSearchPanel = document.getElementById('mobile-search-panel');
    let mobileSearchOpen = false;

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

    mobileMenuBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
        setMobileSearchOpen(false);
        setMobileMenuOpen(!isOpen);
    });
    document.querySelectorAll('.mobile-nav-link').forEach((link) => {
        link.addEventListener('click', () => setMobileMenuOpen(false));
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
            && !document.getElementById('mobile-search-btn')?.contains(e.target)
        ) {
            setMobileSearchOpen(false);
        }
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (mobileMenuBtn?.getAttribute('aria-expanded') === 'true') setMobileMenuOpen(false);
            if (mobileSearchOpen) setMobileSearchOpen(false);
        }
    });

    // Dropdown Desktop: Perusahaan (klik + hover + tutup saat klik di luar / Escape)
    const companyDropdown = document.getElementById('nav-company-dropdown');
    const companyBtn = document.getElementById('nav-company-btn');
    const companyMenu = document.getElementById('nav-company-menu');
    const companyChevron = document.getElementById('nav-company-chevron');

    const closeCompanyDropdown = () => {
        if (!companyMenu || !companyBtn) return;
        companyMenu.classList.add('hidden');
        companyBtn.setAttribute('aria-expanded', 'false');
        companyChevron?.classList.remove('rotate-180');
    };

    companyBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        const isHidden = companyMenu?.classList.contains('hidden');
        if (isHidden) {
            companyMenu?.classList.remove('hidden');
            companyBtn.setAttribute('aria-expanded', 'true');
            companyChevron?.classList.add('rotate-180');
        } else {
            closeCompanyDropdown();
        }
    });

    document.querySelectorAll('.nav-dropdown-link').forEach((link) => {
        link.addEventListener('click', closeCompanyDropdown);
    });

    document.addEventListener('click', (e) => {
        if (companyDropdown && !companyDropdown.contains(e.target)) {
            closeCompanyDropdown();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeCompanyDropdown();
    });

    // Accordion Mobile: Perusahaan
    const mobileCompanyBtn = document.getElementById('mobile-company-btn');
    const mobileCompanySubmenu = document.getElementById('mobile-company-submenu');
    const mobileCompanyChevron = document.getElementById('mobile-company-chevron');

    mobileCompanyBtn?.addEventListener('click', () => {
        const isHidden = mobileCompanySubmenu?.classList.toggle('hidden');
        mobileCompanyBtn.setAttribute('aria-expanded', String(!isHidden));
        mobileCompanyChevron?.classList.toggle('rotate-180', !isHidden);
    });

    // Link Navbar Filter Katalog (Semua Produk / Promosi Produk)
    document.querySelectorAll('[data-nav-filter]').forEach((link) => {
        link.addEventListener('click', () => {
            const cat = link.dataset.navFilter;
            const catBtn = document.querySelector(`.cat-btn[data-cat="${cat}"]`);
            if (catBtn) {
                catBtn.click();
            } else {
                activeCategory = cat;
                document.querySelectorAll('.cat-btn').forEach((b) => {
                    b.classList.remove('border-primary', 'bg-primary', 'text-on-primary');
                    b.classList.add('border-outline-variant', 'dark:border-cad-dark-line', 'bg-surface', 'dark:bg-cad-dark-card', 'text-on-surface', 'dark:text-inverse-on-surface');
                });
                filterCatalog();
            }
        });
    });

    // Navbar Live Filter Search (Desktop & Mobile)
    const navSearchWrapper = document.getElementById('nav-search-wrapper');
    const navSearchInput = document.getElementById('nav-search-input');
    const navSearchClear = document.getElementById('nav-search-clear');
    const navSearchPanel = document.getElementById('nav-search-panel');
    const navSearchResults = document.getElementById('nav-search-results');
    const navSearchCount = document.getElementById('nav-search-count');
    const mobileSearchInput = document.getElementById('mobile-search-input');
    const mobileSearchBtn = document.getElementById('mobile-search-btn');
    const catalogSearchInput = document.getElementById('product-search');

    const syncCategoryChips = (cat) => {
        document.querySelectorAll('.nav-search-cat-btn').forEach((b) => {
            const isActive = b.dataset.navSearchCat === cat;
            b.classList.toggle('border-primary', isActive);
            b.classList.toggle('bg-primary', isActive);
            b.classList.toggle('text-on-primary', isActive);
            b.classList.toggle('border-outline-variant', !isActive);
            b.classList.toggle('dark:border-cad-dark-line', !isActive);
            b.classList.toggle('bg-surface', !isActive);
            b.classList.toggle('dark:bg-cad-dark-card', !isActive);
            b.classList.toggle('text-on-surface', !isActive);
            b.classList.toggle('dark:text-inverse-on-surface', !isActive);
        });
    };

    const renderNavSearchResults = () => {
        if (!navSearchResults) return;
        const query = searchQuery.trim().toLowerCase();

        const matched = machines.filter((m) => {
            const matchCat = activeCategory === 'all'
                ? true
                : activeCategory === 'promo'
                    ? Boolean(m.isPromo)
                    : m.category === activeCategory;
            const haystack = `${m.code} ${m.name} ${m.brand} ${m.categoryLabel} ${m.shortDesc}`.toLowerCase();
            const matchQuery = !query || haystack.includes(query);
            return matchCat && matchQuery;
        });

        if (navSearchCount) {
            navSearchCount.textContent = `${matched.length} unit`;
        }

        if (matched.length === 0) {
            navSearchResults.innerHTML = `
                <div class="p-4 text-center text-xs text-outline dark:text-outline-variant">
                    Tidak ada mesin yang cocok dengan pencarian Anda.
                </div>
            `;
            return;
        }

        navSearchResults.innerHTML = matched
            .slice(0, 6)
            .map((m) => `
                <div class="px-3 py-2.5 hover:bg-elevation-1 dark:hover:bg-cad-dark-bg/70 flex items-center justify-between gap-2 transition">
                    <button type="button" data-nav-open-machine="${m.id}" class="min-w-0 flex-1 text-left">
                        <div class="flex items-center gap-1.5">
                            <span class="text-[11px] font-semibold text-primary dark:text-inverse-primary">${m.code}</span>
                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-elevation-2 dark:bg-cad-dark-bg text-on-surface-variant dark:text-outline-variant">${m.categoryLabel}</span>
                        </div>
                        <div class="text-xs font-medium text-on-surface dark:text-white truncate mt-0.5">${m.name}</div>
                    </button>
                    <button type="button" data-add-rfq="${m.id}"
                        class="shrink-0 px-2 py-1 rounded-lg bg-primary text-on-primary text-[10px] font-semibold hover:bg-secondary transition">
                        + RFQ
                    </button>
                </div>
            `)
            .join('');
    };

    const syncSearchValue = (value, source) => {
        searchQuery = value;
        if (navSearchInput && source !== navSearchInput) navSearchInput.value = value;
        if (mobileSearchInput && source !== mobileSearchInput) mobileSearchInput.value = value;
        if (catalogSearchInput && source !== catalogSearchInput) catalogSearchInput.value = value;
        if (navSearchClear) navSearchClear.classList.toggle('hidden', value.length === 0);
        filterCatalog();
        renderNavSearchResults();
    };

    const closeNavSearchPanel = () => {
        navSearchPanel?.classList.add('hidden');
    };

    navSearchInput?.addEventListener('focus', () => {
        syncCategoryChips(activeCategory);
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

    document.getElementById('nav-search-go-catalog')?.addEventListener('click', () => {
        closeNavSearchPanel();
        document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
    });

    navSearchResults?.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-nav-open-machine]');
        if (openBtn) {
            closeNavSearchPanel();
            openMachineModal(openBtn.dataset.navOpenMachine);
        }
    });

    mobileSearchBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        setMobileMenuOpen(false);
        const nextOpen = !mobileSearchOpen;
        setMobileSearchOpen(nextOpen);
        if (nextOpen) {
            setTimeout(() => mobileSearchInput?.focus(), 80);
        }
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

    // Sinkronkan juga jika user mengetik di search box katalog
    catalogSearchInput?.addEventListener('input', (e) => {
        syncSearchValue(e.target.value, catalogSearchInput);
    });

    // Klik chip kategori di navbar search panel / mobile menu
    document.querySelectorAll('.nav-search-cat-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.navSearchCat;
            const catBtn = document.querySelector(`.cat-btn[data-cat="${cat}"]`);
            if (catBtn) {
                catBtn.click();
            } else {
                activeCategory = cat;
                filterCatalog();
            }
            syncCategoryChips(cat);
            renderNavSearchResults();
        });
    });

    // Sinkronkan chip navbar saat tombol kategori di katalog diklik
    document.querySelectorAll('.cat-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            syncCategoryChips(btn.dataset.cat);
            renderNavSearchResults();
        });
    });

    document.addEventListener('click', (e) => {
        if (navSearchWrapper && !navSearchWrapper.contains(e.target)) {
            closeNavSearchPanel();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeNavSearchPanel();
    });

    const cartBackdrop = document.getElementById('cart-drawer-backdrop');
    const cartDrawer = document.getElementById('cart-drawer');
    let cartOpen = false;

    const openCart = () => {
        if (!cartBackdrop || !cartDrawer) return;
        cartOpen = true;
        cartBackdrop.classList.remove('invisible', 'pointer-events-none', 'opacity-0');
        requestAnimationFrame(() => {
            cartDrawer.classList.remove('translate-x-full', 'opacity-90');
        });
    };

    const closeCart = () => {
        if (!cartBackdrop || !cartDrawer) return;
        cartOpen = false;
        cartBackdrop.classList.add('opacity-0', 'pointer-events-none', 'invisible');
        cartDrawer.classList.add('translate-x-full', 'opacity-90');
    };

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && cartOpen) {
            closeCart();
        }
    });

    document.getElementById('open-cart-btn')?.addEventListener('click', openCart);
    document.getElementById('hero-quick-rfq')?.addEventListener('click', () => {
        if (rfqCart.length === 0 && machines.length > 0) addToCart(machines[0].id);
        openCart();
    });
    document.getElementById('close-cart-btn')?.addEventListener('click', closeCart);
    cartBackdrop?.addEventListener('click', (e) => { if (e.target === cartBackdrop) closeCart(); });

    document.getElementById('rfq-checkout-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        const company = document.getElementById('rfq-company').value;
        const email = document.getElementById('rfq-email').value;
        const ticket = 'RFQ-EMM-' + Math.floor(100000 + Math.random() * 900000);

        document.getElementById('rfq-checkout-form').classList.add('hidden');
        document.getElementById('cart-items-list').classList.add('hidden');
        document.getElementById('rfq-success-desc').textContent =
            `Terima kasih ${company}. Permintaan penawaran untuk ${rfqCart.reduce((a, b) => a + b.qty, 0)} unit mesin telah dicatat. Tim sales kami akan mengirimkan Surat Penawaran resmi ke ${email}.`;
        document.getElementById('rfq-ticket-id').textContent = `NOMOR TIKET: ${ticket}`;
        document.getElementById('rfq-success-box').classList.remove('hidden');

        rfqCart = [];
        document.getElementById('cart-count-badge').textContent = '0';
        showToast(`RFQ ${ticket} berhasil dikirim!`, 'success');
    });

    document.getElementById('rfq-reset-btn')?.addEventListener('click', () => {
        document.getElementById('rfq-success-box').classList.add('hidden');
        document.getElementById('cart-items-list').classList.remove('hidden');
        document.getElementById('rfq-checkout-form').reset();
        updateCartUI();
    });

    document.getElementById('close-product-modal')?.addEventListener('click', closeMachineModal);
    document.getElementById('product-modal-backdrop')?.addEventListener('click', (e) => {
        if (e.target.id === 'product-modal-backdrop') closeMachineModal();
    });
    document.getElementById('modal-add-rfq')?.addEventListener('click', () => {
        if (currentModalMachineId) {
            addToCart(currentModalMachineId);
            closeMachineModal();
        }
    });

    const distModal = document.getElementById('dist-modal-backdrop');
    document.getElementById('open-dist-btn')?.addEventListener('click', () => {
        distModal?.classList.remove('hidden');
        distModal?.classList.add('flex');
    });
    document.getElementById('close-dist-modal')?.addEventListener('click', () => {
        distModal?.classList.add('hidden');
        distModal?.classList.remove('flex');
    });
    distModal?.addEventListener('click', (e) => {
        if (e.target === distModal) {
            distModal.classList.add('hidden');
            distModal.classList.remove('flex');
        }
    });
    document.getElementById('dist-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        e.target.reset();
        distModal?.classList.add('hidden');
        distModal?.classList.remove('flex');
        showToast('Distribution inquiry diterima tim partnership!', 'success');
    });

    document.getElementById('contact-form')?.addEventListener('submit', (e) => {
        e.preventDefault();
        e.target.reset();
        const citySelect = document.getElementById('contact-city');
        if (citySelect) {
            citySelect.innerHTML = '<option value="">Pilih Provinsi Terlebih Dahulu</option>';
            citySelect.disabled = true;
        }
        showToast('Permintaan penawaran terkirim ke sales-emm@ekamaju.co.id', 'success');
    });

    // Dropdown dinamis Provinsi -> Kab/Kota pada Form Permintaan Penawaran
    const provinceSelect = document.getElementById('contact-province');
    const citySelect = document.getElementById('contact-city');
    if (provinceSelect && citySelect) {
        let regionsMap = {};
        try {
            regionsMap = JSON.parse(provinceSelect.dataset.regions || '{}');
        } catch {
            regionsMap = {};
        }

        provinceSelect.addEventListener('change', () => {
            const selected = provinceSelect.value;
            const cities = regionsMap[selected] || [];
            if (!selected || !cities.length) {
                citySelect.innerHTML = '<option value="">Pilih Provinsi Terlebih Dahulu</option>';
                citySelect.disabled = true;
                citySelect.classList.add('bg-elevation-2/80', 'dark:bg-cad-dark-bg/50');
                citySelect.classList.remove('bg-background/60', 'dark:bg-cad-dark-bg');
                return;
            }

            citySelect.innerHTML =
                '<option value="">Pilih Kab/Kota</option>' +
                cities.map((c) => `<option value="${c}">${c}</option>`).join('');
            citySelect.disabled = false;
            citySelect.classList.remove('bg-elevation-2/80', 'dark:bg-cad-dark-bg/50');
            citySelect.classList.add('bg-background/60', 'dark:bg-cad-dark-bg');
        });
    }

    document.querySelectorAll('.copy-btn').forEach((btn) => {
        btn.addEventListener('click', () => copyTextSafe(btn.dataset.copy));
    });

    // 4I. Scroll Reveal Engine (Bi-Directional: Scroll Bawah & Scroll Atas dengan kompensasi sticky navbar)
    function initScrollReveal() {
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
                        // Jika masuk saat user scroll ke atas, pastikan arah animasi turun dari atas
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
                        // Jika elemen keluar lewat atas layar (di atas sticky navbar), siapkan animasi turun saat scroll ke atas
                        const exitedTop = entry.boundingClientRect.bottom <= 90 || entry.boundingClientRect.top < 0;
                        el.classList.toggle('reveal-from-top', exitedTop);
                    }
                });
            },
            {
                threshold: 0.06,
                // Kompensasi 64px sticky navbar di atas agar animasi scroll ke atas terlihat jelas tepat di bawah navbar
                rootMargin: '-64px 0px -28px 0px',
            },
        );

        revealEls.forEach((el) => observer.observe(el));
    }

    // 4J. Initial Page Skeleton Screen Dismissal (tunggu welcome screen selesai dulu jika aktif)
    const pageSkeleton = document.getElementById('page-skeleton');
    if (pageSkeleton) {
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
                // Fallback aman agar skeleton tidak pernah tersangkut
                setTimeout(hidePageSkeleton, 2200);
            }
        };

        if (window.__ekamajuWelcomeActive) {
            // Tunggu sampai welcome screen selesai fade-out, baru tampilkan skeleton screen lalu sembunyikan
            window.addEventListener('ekamaju:welcome-done', startPageSkeletonCountdown, { once: true });
            // Failsafe jika event tidak terpicu
            setTimeout(startPageSkeletonCountdown, 3500);
        } else {
            startPageSkeletonCountdown();
        }
    }

    // 4K. Company Profile Single 3D Logo Responsive (Handphone, Tablet, Laptop/Desktop)
    function initCompanyProfile3D() {
        const stageRoot = document.getElementById('company-profile-stage');
        const heroSection = document.getElementById('company-hero');
        const storySection = document.getElementById('company-3d-story');
        if (!stageRoot || !heroSection || !storySection) return;

        const bounds = document.getElementById('emm-3d-desktop-bounds');
        const mover = document.getElementById('emm-3d-desktop-mover');
        const fx = document.getElementById('emm-3d-desktop-fx');
        const coin = document.getElementById('emm-3d-desktop-coin');
        const shadow = document.getElementById('emm-3d-desktop-shadow');
        if (!bounds || !mover || !fx || !coin) return;

        const anchorStart = document.getElementById('emm-anchor-start');
        const anchorMetrics = document.getElementById('emm-anchor-metrics');
        const anchorCoreValues = document.getElementById('emm-anchor-core-values');
        const metricsSection = document.getElementById('company-metrics');
        const gallerySection = document.getElementById('company-gallery');
        const coreValuesSection = document.getElementById('company-core-values');
        const partnersSection = document.getElementById('company-partners');
        const chapters = Array.from(storySection.querySelectorAll('[data-emm-chapter]'));
        const textBlocks = Array.from(stageRoot.querySelectorAll('[data-emm-text-block]'));
        if (!chapters.length) return;

        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const clamp = (v, min, max) => Math.min(max, Math.max(min, v));
        const easeInOutSine = (t) => -(Math.cos(Math.PI * t) - 1) / 2;
        const isWideLayout = () => window.innerWidth >= 768; // Tablet (md) + Laptop (lg) + Desktop (xl)

        // State animasi tunggal (hero continuous spin -> scroll story -> tajam di atas metrik)
        let targetHeroBlend = 1;
        let currentHeroBlend = 1;
        let targetSide = 0; // -1 = Kiri, 0 = Tengah, +1 = Kanan
        let currentSide = 0;
        let targetScrollRotY = 180;
        let currentScrollRotY = 180;
        let targetOffsetY = 0;
        let currentOffsetY = 0;
        let currentOverlap = 0;

        let idleSpinDeg = 0;
        let lastFrameTs = performance.now();
        let initialized = false;
        let rafId = null;

        const computeTextOverlap = (moverEl, wide) => {
            if (!moverEl || !textBlocks.length) return 0;
            const lr = moverEl.getBoundingClientRect();
            const logoArea = Math.max(1, lr.width * lr.height);
            // Di handphone pakai pad negatif (-14px) agar saat logo di ruang putih kosong
            // (antara paragraf 3 & card Since 1982) tampil tajam 100%,
            // namun begitu menyentuh paragraf ATAU card Since 1982/16,000/30,000 langsung blur lagi di belakangnya.
            const pad = wide ? 4 : -14;
            let maxRatio = 0;

            for (let i = 0; i < textBlocks.length; i++) {
                const tr = textBlocks[i].getBoundingClientRect();
                const ox = Math.max(0, Math.min(lr.right + pad, tr.right) - Math.max(lr.left - pad, tr.left));
                const oy = Math.max(0, Math.min(lr.bottom + pad, tr.bottom) - Math.max(lr.top - pad, tr.top));
                if (ox > 0 && oy > 0) {
                    const ratio = clamp((ox * oy) / (logoArea * 0.16), 0, 1);
                    if (ratio > maxRatio) maxRatio = ratio;
                }
            }

            return maxRatio;
        };

        const docCenterY = (el) => {
            const rect = el.getBoundingClientRect();
            return rect.top + window.scrollY + rect.height * 0.5;
        };

        const computeHeroOffsetY = () => {
            const heroRect = heroSection.getBoundingClientRect();
            const boundsRect = bounds.getBoundingClientRect();
            return heroRect.top + heroRect.height * 0.5 - (boundsRect.top + boundsRect.height * 0.5);
        };

        const computeKeyframes = () => {
            const wide = isWideLayout();
            const vh = window.innerHeight || 800;
            const heroRect = heroSection.getBoundingClientRect();
            const heroBottom = heroRect.bottom + window.scrollY;
            const maxScrollY = Math.max(0, document.documentElement.scrollHeight - vh);
            const probeOffset = wide ? vh * 0.54 : vh * 0.5;
            const maxReachableProbeY = maxScrollY + probeOffset;

            // Titik 0: Logo turun tepat di bawah Hero di TENGAH (sisi Belakang = 180°)
            const y0 = anchorStart ? docCenterY(anchorStart) : heroBottom + 24;

            const keyframes = [
                { y: y0, side: 0, rotY: 180, offsetY: 0 },
            ];

            let prevY = y0;
            chapters.forEach((ch, idx) => {
                const cy = docCenterY(ch);
                // Handphone (< md): logo tetap di TENGAH belakang teks sambil berputar;
                // Tablet/Laptop (>= md): logo zig-zag Kiri <-> Kanan
                const logoSide = wide ? (ch.dataset.emmLogoSide === 'right' ? 1 : -1) : 0;

                if (idx > 0) {
                    const midY = (prevY + cy) * 0.5;
                    const midRotY = 180 + idx * 360; // 540°, 900°
                    keyframes.push({ y: midY, side: 0, rotY: midRotY, offsetY: 0 });
                }

                const chapterRotY = 360 + idx * 360; // 360°, 720°, 1080°
                keyframes.push({ y: cy, side: logoSide, rotY: chapterRotY, offsetY: 0 });
                prevY = cy;
            });

            // Titik metrik: Setelah Company Profile selesai, logo berada di ATAS TENGAH (sisi Depan, tajam tanpa blur)
            let lastRotY = 360 + (chapters.length - 1) * 360;
            if (metricsSection) {
                const rawMetricsY = anchorMetrics
                    ? docCenterY(anchorMetrics) + (wide ? 70 : 0)
                    : docCenterY(metricsSection) - 40;
                const metricsY = Math.max(prevY + 90, Math.min(rawMetricsY, maxReachableProbeY - 30));
                lastRotY = 360 + chapters.length * 360; // 1440° (Depan)
                const finalLiftY = wide
                    ? -Math.min(130, vh * (window.innerWidth >= 1024 ? 0.16 : 0.14))
                    : -Math.min(48, vh * 0.055);
                keyframes.push({ y: metricsY, side: 0, rotY: lastRotY, offsetY: finalLiftY });
                prevY = metricsY;
            }

            // Titik galeri: Logo tetap di tengah di belakang galeri (z-20 < z-30) sambil terus berputar 360° & blur
            if (gallerySection) {
                const rawGalleryY = docCenterY(gallerySection);
                const galleryY = Math.max(prevY + 120, Math.min(rawGalleryY, maxReachableProbeY - 20));
                lastRotY += 360;
                keyframes.push({ y: galleryY, side: 0, rotY: lastRotY, offsetY: 0 });
                prevY = galleryY;
            }

            // Titik Core Values: Logo meluncur ke kolom kiri (menggantikan ilustrasi mesin) & berdiri tegak lurus (tidak miring)
            if (coreValuesSection) {
                const rawValuesY = anchorCoreValues
                    ? docCenterY(anchorCoreValues)
                    : docCenterY(coreValuesSection);
                const valuesY = Math.max(prevY + 120, Math.min(rawValuesY, maxReachableProbeY - 40));
                lastRotY += 360;
                const valuesSide = wide ? -1 : 0;
                // Beri dwell datar (±55px) agar logo tegak lurus sempurna saat berhenti di posisi Core Values
                keyframes.push({ y: Math.max(prevY + 80, valuesY - 55), side: valuesSide, rotY: lastRotY, offsetY: 0 });
                keyframes.push({ y: Math.min(maxReachableProbeY - 25, valuesY + 55), side: valuesSide, rotY: lastRotY, offsetY: 0 });
                prevY = Math.min(maxReachableProbeY - 25, valuesY + 55);
            }

            // Titik Partner: Logo berputar & mengarah kembali ke TENGAH lalu tertutup penuh di belakang section partner.png (z-30)
            if (partnersSection) {
                const rawPartnersY = docCenterY(partnersSection);
                const partnersY = Math.max(prevY + 120, Math.min(rawPartnersY, maxReachableProbeY - 10));
                lastRotY += 360;
                keyframes.push({ y: partnersY, side: 0, rotY: lastRotY, offsetY: 0 });
            }

            return keyframes;
        };

        const sampleScrollTargets = () => {
            const wide = isWideLayout();
            const vh = window.innerHeight || 800;
            const heroHeight = heroSection.offsetHeight || 400;
            const heroTransitionSpan = Math.max(160, heroHeight * 0.58);

            // Saat scrollY = 0 -> heroBlend = 1; turun melewati hero -> heroBlend = 0
            const rawHeroExit = clamp(window.scrollY / heroTransitionSpan, 0, 1);
            targetHeroBlend = 1 - easeInOutSine(rawHeroExit);

            const keyframes = computeKeyframes();
            const probeY = window.scrollY + (wide ? vh * 0.54 : vh * 0.5);

            let zigSide = keyframes[0].side;
            let zigRotY = keyframes[0].rotY;
            let zigOffsetY = keyframes[0].offsetY;

            if (probeY <= keyframes[0].y) {
                zigSide = keyframes[0].side;
                zigRotY = keyframes[0].rotY;
                zigOffsetY = keyframes[0].offsetY;
            } else if (probeY >= keyframes[keyframes.length - 1].y) {
                const last = keyframes[keyframes.length - 1];
                zigSide = last.side;
                zigRotY = last.rotY;
                zigOffsetY = last.offsetY;
            } else {
                for (let i = 0; i < keyframes.length - 1; i++) {
                    const a = keyframes[i];
                    const b = keyframes[i + 1];
                    if (probeY >= a.y && probeY <= b.y) {
                        const rawT = (probeY - a.y) / Math.max(1, b.y - a.y);
                        const t = easeInOutSine(rawT);
                        zigSide = a.side + (b.side - a.side) * t;
                        zigRotY = a.rotY + (b.rotY - a.rotY) * t;
                        zigOffsetY = a.offsetY + (b.offsetY - a.offsetY) * t;
                        break;
                    }
                }
            }

            const heroY = computeHeroOffsetY();
            targetSide = zigSide * (1 - targetHeroBlend);
            targetScrollRotY = zigRotY;
            targetOffsetY = heroY * targetHeroBlend + zigOffsetY * (1 - targetHeroBlend);
        };

        const renderFrame = (now) => {
            const dt = Math.min(0.05, Math.max(0, (now - lastFrameTs) / 1000));
            lastFrameTs = now;

            const ease = !initialized || prefersReduced ? 1 : 0.13;
            initialized = true;

            currentHeroBlend += (targetHeroBlend - currentHeroBlend) * ease;
            currentSide += (targetSide - currentSide) * ease;
            currentScrollRotY += (targetScrollRotY - currentScrollRotY) * ease;
            currentOffsetY += (targetOffsetY - currentOffsetY) * ease;

            // Putar terus-menerus saat di Hero (blur), dan mereda mulus ke 0 saat turun ke Story
            if (!prefersReduced) {
                if (targetHeroBlend > 0.08) {
                    idleSpinDeg = (idleSpinDeg + dt * 42 * currentHeroBlend) % 360;
                } else {
                    const shortest = ((idleSpinDeg % 360) + 540) % 360 - 180;
                    idleSpinDeg = shortest * 0.86;
                    if (Math.abs(idleSpinDeg) < 0.08) idleSpinDeg = 0;
                }
            }

            const shortestIdle = ((idleSpinDeg % 360) + 540) % 360 - 180;
            const effectiveRotY = currentHeroBlend > 0.96
                ? currentScrollRotY + idleSpinDeg
                : currentScrollRotY + shortestIdle * currentHeroBlend;

            const rad = (effectiveRotY * Math.PI) / 180;
            const rotX = prefersReduced ? 0 : Math.sin(rad) * 8;
            // Jangan miringkan rotZ saat diam di posisi baca (termasuk Core Values) agar teks logo selalu tegak lurus
            const rotZ = 0;

            const wide = isWideLayout();
            const boundsStyle = window.getComputedStyle(bounds);
            const padX = (parseFloat(boundsStyle.paddingLeft) || 0) + (parseFloat(boundsStyle.paddingRight) || 0);
            const usableW = Math.max(0, bounds.clientWidth - padX);
            const baseSize = Math.max(120, mover.offsetWidth || 240);

            // Di Handphone: logo tetap di tengah (tx = 0) & tidak diperkecil saat melewati Company Profile
            let tx = 0;
            let scale = 1;
            if (wide) {
                const maxOffset = Math.max(0, (usableW - baseSize) * 0.5);
                const desiredOffset = Math.min(maxOffset, usableW * 0.295);
                tx = currentSide * desiredOffset;
                const heroScaleExtra = window.innerWidth >= 1024 ? 0.42 : 0.34;
                scale = 1 + currentHeroBlend * heroScaleExtra;
            } else {
                // Handphone: di Hero membesar sesuai background merah (~88% lebar), di Company & Metrik tetap besar (1.0x = 240px)
                const heroTargetSize = Math.min(heroSection.clientWidth * 0.88, heroSection.offsetHeight * 0.78);
                const heroScaleExtra = Math.max(0.2, heroTargetSize / baseSize - 1);
                scale = 1 + currentHeroBlend * heroScaleExtra;
            }

            mover.style.transform = `translate3d(${tx.toFixed(2)}px, ${currentOffsetY.toFixed(2)}px, 0)`;

            // Deteksi bersinggungan dengan teks:
            // - Saat di belakang teks Company Profile (baik Handphone maupun Tablet/Laptop) -> otomatis blur & lembut
            // - Saat keluar ke ruang kosong di atas 3 card metrik (setelah Company Profile) -> tajam tanpa blur (0px)
            // Jika logo sedang berada di area Gallery, atau mulai masuk ke belakang Partner Merek Berlisensi Resmi,
            // otomatis blur secara halus sebelum tertutup penuh di belakang Partner & Footer.
            let forceSectionBlur = 0;
            const logoRect = mover.getBoundingClientRect();
            const logoMidY = logoRect.top + logoRect.height * 0.5;

            if (gallerySection) {
                const gr = gallerySection.getBoundingClientRect();
                if (logoMidY >= gr.top && logoMidY <= gr.bottom) forceSectionBlur = 1;
            }
            if (partnersSection) {
                const pr = partnersSection.getBoundingClientRect();
                if (logoRect.bottom >= pr.top - 24) {
                    const enterRatio = clamp((logoRect.bottom - (pr.top - 24)) / 90, 0, 1);
                    forceSectionBlur = Math.max(forceSectionBlur, enterRatio);
                }
            }

            const targetOverlap = currentHeroBlend < 0.5
                ? Math.max(computeTextOverlap(mover, wide), forceSectionBlur)
                : 0;
            currentOverlap += (targetOverlap - currentOverlap) * (prefersReduced ? 1 : 0.18);

            const heroBlur = currentHeroBlend * (wide ? 6 : 4.5);
            const overlapBlur = currentOverlap * (wide ? 7 : 6.5);
            const blurPx = Math.max(heroBlur, overlapBlur);

            const heroOpacity = 0.6 + (1 - currentHeroBlend) * 0.4;
            const overlapOpacity = 1 - currentOverlap * (wide ? 0.48 : 0.56);
            const logoOpacity = Math.min(heroOpacity, overlapOpacity);

            fx.style.transform = `scale(${scale.toFixed(3)})`;
            fx.style.filter = blurPx > 0.05 ? `blur(${blurPx.toFixed(2)}px)` : 'none';
            fx.style.opacity = logoOpacity.toFixed(3);
            coin.style.transform = `rotateY(${effectiveRotY.toFixed(2)}deg) rotateX(${rotX.toFixed(2)}deg) rotateZ(${rotZ.toFixed(2)}deg)`;

            if (shadow) {
                const scaleX = 0.4 + 0.6 * Math.abs(Math.cos(rad));
                const shadowAlpha = Math.max(0, (1 - currentHeroBlend * 1.4) * (1 - currentOverlap * 0.85));
                shadow.style.opacity = shadowAlpha.toFixed(3);
                shadow.style.transform = `translateX(-50%) scaleX(${scaleX.toFixed(3)})`;
            }

            const keepSpinningInHero = !prefersReduced && (targetHeroBlend > 0.02 || currentHeroBlend > 0.02);
            const settled =
                !keepSpinningInHero &&
                Math.abs(targetHeroBlend - currentHeroBlend) < 0.001 &&
                Math.abs(targetSide - currentSide) < 0.0005 &&
                Math.abs(targetScrollRotY - currentScrollRotY) < 0.05 &&
                Math.abs(targetOffsetY - currentOffsetY) < 0.05 &&
                Math.abs(targetOverlap - currentOverlap) < 0.005 &&
                Math.abs(idleSpinDeg) < 0.08;

            if (!settled) {
                rafId = requestAnimationFrame(renderFrame);
            } else {
                rafId = null;
            }
        };

        const scheduleRender = () => {
            if (!rafId) {
                lastFrameTs = performance.now();
                rafId = requestAnimationFrame(renderFrame);
            }
        };

        window.addEventListener(
            'scroll',
            () => {
                sampleScrollTargets();
                scheduleRender();
            },
            { passive: true },
        );

        window.addEventListener('resize', () => {
            initialized = false;
            sampleScrollTargets();
            scheduleRender();
        });

        sampleScrollTargets();
        scheduleRender();
    }

    // 4L. Smooth Stat Counter Animation (Company Profile Metrics)
    function initStatCounters() {
        const counters = document.querySelectorAll('[data-stat-counter]');
        if (!counters.length) return;

        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (prefersReduced || typeof IntersectionObserver === 'undefined') return;

        const formatValue = (num, format) => (format === 'comma' ? num.toLocaleString('en-US') : String(num));

        const animateCounter = (el) => {
            const target = Number(el.dataset.statTarget || 0);
            const prefix = el.dataset.statPrefix || '';
            const format = el.dataset.statFormat || 'comma';
            const start = format === 'year' ? Math.max(1900, target - 45) : 0;
            const duration = 1100;
            const startTs = performance.now();

            const tick = (now) => {
                const progress = Math.min(1, (now - startTs) / duration);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(start + (target - start) * eased);
                el.textContent = `${prefix}${formatValue(current, format)}`;
                if (progress < 1) {
                    requestAnimationFrame(tick);
                }
            };

            requestAnimationFrame(tick);
        };

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.35 },
        );

        counters.forEach((el) => observer.observe(el));
    }

    // 4M. Media Page Filter (dengan shimmer transition) & Detail Article Modal
    function initMediaPage() {
        const mediaGrid = document.getElementById('media-grid');
        if (!mediaGrid) return;

        const filterBtns = Array.from(document.querySelectorAll('.media-filter-btn'));
        const featuredLayout = document.getElementById('media-featured-layout');
        const featuredSlot = document.getElementById('media-featured-slot');
        const sideList = document.getElementById('media-side-list');
        const extraSide = document.getElementById('media-extra-side');
        const loadMoreWrap = document.getElementById('media-load-more-wrap');
        const loadMoreBtn = document.getElementById('media-load-more-btn');
        const loadMoreLabel = document.getElementById('media-load-more-label');
        const loadMoreIcon = document.getElementById('media-load-more-icon');
        const skeletonGrid = document.getElementById('media-filter-skeleton');
        const emptyBox = document.getElementById('media-empty');
        const countLabel = document.getElementById('media-count-label');

        const modalBackdrop = document.getElementById('media-modal-backdrop');
        const modalImg = document.getElementById('media-modal-img');
        const modalBadge = document.getElementById('media-modal-badge');
        const modalDate = document.getElementById('media-modal-date');
        const modalMeta = document.getElementById('media-modal-meta');
        const modalTitle = document.getElementById('media-modal-title');
        const modalBody = document.getElementById('media-modal-body');
        const modalCta = document.getElementById('media-modal-cta');
        const modalCtaLabel = document.getElementById('media-modal-cta-label');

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

        const applyMediaFilter = (slug) => {
            const matched = slug === 'all'
                ? articles
                : articles.filter((a) => a.category === slug);

            if (countLabel) {
                countLabel.textContent = `Menampilkan ${matched.length} informasi`;
            }

            if (matched.length === 0) {
                featuredLayout?.classList.add('hidden');
                emptyBox?.classList.remove('hidden');
                return;
            }

            emptyBox?.classList.add('hidden');
            featuredLayout?.classList.remove('hidden');

            const featured = matched[0];
            const sideItems = matched.slice(1, 5);
            const extraItems = matched.slice(5);

            if (featuredSlot) {
                featuredSlot.innerHTML = renderFeaturedHTML(featured);
            }
            if (sideList) {
                sideList.innerHTML = sideItems.map(renderCompactHTML).join('');
            }
            if (extraSide) {
                extraSide.innerHTML = extraItems.map(renderCompactHTML).join('');
                extraSide.classList.add('hidden');
            }
            if (loadMoreWrap) {
                loadMoreWrap.classList.toggle('hidden', extraItems.length === 0);
            }
            if (loadMoreLabel) {
                loadMoreLabel.textContent = 'Lihat berita lainnya';
            }
            loadMoreIcon?.classList.remove('rotate-180');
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

        const openMediaModal = (id) => {
            const article = articles.find((a) => a.id === id);
            if (!article || !modalBackdrop) return;

            if (modalImg) {
                modalImg.src = `${assetBase}/${article.image}`;
                modalImg.alt = article.title;
                const isContain = String(article.imagePosition || '').includes('object-contain');
                modalImg.className = isContain
                    ? 'w-full h-full object-contain bg-white p-6'
                    : `w-full h-full object-cover ${article.imagePosition || 'object-center'}`;
            }
            if (modalBadge) modalBadge.textContent = article.categoryLabel || '';
            if (modalDate) modalDate.textContent = article.date || '';
            if (modalMeta) modalMeta.textContent = article.meta || '';
            if (modalTitle) modalTitle.textContent = article.title || '';
            if (modalBody) {
                const paras = Array.isArray(article.content) ? article.content : [article.excerpt || ''];
                modalBody.innerHTML = paras.map((p) => `<p>${p}</p>`).join('');
            }
            if (modalCta && article.ctaUrl) modalCta.setAttribute('href', article.ctaUrl);
            if (modalCtaLabel && article.ctaLabel) modalCtaLabel.textContent = article.ctaLabel;

            modalBackdrop.classList.remove('hidden');
            modalBackdrop.classList.add('flex');
            document.documentElement.style.overflow = 'hidden';
        };

        const closeMediaModal = () => {
            if (!modalBackdrop) return;
            modalBackdrop.classList.add('hidden');
            modalBackdrop.classList.remove('flex');
            document.documentElement.style.overflow = '';
        };

        loadMoreBtn?.addEventListener('click', () => {
            if (!extraSide) return;
            const isHidden = extraSide.classList.toggle('hidden');
            if (!isHidden) {
                extraSide.querySelectorAll('[data-media-card]').forEach((c) => c.classList.add('is-revealed'));
            }
            if (loadMoreLabel) {
                loadMoreLabel.textContent = isHidden ? 'Lihat berita lainnya' : 'Tampilkan lebih sedikit';
            }
            loadMoreIcon?.classList.toggle('rotate-180', !isHidden);
        });

        mediaGrid.addEventListener('click', (e) => {
            const trigger = e.target.closest('[data-open-media]');
            if (trigger) {
                openMediaModal(trigger.dataset.openMedia);
            }
        });

        document.getElementById('close-media-modal')?.addEventListener('click', closeMediaModal);
        document.getElementById('media-modal-dismiss')?.addEventListener('click', closeMediaModal);
        modalBackdrop?.addEventListener('click', (e) => {
            if (e.target === modalBackdrop) closeMediaModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modalBackdrop && !modalBackdrop.classList.contains('hidden')) {
                closeMediaModal();
            }
        });
    }

    // 4N. Halaman List Semua Media (/media/semua): Filter Kategori + Live Search + Pagination (<< < 1 2 3 ... 5 6 > >>)
    function initMediaAllPage() {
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

        const perPage = Math.max(1, Number(allGrid.dataset.perPage || 6));
        let activeSlug = 'all';
        let query = '';
        let currentPage = 1;
        let timer = null;

        const buildPageTokens = (current, total) => {
            if (total <= 6) {
                return Array.from({ length: total }, (_, i) => i + 1);
            }
            if (current <= 3) {
                return [1, 2, 3, '...', total - 1, total];
            }
            if (current >= total - 2) {
                return [1, 2, '...', total - 2, total - 1, total];
            }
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
            const baseBtn =
                'min-w-[36px] h-9 px-2.5 rounded-xl border text-xs sm:text-sm font-semibold inline-flex items-center justify-center transition';
            const idleBtn =
                'border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary hover:text-primary dark:hover:border-inverse-primary dark:hover:text-inverse-primary';
            const disabledBtn =
                'border-outline-variant/40 dark:border-cad-dark-line/60 bg-elevation-1/60 dark:bg-cad-dark-card/40 text-outline/50 dark:text-outline-variant/40 cursor-not-allowed';
            const activeBtn =
                'border-primary bg-primary text-on-primary shadow-sm';

            const tokens = buildPageTokens(currentPage, totalPages);
            const parts = [];

            // << (First) & < (Prev)
            parts.push(
                `<button type="button" data-page="1" ${isFirst ? 'disabled' : ''} aria-label="Halaman Pertama" title="Halaman Pertama" class="${baseBtn} ${isFirst ? disabledBtn : idleBtn}">&laquo;</button>`,
            );
            parts.push(
                `<button type="button" data-page="${Math.max(1, currentPage - 1)}" ${isFirst ? 'disabled' : ''} aria-label="Halaman Sebelumnya" title="Halaman Sebelumnya" class="${baseBtn} ${isFirst ? disabledBtn : idleBtn}">&lsaquo;</button>`,
            );

            // Page Numbers & Ellipsis
            tokens.forEach((tok) => {
                if (tok === '...') {
                    parts.push(
                        '<span class="px-1.5 text-xs sm:text-sm font-semibold text-outline dark:text-outline-variant select-none">&hellip;</span>',
                    );
                } else {
                    const active = tok === currentPage;
                    parts.push(
                        `<button type="button" data-page="${tok}" ${active ? 'aria-current="page"' : ''} class="${baseBtn} ${active ? activeBtn : idleBtn}">${tok}</button>`,
                    );
                }
            });

            // > (Next) & >> (Last)
            parts.push(
                `<button type="button" data-page="${Math.min(totalPages, currentPage + 1)}" ${isLast ? 'disabled' : ''} aria-label="Halaman Berikutnya" title="Halaman Berikutnya" class="${baseBtn} ${isLast ? disabledBtn : idleBtn}">&rsaquo;</button>`,
            );
            parts.push(
                `<button type="button" data-page="${totalPages}" ${isLast ? 'disabled' : ''} aria-label="Halaman Terakhir" title="Halaman Terakhir" class="${baseBtn} ${isLast ? disabledBtn : idleBtn}">&raquo;</button>`,
            );

            paginationNav.innerHTML = parts.join('');
        };

        const applyAllFilters = () => {
            const q = query.trim().toLowerCase();
            const matchedCards = [];

            cards.forEach((card) => {
                const matchCat = activeSlug === 'all' || card.dataset.mediaCategory === activeSlug;
                const haystack = (card.dataset.mediaSearch || '').toLowerCase();
                const matchQuery = !q || haystack.includes(q);
                if (matchCat && matchQuery) {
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
                if (inPage) {
                    card.classList.add('is-revealed');
                }
            });

            if (countEl) {
                if (totalItems === 0) {
                    countEl.textContent = 'Menampilkan 0 informasi';
                } else {
                    const from = startIdx + 1;
                    const to = Math.min(totalItems, endIdx);
                    countEl.textContent = `Menampilkan ${from}–${to} dari ${totalItems} informasi`;
                }
            }
            if (emptyBox) {
                emptyBox.classList.toggle('hidden', totalItems > 0);
            }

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

        // Inisialisasi halaman 1 saat pertama kali dimuat
        applyAllFilters();
    }

    function initProductCategoryPage() {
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

        let activeSub = (subSelect?.value || root.dataset.initialSub || 'all');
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
                countLabel.textContent = `MENAMPILKAN ${visible} UNIT`;
            }
            if (emptyBox) {
                emptyBox.classList.toggle('hidden', visible > 0);
            }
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

    function initProductDetailPage() {
        const copyBtn = document.getElementById('copy-product-link-btn');
        const copyLabel = document.getElementById('copy-product-link-label');
        if (!copyBtn) return;

        copyBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(window.location.href);
                if (copyLabel) {
                    const prev = copyLabel.textContent;
                    copyLabel.textContent = 'Tersalin!';
                    setTimeout(() => {
                        copyLabel.textContent = prev || 'Salin Link';
                    }, 1800);
                }
            } catch {
                // fallback silently
            }
        });
    }

    filterCatalog();
    initCompanyProfile3D();
    initStatCounters();
    initMediaPage();
    initMediaAllPage();
    initProductCategoryPage();
    initProductDetailPage();
    initScrollReveal();
    updateCartUI();
    recalcFinancing();
});
