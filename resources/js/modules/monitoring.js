const MAX_ERRORS = 25;

export function initClientMonitoring() {
    if (typeof window === 'undefined') return;

    const buffer = Array.isArray(window.__EKAMAJU_ERRORS__) ? window.__EKAMAJU_ERRORS__ : [];
    window.__EKAMAJU_ERRORS__ = buffer;

    const pushError = (entry) => {
        if (buffer.length >= MAX_ERRORS) {
            buffer.shift();
        }
        buffer.push({
            ...entry,
            url: window.location.pathname,
            time: new Date().toISOString(),
        });
    };

    window.addEventListener('error', (event) => {
        // Abaikan error dari ekstensi browser pihak ketiga
        const src = event.filename || '';
        if (src.startsWith('chrome-extension://') || src.startsWith('moz-extension://')) {
            return;
        }
        pushError({
            type: 'runtime',
            message: event.message || 'Unknown error',
            source: src,
            line: event.lineno || 0,
        });
    });

    window.addEventListener('unhandledrejection', (event) => {
        const reason = event.reason;
        const message = reason instanceof Error ? reason.message : String(reason ?? 'Unhandled rejection');
        pushError({
            type: 'promise',
            message,
            source: '',
            line: 0,
        });
    });
}
