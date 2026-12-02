<!-- ===================================================================
     CONTACT PAGE SKELETON SCREEN (SHIMMER EFFECT FULL-VIEWPORT)
     Selaras 1:1 dengan Navbar + Header Contact Us + 2 Kartu Kontak + Form Permintaan Penawaran
=================================================================== -->
<div id="page-skeleton"
    class="fixed inset-0 z-[150] bg-background dark:bg-cad-dark-bg overflow-hidden transition-opacity duration-500"
    aria-hidden="true">
    <!-- Top Bar Skeleton (Sesuai Top Bar navbar.blade.php) -->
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

    <!-- Main Sticky Navbar Skeleton (4 Menu: Company, Product, Media, Contact + Actions) -->
    <div class="border-b border-outline-variant/70 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-bg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <!-- Brand Text -->
            <div class="h-5 w-40 sm:w-44 rounded-md skeleton-shimmer"></div>

            <!-- 4 Desktop Menu Links -->
            <div class="hidden lg:flex items-center gap-2">
                <div class="h-8 w-20 rounded-lg skeleton-shimmer"></div>
                <div class="h-8 w-20 rounded-lg skeleton-shimmer"></div>
                <div class="h-8 w-16 rounded-lg skeleton-shimmer"></div>
                <div class="h-8 w-20 rounded-lg skeleton-shimmer"></div>
            </div>

            <!-- Action Buttons (Search + Theme + Cart + Mobile Hamburger) -->
            <div class="flex items-center gap-2">
                <div class="hidden md:block h-9 w-40 xl:w-52 rounded-lg skeleton-shimmer"></div>
                <div class="md:hidden h-9 w-9 rounded-lg skeleton-shimmer"></div>
                <div class="h-9 w-9 rounded-lg skeleton-shimmer"></div>
                <div class="h-9 w-9 rounded-lg skeleton-shimmer"></div>
                <div class="lg:hidden h-9 w-9 rounded-lg skeleton-shimmer"></div>
            </div>
        </div>
    </div>

    <!-- Contact Header Skeleton (Tanpa Breadcrumb, Langsung Contact Us + Deskripsi) -->
    <div class="bg-surface dark:bg-cad-dark-bg border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div class="max-w-2xl space-y-3">
                <div class="h-9 sm:h-11 w-48 sm:w-64 rounded-xl skeleton-shimmer"></div>
                <div class="h-4 w-full rounded skeleton-shimmer"></div>
                <div class="h-4 w-4/5 rounded skeleton-shimmer"></div>
            </div>
        </div>
    </div>

    <!-- Body Skeleton (Background Kotak-Kotak + 2 Kartu Kontak + Form Permintaan Penawaran) -->
    <div class="bg-background dark:bg-cad-dark-bg wireframe-grid h-full">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-12">
            <!-- 2 Kartu Penjualan & Bantuan Teknis -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                @for ($i = 0; $i < 2; $i++)
                    <div class="rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card p-6 sm:p-8 space-y-5">
                        <div class="space-y-2 pb-5 border-b border-outline-variant/40 dark:border-cad-dark-line">
                            <div class="h-3 w-28 rounded skeleton-shimmer"></div>
                            <div class="h-7 w-44 rounded-lg skeleton-shimmer"></div>
                            <div class="h-3.5 w-3/4 rounded skeleton-shimmer"></div>
                        </div>
                        @for ($j = 0; $j < 3; $j++)
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-3.5 flex-1">
                                    <div class="w-10 h-10 rounded-xl skeleton-shimmer shrink-0"></div>
                                    <div class="space-y-1.5 flex-1">
                                        <div class="h-3 w-20 rounded skeleton-shimmer"></div>
                                        <div class="h-4 w-40 rounded skeleton-shimmer"></div>
                                    </div>
                                </div>
                                <div class="h-7 w-14 rounded-lg skeleton-shimmer"></div>
                            </div>
                        @endfor
                    </div>
                @endfor
            </div>

            <!-- Form Permintaan Penawaran Skeleton -->
            <div class="rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card p-6 sm:p-8 lg:p-10 space-y-5">
                <div class="space-y-2 pb-5 border-b border-outline-variant/40 dark:border-cad-dark-line">
                    <div class="h-3 w-36 rounded skeleton-shimmer"></div>
                    <div class="h-7 w-56 rounded-lg skeleton-shimmer"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="h-10 rounded-xl skeleton-shimmer"></div>
                    <div class="h-10 rounded-xl skeleton-shimmer"></div>
                </div>
                <div class="h-20 rounded-xl skeleton-shimmer"></div>
            </div>
        </div>
    </div>
</div>
