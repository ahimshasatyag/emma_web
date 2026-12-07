import {
    initCopyButtons,
    initPageSkeleton,
    initScrollReveal,
    initSmoothNavigation,
    initThemeToggle,
} from './modules/ui';
import { initNavbar } from './modules/navbar';
import { initCart } from './modules/cart';
import {
    initInstantPrefetch,
    initMicroInteractions,
    initSmoothImages,
} from './modules/performance';
import { initBrowserPerfAudit } from './modules/perf-audit';
import { initClientMonitoring } from './modules/monitoring';
import { initAccessibility } from './modules/accessibility';

const scheduleIdle = (cb) => {
    if (typeof window.requestIdleCallback === 'function') {
        window.requestIdleCallback(cb, { timeout: 1200 });
    } else {
        setTimeout(cb, 120);
    }
};

document.addEventListener('DOMContentLoaded', () => {
    const serverData = window.__EKAMAJU_DATA__ || {};
    const searchMachines = Array.isArray(window.__EKAMAJU_SEARCH_MACHINES__)
        ? window.__EKAMAJU_SEARCH_MACHINES__
        : (Array.isArray(serverData.machines) ? serverData.machines : []);
    const machines = Array.isArray(serverData.machines) && serverData.machines.length
        ? serverData.machines
        : searchMachines;

    // Core UI & Global Navigation (ringan & instan)
    initPageSkeleton();
    initThemeToggle();
    initSmoothNavigation();
    initCopyButtons();
    initScrollReveal();

    // Performa 60fps, Micro-interactions, Perceived Performance, Monitoring & Aksesibilitas
    initClientMonitoring();
    initAccessibility();
    initInstantPrefetch();
    initSmoothImages();
    initMicroInteractions();
    initBrowserPerfAudit();

    // Global Cart & Navbar
    initCart(searchMachines.length ? searchMachines : machines);
    let homeApi = null;
    const navbarApi = initNavbar({
        machines: searchMachines,
        onSearchChange: (q) => homeApi?.setSearchQuery(q),
    });

    // Dynamic Code-Splitting: Muat skrip visual/halaman berat secara lazy hanya di halaman terkait agar tidak menghambat LCP
    if (document.getElementById('hero-banner-carousel') || document.getElementById('product-grid')) {
        import('./modules/home').then(({ initHomePage }) => {
            homeApi = initHomePage({
                onResetExternalSearch: () => navbarApi?.resetSearch(),
            });
        });
    }

    if (document.getElementById('company-profile-stage')) {
        scheduleIdle(() => {
            import('./modules/company').then(({ initCompanyProfile3D, initStatCounters }) => {
                initCompanyProfile3D();
                initStatCounters();
            });
        });
    }

    if (document.getElementById('product-category-page')) {
        import('./modules/product').then(({ initProductCategoryPage }) => {
            initProductCategoryPage();
        });
    }

    if (document.getElementById('media-grid') || document.getElementById('media-all-grid')) {
        import('./modules/media').then(({ initMediaAllPage, initMediaPage }) => {
            initMediaPage();
            initMediaAllPage();
        });
    }

    if (document.getElementById('contact-form') || document.getElementById('contact-province')) {
        import('./modules/contact').then(({ initContactPage }) => {
            initContactPage();
        });
    }
});
