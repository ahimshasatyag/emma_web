<!-- ===================================================================
     PRODUCT DETAIL SKELETON SCREEN (FULL-VIEWPORT)
     Selaras 1:1 dengan Navbar + Breadcrumb + Detail 2 Kolom + 3 Jaminan + Fitur + Tabel Spesifikasi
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

    <!-- Breadcrumb Bar Skeleton -->
    <div class="bg-surface dark:bg-cad-dark-card border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-3">
            <div class="h-4 w-56 rounded skeleton-shimmer"></div>
            <div class="h-8 w-24 rounded-lg skeleton-shimmer"></div>
        </div>
    </div>

    <!-- 2-Column Detail + Specs Table Skeleton -->
    <div class="bg-surface dark:bg-cad-dark-bg h-full">
        <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">
                <!-- Kiri: Foto Mesin + 3 Kartu Jaminan -->
                <div class="lg:col-span-6 space-y-4">
                    <div class="rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-card p-6 sm:p-10 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="h-6 w-24 rounded-lg skeleton-shimmer"></div>
                            <div class="h-6 w-20 rounded-lg skeleton-shimmer"></div>
                        </div>
                        <div class="w-full aspect-[4/3] rounded-xl skeleton-shimmer"></div>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        @for ($i = 0; $i < 3; $i++)
                            <div class="p-3.5 rounded-xl border border-outline-variant/60 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-card flex flex-col items-center space-y-1.5">
                                <div class="h-3.5 w-20 rounded skeleton-shimmer"></div>
                                <div class="h-3 w-16 rounded skeleton-shimmer"></div>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- Kanan: Badge + Judul + Deskripsi + Kotak Fitur + 1 Tombol RFQ -->
                <div class="lg:col-span-6 space-y-6">
                    <div class="space-y-3">
                        <div class="flex gap-2">
                            <div class="h-6 w-28 rounded-lg skeleton-shimmer"></div>
                        </div>
                        <div class="h-9 sm:h-10 w-5/6 rounded-xl skeleton-shimmer"></div>
                        <div class="space-y-2 pt-1">
                            <div class="h-4 w-full rounded skeleton-shimmer"></div>
                            <div class="h-4 w-11/12 rounded skeleton-shimmer"></div>
                            <div class="h-4 w-3/4 rounded skeleton-shimmer"></div>
                        </div>
                    </div>

                    <!-- Kotak Keunggulan & Fitur Utama -->
                    <div class="p-5 rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-card space-y-3">
                        <div class="h-3.5 w-44 rounded skeleton-shimmer"></div>
                        <div class="space-y-2.5">
                            @for ($i = 0; $i < 4; $i++)
                                <div class="h-3.5 {{ $i % 2 === 0 ? 'w-11/12' : 'w-5/6' }} rounded skeleton-shimmer"></div>
                            @endfor
                        </div>
                    </div>

                    <!-- 1 Tombol + Tambah ke Keranjang RFQ -->
                    <div class="pt-1">
                        <div class="h-12 w-full sm:w-64 rounded-xl skeleton-shimmer"></div>
                    </div>
                </div>
            </div>

            <!-- Tabel Spesifikasi Teknis Skeleton -->
            <div class="mt-12 sm:mt-16 rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card overflow-hidden">
                <div class="px-6 py-4 border-b border-outline-variant/50 dark:border-cad-dark-line flex items-center justify-between">
                    <div class="h-4 w-52 rounded skeleton-shimmer"></div>
                    <div class="h-3.5 w-28 rounded skeleton-shimmer"></div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 divide-y md:divide-y-0 md:divide-x divide-outline-variant/40 dark:divide-cad-dark-line">
                    @for ($col = 0; $col < 2; $col++)
                        <div class="divide-y divide-outline-variant/40 dark:divide-cad-dark-line">
                            @for ($row = 0; $row < 3; $row++)
                                <div class="px-6 py-3.5 flex items-center justify-between gap-4">
                                    <div class="h-3.5 w-32 rounded skeleton-shimmer"></div>
                                    <div class="h-3.5 w-36 rounded skeleton-shimmer"></div>
                                </div>
                            @endfor
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
