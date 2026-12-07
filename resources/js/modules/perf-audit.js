const rateMetric = (value, good, poor) => {
    if (value === null || value === undefined || Number.isNaN(value)) return 'N/A';
    if (value <= good) return 'GOOD';
    if (value <= poor) return 'NEEDS IMPROVEMENT';
    return 'POOR';
};

export function initBrowserPerfAudit() {
    if (typeof window === 'undefined' || typeof performance === 'undefined') return;

    const metrics = {
        ttfb: null,
        fcp: null,
        lcp: null,
        cls: 0,
        inp: null,
        longTasks: 0,
        longTaskMaxMs: 0,
        fps: 60,
    };

    // Navigation Timing (TTFB)
    const navEntry = performance.getEntriesByType?.('navigation')?.[0];
    if (navEntry) {
        metrics.ttfb = Math.round(navEntry.responseStart);
    }

    // Paint Timing (FCP)
    const observeType = (type, cb, extraOpts = {}) => {
        if (typeof PerformanceObserver === 'undefined') return;
        try {
            const po = new PerformanceObserver((list) => {
                list.getEntries().forEach(cb);
            });
            po.observe({ type, buffered: true, ...extraOpts });
        } catch {
            // Browser tidak mendukung entry type ini
        }
    };

    observeType('paint', (entry) => {
        if (entry.name === 'first-contentful-paint') {
            metrics.fcp = Math.round(entry.startTime);
        }
    });

    observeType('largest-contentful-paint', (entry) => {
        metrics.lcp = Math.round(entry.startTime);
    });

    observeType('layout-shift', (entry) => {
        if (!entry.hadRecentInput) {
            metrics.cls = Number((metrics.cls + entry.value).toFixed(4));
        }
    });

    observeType(
        'event',
        (entry) => {
            if (entry.interactionId && entry.duration) {
                const dur = Math.round(entry.duration);
                if (metrics.inp === null || dur > metrics.inp) {
                    metrics.inp = dur;
                }
            }
        },
        { durationThreshold: 16 },
    );

    observeType('longtask', (entry) => {
        metrics.longTasks += 1;
        metrics.longTaskMaxMs = Math.max(metrics.longTaskMaxMs, Math.round(entry.duration));
    });

    const collectSnapshot = () => {
        const imgs = Array.from(document.querySelectorAll('img'));
        const oversizedImgs = imgs.filter((img) => {
            const rect = img.getBoundingClientRect();
            return rect.width > 0 && img.naturalWidth > rect.width * 2.2;
        });
        const missingAlt = imgs.filter((img) => !img.hasAttribute('alt'));
        const domNodes = document.getElementsByTagName('*').length;
        const prefetchedCount = window.__EKAMAJU_PREFETCHED__
            ? Math.max(0, window.__EKAMAJU_PREFETCHED__.size - 1)
            : 0;

        return {
            vitals: [
                { Metric: 'TTFB (ms)', Value: metrics.ttfb ?? '-', Target: '<= 800ms', Status: rateMetric(metrics.ttfb, 800, 1800) },
                { Metric: 'FCP (ms)', Value: metrics.fcp ?? '-', Target: '<= 1800ms', Status: rateMetric(metrics.fcp, 1800, 3000) },
                { Metric: 'LCP (ms)', Value: metrics.lcp ?? '-', Target: '<= 2500ms', Status: rateMetric(metrics.lcp, 2500, 4000) },
                { Metric: 'CLS', Value: metrics.cls, Target: '<= 0.10', Status: rateMetric(metrics.cls, 0.1, 0.25) },
                { Metric: 'INP (ms)', Value: metrics.inp ?? '-', Target: '<= 200ms', Status: rateMetric(metrics.inp, 200, 500) },
            ],
            rendering: {
                fps: metrics.fps,
                longTasks: metrics.longTasks,
                longTaskMaxMs: metrics.longTaskMaxMs,
                domNodes,
                totalImages: imgs.length,
                oversizedImages: oversizedImgs.length,
                missingAlt: missingAlt.length,
                prefetchedPages: prefetchedCount,
                runtimeErrors: Array.isArray(window.__EKAMAJU_ERRORS__) ? window.__EKAMAJU_ERRORS__.length : 0,
            },
        };
    };

    const printConsoleReport = () => {
        const snap = collectSnapshot();
        console.group('%c[Eka Maju] Audit Cepat Performa Browser', 'color:#9e0b0f;font-weight:700;font-size:13px');
        console.table(snap.vitals);
        console.table([snap.rendering]);
        console.info('Tip: Tekan Ctrl + Shift + A untuk membuka/menutup HUD Performa Live.');
        console.groupEnd();
        return snap;
    };

    window.ekamajuAudit = printConsoleReport;
    window.__EKAMAJU_AUDIT__ = printConsoleReport;

    // On-Demand Live HUD (0% overhead saat tidak dibuka)
    let hudEl = null;
    let rafId = null;

    const closeHud = () => {
        if (rafId) {
            cancelAnimationFrame(rafId);
            rafId = null;
        }
        if (hudEl) {
            hudEl.remove();
            hudEl = null;
        }
    };

    const openHud = () => {
        if (hudEl) {
            closeHud();
            return;
        }

        hudEl = document.createElement('aside');
        hudEl.id = 'ekamaju-perf-hud';
        hudEl.setAttribute('aria-label', 'Audit Performa Browser');
        hudEl.className = 'fixed bottom-4 left-4 z-[150] w-72 rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-white/95 dark:bg-cad-dark-card/95 backdrop-blur-md shadow-2xl p-3.5 text-xs text-on-surface dark:text-inverse-on-surface font-sans';
        hudEl.innerHTML = `
            <div class="flex items-center justify-between gap-2 pb-2 mb-2 border-b border-outline-variant/40 dark:border-cad-dark-line">
                <span class="font-bold tracking-wide text-[11px] uppercase text-primary dark:text-inverse-primary">Perf Audit HUD</span>
                <div class="flex items-center gap-1.5">
                    <button type="button" data-audit-log class="px-2 py-0.5 rounded-md bg-primary/10 text-primary dark:text-inverse-primary font-semibold text-[10px] hover:bg-primary hover:text-white transition-colors">Console</button>
                    <button type="button" data-audit-close aria-label="Tutup HUD" class="w-5 h-5 rounded-md flex items-center justify-center hover:bg-surface-variant/60 dark:hover:bg-cad-dark-line">&times;</button>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-2 text-center" data-audit-grid></div>
            <div class="mt-2 pt-2 border-t border-outline-variant/40 dark:border-cad-dark-line flex items-center justify-between text-[10px] opacity-80" data-audit-footer></div>
        `;

        document.body.appendChild(hudEl);
        hudEl.querySelector('[data-audit-close]')?.addEventListener('click', closeHud);
        hudEl.querySelector('[data-audit-log]')?.addEventListener('click', printConsoleReport);

        const gridEl = hudEl.querySelector('[data-audit-grid]');
        const footerEl = hudEl.querySelector('[data-audit-footer]');

        let frames = 0;
        let lastTs = performance.now();

        const renderHud = () => {
            if (!gridEl || !footerEl) return;
            const snap = collectSnapshot();
            const fpsColor = metrics.fps >= 55 ? 'text-emerald-600 dark:text-emerald-400' : metrics.fps >= 35 ? 'text-amber-600 dark:text-amber-400' : 'text-red-600 dark:text-red-400';

            gridEl.innerHTML = `
                <div class="rounded-lg bg-elevation-1 dark:bg-cad-dark-bg p-1.5">
                    <div class="text-[10px] opacity-70">FPS</div>
                    <div class="font-bold text-sm ${fpsColor}">${metrics.fps}</div>
                </div>
                <div class="rounded-lg bg-elevation-1 dark:bg-cad-dark-bg p-1.5">
                    <div class="text-[10px] opacity-70">LCP</div>
                    <div class="font-bold text-sm">${metrics.lcp !== null ? `${metrics.lcp}ms` : '-'}</div>
                </div>
                <div class="rounded-lg bg-elevation-1 dark:bg-cad-dark-bg p-1.5">
                    <div class="text-[10px] opacity-70">CLS</div>
                    <div class="font-bold text-sm">${metrics.cls}</div>
                </div>
            `;

            footerEl.innerHTML = `
                <span>DOM: <strong>${snap.rendering.domNodes}</strong></span>
                <span>LongTask: <strong>${metrics.longTasks}</strong></span>
                <span>Prefetch: <strong>${snap.rendering.prefetchedPages}</strong></span>
            `;
        };

        const tick = (now) => {
            frames += 1;
            if (now - lastTs >= 500) {
                metrics.fps = Math.min(120, Math.round((frames * 1000) / (now - lastTs)));
                frames = 0;
                lastTs = now;
                renderHud();
            }
            rafId = requestAnimationFrame(tick);
        };

        renderHud();
        rafId = requestAnimationFrame(tick);
    };

    // Shortcut: Ctrl + Shift + A
    document.addEventListener('keydown', (e) => {
        if (e.ctrlKey && e.shiftKey && e.key.toLowerCase() === 'a') {
            e.preventDefault();
            openHud();
        }
    });

    // Query param: ?audit=1
    try {
        const params = new URLSearchParams(window.location.search);
        if (params.get('audit') === '1') {
            openHud();
        }
    } catch {
        // Abaikan jika URLSearchParams gagal
    }
}
