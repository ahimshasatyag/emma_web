import { showToast } from './ui';

/**
 * Keranjang Permintaan Penawaran (RFQ Cart Drawer)
 */
export function initCart(machines = []) {
    let rfqCart = [];
    let cartOpen = false;

    const cartBackdrop = document.getElementById('cart-drawer-backdrop');
    const cartDrawer = document.getElementById('cart-drawer');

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

    const updateCartUI = () => {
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
    };

    const addToCart = (machineId) => {
        const machine = machines.find((m) => m.id === machineId);
        if (!machine) return;

        const existing = rfqCart.find((item) => item.id === machineId);
        if (existing) {
            existing.qty += 1;
        } else {
            rfqCart.push({ id: machineId, qty: 1 });
        }

        updateCartUI();
        showToast(`+ ${machine.code} ditambahkan ke Keranjang RFQ`, 'success');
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
        const badge = document.getElementById('cart-count-badge');
        if (badge) badge.textContent = '0';
        showToast(`RFQ ${ticket} berhasil dikirim!`, 'success');
    });

    document.getElementById('rfq-reset-btn')?.addEventListener('click', () => {
        document.getElementById('rfq-success-box').classList.add('hidden');
        document.getElementById('cart-items-list').classList.remove('hidden');
        document.getElementById('rfq-checkout-form').reset();
        updateCartUI();
    });

    updateCartUI();
}

