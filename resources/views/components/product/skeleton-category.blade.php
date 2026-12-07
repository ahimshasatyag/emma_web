<!-- ===================================================================
     PRODUCT CATEGORY LIST SKELETON SCREEN (FULL-VIEWPORT)
     Selaras 1:1 dengan Navbar + Banner Kategori + Quick Switcher + Filter + Grid Mesin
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

    <!-- Banner Header Skeleton -->
    <div class="w-full min-h-[210px] sm:min-h-[260px] flex items-center bg-elevation-2/80 dark:bg-cad-dark-card/80 border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-12">
            <div class="max-w-3xl space-y-3">
                <div class="h-4 w-44 rounded skeleton-shimmer"></div>
                <div class="h-10 sm:h-11 w-60 sm:w-72 rounded-xl skeleton-shimmer"></div>
                <div class="h-4 w-full max-w-2xl rounded skeleton-shimmer"></div>
                <div class="h-4 w-4/5 max-w-xl rounded skeleton-shimmer"></div>
            </div>
        </div>
    </div>

    <!-- Quick Switcher 4 Kategori Utama Skeleton -->
    <div class="bg-surface dark:bg-cad-dark-card border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <div class="h-8 w-28 rounded-lg skeleton-shimmer"></div>
                <div class="h-8 w-36 rounded-lg skeleton-shimmer"></div>
                <div class="h-8 w-32 rounded-lg skeleton-shimmer"></div>
                <div class="h-8 w-28 rounded-lg skeleton-shimmer"></div>
            </div>
            <div class="h-4 w-36 rounded skeleton-shimmer"></div>
        </div>
    </div>

    <!-- Filter Label + Search & Dropdown + 3-Col Machine Grid Skeleton -->
    <div class="bg-background dark:bg-cad-dark-bg wireframe-grid h-full">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
            <div class="space-y-3">
                <div class="h-3.5 w-36 rounded skeleton-shimmer"></div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="h-11 w-full sm:w-80 rounded-xl skeleton-shimmer"></div>
                    <div class="h-11 w-full sm:w-80 rounded-xl skeleton-shimmer"></div>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @for ($i = 0; $i < 6; $i++)
                    <x-home.skeleton-card />
                @endfor
            </div>
        </div>
    </div>
</div>
