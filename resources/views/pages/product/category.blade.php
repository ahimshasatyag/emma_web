@extends('layouts.app')

@section('content')
    <x-product.skeleton-category />

    <!-- ===================================================================
         HEADER: FULL-BLUR THEME BANNER KATEGORI MESIN
    =================================================================== -->
    <section class="relative w-full min-h-[210px] sm:min-h-[260px] flex items-center overflow-hidden border-b border-outline-variant/60 dark:border-cad-dark-line bg-on-secondary-container dark:bg-cad-dark-bg">
        <img src="{{ asset('images/product_bg.png') }}"
            alt="{{ $currentCategory['name'] }}"
            class="absolute inset-0 w-full h-full object-cover object-center scale-105 blur-[3px] select-none pointer-events-none" />
        <div class="absolute inset-0 bg-gradient-to-r from-on-secondary-container/85 via-secondary/80 to-primary/75 dark:from-cad-dark-bg/90 dark:via-on-secondary-container/85 dark:to-secondary/80 backdrop-blur-sm" aria-hidden="true"></div>

        <div class="relative z-10 w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-12">
            <div data-reveal="up" class="max-w-3xl">
                <a href="{{ route('product') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-white/85 hover:text-white transition mb-3">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    {{ __('pages.product.back_to_categories') }}
                </a>
                <h1 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold tracking-tight text-white leading-tight">
                    {{ $currentCategory['name'] }}
                </h1>
                <p class="mt-3 text-sm sm:text-base text-white/90 leading-relaxed max-w-2xl">
                    {{ $currentCategory['description'] }}
                </p>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         QUICK SWITCHER 4 KATEGORI UTAMA
    =================================================================== -->
    <div class="bg-surface dark:bg-cad-dark-card border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($categoryGroups as $cat)
                    <a href="{{ route('product.category', $cat['slug']) }}"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border transition-all duration-200 ease-out hover:scale-105 active:scale-110
                            {{ $cat['slug'] === $currentCategory['slug']
                                ? 'border-primary bg-primary text-on-primary shadow-sm'
                                : 'border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg text-on-surface-variant dark:text-inverse-on-surface/80 hover:border-primary dark:hover:border-inverse-primary hover:text-primary dark:hover:text-inverse-primary' }}">
                        {{ $cat['name'] }}
                    </a>
                @endforeach
            </div>
            <div id="product-cat-count" class="font-mono text-xs text-outline dark:text-outline-variant">
                {{ __('pages.product.showing_count', ['count' => count($machines)]) }}
            </div>
        </div>
    </div>

    <!-- ===================================================================
         LIST MESIN & FILTER SUB-KATEGORI
    =================================================================== -->
    <section id="product-category-page" data-initial-sub="{{ $activeSub }}" class="bg-background dark:bg-cad-dark-bg wireframe-grid">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
            <!-- Bar Filter: Search di Kiri + Dropdown Jenis Mesin Sejajar Horizontal -->
            <div data-reveal="up" class="space-y-3">
                <span class="block text-xs font-bold uppercase tracking-wider text-outline dark:text-outline-variant">
                    {{ __('pages.product.type_prefix', ['category' => $currentCategory['name']]) }}
                </span>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <!-- Filter Search (Sebelah Kiri) -->
                    <div class="relative w-full sm:w-80">
                        <svg class="w-4 h-4 text-outline absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                        <input id="product-cat-search" type="text" autocomplete="off"
                            placeholder="{{ __('pages.product.search_placeholder') }}"
                            class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-xs sm:text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary focus:scale-[1.02] focus:shadow-md transition-all duration-200 ease-out" />
                    </div>

                    <!-- Dropdown Jenis Mesin (Sejajar Horizontal di Sebelah Search) -->
                    <div class="relative w-full sm:w-80">
                        <select id="product-cat-sub-select" aria-label="{{ __('pages.product.type_prefix', ['category' => $currentCategory['name']]) }}"
                            class="w-full appearance-none pl-4 pr-10 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-xs sm:text-sm font-medium text-on-surface dark:text-white hover:border-primary dark:hover:border-inverse-primary focus:outline-none focus:border-primary dark:focus:border-inverse-primary focus:scale-[1.02] focus:shadow-md transition-all duration-200 ease-out cursor-pointer">
                            <option value="all" {{ $activeSub === 'all' || $activeSub === '' ? 'selected' : '' }}>
                                {{ __('pages.product.all_option', ['count' => count($machines)]) }}
                            </option>
                            @foreach ($currentCategory['subcategories'] as $sub)
                                <option value="{{ $sub['slug'] }}" {{ $activeSub === $sub['slug'] ? 'selected' : '' }}>
                                    {{ $sub['name'] }}
                                </option>
                            @endforeach
                        </select>
                        <svg class="w-4 h-4 text-outline absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Skeleton Shimmer saat pindah filter -->
            <div id="product-cat-skeleton" class="hidden grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" aria-hidden="true">
                @for ($i = 0; $i < 3; $i++)
                    <x-home.skeleton-card />
                @endfor
            </div>

            <!-- Grid List Mesin -->
            <div id="product-cat-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($machines as $machine)
                    <x-product.machine-card :machine="$machine" />
                @endforeach
            </div>

            <!-- Empty State jika sub-kategori belum memiliki unit di showcase -->
            <div id="product-cat-empty"
                class="hidden text-center py-14 px-6 rounded-2xl border border-dashed border-outline-variant dark:border-cad-dark-line bg-surface/80 dark:bg-cad-dark-card/80">
                <p class="text-sm font-semibold text-on-surface dark:text-white mb-1.5">
                    {{ __('pages.product.empty_title') }}
                </p>
                <p class="text-xs text-on-surface-variant dark:text-outline-variant max-w-md mx-auto mb-5">
                    {{ __('pages.product.empty_desc') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-3">
                    <button id="product-cat-reset" type="button"
                        class="px-4 py-2 rounded-xl border border-outline-variant dark:border-cad-dark-line text-xs font-semibold text-on-surface dark:text-white hover:border-primary transition">
                        {{ __('pages.product.show_all_category', ['category' => $currentCategory['name']]) }}
                    </button>
                    <a href="{{ route('contact') }}"
                        class="px-5 py-2 rounded-xl bg-primary text-on-primary text-xs font-semibold hover:bg-secondary transition">
                        {{ __('pages.product.request_catalog') }} &rarr;
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        window.__EKAMAJU_DATA__ = {
            machines: @json($machines),
        };
    </script>
@endpush

