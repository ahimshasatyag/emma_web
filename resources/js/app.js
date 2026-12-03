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

document.addEventListener('DOMContentLoaded', () => {
    const serverData = window.__EKAMAJU_DATA__ || {};
    const machines = Array.isArray(serverData.machines) ? serverData.machines : [];

    // Core UI & Global Navigation
    initPageSkeleton();
    initThemeToggle();
    initSmoothNavigation();
    initCopyButtons();
    initScrollReveal();

    // Global Cart & Navbar
    initCart(machines);
    let homeApi = null;
    const navbarApi = initNavbar({
        machines,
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
