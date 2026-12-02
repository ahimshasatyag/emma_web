<!-- ===================================================================
     MEDIA PAGE SKELETON SCREEN (SHIMMER EFFECT FULL-VIEWPORT)
     Selaras dengan Split Header Newsroom & Featured Editorial Layout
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

    <!-- Split Newsroom Header Skeleton -->
    <div class="bg-surface dark:bg-cad-dark-bg border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 items-center">
                <div class="md:col-span-6 py-10 sm:py-12 md:pr-10 space-y-2.5">
                    <div class="h-3.5 w-36 rounded skeleton-shimmer"></div>
                    <div class="h-10 sm:h-12 w-64 sm:w-80 rounded-xl skeleton-shimmer"></div>
                </div>
                <div class="relative md:col-span-6 py-6 md:py-12 md:pl-10 border-t md:border-t-0 border-outline-variant/50 dark:border-cad-dark-line space-y-2">
                    <span class="hidden md:block pointer-events-none absolute left-0 top-1/2 -translate-y-1/2 h-1/2 w-px bg-outline-variant/70 dark:bg-cad-dark-line" aria-hidden="true"></span>
                    <div class="h-4 w-full rounded skeleton-shimmer"></div>
                    <div class="h-4 w-11/12 rounded skeleton-shimmer"></div>
                    <div class="h-4 w-3/4 rounded skeleton-shimmer"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Chips + Featured Left & List Right Skeleton -->
    <div class="bg-background dark:bg-cad-dark-bg wireframe-grid h-full">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap gap-2">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="h-9 w-24 sm:w-28 rounded-xl skeleton-shimmer"></div>
                    @endfor
                </div>
                <div class="h-4 w-36 rounded skeleton-shimmer"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
                <!-- Featured Left Skeleton (16:9) -->
                <div class="lg:col-span-7 space-y-4">
                    <div class="w-full aspect-video rounded-2xl skeleton-shimmer"></div>
                    <div class="h-3.5 w-48 rounded skeleton-shimmer"></div>
                    <div class="h-8 w-5/6 rounded-lg skeleton-shimmer"></div>
                </div>

                <!-- List Right Skeleton (4 Items 16:9) -->
                <div class="lg:col-span-5 divide-y divide-outline-variant/40 dark:divide-cad-dark-line lg:border-l lg:border-outline-variant/40 dark:lg:border-cad-dark-line lg:pl-8">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="py-4 first:pt-0 flex items-start gap-3.5">
                            <div class="w-32 sm:w-36 aspect-video rounded-xl skeleton-shimmer shrink-0"></div>
                            <div class="flex-1 space-y-2">
                                <div class="h-3 w-32 rounded skeleton-shimmer"></div>
                                <div class="h-4 w-full rounded skeleton-shimmer"></div>
                                <div class="h-4 w-3/4 rounded skeleton-shimmer"></div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
