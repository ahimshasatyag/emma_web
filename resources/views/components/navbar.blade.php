<!-- TOP BAR: LOGO PERUSAHAAN, SERTIFIKASI KAN/ISO & KONTAK -->
<div class="border-b border-outline-variant/60 dark:border-cad-dark-line bg-surface/95 dark:bg-cad-dark-card/95 backdrop-blur-md text-[11px] font-mono">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3 sm:gap-4 dark:bg-white/95 dark:px-2.5 dark:py-1 dark:rounded-lg">
            <a href="{{ route('home') }}#beranda" class="shrink-0 flex items-center">
                <img src="{{ asset('images/logo-eka.png') }}" alt="PT. Eka Maju Mesinindo"
                    class="h-8 sm:h-9 w-auto object-contain" />
            </a>
            <span class="h-6 w-px bg-outline-variant/70 dark:bg-border"></span>
            <div class="shrink-0 flex items-center">
                <img src="{{ asset('images/logo_kan.png') }}" alt="KAN & Sucofindo ISO 9001:2015"
                    class="h-8 sm:h-9 w-auto object-contain" />
            </div>
        </div>
        <div class="flex items-center gap-3">
            <a href="tel:0216602665"
                class="text-on-surface-variant dark:text-inverse-on-surface/80 hover:text-primary dark:hover:text-inverse-primary transition">
                (021) 6602665 / 6618255
            </a>
            <span class="hidden sm:inline text-outline-variant dark:text-cad-dark-line">|</span>
            <a href="mailto:sales-emm@ekamaju.co.id"
                class="hidden sm:inline text-on-surface-variant dark:text-inverse-on-surface/80 hover:text-primary dark:hover:text-inverse-primary transition">
                sales-emm@ekamaju.co.id
            </a>
        </div>
    </div>
</div>

<!-- STICKY MINIMALIST HEADER NAVIGATION -->
<header class="sticky top-0 z-40 border-b border-outline-variant/70 dark:border-cad-dark-line bg-surface/90 dark:bg-cad-dark-bg/90 backdrop-blur-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 flex items-center justify-between gap-4">
            <!-- Brand Name -->
            <a href="{{ route('home') }}#beranda" class="flex items-center group">
                <span class="font-semibold tracking-tight text-sm sm:text-base text-on-surface dark:text-white group-hover:text-primary dark:group-hover:text-inverse-primary transition">
                    EKA MAJU MESININDO
                </span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-1 text-sm font-medium text-on-surface-variant dark:text-inverse-on-surface/80">
                <a href="{{ route('company.profile') }}"
                    class="px-3 py-2 rounded-lg {{ request()->routeIs('company.profile') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card hover:text-primary dark:hover:text-inverse-primary' }} transition">
                    Company
                </a>
                <a href="{{ route('product') }}"
                    class="px-3 py-2 rounded-lg {{ request()->routeIs('product*') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card hover:text-primary dark:hover:text-inverse-primary' }} transition">
                    Product
                </a>
                <a href="{{ route('media') }}"
                    class="px-3 py-2 rounded-lg {{ request()->routeIs('media*') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card hover:text-primary dark:hover:text-inverse-primary' }} transition">
                    Media
                </a>
                <a href="{{ route('contact') }}"
                    class="px-3 py-2 rounded-lg {{ request()->routeIs('contact') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card hover:text-primary dark:hover:text-inverse-primary' }} transition">
                    Contact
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
                            placeholder="Cari mesin..."
                            class="w-40 xl:w-52 pl-9 pr-7 py-2 rounded-lg border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-xs sm:text-sm text-on-surface dark:text-white placeholder-outline dark:placeholder-outline-variant focus:outline-none focus:border-primary dark:focus:border-inverse-primary focus:w-52 xl:focus:w-64 transition-all duration-200" />
                        <button id="nav-search-clear" type="button" aria-label="Hapus pencarian"
                            class="hidden absolute right-2 p-0.5 text-outline hover:text-primary transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Live Search & Category Filter Panel -->
                    <div id="nav-search-panel"
                        class="hidden absolute right-0 top-full mt-2 w-80 sm:w-96 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card shadow-2xl overflow-hidden z-50">
                        <!-- Quick Category Filter Chips -->
                        <div class="p-3 border-b border-outline-variant/60 dark:border-cad-dark-line bg-elevation-1/70 dark:bg-cad-dark-bg/60">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-[10px] font-semibold uppercase tracking-wider text-outline dark:text-outline-variant">
                                    Filter Kategori
                                </span>
                                <span id="nav-search-count" class="text-[10px] text-primary dark:text-inverse-primary font-medium">
                                    0 unit
                                </span>
                            </div>
                            <div class="flex flex-wrap gap-1.5">
                                <button type="button" data-nav-search-cat="all"
                                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-primary bg-primary text-on-primary transition">
                                    Semua
                                </button>
                                <button type="button" data-nav-search-cat="grafika"
                                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary transition">
                                    Grafika
                                </button>
                                <button type="button" data-nav-search-cat="pengemas"
                                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary transition">
                                    Pengemas
                                </button>
                                <button type="button" data-nav-search-cat="karton"
                                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary transition">
                                    Karton
                                </button>
                                <button type="button" data-nav-search-cat="plastik"
                                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary transition">
                                    Plastik
                                </button>
                                <button type="button" data-nav-search-cat="promo"
                                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary transition">
                                    Promo
                                </button>
                            </div>
                        </div>

                        <!-- Live Results List -->
                        <div id="nav-search-results" class="max-h-72 overflow-y-auto divide-y divide-outline-variant/40 dark:divide-cad-dark-line"></div>

                        <!-- Footer Action -->
                        <div class="px-3 py-2.5 border-t border-outline-variant/60 dark:border-cad-dark-line bg-elevation-1/50 dark:bg-cad-dark-bg/50 flex items-center justify-between text-xs">
                            <span class="text-[11px] text-outline dark:text-outline-variant">Tekan Enter ke katalog</span>
                            <button id="nav-search-go-catalog" type="button"
                                class="font-medium text-primary dark:text-inverse-primary hover:underline">
                                Lihat di Katalog &rarr;
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Mobile Search Trigger -->
                <button id="mobile-search-btn" type="button" aria-label="Cari Mesin"
                    class="md:hidden p-2.5 rounded-lg border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"></path>
                    </svg>
                </button>

                <!-- Animated Theme Toggle (Light <-> Dark) -->
                <button id="theme-toggle" type="button" aria-label="Ganti Tema Terang / Gelap" aria-pressed="false"
                    class="relative p-2.5 rounded-lg border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-amber-300 hover:border-primary dark:hover:border-inverse-primary active:scale-90 transition-all duration-300 overflow-hidden"
                    title="Ganti Mode Terang / Gelap">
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
                <button id="open-cart-btn" type="button" aria-label="Keranjang RFQ" title="Keranjang RFQ"
                    class="relative p-2.5 rounded-lg border border-primary dark:border-inverse-primary bg-primary dark:bg-primary/90 text-on-primary hover:bg-secondary dark:hover:bg-tertiary transition">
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

                <!-- Mobile Hamburger -->
                <button id="mobile-menu-btn" type="button" aria-label="Buka Menu"
                    class="lg:hidden p-2.5 rounded-lg border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Search Panel (Hanya tampil saat tombol ikon search diklik) -->
        <div id="mobile-search-panel"
            class="hidden md:hidden pb-4 pt-3 border-t border-outline-variant/60 dark:border-cad-dark-line space-y-2.5 text-sm">
            <div class="relative">
                <svg class="w-4 h-4 text-outline absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"></path>
                </svg>
                <input id="mobile-search-input" type="text" autocomplete="off"
                    placeholder="Cari kode / nama mesin..."
                    class="w-full pl-9 pr-3 py-2 rounded-lg border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary" />
            </div>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" data-nav-search-cat="all"
                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-primary bg-primary text-on-primary transition">
                    Semua
                </button>
                <button type="button" data-nav-search-cat="grafika"
                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface">
                    Grafika
                </button>
                <button type="button" data-nav-search-cat="pengemas"
                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface">
                    Pengemas
                </button>
                <button type="button" data-nav-search-cat="karton"
                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface">
                    Karton
                </button>
                <button type="button" data-nav-search-cat="plastik"
                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface">
                    Plastik
                </button>
                <button type="button" data-nav-search-cat="promo"
                    class="nav-search-cat-btn px-2.5 py-1 rounded-lg text-[11px] font-medium border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface">
                    Promo
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Menu (Khusus Navigasi Hamburger, tanpa Filter Search) -->
        <div id="mobile-menu"
            class="hidden lg:hidden pb-4 pt-2 border-t border-outline-variant/60 dark:border-cad-dark-line space-y-1 text-sm">
            <a href="{{ route('company.profile') }}"
                class="mobile-nav-link block px-3 py-2.5 rounded-lg {{ request()->routeIs('company.profile') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card' }}">
                01 // Company
            </a>
            <a href="{{ route('product') }}"
                class="mobile-nav-link block px-3 py-2.5 rounded-lg {{ request()->routeIs('product*') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card' }}">
                02 // Product
            </a>
            <a href="{{ route('media') }}"
                class="mobile-nav-link block px-3 py-2.5 rounded-lg {{ request()->routeIs('media*') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card' }}">
                03 // Media
            </a>
            <a href="{{ route('contact') }}"
                class="mobile-nav-link block px-3 py-2.5 rounded-lg {{ request()->routeIs('contact') ? 'bg-primary-container/40 dark:bg-cad-dark-card text-primary dark:text-inverse-primary font-semibold' : 'hover:bg-primary-container/40 dark:hover:bg-cad-dark-card' }}">
                04 // Contact
            </a>
        </div>
    </div>
</header>
