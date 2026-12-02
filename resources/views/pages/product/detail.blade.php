@extends('layouts.app')

@section('content')
    <x-product.skeleton-detail />

    <!-- ===================================================================
         BREADCRUMB & NAVIGATION BAR
    =================================================================== -->
    <div class="bg-surface dark:bg-cad-dark-card border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-outline dark:text-outline-variant">
                <a href="{{ route('product') }}" class="hover:text-primary dark:hover:text-inverse-primary transition">
                    Product
                </a>
                <span>/</span>
                <a href="{{ route('product.category', $currentCategory['slug']) }}" class="hover:text-primary dark:hover:text-inverse-primary transition">
                    {{ $currentCategory['name'] }}
                </a>
                <span>/</span>
                <span class="font-mono font-semibold text-on-surface dark:text-white">
                    {{ $machine['code'] }}
                </span>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('product.category', $currentCategory['slug']) }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg text-xs font-medium text-on-surface dark:text-white hover:border-primary dark:hover:border-inverse-primary transition">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke {{ $currentCategory['name'] }}
                </a>
                <button id="copy-product-link-btn" type="button"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg text-xs font-medium text-on-surface-variant dark:text-outline-variant hover:border-primary hover:text-primary dark:hover:text-inverse-primary transition">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span id="copy-product-link-label">Salin Link</span>
                </button>
            </div>
        </div>
    </div>

    <!-- ===================================================================
         DETAIL MESIN UTAMA (2 KOLOM)
    =================================================================== -->
    <section class="bg-surface dark:bg-cad-dark-bg border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <!-- Kiri: Foto Mesin + Jaminan Layanan -->
                <div data-reveal="up" class="lg:col-span-6 space-y-4">
                    <div class="relative rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-white p-6 sm:p-10 shadow-sm overflow-hidden">
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-lg bg-primary/10 text-primary">
                                {{ $machine['code'] }}
                            </span>
                            @if (!empty($machine['isPromo']))
                                <span class="font-mono text-[11px] font-semibold px-2.5 py-1 rounded-lg bg-notification/15 text-primary border border-notification/30">
                                    {{ $machine['promoTag'] }}
                                </span>
                            @else
                                <span class="font-mono text-[11px] font-medium px-2.5 py-1 rounded-lg bg-elevation-2 text-on-surface-variant">
                                    {{ $machine['brand'] }}
                                </span>
                            @endif
                        </div>

                        <div class="relative w-full aspect-[4/3] flex items-center justify-center">
                            @if (!empty($machine['isHot']))
                                <span class="absolute top-0 left-0 z-10 inline-flex items-center gap-1 px-3 py-1 rounded-full bg-primary text-on-primary text-[11px] font-bold uppercase tracking-wider shadow-sm">
                                    HOT
                                </span>
                            @endif
                            <img src="{{ asset($machine['image']) }}" alt="{{ $machine['name'] }}"
                                class="max-h-full max-w-full object-contain" />
                        </div>
                    </div>

                    <!-- Highlight Jaminan PT. Eka Maju Mesinindo -->
                    <div class="grid grid-cols-3 gap-3">
                        <div class="p-3.5 rounded-xl border border-outline-variant/60 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-card text-center">
                            <div class="text-xs font-bold text-primary dark:text-inverse-primary">ISO 9001:2015</div>
                            <div class="text-[11px] text-outline dark:text-outline-variant mt-0.5">Standar Mutu</div>
                        </div>
                        <div class="p-3.5 rounded-xl border border-outline-variant/60 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-card text-center">
                            <div class="text-xs font-bold text-primary dark:text-inverse-primary">Instalasi &amp; Training</div>
                            <div class="text-[11px] text-outline dark:text-outline-variant mt-0.5">Teknisi Resmi</div>
                        </div>
                        <div class="p-3.5 rounded-xl border border-outline-variant/60 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-card text-center">
                            <div class="text-xs font-bold text-primary dark:text-inverse-primary">Suku Cadang</div>
                            <div class="text-[11px] text-outline dark:text-outline-variant mt-0.5">Jakarta &amp; Sidoarjo</div>
                        </div>
                    </div>
                </div>

                <!-- Kanan: Informasi Lengkap, Keunggulan & Tombol RFQ -->
                <div data-reveal="up" data-reveal-delay="80" class="lg:col-span-6 space-y-6">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <a href="{{ route('product.category', $currentCategory['slug']) }}"
                                class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-bold uppercase tracking-wider bg-primary-container/60 dark:bg-secondary/40 text-primary dark:text-inverse-primary">
                                {{ $currentCategory['name'] }}
                            </a>
                            @if (!empty($machine['subcategoryLabel']))
                                <a href="{{ route('product.category', ['category' => $currentCategory['slug'], 'sub' => $machine['subcategory']]) }}"
                                    class="inline-flex items-center px-3 py-1 rounded-lg text-[11px] font-medium border border-outline-variant/70 dark:border-cad-dark-line text-on-surface-variant dark:text-outline-variant hover:border-primary transition">
                                    {{ $machine['subcategoryLabel'] }}
                                </a>
                            @endif
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-on-surface dark:text-white leading-tight">
                            {{ $machine['name'] }}
                        </h1>

                        <p class="mt-4 text-sm sm:text-base text-on-surface-variant dark:text-inverse-on-surface/85 leading-relaxed">
                            {{ $machine['description'] ?? $machine['shortDesc'] }}
                        </p>
                    </div>

                    <!-- Keunggulan Utama -->
                    @if (!empty($machine['features']))
                        <div class="p-5 rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-card space-y-3">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-primary dark:text-inverse-primary">
                                Keunggulan &amp; Fitur Utama
                            </h2>
                            <ul class="space-y-2.5">
                                @foreach ($machine['features'] as $feature)
                                    <li class="flex items-start gap-2.5 text-sm text-on-surface-variant dark:text-inverse-on-surface/90">
                                        <svg class="w-4 h-4 mt-0.5 shrink-0 text-primary dark:text-inverse-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Tombol Aksi Utama -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <button type="button" data-add-rfq="{{ $machine['id'] }}"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:bg-secondary dark:hover:bg-tertiary shadow-md shadow-primary/20 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            + Tambah ke Keranjang RFQ
                        </button>
                        <a href="{{ route('contact', ['kode' => $machine['code']]) }}"
                            class="flex-1 inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl border border-primary dark:border-inverse-primary text-primary dark:text-inverse-primary text-sm font-semibold hover:bg-primary hover:text-on-primary transition">
                            Minta Penawaran Resmi
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tabel Spesifikasi Teknis Lengkap -->
            @if (!empty($machine['specs']))
                <div data-reveal="up" class="mt-12 sm:mt-16">
                    <div class="rounded-2xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card overflow-hidden">
                        <div class="px-6 py-4 border-b border-outline-variant/60 dark:border-cad-dark-line bg-elevation-1/70 dark:bg-cad-dark-bg/60 flex items-center justify-between">
                            <h2 class="text-sm sm:text-base font-bold text-on-surface dark:text-white">
                                Spesifikasi Teknis — {{ $machine['code'] }}
                            </h2>
                            <span class="font-mono text-[11px] text-outline dark:text-outline-variant">
                                TECHNICAL SHEET
                            </span>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-outline-variant/40 dark:divide-cad-dark-line">
                            @php
                                $specChunks = array_chunk($machine['specs'], (int) ceil(count($machine['specs']) / 2), true);
                            @endphp
                            @foreach ($specChunks as $chunk)
                                <dl class="divide-y divide-outline-variant/40 dark:divide-cad-dark-line">
                                    @foreach ($chunk as $specKey => $specVal)
                                        <div class="px-6 py-3.5 flex items-center justify-between gap-4 text-xs sm:text-sm">
                                            <dt class="text-outline dark:text-outline-variant font-medium">{{ $specKey }}</dt>
                                            <dd class="font-mono font-semibold text-on-surface dark:text-white text-right">{{ $specVal }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- ===================================================================
         MESIN TERKAIT DALAM KATEGORI YANG SAMA
    =================================================================== -->
    @if (!empty($relatedMachines))
        <section class="bg-background dark:bg-cad-dark-bg wireframe-grid">
            <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-8">
                <div data-reveal="up" class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-primary dark:text-inverse-primary">
                            REKOMENDASI TERKAIT
                        </span>
                        <h2 class="mt-1 text-2xl sm:text-3xl font-bold tracking-tight text-on-surface dark:text-white">
                            Mesin Lainnya di {{ $currentCategory['name'] }}
                        </h2>
                    </div>
                    <a href="{{ route('product.category', $currentCategory['slug']) }}"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-primary dark:text-inverse-primary hover:underline">
                        Lihat Semua {{ $currentCategory['name'] }} &rarr;
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($relatedMachines as $related)
                        <x-product.machine-card :machine="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        window.__EKAMAJU_DATA__ = {
            machines: @json($machines),
        };
    </script>
@endpush

