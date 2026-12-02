<!-- ===================================================================
     MEDIA DETAIL SKELETON SCREEN (SHIMMER EFFECT FULL-VIEWPORT)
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

    <!-- Main Sticky Navbar Skeleton -->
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

    <!-- Detail Article Skeleton -->
    <div class="bg-surface dark:bg-cad-dark-bg h-full">
        <div class="max-w-5xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-6">
            <div class="h-4 w-36 rounded skeleton-shimmer"></div>
            <div class="flex items-center gap-3">
                <div class="h-6 w-20 rounded-full skeleton-shimmer"></div>
                <div class="h-4 w-44 rounded skeleton-shimmer"></div>
            </div>
            <div class="space-y-2.5 max-w-3xl">
                <div class="h-9 sm:h-11 w-full rounded-xl skeleton-shimmer"></div>
                <div class="h-9 sm:h-11 w-3/4 rounded-xl skeleton-shimmer"></div>
            </div>
            <div class="w-full aspect-video rounded-2xl skeleton-shimmer"></div>
            <div class="space-y-2.5 max-w-3xl pt-2">
                <div class="h-4 w-full rounded skeleton-shimmer"></div>
                <div class="h-4 w-11/12 rounded skeleton-shimmer"></div>
                <div class="h-4 w-4/5 rounded skeleton-shimmer"></div>
            </div>
        </div>
    </div>
</div>

