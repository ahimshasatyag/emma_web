@extends('layouts.app')

@section('content')
    <!-- ===================================================================
         INITIAL PAGE SKELETON SCREEN (SHIMMER EFFECT FULL-VIEWPORT)
    =================================================================== -->
    <div id="page-skeleton"
        class="fixed inset-0 z-[150] bg-background dark:bg-cad-dark-bg overflow-hidden transition-opacity duration-500"
        aria-hidden="true">
        <!-- Top Bar Skeleton (Di Atas Navbar: Logo Eka, Logo KAN, & Kontak) -->
        <div class="border-b border-outline-variant/60 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="h-8 sm:h-9 w-24 sm:w-28 rounded-lg skeleton-shimmer"></div>
                    <span class="h-6 w-px bg-outline-variant/60 dark:bg-cad-dark-line"></span>
                    <div class="h-8 sm:h-9 w-20 sm:w-24 rounded-lg skeleton-shimmer"></div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="h-3.5 w-32 sm:w-36 rounded-md skeleton-shimmer"></div>
                    <span class="hidden sm:inline h-3.5 w-px bg-outline-variant/60 dark:bg-cad-dark-line"></span>
                    <div class="hidden sm:block h-3.5 w-40 rounded-md skeleton-shimmer"></div>
                </div>
            </div>
        </div>

        <!-- Main Sticky Navbar Skeleton (4 Menu) -->
        <div class="border-b border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                <div class="h-5 w-40 sm:w-44 rounded-md skeleton-shimmer"></div>
                <div class="hidden lg:flex items-center gap-2">
                    <div class="h-8 w-20 rounded-lg skeleton-shimmer"></div>
                    <div class="h-8 w-20 rounded-lg skeleton-shimmer"></div>
                    <div class="h-8 w-16 rounded-lg skeleton-shimmer"></div>
                    <div class="h-8 w-20 rounded-lg skeleton-shimmer"></div>
                </div>
                <div class="flex items-center gap-2">
                    <div class="hidden md:block h-9 w-40 xl:w-52 rounded-lg skeleton-shimmer"></div>
                    <div class="md:hidden h-9 w-9 rounded-lg skeleton-shimmer"></div>
                    <div class="h-9 w-9 rounded-lg skeleton-shimmer"></div>
                    <div class="h-9 w-9 rounded-lg skeleton-shimmer"></div>
                    <div class="lg:hidden h-9 w-9 rounded-lg skeleton-shimmer"></div>
                </div>
            </div>
        </div>

        <!-- Hero Banner Skeleton (proporsional agar skeleton cards langsung terlihat di layar) -->
        <div class="w-full h-[180px] sm:h-[230px] lg:h-[260px] skeleton-shimmer"></div>

        <!-- Skeleton Cards Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
            <div class="h-7 w-64 sm:w-80 mx-auto rounded-lg skeleton-shimmer"></div>

            <!-- 3 Skeleton Cards (langsung terlihat di viewport pertama) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @for ($i = 0; $i < 3; $i++)
                    <x-home.skeleton-card />
                @endfor
            </div>

            <!-- 4 Category Cards Skeleton -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                @for ($i = 0; $i < 4; $i++)
                    <div class="aspect-square rounded-2xl skeleton-shimmer"></div>
                @endfor
            </div>
        </div>
    </div>

    <!-- ===================================================================
         SECTION 01: FULL-BLEED HERO PARTNER BANNER CAROUSEL (100% WIDTH)
    =================================================================== -->
    <section id="beranda" class="relative w-full border-b border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card">
        <div id="hero-banner-carousel" tabindex="0" class="relative w-full overflow-hidden focus:outline-none">
            <!-- Viewport Gambar Banner Full-Width Edge-to-Edge -->
            <div class="relative w-full overflow-hidden bg-white">
                <div id="hero-carousel-track" class="flex transition-transform duration-500 ease-out will-change-transform">
                    @foreach ($heroBanners as $banner)
                        <div class="w-full shrink-0">
                            <img src="{{ asset($banner['image']) }}"
                                alt="{{ $banner['brand'] }} — {{ $banner['title'] }}"
                                class="w-full aspect-[1248/486] object-cover block select-none"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}" />
                        </div>
                    @endforeach
                </div>

                <!-- Tombol Prev / Next -->
                <button id="hero-carousel-prev" type="button" aria-label="Banner Sebelumnya"
                    class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-outline-variant/80 bg-surface/90 text-on-surface hover:bg-primary hover:text-on-primary hover:border-primary shadow-lg flex items-center justify-center transition-all duration-200 ease-out hover:scale-105 active:scale-110">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button id="hero-carousel-next" type="button" aria-label="Banner Berikutnya"
                    class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-12 sm:h-12 rounded-full border border-outline-variant/80 bg-surface/90 text-on-surface hover:bg-primary hover:text-on-primary hover:border-primary shadow-lg flex items-center justify-center transition-all duration-200 ease-out hover:scale-105 active:scale-110">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>

                <!-- Indikator Titik-Titik (Dots) Carousel -->
                <div id="hero-carousel-dots" role="tablist" aria-label="Navigasi Banner"
                    class="absolute bottom-3 sm:bottom-5 left-1/2 -translate-x-1/2 z-10 flex items-center gap-2 px-3 py-1.5 rounded-full bg-black/25 backdrop-blur-sm">
                    @foreach ($heroBanners as $idx => $banner)
                        <button type="button" data-hero-dot="{{ $idx }}"
                            aria-label="Slide {{ $idx + 1 }}: {{ $banner['brand'] }}"
                            aria-selected="{{ $idx === 0 ? 'true' : 'false' }}"
                            class="hero-dot h-2.5 rounded-full transition-all duration-300 ease-out cursor-pointer {{ $idx === 0 ? 'w-7 bg-primary shadow-sm' : 'w-2.5 bg-white/70 hover:bg-white' }}">
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         SECTION 02: MENGAPA MEMILIH EKA MAJU (3 PILAR WIREFRAME)
    =================================================================== -->
    <section id="keunggulan" class="bg-surface/60 dark:bg-cad-dark-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 sm:pt-20 pb-6 sm:pb-8">
            <div data-reveal="up" class="mb-10 text-center">
                <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-on-surface dark:text-white">
                    Mengapa Memilih PT. Eka Maju Mesinindo
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <!-- Pilar 01: Icon Logo Eka Maju -->
                <div data-reveal="up" data-reveal-delay="0" class="p-6 rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card hover:border-primary dark:hover:border-inverse-primary transition flex flex-col justify-between">
                    <div>
                        <div class="mb-5 h-12 flex items-center">
                            <div class="inline-flex items-center dark:bg-white/95 dark:px-2.5 dark:py-1.5 dark:rounded-lg">
                                <img src="{{ asset('images/logo-eka.png') }}" alt="Logo PT. Eka Maju Mesinindo"
                                    class="h-10 w-auto object-contain" />
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-on-surface dark:text-white mb-2">Pengalaman Sejak 1982</h3>
                        <p class="text-sm text-on-surface-variant dark:text-outline-variant leading-relaxed">
                            Lebih dari 4 dekade melayani industri manufaktur nasional di bidang distribusi dan
                            layanan purna jual permesinan manual, semi-otomatis, hingga full-otomatis.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-dashed border-outline-variant/70 dark:border-cad-dark-line font-mono text-xs text-outline dark:text-outline-variant">
                        TRACK RECORD: 30.000+ INSTALASI MESIN
                    </div>
                </div>

                <!-- Pilar 02: Icon Teknisi -->
                <div data-reveal="up" data-reveal-delay="120" class="p-6 rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card hover:border-primary dark:hover:border-inverse-primary transition flex flex-col justify-between">
                    <div>
                        <div class="mb-5 h-12 flex items-center">
                            <div class="w-12 h-12 rounded-xl border border-primary/25 dark:border-inverse-primary/30 bg-primary-container/50 dark:bg-secondary/40 text-primary dark:text-inverse-primary flex items-center justify-center">
                                <!-- Icon Teknisi (Helm & Kunci Inggris) -->
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">
                                    <!-- Helm Teknisi -->
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 10a6 6 0 0112 0v1H6v-1z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 11h15" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v3" />
                                    <!-- Wajah & Bahu -->
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.5 11v1.5a3.5 3.5 0 007 0V11" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 20a7 7 0 0114 0" />
                                    <!-- Aksen Wrench / Kunci -->
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v4" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-on-surface dark:text-white mb-2">Bantuan Teknis &amp; Purna Jual</h3>
                        <p class="text-sm text-on-surface-variant dark:text-outline-variant leading-relaxed">
                            Didukung tim teknisi tersertifikasi dan ketersediaan suku cadang di Jakarta &amp;
                            Sidoarjo untuk meminimalkan downtime serta mengoptimalkan produktivitas lini produksi Anda.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-dashed border-outline-variant/70 dark:border-cad-dark-line font-mono text-xs text-outline dark:text-outline-variant">
                        DUKUNGAN: INSTALASI, TRAINING &amp; MAINTENANCE
                    </div>
                </div>

                <!-- Pilar 03: Icon ISO 9001:2015 -->
                <div data-reveal="up" data-reveal-delay="240" class="p-6 rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card hover:border-primary dark:hover:border-inverse-primary transition flex flex-col justify-between">
                    <div>
                        <div class="mb-5 h-12 flex items-center">
                            <div class="inline-flex items-center dark:bg-white/95 dark:px-2.5 dark:py-1.5 dark:rounded-lg">
                                <img src="{{ asset('images/logo_kan.png') }}" alt="Sertifikasi KAN & Sucofindo ISO 9001:2015"
                                    class="h-10 w-auto object-contain" />
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-on-surface dark:text-white mb-2">Standarisasi ISO 9001:2015</h3>
                        <p class="text-sm text-on-surface-variant dark:text-outline-variant leading-relaxed">
                            Sistem manajemen mutu tersertifikasi internasional menjamin setiap proses konsultasi,
                            pengadaan, inspeksi kualitas, hingga pengiriman berjalan transparan dan akurat.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-dashed border-outline-variant/70 dark:border-cad-dark-line font-mono text-xs text-outline dark:text-outline-variant">
                        SERTIFIKASI: QUALITY MANAGEMENT SYSTEM
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-home.company-video />

    <!-- ===================================================================
         SECTION 02B: JENIS MESIN KAMI (4 KATEGORI UTAMA)
    =================================================================== -->
    <section id="kategori-utama" class="border-b border-outline-variant/70 dark:border-cad-dark-line bg-surface/60 dark:bg-cad-dark-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-14 sm:pb-16">
            <div data-reveal="up" class="mb-8 text-center">
                <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-on-surface dark:text-white">
                    Jenis Mesin Kami
                </h2>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                <a href="{{ route('product.category', 'grafika') }}" aria-label="Mesin Grafika"
                    data-reveal="zoom" data-reveal-delay="0"
                    class="group block aspect-square rounded-2xl overflow-hidden bg-[#EF534B] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <img src="{{ asset('images/red.png') }}" alt="Mesin Grafika"
                        class="w-full h-full object-cover block group-hover:scale-105 transition-transform duration-300" />
                </a>

                <a href="{{ route('product.category', 'pengemas') }}" aria-label="Mesin Pengemasan"
                    data-reveal="zoom" data-reveal-delay="100"
                    class="group block aspect-square rounded-2xl overflow-hidden bg-[#5F5B61] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <img src="{{ asset('images/grey.png') }}" alt="Mesin Pengemasan"
                        class="w-full h-full object-cover block group-hover:scale-105 transition-transform duration-300" />
                </a>

                <a href="{{ route('product.category', 'karton') }}" aria-label="Mesin Karton Box"
                    data-reveal="zoom" data-reveal-delay="200"
                    class="group block aspect-square rounded-2xl overflow-hidden bg-[#276169] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <img src="{{ asset('images/blue.png') }}" alt="Mesin Karton Box"
                        class="w-full h-full object-cover block group-hover:scale-105 transition-transform duration-300" />
                </a>

                <a href="{{ route('product.category', 'plastik') }}" aria-label="Mesin Plastik"
                    data-reveal="zoom" data-reveal-delay="300"
                    class="group block aspect-square rounded-2xl overflow-hidden bg-[#79A941] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <img src="{{ asset('images/green.png') }}" alt="Mesin Plastik"
                        class="w-full h-full object-cover block group-hover:scale-105 transition-transform duration-300" />
                </a>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         SECTION 03: KATALOG PRODUK INTERAKTIF & FILTER REAL-TIME
    =================================================================== -->
    <section id="katalog" class="border-b border-outline-variant/70 dark:border-cad-dark-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
            <!-- Header Katalog -->
            <div data-reveal="up" class="mb-8">
                <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-on-surface dark:text-white">
                    Hot Products
                </h2>
                <p class="text-sm text-on-surface-variant dark:text-outline-variant mt-2 max-w-2xl">
                    Telusuri lini mesin asli dari <span class="font-mono text-xs">ekamaju.co.id</span>. Klik
                    <strong>Lihat Detail</strong> untuk meninjau spesifikasi lengkap atau langsung
                    tambahkan ke <strong>Keranjang RFQ</strong>.
                </p>
            </div>

            <!-- Bar Filter Kategori -->
            <div class="flex flex-wrap items-center justify-between gap-3 mb-8 pb-4 border-b border-outline-variant/60 dark:border-cad-dark-line">
                <div id="category-filters" class="flex flex-wrap items-center gap-2">
                    @foreach ($categories as $idx => $cat)
                        <button data-cat="{{ $cat['slug'] }}" type="button"
                            class="cat-btn px-3.5 py-2 rounded-xl text-xs font-mono font-medium border transition-all duration-200 ease-out hover:scale-105 active:scale-110 {{ $idx === 0 ? 'border-primary bg-primary text-on-primary' : ($cat['is_promo'] ? 'border-notification/60 bg-notification/10 text-primary dark:text-inverse-primary hover:border-primary' : 'border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary dark:hover:border-inverse-primary') }}">
                            {{ $cat['label'] }}
                        </button>
                    @endforeach
                </div>

                <div id="catalog-result-count" class="font-mono text-xs text-outline dark:text-outline-variant">
                    MENAMPILKAN {{ min(6, count($machines)) }} DARI {{ count($machines) }} UNIT
                </div>
            </div>

            <!-- Skeleton Grid Katalog (Tampil singkat saat perpindahan filter kategori) -->
            <div id="catalog-skeleton" class="hidden grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" aria-hidden="true">
                @for ($i = 0; $i < 6; $i++)
                    <x-home.skeleton-card />
                @endfor
            </div>

            <!-- Grid Kartu Produk (Maksimal 6 unit awal, semua unit terbuka via tombol Lihat Semua Produk) -->
            <div id="product-grid" data-initial-limit="6" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($machines as $machine)
                    <x-home.machine-card :machine="$machine" />
                @endforeach
            </div>

            <!-- Tombol Lihat Semua Produk (Menuju Halaman Product) -->
            <div data-reveal="up" class="mt-10 text-center">
                <a href="{{ route('product') }}"
                    class="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:bg-secondary dark:hover:bg-tertiary shadow-md shadow-primary/20 transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                    <span>Lihat Semua Produk</span>
                    <svg class="w-4 h-4 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>

            <!-- State Kosong saat pencarian tidak ditemukan -->
            <div id="product-empty"
                class="hidden text-center py-14 rounded-2xl border border-dashed border-outline-variant dark:border-cad-dark-line bg-surface/60 dark:bg-cad-dark-card/50">
                <div class="font-mono text-sm text-outline dark:text-outline-variant mb-3">
                    TIDAK ADA MESIN YANG SESUAI FILTER
                </div>
                <button id="reset-filter-btn" type="button"
                    class="px-4 py-2 rounded-xl border border-primary dark:border-inverse-primary text-xs font-mono text-primary dark:text-inverse-primary hover:bg-primary hover:text-on-primary transition">
                    RESET PENCARIAN
                </button>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         SECTION 04: ALUR PERMINTAAN PENAWARAN (WAVE TIMELINE RFQ)
    =================================================================== -->
    @php
        $rfqSteps = [
            [
                'num' => '1',
                'title' => 'PILIH & BANDINGKAN',
                'desc' => 'Filter katalog berdasarkan kategori industri dan inspeksi spesifikasi teknis setiap unit mesin.',
                'color' => '#E2573E',
                'position' => 'top',
                'icon' => 'search',
            ],
            [
                'num' => '2',
                'title' => 'TAMBAH KE KERANJANG',
                'desc' => 'Tekan tombol + Keranjang RFQ pada satu atau beberapa unit mesin beserta jumlah kebutuhannya.',
                'color' => '#EEB211',
                'position' => 'bottom',
                'icon' => 'cart',
            ],
            [
                'num' => '3',
                'title' => 'DATA PERUSAHAAN',
                'desc' => 'Buka laci Keranjang RFQ, masukkan nama PIC, nama perusahaan, dan email aktif penerima dokumen.',
                'color' => '#2678A6',
                'position' => 'top',
                'icon' => 'building',
            ],
            [
                'num' => '4',
                'title' => 'SURAT PENAWARAN',
                'desc' => 'Tim sales Eka Maju Mesinindo segera memproses dan mengirimkan Surat Penawaran resmi ke email Anda.',
                'color' => '#0097A7',
                'position' => 'bottom',
                'icon' => 'mail',
            ],
        ];
    @endphp

    <section id="cara-rfq" class="border-b border-outline-variant/70 dark:border-cad-dark-line bg-surface/60 dark:bg-cad-dark-bg overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
            <div data-reveal="up" class="mb-12 text-center">
                <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-on-surface dark:text-white">
                    Cara Menggunakan Keranjang Permintaan Penawaran (RFQ)
                </h2>
                <p class="text-sm text-on-surface-variant dark:text-outline-variant mt-2 max-w-2xl mx-auto">
                    Kami menyederhanakan proses permintaan penawaran harga resmi agar lebih cepat dan terstruktur
                    bagi tim procurement perusahaan Anda.
                </p>
            </div>

            <!-- DESKTOP WAVE TIMELINE (lg ke atas) -->
            <div data-reveal="up" data-reveal-delay="120" class="hidden lg:block relative">
                <!-- Row 1: Upper Cards (Step 2 & Step 4) -->
                <div class="grid grid-cols-4 gap-6 items-end">
                    @foreach ($rfqSteps as $step)
                        <div class="flex flex-col items-center">
                            @if ($step['position'] === 'bottom')
                                <div class="relative w-full bg-surface dark:bg-cad-dark-card p-5 shadow-md">
                                    <!-- L-Corner Top Left -->
                                    <span class="pointer-events-none absolute top-2 left-2 w-10 h-10 border-t-2 border-l-2" style="border-color: {{ $step['color'] }};"></span>
                                    <!-- L-Corner Bottom Right -->
                                    <span class="pointer-events-none absolute bottom-2 right-2 w-10 h-10 border-b-2 border-r-2" style="border-color: {{ $step['color'] }};"></span>

                                    <div class="flex items-center gap-2 mb-2">
                                        @if ($step['icon'] === 'cart')
                                            <svg class="w-5 h-5 shrink-0" style="color: {{ $step['color'] }};" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5 shrink-0" style="color: {{ $step['color'] }};" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        @endif
                                        <h3 class="font-bold text-xs tracking-wide uppercase" style="color: {{ $step['color'] }};">
                                            {{ $step['title'] }}
                                        </h3>
                                    </div>
                                    <p class="text-xs text-on-surface-variant dark:text-outline-variant leading-relaxed">
                                        {{ $step['desc'] }}
                                    </p>
                                </div>
                                <!-- Connector Stem Down to Wave Valley -->
                                <div class="w-0.5 h-10" style="background-color: {{ $step['color'] }};"></div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Row 2: Wave Ribbon + 4 Concentric Target Circles -->
                <div class="relative h-[180px]">
                    <!-- Smooth Sine Wave SVG Ribbon -->
                    <svg class="pointer-events-none absolute inset-0 w-full h-full" viewBox="0 0 1000 180" preserveAspectRatio="none">
                        <path
                            d="M 125 46 C 225 46, 275 134, 375 134 C 475 134, 525 46, 625 46 C 725 46, 775 134, 875 134"
                            fill="none"
                            stroke="currentColor"
                            class="text-outline-variant dark:text-cad-dark-line"
                            stroke-width="8"
                            stroke-linecap="round"
                        />
                    </svg>

                    <!-- 4 Nodes Aligned to Wave Peaks & Valleys -->
                    <div class="relative z-10 grid grid-cols-4 gap-6 h-full">
                        @foreach ($rfqSteps as $step)
                            <div class="relative flex flex-col items-center {{ $step['position'] === 'top' ? 'justify-start' : 'justify-end' }}">
                                @if ($step['position'] === 'bottom')
                                    <!-- Connector Stem Up from Valley Node to Upper Card -->
                                    <div class="w-0.5 flex-1" style="background-color: {{ $step['color'] }};"></div>
                                @endif

                                <!-- Concentric Target Ring Circle -->
                                <div class="relative shrink-0 w-[92px] h-[92px] rounded-full p-1.5 bg-surface dark:bg-cad-dark-bg shadow-md flex items-center justify-center"
                                    style="border: 6px solid {{ $step['color'] }};">
                                    <!-- 4 White Notch Accents on Outer Ring -->
                                    <span class="absolute -top-2 left-1/2 -translate-x-1/2 w-1.5 h-2.5 bg-surface dark:bg-cad-dark-bg"></span>
                                    <span class="absolute -bottom-2 left-1/2 -translate-x-1/2 w-1.5 h-2.5 bg-surface dark:bg-cad-dark-bg"></span>
                                    <span class="absolute -left-2 top-1/2 -translate-y-1/2 w-2.5 h-1.5 bg-surface dark:bg-cad-dark-bg"></span>
                                    <span class="absolute -right-2 top-1/2 -translate-y-1/2 w-2.5 h-1.5 bg-surface dark:bg-cad-dark-bg"></span>
                                    <!-- Solid Inner Circle -->
                                    <div class="w-full h-full rounded-full flex items-center justify-center text-white font-bold text-3xl select-none"
                                        style="background-color: {{ $step['color'] }};">
                                        {{ $step['num'] }}
                                    </div>
                                </div>

                                @if ($step['position'] === 'top')
                                    <!-- Connector Stem Down from Peak Node to Lower Card -->
                                    <div class="w-0.5 flex-1" style="background-color: {{ $step['color'] }};"></div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Row 3: Lower Cards (Step 1 & Step 3) -->
                <div class="grid grid-cols-4 gap-6 items-start">
                    @foreach ($rfqSteps as $step)
                        <div class="flex flex-col items-center">
                            @if ($step['position'] === 'top')
                                <!-- Short Connector Stem into Lower Card -->
                                <div class="w-0.5 h-6" style="background-color: {{ $step['color'] }};"></div>
                                <div class="relative w-full bg-surface dark:bg-cad-dark-card p-5 shadow-md">
                                    <!-- L-Corner Top Left -->
                                    <span class="pointer-events-none absolute top-2 left-2 w-10 h-10 border-t-2 border-l-2" style="border-color: {{ $step['color'] }};"></span>
                                    <!-- L-Corner Bottom Right -->
                                    <span class="pointer-events-none absolute bottom-2 right-2 w-10 h-10 border-b-2 border-r-2" style="border-color: {{ $step['color'] }};"></span>

                                    <div class="flex items-center gap-2 mb-2">
                                        @if ($step['icon'] === 'search')
                                            <svg class="w-5 h-5 shrink-0" style="color: {{ $step['color'] }};" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5 shrink-0" style="color: {{ $step['color'] }};" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                        @endif
                                        <h3 class="font-bold text-xs tracking-wide uppercase" style="color: {{ $step['color'] }};">
                                            {{ $step['title'] }}
                                        </h3>
                                    </div>
                                    <p class="text-xs text-on-surface-variant dark:text-outline-variant leading-relaxed">
                                        {{ $step['desc'] }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- MOBILE & TABLET RESPONSIVE FALLBACK (< lg) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 lg:hidden">
                @foreach ($rfqSteps as $step)
                    <div data-reveal="up" data-reveal-delay="{{ $loop->index * 100 }}" class="flex flex-col items-center">
                        <div class="relative w-16 h-16 rounded-full p-1 bg-surface dark:bg-cad-dark-bg shadow-md flex items-center justify-center mb-3"
                            style="border: 5px solid {{ $step['color'] }};">
                            <div class="w-full h-full rounded-full flex items-center justify-center text-white font-bold text-xl"
                                style="background-color: {{ $step['color'] }};">
                                {{ $step['num'] }}
                            </div>
                        </div>
                        <div class="relative w-full bg-surface dark:bg-cad-dark-card p-5 shadow-md text-center">
                            <span class="pointer-events-none absolute top-2 left-2 w-8 h-8 border-t-2 border-l-2" style="border-color: {{ $step['color'] }};"></span>
                            <span class="pointer-events-none absolute bottom-2 right-2 w-8 h-8 border-b-2 border-r-2" style="border-color: {{ $step['color'] }};"></span>
                            <h3 class="font-bold text-xs tracking-wide uppercase mb-1.5" style="color: {{ $step['color'] }};">
                                {{ $step['title'] }}
                            </h3>
                            <p class="text-xs text-on-surface-variant dark:text-outline-variant leading-relaxed">
                                {{ $step['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ===================================================================
         SECTION 05: BANNER PROMOSI FULL-WIDTH (OBRAL, CUCI GUDANG & REKONDISI)
    =================================================================== -->
    <section id="pembiayaan" class="relative w-full overflow-hidden bg-secondary border-b border-outline-variant/70 dark:border-cad-dark-line">
        <!-- Background Gambar cuci.png Full-Width dengan Opacity -->
        <img src="{{ asset('images/cuci.png') }}" alt="Obral, Cuci Gudang, Rekondisi"
            class="absolute inset-0 w-full h-full object-cover opacity-35 pointer-events-none select-none" />
        <div class="absolute inset-0 bg-gradient-to-r from-on-secondary-container/90 via-secondary/80 to-primary/75 pointer-events-none"></div>

        <!-- Konten Teks & Tombol -->
        <div data-reveal="zoom" class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24 text-center">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-white leading-tight">
                Obral, Cuci Gudang. Rekondisi.
            </h2>
            <p class="mt-3 text-base sm:text-lg text-primary-container font-medium">
                Temukan Produk Promosi.
            </p>
            <div class="mt-7">
                <a href="{{ route('media') }}"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-surface text-primary text-sm font-semibold shadow-md hover:bg-primary-container hover:text-on-primary-container transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                    <span>Temukan Produk Promosi</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         SECTION 06: PARTNER MEREK BERLISENSI RESMI
    =================================================================== -->
    <section id="partner-merk" class="scroll-mt-20 bg-surface/70 dark:bg-cad-dark-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
            <div data-reveal="up" class="mb-10 text-center">
                <h2 class="text-2xl sm:text-3xl font-semibold tracking-tight text-on-surface dark:text-white">
                    Partner Merek Berlisensi Resmi
                </h2>
                <p class="text-sm text-on-surface-variant dark:text-outline-variant mt-2 max-w-2xl mx-auto">
                    Jaringan prinsipal global tepercaya untuk solusi mesin grafika, pengemasan, karton box, dan plastik industri.
                </p>
            </div>

            <div data-reveal="zoom" data-reveal-delay="120" class="rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-white p-6 sm:p-10 shadow-sm">
                <img src="{{ asset('images/partner.png') }}" alt="Partner Merek Berlisensi Resmi PT. Eka Maju Mesinindo"
                    class="w-full h-auto object-contain mx-auto block"
                    loading="lazy" />
            </div>
        </div>
    </section>

    <!-- ===================================================================
         SECTION 07: WANT TO MARKET YOUR PRODUCTS? (DISTRIBUTION INQUIRY)
    =================================================================== -->
    <section id="distribution-inquiry" class="relative w-full border-t border-outline-variant/60 dark:border-cad-dark-line wireframe-grid">
        <div data-reveal="up" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 text-center">
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold tracking-tight text-on-surface dark:text-white">
                Want to Market your Products?
            </h2>
            <p class="mt-4 text-sm sm:text-base text-on-surface-variant dark:text-outline-variant max-w-2xl mx-auto leading-relaxed">
                Own a brand and want to promote your machines in Indonesia market?<br class="hidden sm:inline" />
                Contact us we would be happy to hear from you!
            </p>
            <div class="mt-7">
                <a href="{{ route('contact') }}"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-primary text-on-primary text-sm font-semibold shadow-sm hover:bg-secondary transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                    <span>Distribution Inquiry</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        window.__EKAMAJU_DATA__ = {
            machines: @json($machines),
            heroBannersCount: {{ count($heroBanners) }},
            slidesCount: {{ count($carouselSlides) }},
        };
    </script>
@endpush

