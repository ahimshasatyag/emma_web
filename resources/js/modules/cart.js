import { showToast } from './ui';

const CART_STORAGE_KEY = 'ekamaju_rfq_cart';
const QUOTE_CODES_KEY = 'ekamaju_quote_codes';
export function initCart(machines = []) {
    const loadCart = () => {
        try {
            const raw = localStorage.getItem(CART_STORAGE_KEY);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch {
            return [];
        }
    };

    const saveCart = (items) => {
        try {
            localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(items));
        } catch {
            // Abaikan jika storage diblokir
        }
    };

    let rfqCart = loadCart();
    let cartOpen = false;

    const cartBackdrop = document.getElementById('cart-drawer-backdrop');
    const cartDrawer = document.getElementById('cart-drawer');
    const cartFooter = document.getElementById('cart-footer');
    const cartFooterTotal = document.getElementById('cart-footer-total');
    const quoteBtn = document.getElementById('cart-request-quote-btn');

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

    const resolveMachine = (entry) => {
        const live = machines.find((m) => m.id === entry.id);
        if (live) return live;
        if (entry.code && entry.name) return entry;
        return null;
    };

    const buildQuoteCodes = () => rfqCart
        .map((entry) => {
            const m = resolveMachine(entry);
            if (!m) return null;
            return entry.qty > 1 ? `${m.code} (${entry.qty} unit)` : `${m.code}`;
        })
        .filter(Boolean)
        .join(', ');

    const syncQuoteCodesToContact = (force = false) => {
        const codes = buildQuoteCodes();
        try {
            const hasSaved = Boolean(localStorage.getItem(QUOTE_CODES_KEY));
            if (!codes) {
                localStorage.removeItem(QUOTE_CODES_KEY);
            } else if (force || hasSaved) {
                localStorage.setItem(QUOTE_CODES_KEY, codes);
            }
        } catch {
            // Abaikan jika storage diblokir
        }

        const contactCodeInput = document.getElementById('contact-product-code');
        if (contactCodeInput) {
            if (!codes) {
                contactCodeInput.value = '';
            } else if (force || contactCodeInput.value.trim() !== '') {
                contactCodeInput.value = codes;
            }
        }
        return codes;
    };

    const i18n = window.__EKAMAJU_I18N__ || {};
    const isEn = i18n.locale === 'en';
    const cartText = i18n.cart || {};
    const unitLabel = cartText.unit || (isEn ? 'units' : 'unit');

    const updateCartUI = () => {
        saveCart(rfqCart);

        const badge = document.getElementById('cart-count-badge');
        const list = document.getElementById('cart-items-list');

        const totalUnits = rfqCart.reduce((acc, item) => acc + item.qty, 0);
        if (badge) badge.textContent = String(totalUnits);
        if (cartFooterTotal) cartFooterTotal.textContent = `${totalUnits} ${unitLabel}`;
        if (!list) return;

        if (rfqCart.length === 0) {
            const productUrl = list.dataset.productUrl || '/product';
            const emptyTitle = (cartText.empty_title || (isEn ? 'Your quotation cart is empty' : 'Keranjang masih kosong')).toUpperCase();
            const emptyDesc = cartText.empty_desc || (isEn ? 'Select the machines you need.' : 'Pilih mesin yang Anda inginkan.');
            const browseLabel = cartText.browse_products || (isEn ? 'Browse Products' : 'Lihat Produk');
            list.innerHTML = `
                <div class="p-6 rounded-2xl border border-dashed border-outline-variant dark:border-cad-dark-line text-center space-y-3">
                    <div class="font-mono text-xs text-outline dark:text-outline-variant">${emptyTitle}</div>
                    <p class="text-xs text-on-surface-variant dark:text-outline-variant">${emptyDesc}</p>
                    <div class="pt-1">
                        <a href="${productUrl}"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-secondary dark:hover:bg-tertiary shadow-md shadow-primary/20 transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                            <span>${browseLabel}</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>
                </div>
            `;
            cartFooter?.classList.add('hidden');
            return;
        }

        list.innerHTML = rfqCart
            .map((entry) => {
                const machine = resolveMachine(entry);
                if (!machine) return '';
                return `
                    <div class="p-3.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-elevation-1/70 dark:bg-cad-dark-bg/60 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="font-mono text-[11px] text-primary dark:text-inverse-primary font-semibold">${machine.code}</div>
                            <div class="text-xs font-medium text-on-surface dark:text-white truncate">${machine.name}</div>
                            <div class="font-mono text-[10px] text-outline dark:text-outline-variant mt-0.5">${machine.categoryLabel || ''}</div>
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

        cartFooter?.classList.remove('hidden');
    };

    const addToCart = (machineId) => {
        const machine = machines.find((m) => m.id === machineId);
        if (!machine) return;

        const existing = rfqCart.find((item) => item.id === machineId);
        if (existing) {
            existing.qty += 1;
        } else {
            rfqCart.push({
                id: machine.id,
                code: machine.code,
                name: machine.name,
                categoryLabel: machine.categoryLabel || '',
                qty: 1,
            });
        }

        updateCartUI();
        showToast(
            isEn
                ? `+ ${machine.code} added to Quotation Cart`
                : `+ ${machine.code} ditambahkan ke Keranjang RFQ`,
            'success',
        );
    };

    document.addEventListener('click', (e) => {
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
                if (item.qty <= 0) {
                    const m = resolveMachine(item);
                    rfqCart = rfqCart.filter((i) => i.id !== item.id);
                    const removedSuffix = cartText.removed_toast || (isEn ? 'removed from Quotation Cart.' : 'dihapus dari Keranjang Penawaran.');
                    showToast(`${m?.code || (isEn ? 'Product' : 'Produk')} ${removedSuffix}`, 'warn');
                }
                updateCartUI();
                syncQuoteCodesToContact(false);
            }
            return;
        }

        const incBtn = e.target.closest('[data-cart-inc]');
        if (incBtn) {
            const item = rfqCart.find((i) => i.id === incBtn.dataset.cartInc);
            if (item) {
                item.qty += 1;
                updateCartUI();
                syncQuoteCodesToContact(false);
            }
            return;
        }

        const remBtn = e.target.closest('[data-cart-rem]');
        if (remBtn) {
            const removed = rfqCart.find((i) => i.id === remBtn.dataset.cartRem);
            const m = removed ? resolveMachine(removed) : null;
            rfqCart = rfqCart.filter((i) => i.id !== remBtn.dataset.cartRem);
            updateCartUI();
            syncQuoteCodesToContact(false);
            const removedSuffix = cartText.removed_toast || (isEn ? 'removed from Quotation Cart.' : 'dihapus dari Keranjang Penawaran.');
            showToast(`${m?.code || (isEn ? 'Product' : 'Produk')} ${removedSuffix}`, 'warn');
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && cartOpen) closeCart();
    });

    document.getElementById('open-cart-btn')?.addEventListener('click', openCart);
    document.getElementById('close-cart-btn')?.addEventListener('click', closeCart);
    cartBackdrop?.addEventListener('click', (e) => {
        if (e.target === cartBackdrop) closeCart();
    });

    quoteBtn?.addEventListener('click', () => {
        const codes = syncQuoteCodesToContact(true);
        if (!codes) return;

        closeCart();
        showToast(
            isEn
                ? `Product codes (${codes}) saved for Quotation Request.`
                : `Kode produk (${codes}) disimpan untuk Permintaan Penawaran.`,
            'success',
        );
    });

    updateCartUI();
}
