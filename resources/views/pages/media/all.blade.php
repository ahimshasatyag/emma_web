@extends('layouts.app')

@section('content')
    <x-media.skeleton-all />

    <!-- ===================================================================
         HEADER: LIST SEMUA MEDIA & BERITA (SPLIT EDITORIAL)
    =================================================================== -->
    <section class="relative bg-surface dark:bg-cad-dark-bg border-b border-outline-variant/60 dark:border-cad-dark-line overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 items-stretch">
                <!-- Kiri -->
                <div data-reveal="up" class="md:col-span-6 py-10 sm:py-12 lg:py-14 md:pr-10 flex flex-col justify-center">
                    <a href="{{ route('media') }}"
                        class="inline-flex items-center gap-1.5 text-xs font-semibold text-outline dark:text-outline-variant hover:text-primary dark:hover:text-inverse-primary transition mb-3 w-fit">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Kembali ke Media</span>
                    </a>
                    <span class="text-xs font-bold uppercase tracking-widest text-primary dark:text-inverse-primary mb-2">
                        ARSIP NEWSROOM
                    </span>
                    <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold tracking-tight text-on-surface dark:text-white leading-none">
                        Semua Media
                    </h1>
                </div>

                <!-- Kanan: Background putih bersih dengan garis vertikal 1/2 dari tengah -->
                <div data-reveal="up" data-reveal-delay="80"
                    class="relative md:col-span-6 py-6 md:py-12 lg:py-14 md:pl-10 border-t md:border-t-0 border-outline-variant/50 dark:border-cad-dark-line flex items-center bg-surface dark:bg-cad-dark-bg">
                    <span class="hidden md:block pointer-events-none absolute left-0 top-1/2 -translate-y-1/2 h-1/2 w-px bg-outline-variant/70 dark:bg-cad-dark-line" aria-hidden="true"></span>
                    <p class="text-sm sm:text-base lg:text-[17px] text-on-surface-variant dark:text-inverse-on-surface/90 leading-relaxed max-w-xl">
                        Jelajahi daftar lengkap berita <strong class="text-on-surface dark:text-white">Pameran</strong>, pembaruan <strong class="text-on-surface dark:text-white">Mesin</strong>, dan <strong class="text-on-surface dark:text-white">Information</strong> resmi dari PT. Eka Maju Mesinindo.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         LIST SEMUA MEDIA (FILTER KATEGORI + PENCARIAN + GRID 3 KOLOM 16:9)
    =================================================================== -->
    <section class="bg-background dark:bg-cad-dark-bg wireframe-grid">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8 sm:space-y-10">

            <!-- Bar Filter & Search (Search tepat di sebelah tombol Information) -->
            <div data-reveal="up" class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter Semua Media">
                    @foreach ($categories as $cat)
                        @php
                            $isActive = ($activeCategory === $cat['slug']);
                        @endphp
                        <button type="button"
                            data-media-all-filter="{{ $cat['slug'] }}"
                            class="media-all-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold border transition
                                {{ $isActive
                                    ? 'border-primary bg-primary text-on-primary shadow-sm'
                                    : 'border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary dark:hover:border-inverse-primary' }}">
                            {{ $cat['label'] }}
                        </button>
                    @endforeach

                    <!-- Search Input tepat di sebelah filter Information -->
                    <div class="relative w-full sm:w-64">
                        <svg class="w-4 h-4 text-outline absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                        <input id="media-all-search" type="text" autocomplete="off"
                            placeholder="Cari berita atau mesin..."
                            class="w-full pl-10 pr-3.5 py-2 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-xs sm:text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition" />
                    </div>
                </div>

                <!-- Counter -->
                <div id="media-all-count" class="text-xs font-medium text-outline dark:text-outline-variant whitespace-nowrap">
                    Menampilkan {{ count($articles) }} informasi
                </div>
            </div>

            <!-- Shimmer Skeleton saat filter -->
            <div id="media-all-skeleton" class="hidden grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" aria-hidden="true">
                @for ($i = 0; $i < 6; $i++)
                    <div class="space-y-3">
                        <div class="w-full aspect-video rounded-2xl skeleton-shimmer"></div>
                        <div class="h-3 w-36 rounded skeleton-shimmer"></div>
                        <div class="h-5 w-full rounded skeleton-shimmer"></div>
                        <div class="h-4 w-4/5 rounded skeleton-shimmer"></div>
                    </div>
                @endfor
            </div>

            <!-- Grid Semua Media (3 Kolom, 16:9, 6 Berita per Halaman) -->
            <div id="media-all-grid" data-per-page="6" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($articles as $idx => $article)
                    <x-media.media-card :article="$article" variant="grid" :delay="($idx % 3) * 70" />
                @endforeach
            </div>

            <!-- Pagination (<< < 1 2 3 ... 5 6 > >>) -->
            <nav id="media-all-pagination" aria-label="Navigasi Halaman Media"
                class="pt-4 flex flex-wrap items-center justify-center gap-1.5 sm:gap-2">
            </nav>

            <!-- Empty State -->
            <div id="media-all-empty" class="hidden rounded-2xl border border-dashed border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card p-10 text-center space-y-3">
                <div class="text-sm font-semibold text-on-surface dark:text-white">Berita tidak ditemukan</div>
                <p class="text-xs text-outline dark:text-outline-variant">Coba ubah kata kunci pencarian atau pilih kategori lainnya.</p>
                <button id="media-all-reset" type="button"
                    class="inline-flex items-center px-4 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-secondary transition">
                    Reset Filter
                </button>
            </div>
        </div>
    </section>
@endsection

