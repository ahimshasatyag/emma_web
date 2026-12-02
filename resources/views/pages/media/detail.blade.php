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
         DETAIL MEDIA ARTICLE
    =================================================================== -->
    <article class="bg-surface dark:bg-cad-dark-bg">
        <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8 pt-8 pb-14 sm:pt-12 sm:pb-20">
            <!-- Navigasi Kembali -->
            <div data-reveal="up" class="flex flex-wrap items-center justify-between gap-3 mb-7">
                <a href="{{ route('media.all') }}"
                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-outline dark:text-outline-variant hover:text-primary dark:hover:text-inverse-primary transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>Semua Media &amp; Berita</span>
                </a>

                <button type="button" data-copy="{{ url()->current() }}"
                    class="copy-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-outline-variant/60 dark:border-cad-dark-line bg-elevation-1/70 dark:bg-cad-dark-card text-xs font-medium text-on-surface-variant dark:text-outline-variant hover:border-primary hover:text-primary dark:hover:border-inverse-primary dark:hover:text-inverse-primary transition">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                    <span>Salin Link</span>
                </button>
            </div>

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
                                Poin Utama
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

                    <div class="pt-4 border-t border-outline-variant/50 dark:border-cad-dark-line space-y-2.5">
                        <a href="{{ url($article['ctaUrl']) }}"
                            class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-semibold hover:bg-secondary dark:hover:bg-tertiary shadow-md shadow-primary/20 transition">
                            <span>{{ $article['ctaLabel'] }}</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                        <a href="{{ route('media') }}"
                            class="w-full inline-flex items-center justify-center px-5 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg text-xs sm:text-sm font-medium text-on-surface dark:text-inverse-on-surface hover:border-primary dark:hover:border-inverse-primary transition">
                            Kembali ke Media
                        </a>
                    </div>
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
                            NEWSROOM
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-on-surface dark:text-white mt-1">
                            Berita Lainnya
                        </h2>
                    </div>

                    <a href="{{ route('media.all') }}"
                        class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-primary dark:text-inverse-primary hover:underline">
                        <span>Lihat Semua Berita</span>
                        <span>&rarr;</span>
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

