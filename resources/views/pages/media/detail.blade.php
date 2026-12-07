@extends('layouts.app')

@section('content')
    <x-media.skeleton-detail />

    @php
        $badgeClass = match ($article['category']) {
            'pameran' => 'bg-primary text-on-primary',
            'mesin-baru' => 'bg-secondary text-on-secondary',
            default => 'bg-on-secondary-container text-on-primary',
        };
        $imgMode = str_contains($article['imagePosition'] ?? '', 'object-contain')
            ? 'object-contain bg-white p-6 sm:p-10'
            : ('object-cover ' . ($article['imagePosition'] ?? 'object-center'));
    @endphp

    <!-- ===================================================================
         BREADCRUMB & NAVIGATION BAR (MIRIP PRODUCT DETAIL: KEMBALI DI KANAN)
    =================================================================== -->
    <div class="bg-surface dark:bg-cad-dark-card border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs text-outline dark:text-outline-variant">
                <a href="{{ route('media') }}" class="hover:text-primary dark:hover:text-inverse-primary transition">
                    Media
                </a>
                <span>/</span>
                <a href="{{ route('media.all', ['kategori' => $article['category']]) }}" class="hover:text-primary dark:hover:text-inverse-primary transition">
                    {{ $article['categoryLabel'] }}
                </a>
                <span>/</span>
                <span class="font-semibold text-on-surface dark:text-white line-clamp-1 max-w-[200px] sm:max-w-xs">
                    {{ $article['title'] }}
                </span>
            </nav>

            <div class="flex items-center gap-2">
                <a href="{{ route('media') }}" data-history-back
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg text-xs font-semibold text-on-surface dark:text-white hover:border-primary dark:hover:border-inverse-primary hover:text-primary dark:hover:text-inverse-primary transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>{{ __('pages.media.back') }}</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ===================================================================
         DETAIL MEDIA ARTICLE
    =================================================================== -->
    <article class="bg-surface dark:bg-cad-dark-bg">
        <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8 pt-8 pb-14 sm:pt-12 sm:pb-20">

            <!-- Header Artikel -->
            <header data-reveal="up" class="space-y-4 mb-8 sm:mb-10">
                <div class="flex flex-wrap items-center gap-2.5 text-xs font-medium text-outline dark:text-outline-variant">
                    <span class="px-3 py-1 rounded-full text-[11px] font-semibold tracking-wide {{ $badgeClass }}">
                        {{ $article['categoryLabel'] }}
                    </span>
                    <span>{{ $article['date'] }}</span>
                    <span>&bull;</span>
                    <span>{{ $article['meta'] }}</span>
                    @if (!empty($article['readTime']))
                        <span>&bull;</span>
                        <span>{{ $article['readTime'] }}</span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-on-surface dark:text-white leading-tight">
                    {{ $article['title'] }}
                </h1>

                <p class="text-sm sm:text-base lg:text-lg text-on-surface-variant dark:text-outline-variant leading-relaxed">
                    {{ $article['excerpt'] }}
                </p>
            </header>

            <!-- Hero Foto 16:9 -->
            <figure data-reveal="up"
                class="w-full aspect-video rounded-2xl overflow-hidden border border-outline-variant/50 dark:border-cad-dark-line bg-elevation-1 dark:bg-cad-dark-card shadow-md mb-10 sm:mb-12">
                <img src="{{ asset($article['image']) }}"
                    alt="{{ $article['title'] }}"
                    class="w-full h-full {{ $imgMode }} select-none" />
            </figure>

            <!-- Isi Artikel + Poin Utama -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <!-- Paragraf Lengkap (8 kolom) -->
                <div data-reveal="up" class="lg:col-span-8 space-y-5 text-[15px] sm:text-base lg:text-[17px] text-on-surface dark:text-inverse-on-surface/90 leading-[1.85]">
                    @foreach ($article['content'] as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                <!-- Sidebar Ringkasan & CTA (4 kolom) -->
                <aside data-reveal="up" data-reveal-delay="80"
                    class="lg:col-span-4 lg:sticky lg:top-24 rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-background/70 dark:bg-cad-dark-card p-6 space-y-5">
                    @if (!empty($article['highlights']))
                        <div class="space-y-3">
                            <div class="text-[11px] font-bold uppercase tracking-widest text-primary dark:text-inverse-primary">
                                {{ __('pages.media.highlights') }}
                            </div>
                            <ul class="space-y-2.5 text-xs sm:text-sm text-on-surface-variant dark:text-inverse-on-surface/85 leading-relaxed">
                                @foreach ($article['highlights'] as $point)
                                    <li class="flex items-start gap-2.5">
                                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-primary dark:bg-inverse-primary shrink-0"></span>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </article>

    <!-- ===================================================================
         BERITA LAINNYA (3 ARTIKEL TERKAIT 16:9)
    =================================================================== -->
    @if (count($relatedArticles) > 0)
        <section class="bg-background dark:bg-cad-dark-bg wireframe-grid border-t border-outline-variant/60 dark:border-cad-dark-line">
            <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-14 sm:py-16 space-y-8">
                <div data-reveal="up" class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-primary dark:text-inverse-primary">
                            {{ __('pages.media.eyebrow_short') }}
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-on-surface dark:text-white mt-1">
                            {{ __('pages.media.other_news') }}
                        </h2>
                    </div>

                    <a href="{{ route('media.all') }}"
                        class="group relative inline-flex items-center gap-1.5 pb-1 text-xs sm:text-sm font-semibold text-primary dark:text-inverse-primary after:content-[''] after:absolute after:left-0 after:bottom-0 after:h-[2px] after:w-full after:bg-primary dark:after:bg-inverse-primary after:origin-left after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-300 after:ease-out">
                        <span>{{ __('pages.media.view_all_news') }}</span>
                        <span class="transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach ($relatedArticles as $idx => $rel)
                        <x-media.media-card :article="$rel" variant="grid" :delay="$idx * 80" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

