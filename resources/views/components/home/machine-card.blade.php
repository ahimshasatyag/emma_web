@props(['machine'])

@php
    $specEntries = array_slice($machine['specs'] ?? [], 0, 2, true);
    $category = $machine['category'] ?? 'karton';
    $detailUrl = route('product.detail', [$category, $machine['slug'] ?? $machine['id']]);
@endphp

<article
    data-machine-card
    data-reveal="up"
    data-category="{{ $category }}"
    data-promo="{{ !empty($machine['isPromo']) ? '1' : '0' }}"
    data-search="{{ strtolower(($machine['code'] ?? '') . ' ' . ($machine['name'] ?? '') . ' ' . ($machine['brand'] ?? '') . ' ' . ($machine['categoryLabel'] ?? '') . ' ' . ($machine['shortDesc'] ?? '')) }}"
    class="group rounded-2xl border border-outline-variant/80 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card hover:border-primary dark:hover:border-inverse-primary transition flex flex-col justify-between overflow-hidden"
>
    <div>
        <!-- Header Kartu -->
        <div class="px-5 pt-4 pb-3 border-b border-dashed border-outline-variant/70 dark:border-cad-dark-line flex items-center justify-between gap-2">
            <span class="font-mono text-xs font-semibold text-primary dark:text-inverse-primary">
                {{ $machine['code'] }}
            </span>
            @if (!empty($machine['isPromo']))
                <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-notification/15 dark:bg-notification/25 text-primary dark:text-inverse-primary border border-notification/40">
                    {{ $machine['promoTag'] }}
                </span>
            @else
                <span class="font-mono text-[10px] px-2 py-0.5 rounded bg-elevation-2 dark:bg-cad-dark-bg text-on-surface-variant dark:text-outline-variant">
                    {{ $machine['brand'] }}
                </span>
            @endif
        </div>

        <!-- Preview Gambar Produk (fallback ke Blueprint SVG jika belum ada foto) -->
        <a href="{{ $detailUrl }}" class="block px-4 py-4 bg-white border-b border-outline-variant/60 dark:border-cad-dark-line relative overflow-hidden">
            <img src="{{ asset('images/hotsale.png') }}" alt="Hot Sale"
                class="absolute top-2 left-2 z-10 w-14 h-14 object-contain pointer-events-none select-none drop-shadow-sm" />
            @if (!empty($machine['image']))
                <div class="w-full h-44 flex items-center justify-center">
                    <img src="{{ asset($machine['image']) }}" alt="{{ $machine['name'] }}"
                        class="max-h-full max-w-full object-contain group-hover:scale-105 transition-transform duration-300"
                        loading="lazy" />
                </div>
            @else
                <div data-wireframe-svg="{{ $category }}" class="w-full h-44 flex items-center justify-center"></div>
            @endif
            <span class="absolute bottom-2 right-3 text-[10px] font-medium uppercase px-2 py-0.5 rounded bg-surface/90 text-outline border border-outline-variant/50">
                {{ $machine['categoryLabel'] }}
            </span>
        </a>

        <!-- Deskripsi & 2 Spesifikasi Kunci -->
        <div class="p-5 space-y-3">
            <h3 class="font-semibold text-base text-on-surface dark:text-white leading-snug group-hover:text-primary dark:group-hover:text-inverse-primary transition">
                <a href="{{ $detailUrl }}" class="hover:underline">
                    {{ $machine['name'] }}
                </a>
            </h3>
            <p class="text-xs text-on-surface-variant dark:text-outline-variant leading-relaxed line-clamp-2">
                {{ $machine['shortDesc'] }}
            </p>
            <div class="pt-2 border-t border-elevation-3 dark:border-cad-dark-line space-y-1.5 font-mono text-[11px]">
                @foreach ($specEntries as $specKey => $specVal)
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-outline dark:text-outline-variant">{{ $specKey }}</span>
                        <span class="text-on-surface dark:text-inverse-on-surface text-right">{{ $specVal }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Tombol Aksi -->
    <div class="px-5 pb-5 pt-1 flex items-center gap-2">
        <a href="{{ $detailUrl }}"
            class="flex-1 py-2.5 px-3 rounded-xl border border-outline-variant dark:border-cad-dark-line text-center text-xs font-mono font-medium text-on-surface dark:text-inverse-on-surface hover:border-primary dark:hover:border-inverse-primary hover:text-primary dark:hover:text-inverse-primary transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
            {{ __('pages.product.view_detail') }}
        </a>
        <button type="button" data-add-rfq="{{ $machine['id'] }}"
            class="flex-1 py-2.5 px-3 rounded-xl bg-primary text-on-primary text-xs font-mono font-semibold hover:bg-secondary transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
            {{ __('pages.product.add_to_rfq_short') }}
        </button>
    </div>
</article>

