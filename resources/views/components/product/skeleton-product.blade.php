<!-- ===================================================================
     PRODUCT PAGE SKELETON SCREEN (SHIMMER EFFECT FULL-VIEWPORT)
     Selaras dengan Split Header & 4 Kolom Kategori Mesin
=================================================================== -->
<div id="page-skeleton"
    class="fixed inset-0 z-[150] bg-background dark:bg-cad-dark-bg overflow-hidden transition-opacity duration-500"
    aria-hidden="true">
    <!-- Top Bar Skeleton -->
    <div class="border-b border-outline-variant/60 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="h-8 sm:h-9 w-24 sm:w-28 rounded-lg skeleton-shimmer"></div>
                <span class="h-6 w-px bg-outline-variant/60 dark:bg-cad-dark-line"></span>
                <div class="h-8 sm:h-9 w-20 sm:w-24 rounded-lg skeleton-shimmer"></div>
            </div>
            <div class="flex items-center gap-3">
                <div class="h-3.5 w-32 sm:w-36 rounded-md skeleton-shimmer"></div>
                <span class="hidden sm:inline h-3.5 w-px bg-outline-variant/60 dark:bg-cad-dark-line"></span>
                <div class="hidden sm:block h-3.5 w-40 rounded-md skeleton-shimmer"></div>
            </div>
        </div>
    </div>

    <!-- Main Sticky Navbar Skeleton (4 Menu) -->
    <div class="border-b border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="h-5 w-40 sm:w-44 rounded-md skeleton-shimmer"></div>
            <div class="hidden lg:flex items-center gap-2">
                <div class="h-8 w-20 rounded-lg skeleton-shimmer"></div>
                <div class="h-8 w-20 rounded-lg skeleton-shimmer"></div>
                <div class="h-8 w-16 rounded-lg skeleton-shimmer"></div>
                <div class="h-8 w-20 rounded-lg skeleton-shimmer"></div>
            </div>
            <div class="flex items-center gap-2">
                <div class="hidden md:block h-9 w-40 xl:w-52 rounded-lg skeleton-shimmer"></div>
                <div class="md:hidden h-9 w-9 rounded-lg skeleton-shimmer"></div>
                <div class="h-9 w-9 rounded-lg skeleton-shimmer"></div>
                <div class="h-9 w-9 rounded-lg skeleton-shimmer"></div>
                <div class="lg:hidden h-9 w-9 rounded-lg skeleton-shimmer"></div>
            </div>
        </div>
    </div>

    <!-- Full-Width Banner Header Skeleton (Sesuai Header Produk tanpa eyebrow) -->
    <div class="w-full min-h-[240px] sm:min-h-[300px] lg:min-h-[340px] flex items-center bg-elevation-2/80 dark:bg-cad-dark-card/80 border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div class="max-w-3xl mx-auto flex flex-col items-center space-y-3.5">
                <div class="h-10 sm:h-12 w-36 sm:w-48 rounded-xl skeleton-shimmer"></div>
                <div class="h-4 w-full max-w-2xl rounded skeleton-shimmer"></div>
                <div class="h-4 w-4/5 max-w-xl rounded skeleton-shimmer"></div>
            </div>
        </div>
    </div>

    <!-- 4-Column Category Grid Skeleton -->
    <div class="bg-surface dark:bg-cad-dark-bg border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-7">
                @for ($col = 0; $col < 4; $col++)
                    <div class="rounded-2xl border border-outline-variant/50 dark:border-cad-dark-line overflow-hidden bg-surface dark:bg-cad-dark-card">
                        <div class="w-full aspect-square skeleton-shimmer"></div>
                        <div class="px-4 py-3.5 flex items-center justify-between gap-2">
                            <div class="h-3.5 w-24 rounded skeleton-shimmer"></div>
                            <div class="h-3.5 w-20 rounded skeleton-shimmer"></div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- CTA Konsultasi Skeleton -->
    <div class="bg-background dark:bg-cad-dark-bg wireframe-grid h-full">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-12 sm:py-16">
            <div class="rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card p-6 sm:p-8 lg:p-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div class="flex-1 max-w-2xl space-y-2.5">
                    <div class="h-3.5 w-44 rounded skeleton-shimmer"></div>
                    <div class="h-7 w-4/5 rounded-lg skeleton-shimmer"></div>
                    <div class="h-4 w-full rounded skeleton-shimmer"></div>
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <div class="h-11 w-40 rounded-xl skeleton-shimmer"></div>
                    <div class="h-11 w-48 rounded-xl skeleton-shimmer"></div>
                </div>
            </div>
        </div>
    </div>
</div>

