@extends('layouts.app')

@section('content')
    <x-product.skeleton-product />

    <!-- ===================================================================
         HEADER: FULL-WIDTH PRODUCT BANNER (product_bg.png + FULL BLUR THEME)
    =================================================================== -->
    <section class="relative w-full min-h-[240px] sm:min-h-[300px] lg:min-h-[340px] flex items-center overflow-hidden border-b border-outline-variant/60 dark:border-cad-dark-line bg-on-secondary-container dark:bg-cad-dark-bg">
        <!-- Full Background Image (Scaled sedikit agar tepi blur tetap rapi) -->
        <img src="{{ asset('images/product_bg.png') }}"
            alt="Rangkaian Mesin Industri PT. Eka Maju Mesinindo"
            class="absolute inset-0 w-full h-full object-cover object-center scale-105 blur-[3px] select-none pointer-events-none" />

        <!-- Full-Width Theme Color Overlay + Backdrop Blur -->
        <div class="absolute inset-0 bg-gradient-to-r from-on-secondary-container/80 via-secondary/75 to-primary/75 dark:from-cad-dark-bg/85 dark:via-on-secondary-container/80 dark:to-secondary/80 backdrop-blur-sm" aria-hidden="true"></div>

        <!-- Konten Teks Langsung di Atas Full Blur Theme Banner -->
        <div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div data-reveal="up" class="max-w-3xl mx-auto text-center">
                <h1 class="text-3xl sm:text-4xl lg:text-[48px] font-extrabold tracking-tight text-white leading-tight drop-shadow-sm">
                    Produk
                </h1>
                <p class="mt-3.5 text-sm sm:text-base lg:text-[17px] text-white/90 leading-relaxed max-w-2xl mx-auto">
                    Telusuri rangkaian lengkap <strong class="text-white">Mesin Grafika</strong>, <strong class="text-white">Mesin Pengemasan</strong>, <strong class="text-white">Mesin Karton Box</strong>, dan <strong class="text-white">Mesin Plastik</strong> untuk kebutuhan lini produksi Anda.
                </p>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         SECTION UTAMA: 4 CARD KATEGORI MESIN (KLIK CARD -> LIST MESIN)
    =================================================================== -->
    <section class="bg-surface dark:bg-cad-dark-bg border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7">
                @foreach ($categoryGroups as $idx => $group)
                    <a href="{{ route('product.category', $group['slug']) }}"
                        aria-label="Lihat daftar {{ $group['name'] }}"
                        data-reveal="up" data-reveal-delay="{{ $idx * 80 }}"
                        class="group flex flex-col rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card overflow-hidden shadow-sm hover:shadow-xl hover:border-primary dark:hover:border-inverse-primary hover:-translate-y-1 transition-all duration-300">
                        <!-- Visual Banner Kategori -->
                        <div class="w-full aspect-square overflow-hidden" style="background-color: {{ $group['bg'] }};">
                            <img src="{{ asset($group['image']) }}"
                                alt="{{ $group['name'] }}"
                                class="w-full h-full object-cover object-bottom block group-hover:scale-105 transition-transform duration-300" />
                        </div>

                        <!-- Footer Ringkas Card -->
                        <div class="px-4 py-3.5 flex items-center justify-between gap-2 bg-surface dark:bg-cad-dark-card">
                            <span class="text-xs font-mono text-outline dark:text-outline-variant">
                                {{ $group['machineCount'] }} Unit Tersedia
                            </span>
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-primary dark:text-inverse-primary group-hover:translate-x-0.5 transition-transform">
                                Lihat Mesin
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ===================================================================
         CTA KONSULTASI PRODUK & KATALOG HOT PRODUCTS
    =================================================================== -->
    <section class="bg-background dark:bg-cad-dark-bg wireframe-grid">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div data-reveal="up"
                class="rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card p-6 sm:p-8 lg:p-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6 shadow-sm">
                <div class="max-w-2xl">
                    <span class="text-xs font-bold uppercase tracking-widest text-primary dark:text-inverse-primary">
                        KONSULTASI MESIN INDUSTRI
                    </span>
                    <h2 class="mt-1.5 text-xl sm:text-2xl font-bold tracking-tight text-on-surface dark:text-white">
                        Butuh rekomendasi mesin sesuai kapasitas produksi Anda?
                    </h2>
                    <p class="mt-2 text-sm text-on-surface-variant dark:text-outline-variant leading-relaxed">
                        Tim spesialis PT. Eka Maju Mesinindo siap membantu memilihkan spesifikasi unit terbaik, jadwal demo mesin di showroom, hingga skema penawaran yang paling sesuai.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('home') }}#katalog"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg text-on-surface dark:text-white text-sm font-semibold hover:border-primary dark:hover:border-inverse-primary hover:text-primary dark:hover:text-inverse-primary transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                        Lihat Hot Products
                    </a>
                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:bg-secondary dark:hover:bg-tertiary shadow-md shadow-primary/20 transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                        Hubungi Tim Penjualan
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

