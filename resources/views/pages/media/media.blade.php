@extends('layouts.app')

@section('content')
    <x-media.skeleton-media />

    <!-- ===================================================================
         HEADER: SPLIT EDITORIAL NEWSROOM (SESUAI GAMBAR 1)
    =================================================================== -->
    <section class="relative bg-surface dark:bg-cad-dark-bg border-b border-outline-variant/60 dark:border-cad-dark-line overflow-hidden">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 items-stretch">
                <!-- Kiri: Eyebrow NEWSROOM & UPDATES + Judul Media & Berita -->
                <div data-reveal="up" class="md:col-span-6 py-10 sm:py-12 lg:py-14 md:pr-10 flex flex-col justify-center">
                    <span class="text-xs font-bold uppercase tracking-widest text-primary dark:text-inverse-primary mb-2">
                        NEWSROOM &amp; UPDATES
                    </span>
                    <h1 class="text-3xl sm:text-4xl lg:text-[50px] font-extrabold tracking-tight text-on-surface dark:text-white leading-none">
                        Media &amp; Berita
                    </h1>
                </div>

                <!-- Kanan: Background putih bersih dengan garis vertikal 1/2 dari tengah -->
                <div data-reveal="up" data-reveal-delay="80"
                    class="relative md:col-span-6 py-6 md:py-12 lg:py-14 md:pl-10 border-t md:border-t-0 border-outline-variant/50 dark:border-cad-dark-line flex items-center bg-surface dark:bg-cad-dark-bg">
                    <span class="hidden md:block pointer-events-none absolute left-0 top-1/2 -translate-y-1/2 h-1/2 w-px bg-outline-variant/70 dark:bg-cad-dark-line" aria-hidden="true"></span>
                    <p class="text-sm sm:text-base lg:text-[17px] text-on-surface-variant dark:text-inverse-on-surface/90 leading-relaxed max-w-xl">
                        Ikuti kabar terbaru seputar jadwal <strong class="text-on-surface dark:text-white">Pameran</strong>, pembaruan <strong class="text-on-surface dark:text-white">Mesin</strong>, serta <strong class="text-on-surface dark:text-white">Information</strong> perusahaan untuk pelanggan kami di seluruh Indonesia.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         EDITORIAL MEDIA SHOWCASE (SESUAI GAMBAR 2: FEATURED KIRI + LIST KANAN)
    =================================================================== -->
    <section class="bg-background dark:bg-cad-dark-bg wireframe-grid">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8 sm:space-y-10">

            <!-- Filter Bar -->
            <div data-reveal="up" class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter Kategori Media">
                    @foreach ($categories as $idx => $cat)
                        <button type="button"
                            data-media-filter="{{ $cat['slug'] }}"
                            class="media-filter-btn px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold border transition-all duration-200 ease-out hover:scale-105 active:scale-110
                                {{ $idx === 0
                                    ? 'border-primary bg-primary text-on-primary shadow-sm'
                                    : 'border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-on-surface dark:text-inverse-on-surface hover:border-primary dark:hover:border-inverse-primary' }}">
                            {{ $cat['label'] }}
                        </button>
                    @endforeach
                </div>

                <div id="media-count-label" class="text-xs font-medium text-outline dark:text-outline-variant">
                    Menampilkan {{ count($articles) }} informasi
                </div>
            </div>

            <!-- Shimmer Skeleton saat pindah filter kategori -->
            <div id="media-filter-skeleton" class="hidden grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10" aria-hidden="true">
                <div class="lg:col-span-7 space-y-4">
                    <div class="w-full aspect-video rounded-2xl skeleton-shimmer"></div>
                    <div class="h-3.5 w-44 rounded skeleton-shimmer"></div>
                    <div class="h-8 w-5/6 rounded-lg skeleton-shimmer"></div>
                </div>
                <div class="lg:col-span-5 divide-y divide-outline-variant/40 dark:divide-cad-dark-line">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="py-4 first:pt-0 flex items-start gap-3.5">
                            <div class="w-32 sm:w-36 aspect-video rounded-xl skeleton-shimmer shrink-0"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-3 w-32 rounded skeleton-shimmer"></div>
                                <div class="h-4 w-full rounded skeleton-shimmer"></div>
                                <div class="h-4 w-3/4 rounded skeleton-shimmer"></div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Container Utama Media (Sama untuk Semua, Pameran, Mesin, dan Information) -->
            <div id="media-grid">
                <div id="media-featured-layout">
                    @php
                        $featuredArticle = $articles[0] ?? null;
                        $sideArticles = array_slice($articles, 1, 4);
                        $extraSideArticles = array_slice($articles, 5);
                    @endphp

                    @if ($featuredArticle)
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
                            <!-- Kiri (7 kolom): Featured Besar -->
                            <div id="media-featured-slot" class="lg:col-span-7">
                                <x-media.media-card :article="$featuredArticle" variant="featured" :delay="0" />
                            </div>

                            <!-- Kanan (5 kolom): Daftar Berita Horizontal + Tombol Lihat berita lainnya -->
                            <div class="lg:col-span-5 lg:border-l lg:border-outline-variant/40 dark:lg:border-cad-dark-line lg:pl-8">
                                <div id="media-side-list" class="divide-y divide-primary/20 dark:divide-cad-dark-line">
                                    @foreach ($sideArticles as $idx => $sideArticle)
                                        <x-media.media-card :article="$sideArticle" variant="compact" :delay="($idx + 1) * 70" />
                                    @endforeach
                                </div>

                                <!-- Tombol Lihat berita lainnya -> menuju halaman List Semua Media -->
                                <div class="mt-5 pt-4 border-t border-primary/20 dark:border-cad-dark-line">
                                    <a href="{{ route('media.all') }}"
                                        class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-primary/35 dark:border-inverse-primary/35 bg-surface dark:bg-cad-dark-card text-xs sm:text-sm font-semibold text-primary dark:text-inverse-primary hover:bg-primary hover:text-on-primary hover:border-primary dark:hover:bg-primary dark:hover:text-on-primary transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110 shadow-sm">
                                        <span>Lihat berita lainnya</span>
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Empty State -->
            <div id="media-empty" class="hidden rounded-2xl border border-dashed border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card p-10 text-center space-y-2">
                <div class="text-sm font-semibold text-on-surface dark:text-white">Belum ada informasi pada kategori ini</div>
                <p class="text-xs text-outline dark:text-outline-variant">Pilih kategori lain untuk melihat berita pameran, mesin, atau information.</p>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        window.__EKAMAJU_MEDIA__ = @json($articles);
        window.__EKAMAJU_ASSET_BASE__ = @json(rtrim(asset(''), '/'));
        window.__EKAMAJU_MEDIA_BASE__ = @json(url('/media'));
    </script>
@endpush
