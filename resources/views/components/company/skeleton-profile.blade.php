<!-- ===================================================================
     COMPANY PROFILE SKELETON SCREEN (SHIMMER EFFECT FULL-VIEWPORT)
=================================================================== -->
<div id="page-skeleton"
    class="fixed inset-0 z-[150] bg-background dark:bg-cad-dark-bg overflow-hidden transition-opacity duration-500"
    aria-hidden="true">
    <!-- Top Bar Skeleton (Di Atas Navbar) -->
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

    <!-- Hero Banner Skeleton (Judul + 3 Kartu Hero) -->
    <div class="border-b border-outline-variant/60 dark:border-cad-dark-line bg-elevation-2/80 dark:bg-cad-dark-card/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-8">
            <div class="h-8 sm:h-11 w-64 sm:w-96 mx-auto rounded-xl skeleton-shimmer"></div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
                @for ($i = 0; $i < 3; $i++)
                    <div class="rounded-2xl border border-outline-variant/40 dark:border-cad-dark-line bg-surface/80 dark:bg-cad-dark-bg/80 p-5 sm:p-6 space-y-2.5">
                        <div class="h-3.5 w-full rounded skeleton-shimmer"></div>
                        <div class="h-3.5 w-5/6 mx-auto rounded skeleton-shimmer"></div>
                        <div class="h-3.5 w-2/3 mx-auto rounded skeleton-shimmer"></div>
                    </div>
                @endfor
            </div>
        </div>
    </div>

    <!-- Company Profile 2-Column Skeleton (Logo 3D Kiri + Paragraf Kanan) -->
    <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14 space-y-12">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-5 flex justify-center">
                <div class="w-40 h-40 sm:w-48 sm:h-48 lg:w-56 lg:h-56 rounded-full skeleton-shimmer"></div>
            </div>
            <div class="md:col-span-7 space-y-4">
                <div class="h-8 sm:h-10 w-56 sm:w-72 rounded-lg skeleton-shimmer"></div>
                <div class="space-y-2.5">
                    <div class="h-4 w-full rounded skeleton-shimmer"></div>
                    <div class="h-4 w-full rounded skeleton-shimmer"></div>
                    <div class="h-4 w-11/12 rounded skeleton-shimmer"></div>
                    <div class="h-4 w-4/5 rounded skeleton-shimmer"></div>
                </div>
            </div>
        </div>

        <!-- 3 Metrics Cards Skeleton -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 md:gap-6">
            @for ($i = 0; $i < 3; $i++)
                <div class="rounded-2xl border border-outline-variant/50 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card p-6 space-y-3">
                    <div class="h-8 w-28 mx-auto rounded-lg skeleton-shimmer"></div>
                    <div class="h-3.5 w-4/5 mx-auto rounded skeleton-shimmer"></div>
                    <div class="h-3.5 w-3/5 mx-auto rounded skeleton-shimmer"></div>
                </div>
            @endfor
        </div>
    </div>
</div>

