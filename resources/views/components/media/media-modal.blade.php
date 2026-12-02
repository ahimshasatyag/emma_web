<!-- Modal Detail Artikel Media -->
<div id="media-modal-backdrop"
    class="hidden fixed inset-0 z-[70] bg-black/65 backdrop-blur-sm items-center justify-center p-4 sm:p-6 overflow-y-auto"
    role="dialog" aria-modal="true" aria-labelledby="media-modal-title">
    <div class="relative w-full max-w-2xl rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card shadow-2xl overflow-hidden my-auto">
        <!-- Close Button -->
        <button id="close-media-modal" type="button" aria-label="Tutup"
            class="absolute top-3.5 right-3.5 z-10 w-9 h-9 rounded-full bg-black/60 text-white hover:bg-primary flex items-center justify-center transition">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <!-- Image -->
        <div class="w-full aspect-[16/9] bg-elevation-2 dark:bg-cad-dark-bg overflow-hidden">
            <img id="media-modal-img" src="" alt="" class="w-full h-full object-cover" />
        </div>

        <!-- Body -->
        <div class="p-6 sm:p-8 space-y-4">
            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                <span id="media-modal-badge"
                    class="px-3 py-1 rounded-full bg-primary text-on-primary font-semibold text-[11px]"></span>
                <span id="media-modal-date" class="text-outline dark:text-outline-variant font-medium"></span>
                <span class="text-outline-variant">&bull;</span>
                <span id="media-modal-meta" class="text-outline dark:text-outline-variant font-medium"></span>
            </div>

            <h3 id="media-modal-title"
                class="text-xl sm:text-2xl font-bold tracking-tight text-on-surface dark:text-white leading-snug"></h3>

            <div id="media-modal-body"
                class="space-y-3 text-sm sm:text-[15px] text-on-surface-variant dark:text-inverse-on-surface/90 leading-relaxed"></div>

            <div class="pt-4 border-t border-outline-variant/50 dark:border-cad-dark-line flex flex-wrap items-center justify-between gap-3">
                <button id="media-modal-dismiss" type="button"
                    class="px-4 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line text-xs sm:text-sm font-medium text-on-surface dark:text-inverse-on-surface hover:border-primary transition">
                    Tutup
                </button>
                <a id="media-modal-cta" href="{{ route('contact') }}"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-semibold hover:bg-secondary dark:hover:bg-tertiary transition">
                    <span id="media-modal-cta-label">Hubungi Kami</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>

