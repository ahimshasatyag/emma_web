<!-- SLIDE-OVER DRAWER: KERANJANG PERMINTAAN PENAWARAN (RFQ CART) -->
<div id="cart-drawer-backdrop"
    class="fixed inset-0 z-50 bg-backdrop backdrop-blur-sm opacity-0 invisible pointer-events-none transition-[opacity,visibility] duration-500 ease-[cubic-bezier(0.16,1,0.3,1)]">
    <div id="cart-drawer"
        class="fixed right-0 top-0 bottom-0 w-full max-w-md bg-surface dark:bg-cad-dark-card border-l border-outline-variant dark:border-cad-dark-line shadow-2xl flex flex-col transform-gpu will-change-transform translate-x-full opacity-90 transition-[transform,opacity] duration-500 ease-[cubic-bezier(0.16,1,0.3,1)]">
        <!-- Header Drawer -->
        <div class="p-5 border-b border-outline-variant/70 dark:border-cad-dark-line flex items-center justify-between">
            <div>
                <div class="font-mono text-[10px] text-primary dark:text-inverse-primary uppercase">REQUEST FOR QUOTATION</div>
                <h3 class="font-semibold text-lg text-on-surface dark:text-white">Keranjang Penawaran</h3>
            </div>
            <button id="close-cart-btn" type="button" aria-label="Tutup Keranjang"
                class="p-2 rounded-lg border border-outline-variant dark:border-cad-dark-line hover:bg-elevation-2 dark:hover:bg-cad-dark-bg hover:scale-105 active:scale-110 transition-all duration-200 ease-out">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Body Drawer: Daftar Item & Form RFQ -->
        <div class="flex-1 overflow-y-auto p-5 space-y-5">
            <div id="cart-items-list" data-product-url="{{ route('product') }}" class="space-y-3"></div>

            <!-- Form Pengajuan Penawaran -->
            <form id="rfq-checkout-form"
                class="hidden pt-4 border-t border-outline-variant/70 dark:border-cad-dark-line space-y-3">
                @csrf
                <div class="font-mono text-xs font-semibold text-on-surface dark:text-inverse-on-surface">
                    DATA PENERIMA SURAT PENAWARAN
                </div>
                <input id="rfq-company" name="company_name" type="text" required placeholder="Nama Perusahaan *"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-transparent text-sm focus:outline-none focus:border-primary dark:focus:border-inverse-primary" />
                <input id="rfq-name" name="pic_name" type="text" required placeholder="Nama Lengkap PIC *"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-transparent text-sm focus:outline-none focus:border-primary dark:focus:border-inverse-primary" />
                <input id="rfq-email" name="email" type="email" required placeholder="Email Resmi Penerima Penawaran *"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-transparent text-sm focus:outline-none focus:border-primary dark:focus:border-inverse-primary" />
                <input id="rfq-phone" name="phone" type="tel" required placeholder="Nomor WhatsApp / Telepon *"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-transparent text-sm focus:outline-none focus:border-primary dark:focus:border-inverse-primary" />
                <textarea id="rfq-notes" name="notes" rows="2"
                    placeholder="Catatan tambahan (lokasi pabrik, kebutuhan instalasi, skema pembayaran)..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-transparent text-sm focus:outline-none focus:border-primary dark:focus:border-inverse-primary"></textarea>
                <button type="submit"
                    class="w-full py-3 rounded-xl bg-primary text-on-primary font-semibold text-sm hover:bg-secondary transition">
                    PROSES PERMINTAAN PENAWARAN
                </button>
            </form>

            <!-- Konfirmasi Tiket RFQ -->
            <div id="rfq-success-box"
                class="hidden p-4 rounded-2xl border border-emerald-400 dark:border-emerald-700 bg-emerald-50/70 dark:bg-emerald-950/30 space-y-3">
                <div class="font-mono text-xs text-emerald-700 dark:text-emerald-400 font-semibold">
                    PERMINTAAN TERKIRIM // STATUS: QUEUED
                </div>
                <h4 class="font-semibold text-on-surface dark:text-white text-base">
                    Surat Penawaran Sedang Diproses
                </h4>
                <p id="rfq-success-desc" class="text-xs text-on-surface-variant dark:text-inverse-on-surface/80 leading-relaxed"></p>
                <div id="rfq-ticket-id"
                    class="font-mono text-xs px-3 py-2 rounded-lg bg-surface dark:bg-cad-dark-bg border border-emerald-200 dark:border-emerald-800 text-on-surface dark:text-emerald-300">
                </div>
                <button id="rfq-reset-btn" type="button"
                    class="w-full py-2 rounded-xl border border-primary dark:border-inverse-primary text-xs font-mono text-primary dark:text-inverse-primary hover:bg-primary hover:text-on-primary transition">
                    BUAT PERMINTAAN BARU
                </button>
            </div>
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

