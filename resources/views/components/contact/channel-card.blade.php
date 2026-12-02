@props([
    'title',
    'subtitle' => '',
    'badge' => '',
    'items' => [],
    'delay' => 0,
])

<div data-reveal="up" data-reveal-delay="{{ $delay }}"
    class="relative overflow-hidden rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card p-6 sm:p-8 shadow-sm hover:border-primary/40 dark:hover:border-inverse-primary/40 transition-colors duration-300 flex flex-col justify-between">
    <!-- Top Accent Line sesuai Theme -->
    <div class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-secondary via-primary to-tertiary dark:from-primary dark:via-inverse-primary dark:to-tertiary"></div>

    <div>
        <!-- Card Header -->
        <div class="mb-6 pb-5 border-b border-outline-variant/40 dark:border-cad-dark-line">
            @if ($badge)
                <span class="inline-block text-[11px] font-semibold uppercase tracking-widest text-primary dark:text-inverse-primary mb-1.5">
                    {{ $badge }}
                </span>
            @endif
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-on-surface dark:text-white">
                {{ $title }}
            </h2>
            @if ($subtitle)
                <p class="text-xs sm:text-sm text-outline dark:text-outline-variant mt-1.5 leading-relaxed">
                    {{ $subtitle }}
                </p>
            @endif
        </div>

        <!-- Contact Channels List -->
        <div class="divide-y divide-outline-variant/40 dark:divide-cad-dark-line">
            @foreach ($items as $item)
                <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                    <a href="{{ $item['href'] }}"
                        @if (!empty($item['external'])) target="_blank" rel="noopener noreferrer" @endif
                        class="group flex items-center gap-3.5 min-w-0 flex-1">
                        <!-- Icon -->
                        <span class="w-10 h-10 rounded-xl shrink-0 flex items-center justify-center border transition-colors duration-200
                            {{ $item['type'] === 'whatsapp'
                                ? 'border-emerald-500/25 bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 group-hover:bg-emerald-600 group-hover:text-white group-hover:border-emerald-600'
                                : 'border-primary/20 dark:border-inverse-primary/25 bg-primary/8 dark:bg-inverse-primary/10 text-primary dark:text-inverse-primary group-hover:bg-primary group-hover:text-on-primary group-hover:border-primary' }}">
                            @if ($item['type'] === 'whatsapp')
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91S17.5 2 12.04 2zm5.79 14.01c-.24.68-1.41 1.3-1.95 1.38-.5.08-1.13.11-1.83-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.14-.2-1.18-1.57-1.18-3 0-1.43.75-2.13 1.02-2.42.27-.29.59-.36.79-.36.2 0 .39.01.56.01.18.01.42-.07.66.5.24.59.83 2.03.9 2.18.07.15.12.32.02.52-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.77 1.27 1.65 2.06 1.13 1.01 2.09 1.32 2.38 1.47.29.15.46.12.63-.07.17-.2.73-.85.93-1.14.2-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z" />
                                </svg>
                            @elseif ($item['type'] === 'email')
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            @else
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            @endif
                        </span>

                        <!-- Label & Number -->
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-outline dark:text-outline-variant">
                                {{ $item['label'] }}
                            </div>
                            <div class="text-sm sm:text-base font-semibold text-on-surface dark:text-white group-hover:text-primary dark:group-hover:text-inverse-primary transition truncate mt-0.5">
                                {{ $item['display'] }}
                            </div>
                        </div>
                    </a>

                    <!-- Copy Button -->
                    <button type="button" data-copy="{{ $item['copy'] }}"
                        aria-label="Salin {{ $item['label'] }}"
                        title="Salin {{ $item['display'] }}"
                        class="copy-btn shrink-0 px-2.5 py-1.5 rounded-lg border border-outline-variant/60 dark:border-cad-dark-line bg-elevation-1/70 dark:bg-cad-dark-bg text-[11px] font-medium text-on-surface-variant dark:text-outline-variant hover:border-primary hover:text-primary dark:hover:border-inverse-primary dark:hover:text-inverse-primary transition">
                        Salin
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</div>

