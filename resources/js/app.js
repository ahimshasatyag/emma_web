import {
    initCopyButtons,
    initPageSkeleton,
    initScrollReveal,
    initSmoothNavigation,
    initThemeToggle,
} from './modules/ui';
import { initNavbar } from './modules/navbar';
import { initCart } from './modules/cart';
import { initHomePage } from './modules/home';
import { initCompanyProfile3D, initStatCounters } from './modules/company';
import { initProductCategoryPage } from './modules/product';
import { initMediaAllPage, initMediaPage } from './modules/media';
import { initContactPage } from './modules/contact';
import {
    initInstantPrefetch,
    initMicroInteractions,
    initSmoothImages,
} from './modules/performance';
import { initBrowserPerfAudit } from './modules/perf-audit';
import { initClientMonitoring } from './modules/monitoring';
import { initAccessibility } from './modules/accessibility';

document.addEventListener('DOMContentLoaded', () => {
    const serverData = window.__EKAMAJU_DATA__ || {};
    const searchMachines = Array.isArray(window.__EKAMAJU_SEARCH_MACHINES__)
        ? window.__EKAMAJU_SEARCH_MACHINES__
        : (Array.isArray(serverData.machines) ? serverData.machines : []);
    const machines = Array.isArray(serverData.machines) && serverData.machines.length
        ? serverData.machines
        : searchMachines;

    // Core UI & Global Navigation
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

    // Global Cart & Navbar (memakai seluruh katalog mesin di semua halaman)
    initCart(searchMachines.length ? searchMachines : machines);
    let homeApi = null;
    const navbarApi = initNavbar({
        machines: searchMachines,
        onSearchChange: (q) => homeApi?.setSearchQuery(q),
    });

    // Page-Specific Modules
    homeApi = initHomePage({
        onResetExternalSearch: () => navbarApi?.resetSearch(),
    });
    initCompanyProfile3D();
    initStatCounters();
    initProductCategoryPage();
    initMediaPage();
    initMediaAllPage();
    initContactPage();
});
