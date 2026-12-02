@props([
    'article',
    'variant' => 'grid', // 'featured' | 'compact' | 'grid'
    'delay' => 0,
])

@php
    $detailUrl = route('media.show', $article['id']);
    $badgeClass = match ($article['category']) {
        'pameran' => 'bg-primary text-on-primary',
        'mesin-baru' => 'bg-secondary text-on-secondary',
        default => 'bg-on-secondary-container text-on-primary',
    };
    $imgMode = str_contains($article['imagePosition'] ?? '', 'object-contain')
        ? 'object-contain bg-white p-3 sm:p-4'
        : ('object-cover ' . ($article['imagePosition'] ?? 'object-center'));
@endphp

@if ($variant === 'featured')
    <!-- Featured Large Editorial Card (16:9) -->
    <article data-reveal="up" data-reveal-delay="{{ $delay }}"
        data-media-card
        data-media-category="{{ $article['category'] }}"
        data-media-id="{{ $article['id'] }}"
        class="group flex flex-col gap-4">
        <a href="{{ $detailUrl }}"
            class="relative block w-full aspect-video rounded-2xl overflow-hidden bg-surface dark:bg-cad-dark-card shadow-md shadow-on-surface/5 dark:shadow-black/30">
            <img src="{{ asset($article['image']) }}"
                alt="{{ $article['title'] }}"
                loading="lazy"
                class="w-full h-full {{ $imgMode }} transition-transform duration-500 ease-out group-hover:scale-105 select-none" />
            <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full text-[11px] font-semibold tracking-wide shadow-sm {{ $badgeClass }}">
                {{ $article['categoryLabel'] }}
            </span>
        </a>

        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs font-medium text-outline dark:text-outline-variant">
                <span>{{ $article['date'] }}</span>
                <span>&bull;</span>
                <span>{{ $article['meta'] }}</span>
            </div>

            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-on-surface dark:text-white leading-snug group-hover:text-primary dark:group-hover:text-inverse-primary transition">
                <a href="{{ $detailUrl }}" class="inline">
                    <span>{{ $article['title'] }}</span>
                    <span class="inline-block ml-1.5 font-normal text-primary dark:text-inverse-primary transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                </a>
            </h2>

            <p class="text-sm text-on-surface-variant dark:text-outline-variant leading-relaxed line-clamp-2 max-w-2xl">
                {{ $article['excerpt'] }}
            </p>
        </div>
    </article>
@elseif ($variant === 'compact')
    <!-- Compact Horizontal Editorial Row (16:9) -->
    <article data-reveal="up" data-reveal-delay="{{ $delay }}"
        data-media-card
        data-media-category="{{ $article['category'] }}"
        data-media-id="{{ $article['id'] }}"
        class="group py-4 first:pt-0 last:pb-0 flex items-start gap-3.5 sm:gap-4">
        <a href="{{ $detailUrl }}"
            class="relative shrink-0 w-32 sm:w-36 aspect-video rounded-xl overflow-hidden bg-surface dark:bg-cad-dark-card shadow-sm border border-outline-variant/40 dark:border-cad-dark-line">
            <img src="{{ asset($article['image']) }}"
                alt="{{ $article['title'] }}"
                loading="lazy"
                class="w-full h-full {{ $imgMode }} transition-transform duration-500 ease-out group-hover:scale-105 select-none" />
            <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-full text-[9px] font-semibold tracking-wide shadow-sm {{ $badgeClass }}">
                {{ $article['categoryLabel'] }}
            </span>
        </a>

        <div class="min-w-0 flex-1 space-y-1">
            <div class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 text-[11px] font-medium text-outline dark:text-outline-variant">
                <span>{{ $article['date'] }}</span>
                <span>&bull;</span>
                <span class="truncate">{{ $article['meta'] }}</span>
            </div>

            <h3 class="text-sm sm:text-[15px] font-extrabold tracking-tight text-on-surface dark:text-white leading-snug group-hover:text-primary dark:group-hover:text-inverse-primary transition line-clamp-2">
                <a href="{{ $detailUrl }}" class="inline">
                    <span>{{ $article['title'] }}</span>
                    <span class="inline-block ml-1 font-normal text-primary dark:text-inverse-primary transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                </a>
            </h3>
        </div>
    </article>
@else
    <!-- Clean Borderless Editorial Grid Item (16:9, untuk halaman List Semua Media & Related) -->
    <article data-reveal="up" data-reveal-delay="{{ $delay }}"
        data-media-card
        data-media-category="{{ $article['category'] }}"
        data-media-id="{{ $article['id'] }}"
        data-media-search="{{ strtolower($article['title'] . ' ' . $article['excerpt'] . ' ' . $article['categoryLabel'] . ' ' . $article['meta']) }}"
        class="group flex flex-col gap-3.5">
        <a href="{{ $detailUrl }}"
            class="relative block w-full aspect-video rounded-2xl overflow-hidden bg-surface dark:bg-cad-dark-card shadow-sm border border-outline-variant/40 dark:border-cad-dark-line">
            <img src="{{ asset($article['image']) }}"
                alt="{{ $article['title'] }}"
                loading="lazy"
                class="w-full h-full {{ $imgMode }} transition-transform duration-500 ease-out group-hover:scale-105 select-none" />
            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-semibold tracking-wide shadow-sm {{ $badgeClass }}">
                {{ $article['categoryLabel'] }}
            </span>
        </a>

        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[11px] font-medium text-outline dark:text-outline-variant">
                <span>{{ $article['date'] }}</span>
                <span>&bull;</span>
                <span class="truncate">{{ $article['meta'] }}</span>
            </div>

            <h3 class="text-base sm:text-lg font-extrabold tracking-tight text-on-surface dark:text-white leading-snug group-hover:text-primary dark:group-hover:text-inverse-primary transition">
                <a href="{{ $detailUrl }}" class="inline">
                    <span>{{ $article['title'] }}</span>
                    <span class="inline-block ml-1 font-normal text-primary dark:text-inverse-primary transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                </a>
            </h3>

            <p class="text-xs sm:text-sm text-on-surface-variant dark:text-outline-variant leading-relaxed line-clamp-2">
                {{ $article['excerpt'] }}
            </p>
        </div>
    </article>
@endif
