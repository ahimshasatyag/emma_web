<!-- SLIDE-OVER DRAWER: KERANJANG PERMINTAAN PENAWARAN (RFQ CART) -->
<div id="cart-drawer-backdrop"
    class="fixed inset-0 z-50 bg-backdrop backdrop-blur-sm opacity-0 invisible pointer-events-none transition-[opacity,visibility] duration-500 ease-[cubic-bezier(0.16,1,0.3,1)]">
    <div id="cart-drawer"
        role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title"
        class="fixed right-0 top-0 bottom-0 w-full max-w-md bg-surface dark:bg-cad-dark-card border-l border-outline-variant dark:border-cad-dark-line shadow-2xl flex flex-col transform-gpu will-change-transform translate-x-full opacity-90 transition-[transform,opacity] duration-500 ease-[cubic-bezier(0.16,1,0.3,1)]">
        <!-- Header Drawer -->
        <div class="p-5 border-b border-outline-variant/70 dark:border-cad-dark-line flex items-center justify-between">
            <div>
                <div class="font-mono text-[10px] text-primary dark:text-inverse-primary uppercase">{{ __('site.cart.subtitle') }}</div>
                <h3 id="cart-drawer-title" class="font-semibold text-lg text-on-surface dark:text-white">{{ __('site.cart.title') }}</h3>
            </div>
            <button id="close-cart-btn" type="button" aria-label="{{ __('site.cart.close') }}"
                class="p-2 rounded-lg border border-outline-variant dark:border-cad-dark-line hover:bg-elevation-2 dark:hover:bg-cad-dark-bg hover:scale-105 active:scale-110 transition-all duration-200 ease-out">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Body Drawer: Daftar Item Keranjang RFQ -->
        <div class="flex-1 overflow-y-auto p-5 space-y-5">
            <div id="cart-items-list" data-product-url="{{ route('product') }}" class="space-y-3"></div>
        </div>

        <!-- Footer Drawer: Ringkasan & Tombol Minta Penawaran -->
        <div id="cart-footer" class="hidden p-5 border-t border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card space-y-3">
            <div class="flex items-center justify-between text-xs font-mono">
                <span class="text-outline dark:text-outline-variant">{{ __('site.cart.total_selected') }}</span>
                <span id="cart-footer-total" class="font-semibold text-on-surface dark:text-white">0 {{ __('site.cart.unit') }}</span>
            </div>
            <button id="cart-request-quote-btn" type="button"
                class="w-full inline-flex items-center justify-center gap-2 py-3 px-5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:bg-secondary dark:hover:bg-tertiary shadow-md shadow-primary/20 transition-all duration-200 ease-out hover:scale-[1.02] active:scale-105">
                <span>{{ __('site.cart.request_quote') }}</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                </svg>
            </button>
        </div>
    </div>
</div>

<!-- MODAL: DISTRIBUTION INQUIRY FORM -->
<div id="dist-modal-backdrop"
    class="fixed inset-0 z-50 bg-backdrop backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="w-full max-w-md rounded-2xl border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card shadow-2xl p-6 space-y-4">
        <div class="flex items-start justify-between">
            <div>
                <div class="font-mono text-xs text-primary dark:text-inverse-primary">[GLOBAL DISTRIBUTION]</div>
                <h3 class="font-semibold text-lg text-on-surface dark:text-white">Brand Distribution Inquiry</h3>
            </div>
            <button id="close-dist-modal" type="button" aria-label="Tutup Modal"
                class="p-2 rounded-lg border border-outline-variant dark:border-cad-dark-line hover:bg-elevation-2 dark:hover:bg-cad-dark-bg">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <form id="dist-form" class="space-y-3">
            @csrf
            <input type="text" required placeholder="Brand / Manufacturer Name *"
                class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-transparent text-sm focus:outline-none focus:border-primary dark:focus:border-inverse-primary" />
            <input type="text" required placeholder="Country of Origin *"
                class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-transparent text-sm focus:outline-none focus:border-primary dark:focus:border-inverse-primary" />
            <input type="email" required placeholder="Business Email *"
                class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-transparent text-sm focus:outline-none focus:border-primary dark:focus:border-inverse-primary" />
            <textarea rows="3" required placeholder="Machinery portfolio &amp; partnership proposal..."
                class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-transparent text-sm focus:outline-none focus:border-primary dark:focus:border-inverse-primary"></textarea>
            <button type="submit"
                class="w-full py-2.5 rounded-xl bg-primary text-on-primary font-semibold text-sm hover:bg-secondary transition">
                Submit Partnership Inquiry
            </button>
        </form>
    </div>
</div>

