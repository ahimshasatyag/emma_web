<!-- TOP BAR: LOGO PERUSAHAAN, SERTIFIKASI KAN/ISO, KONTAK & BAHASA -->
@php $currentLocale = app()->getLocale(); @endphp
<div class="border-b border-outline-variant/60 dark:border-cad-dark-line bg-surface/95 dark:bg-cad-dark-card/95 backdrop-blur-md text-[11px] font-mono">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-col md:flex-row md:items-center md:justify-between gap-2 md:gap-3">
        <!-- Baris 1 (Mobile): Logo Kiri + Switcher ID/EN Kanan -->
        <div class="flex items-center justify-between gap-2 w-full md:w-auto">
            <div class="flex items-center gap-2.5 sm:gap-4 dark:bg-white/95 dark:px-2.5 dark:py-1 dark:rounded-lg">
                <a href="{{ rtrim(route('home'), '/') }}" class="shrink-0 flex items-center">
                    <img src="{{ asset('images/logo-eka.png') }}" alt="PT. Eka Maju Mesinindo"
                        width="120" height="36"
                        class="h-7 sm:h-9 w-auto object-contain" />
                </a>
                <span class="h-5 sm:h-6 w-px bg-outline-variant/70 dark:bg-border" aria-hidden="true"></span>
                <div class="shrink-0 flex items-center">
                    <img src="{{ asset('images/logo_kan.png') }}" alt="KAN & Sucofindo ISO 9001:2015"
                        width="110" height="36"
                        class="h-7 sm:h-9 w-auto object-contain" />
                </div>
            </div>

            <!-- Language Switcher (Mobile: sejajar kanan dengan logo) -->
            <div class="md:hidden inline-flex items-center shrink-0 rounded-md border border-outline-variant/70 dark:border-cad-dark-line bg-elevation-1/80 dark:bg-cad-dark-bg p-0.5 text-[10px] font-semibold"
                role="group" aria-label="{{ __('site.nav.language_label') }}">
                <a href="{{ route('locale.switch', 'id') }}"
                    hreflang="id"
                    aria-current="{{ $currentLocale === 'id' ? 'true' : 'false' }}"
                    class="px-2 py-0.5 rounded {{ $currentLocale === 'id' ? 'bg-primary text-white shadow-xs' : 'text-on-surface-variant dark:text-outline-variant hover:text-primary dark:hover:text-inverse-primary' }} transition-colors">
                    ID
                </a>
                <a href="{{ route('locale.switch', 'en') }}"
                    hreflang="en"
                    aria-current="{{ $currentLocale === 'en' ? 'true' : 'false' }}"
                    class="px-2 py-0.5 rounded {{ $currentLocale === 'en' ? 'bg-primary text-white shadow-xs' : 'text-on-surface-variant dark:text-outline-variant hover:text-primary dark:hover:text-inverse-primary' }} transition-colors">
                    EN
                </a>
            </div>
        </div>

        <!-- Baris 2 (Mobile): Telepon Kiri & Email Kanan | (Desktop): Sejajar Kanan dengan ID/EN -->
        <div class="flex flex-wrap items-center justify-between md:justify-end gap-x-3 gap-y-1 text-[10.5px] sm:text-[11px]">
            <a href="tel:0216602665"
                class="inline-block whitespace-nowrap text-on-surface-variant dark:text-inverse-on-surface/80 hover:text-primary dark:hover:text-inverse-primary transition-all duration-200 ease-out active:scale-105">
                (021) 6602665 / 6618255
            </a>
            <span class="hidden md:inline text-outline-variant dark:text-cad-dark-line">|</span>
            <a href="mailto:sales-emm@ekamaju.co.id"
                class="inline-block whitespace-nowrap text-on-surface-variant dark:text-inverse-on-surface/80 hover:text-primary dark:hover:text-inverse-primary transition-all duration-200 ease-out active:scale-105">
                sales-emm@ekamaju.co.id
            </a>
            <span class="hidden md:inline text-outline-variant dark:text-cad-dark-line">|</span>
            <!-- Language Switcher (Desktop) -->
            <div class="hidden md:inline-flex items-center shrink-0 rounded-md border border-outline-variant/70 dark:border-cad-dark-line bg-elevation-1/80 dark:bg-cad-dark-bg p-0.5 text-[10px] font-semibold"
                role="group" aria-label="{{ __('site.nav.language_label') }}">
                <a href="{{ route('locale.switch', 'id') }}"
                    hreflang="id"
                    aria-current="{{ $currentLocale === 'id' ? 'true' : 'false' }}"
                    class="px-1.5 py-0.5 rounded {{ $currentLocale === 'id' ? 'bg-primary text-white shadow-xs' : 'text-on-surface-variant dark:text-outline-variant hover:text-primary dark:hover:text-inverse-primary' }} transition-colors">
                    ID
                </a>
                <a href="{{ route('locale.switch', 'en') }}"
                    hreflang="en"
                    aria-current="{{ $currentLocale === 'en' ? 'true' : 'false' }}"
                    class="px-1.5 py-0.5 rounded {{ $currentLocale === 'en' ? 'bg-primary text-white shadow-xs' : 'text-on-surface-variant dark:text-outline-variant hover:text-primary dark:hover:text-inverse-primary' }} transition-colors">
                    EN
                </a>
            </div>
        </div>
    </div>
</div>

<!-- STICKY MINIMALIST HEADER NAVIGATION -->
<header class="sticky top-0 z-40 border-b border-outline-variant/70 dark:border-cad-dark-line bg-surface/90 dark:bg-cad-dark-bg/90 backdrop-blur-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 flex items-center justify-between gap-4">
            <!-- Brand Name -->
            <a href="{{ rtrim(route('home'), '/') }}" class="flex items-center group transition-transform duration-200 ease-out active:scale-105">
                <span class="font-semibold tracking-tight text-sm sm:text-base text-on-surface dark:text-white group-hover:text-primary dark:group-hover:text-inverse-primary transition">
                    EKA MAJU MESININDO
                </span>
            </a>

            <!-- Desktop Navigation -->
            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-1 text-sm font-medium text-on-surface-variant dark:text-inverse-on-surface/80">
                <a href="{{ route('company.profile') }}"
                    class="px-3 py-2 rounded-lg {{ request()->routeIs('company.profile') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card hover:text-primary dark:hover:text-inverse-primary' }} transition-all duration-200 ease-out hover:scale-105 active:scale-110">
                    {{ __('site.nav.company') }}
                </a>
                <a href="{{ route('product') }}"
                    class="px-3 py-2 rounded-lg {{ request()->routeIs('product*') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card hover:text-primary dark:hover:text-inverse-primary' }} transition-all duration-200 ease-out hover:scale-105 active:scale-110">
                    {{ __('site.nav.product') }}
                </a>
                <a href="{{ route('media') }}"
                    class="px-3 py-2 rounded-lg {{ request()->routeIs('media*') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card hover:text-primary dark:hover:text-inverse-primary' }} transition-all duration-200 ease-out hover:scale-105 active:scale-110">
                    {{ __('site.nav.media') }}
                </a>
                <a href="{{ route('contact') }}"
                    class="px-3 py-2 rounded-lg {{ request()->routeIs('contact') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card hover:text-primary dark:hover:text-inverse-primary' }} transition-all duration-200 ease-out hover:scale-105 active:scale-110">
                    {{ __('site.nav.contact') }}
                </a>
            </nav>

            <!-- Action Buttons: Filter Search + Theme Switcher + RFQ Cart + Mobile Menu -->
            <div class="flex items-center gap-2">
                <!-- Desktop Filter Search + Live Dropdown -->
                <div id="nav-search-wrapper" class="relative hidden md:block">
                    <div class="relative flex items-center">
                        <svg class="w-4 h-4 text-outline absolute left-3 pointer-events-none" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"></path>
                        </svg>
                        <input id="nav-search-input" type="text" autocomplete="off"
                            placeholder="{{ __('site.nav.search_placeholder') }}"
                            class="w-40 xl:w-52 pl-9 pr-7 py-2 rounded-lg border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-xs sm:text-sm text-on-surface dark:text-white placeholder-outline dark:placeholder-outline-variant focus:outline-none focus:border-primary dark:focus:border-inverse-primary focus:w-52 xl:focus:w-64 transition-all duration-200" />
                        <button id="nav-search-clear" type="button" aria-label="{{ __('site.nav.clear_search') }}"
                            class="hidden absolute right-2 p-0.5 text-outline hover:text-primary transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Live Search Results Panel -->
                    <div id="nav-search-panel"
                        class="hidden absolute right-0 top-full mt-2 w-80 sm:w-96 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card shadow-2xl overflow-hidden z-50">
                        <!-- Live Results List -->
                        <div id="nav-search-results" class="max-h-72 overflow-y-auto divide-y divide-outline-variant/40 dark:divide-cad-dark-line"></div>
                    </div>
                </div>

                <!-- Mobile Search Trigger -->
                <button id="mobile-search-btn" type="button" aria-label="{{ __('site.nav.search_machine') }}"
                    class="md:hidden p-2.5 rounded-lg border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary hover:scale-105 active:scale-110 transition-all duration-200 ease-out">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"></path>
                    </svg>
                </button>

                <!-- Animated Theme Toggle (Light <-> Dark) -->
                <button id="theme-toggle" type="button" aria-label="{{ __('site.nav.toggle_theme') }}" aria-pressed="false"
                    class="relative p-2.5 rounded-lg border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-amber-300 hover:border-primary dark:hover:border-inverse-primary hover:scale-105 active:scale-110 transition-all duration-200 ease-out overflow-hidden"
                    title="{{ __('site.nav.toggle_theme') }}">
                    <span class="relative block w-4 h-4">
                        <!-- Ikon Matahari (Berputar masuk saat Dark Mode) -->
                        <svg id="icon-sun"
                            class="w-4 h-4 absolute inset-0 transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] opacity-0 -rotate-90 scale-0 dark:opacity-100 dark:rotate-0 dark:scale-100"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <circle cx="12" cy="12" r="4"></circle>
                            <path stroke-linecap="round"
                                d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                        </svg>
                        <!-- Ikon Bulan (Berputar masuk saat Light Mode) -->
                        <svg id="icon-moon"
                            class="w-4 h-4 absolute inset-0 transition-all duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] opacity-100 rotate-0 scale-100 dark:opacity-0 dark:rotate-90 dark:scale-0"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z"></path>
                        </svg>
                    </span>
                </button>

                <!-- Tombol Keranjang Penawaran (Icon Only + Badge) -->
                <button id="open-cart-btn" type="button" aria-label="{{ __('site.nav.rfq_cart') }}" title="{{ __('site.nav.rfq_cart') }}"
                    class="relative p-2.5 rounded-lg border border-primary dark:border-inverse-primary bg-primary dark:bg-primary/90 text-on-primary hover:bg-secondary dark:hover:bg-tertiary hover:scale-105 active:scale-110 transition-all duration-200 ease-out">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z">
                        </path>
                    </svg>
                    <span id="cart-count-badge"
                        class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-notification text-on-primary text-[10px] font-semibold flex items-center justify-center leading-none shadow-sm">
                        0
                    </span>
                </button>

                <!-- Mobile Hamburger (Animated 3-line -> X morph) -->
                <button id="mobile-menu-btn" type="button" aria-label="{{ __('site.nav.open_menu') }}" aria-expanded="false" aria-controls="mobile-menu"
                    class="group lg:hidden p-2.5 rounded-lg border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary dark:hover:border-inverse-primary hover:scale-105 active:scale-110 transition-all duration-200 ease-out">
                    <span class="relative block w-5 h-5" aria-hidden="true">
                        <span class="absolute left-0 top-1/2 -mt-px block w-5 h-0.5 rounded-full bg-current -translate-y-1.5 group-aria-expanded:translate-y-0 group-aria-expanded:rotate-45 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"></span>
                        <span class="absolute left-0 top-1/2 -mt-px block w-5 h-0.5 rounded-full bg-current group-aria-expanded:opacity-0 group-aria-expanded:scale-x-0 transition-all duration-200 ease-out"></span>
                        <span class="absolute left-0 top-1/2 -mt-px block w-5 h-0.5 rounded-full bg-current translate-y-1.5 group-aria-expanded:translate-y-0 group-aria-expanded:-rotate-45 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]"></span>
                    </span>
                </button>
            </div>
        </div>

        <!-- Mobile Floating Search Panel (Melayang di atas konten saat tombol ikon search diklik) -->
        <div id="mobile-search-panel"
            class="md:hidden absolute inset-x-4 top-full mt-2 z-50 rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface/95 dark:bg-cad-dark-card/95 backdrop-blur-xl shadow-2xl shadow-on-surface/15 dark:shadow-black/50 p-3 text-sm origin-top opacity-0 invisible -translate-y-2 scale-95 pointer-events-none transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]">
            <div class="relative flex items-center">
                <svg class="w-4 h-4 text-outline absolute left-3 pointer-events-none" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"></path>
                </svg>
                <input id="mobile-search-input" type="text" autocomplete="off"
                    placeholder="{{ __('site.nav.search_mobile_placeholder') }}"
                    class="w-full pl-9 pr-8 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition" />
                <button id="mobile-search-clear" type="button" aria-label="{{ __('site.nav.clear_search') }}"
                    class="hidden absolute right-2.5 p-0.5 text-outline hover:text-primary transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <!-- Live Results List (Mobile) -->
            <div id="mobile-search-results"
                class="mt-2.5 max-h-64 overflow-y-auto divide-y divide-outline-variant/40 dark:divide-cad-dark-line rounded-xl border border-outline-variant/50 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg">
            </div>
        </div>

        <!-- Mobile Floating Dropdown Menu (Melayang di atas konten, rata tengah + animasi halus) -->
        <div id="mobile-menu"
            class="lg:hidden absolute inset-x-4 top-full mt-2 z-50 rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface/95 dark:bg-cad-dark-card/95 backdrop-blur-xl shadow-2xl shadow-on-surface/15 dark:shadow-black/50 p-2 space-y-1 text-sm text-center origin-top opacity-0 invisible -translate-y-2 scale-95 pointer-events-none transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)]">
            <a href="{{ route('company.profile') }}"
                class="mobile-nav-link block px-4 py-2.5 rounded-xl text-center {{ request()->routeIs('company.profile') ? 'bg-primary-container/50 dark:bg-cad-dark-bg text-primary dark:text-inverse-primary font-semibold' : 'text-on-surface dark:text-inverse-on-surface hover:bg-primary-container/40 dark:hover:bg-cad-dark-bg' }} transition-all duration-200 ease-out active:scale-[1.03]">
                {{ __('site.nav.company') }}
            </a>
            <a href="{{ route('product') }}"
                class="mobile-nav-link block px-4 py-2.5 rounded-xl text-center {{ request()->routeIs('product*') ? 'bg-primary-container/50 dark:bg-cad-dark-bg text-primary dark:text-inverse-primary font-semibold' : 'text-on-surface dark:text-inverse-on-surface hover:bg-primary-container/40 dark:hover:bg-cad-dark-bg' }} transition-all duration-200 ease-out active:scale-[1.03]">
                {{ __('site.nav.product') }}
            </a>
            <a href="{{ route('media') }}"
                class="mobile-nav-link block px-4 py-2.5 rounded-xl text-center {{ request()->routeIs('media*') ? 'bg-primary-container/50 dark:bg-cad-dark-bg text-primary dark:text-inverse-primary font-semibold' : 'text-on-surface dark:text-inverse-on-surface hover:bg-primary-container/40 dark:hover:bg-cad-dark-bg' }} transition-all duration-200 ease-out active:scale-[1.03]">
                {{ __('site.nav.media') }}
            </a>
            <a href="{{ route('contact') }}"
                class="mobile-nav-link block px-4 py-2.5 rounded-xl text-center {{ request()->routeIs('contact') ? 'bg-primary-container/50 dark:bg-cad-dark-bg text-primary dark:text-inverse-primary font-semibold' : 'text-on-surface dark:text-inverse-on-surface hover:bg-primary-container/40 dark:hover:bg-cad-dark-bg' }} transition-all duration-200 ease-out active:scale-[1.03]">
                {{ __('site.nav.contact') }}
            </a>
        </div>
    </div>
</header>
