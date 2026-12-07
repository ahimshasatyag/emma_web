@extends('layouts.app')

@section('content')
    <x-company.skeleton-profile />

    <!-- ===================================================================
         UNIFIED STAGE: SATU LOGO 3D TUNGGAL UNTUK HANDPHONE, TABLET & LAPTOP
         - Hero: Putar kontinu + blur di belakang teks/kartu
         - Handphone (< md): Tetap besar di tengah belakang teks Company Profile (blur + putar saat scroll),
           lalu tampil tajam (tanpa blur) di atas tengah sebelum 3 card metrik
         - Tablet/Laptop (>= md): Zig-Zag Kiri <-> Kanan (blur otomatis saat mengenai teks),
           lalu mendarat tajam di atas tengah 3 card metrik
    =================================================================== -->
    <div id="company-profile-stage" class="relative bg-surface dark:bg-cad-dark-bg">

        <!-- SINGLE STICKY 3D LOGO LAYER (Handphone, Tablet, Laptop & Desktop) -->
        <div class="sticky top-16 h-[calc(100vh-4rem)] -mb-[calc(100vh-4rem)] pointer-events-none z-20 overflow-x-clip">
            <div id="emm-3d-desktop-bounds" class="relative w-full h-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-center">
                <div id="emm-3d-desktop-mover" class="relative w-60 h-60 sm:w-64 sm:h-64 md:w-44 md:h-44 lg:w-60 lg:h-60 xl:w-72 xl:h-72 will-change-transform">
                    <div id="emm-3d-desktop-fx" class="w-full h-full will-change-transform">
                        <div class="emm-3d-scene w-full h-full">
                            <div id="emm-3d-desktop-coin" class="emm-3d-coin w-full h-full">
                                <!-- Sisi Depan: EMM 3D depan.png -->
                                <div class="emm-3d-face emm-3d-front">
                                    <img src="{{ asset('images/EMM 3D depan.png') }}"
                                        alt="EMM 3D Logo Depan — PT. Eka Maju Mesinindo"
                                        class="w-full h-full object-contain drop-shadow-[0_16px_28px_rgba(0,0,0,0.22)]"
                                        draggable="false" />
                                </div>

                                <!-- Lapisan ketebalan 3D agar gear tetap solid saat berputar -->
                                @foreach ([-10, -8, -6, -4, -2, 0, 2, 4, 6, 8, 10] as $depth)
                                    <div class="emm-3d-layer" style="transform: translateZ({{ $depth }}px);">
                                        <img src="{{ asset('images/EMM 3D Belakang.png') }}" alt="" aria-hidden="true"
                                            class="w-full h-full object-contain brightness-[0.4] contrast-125" draggable="false" />
                                    </div>
                                @endforeach

                                <!-- Sisi Belakang: EMM 3D Belakang.png -->
                                <div class="emm-3d-face emm-3d-back">
                                    <img src="{{ asset('images/EMM 3D Belakang.png') }}"
                                        alt="EMM 3D Logo Belakang — PT. Eka Maju Mesinindo"
                                        class="w-full h-full object-contain drop-shadow-[0_16px_28px_rgba(0,0,0,0.22)]"
                                        draggable="false" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Dynamic Soft Shadow -->
                    <div id="emm-3d-desktop-shadow"
                        class="pointer-events-none absolute -bottom-4 lg:-bottom-5 left-1/2 -translate-x-1/2 w-32 lg:w-36 xl:w-40 h-4 lg:h-5 rounded-full bg-black/20 dark:bg-black/55 blur-lg opacity-0 will-change-transform">
                    </div>
                </div>
            </div>
        </div>

        <!-- ===================================================================
             HERO SECTION (Responsive: Handphone, Tablet, Laptop/Desktop)
        =================================================================== -->
        <section id="company-hero"
            class="relative min-h-[360px] sm:min-h-[400px] md:min-h-[410px] lg:min-h-[460px] flex items-center border-b border-secondary/40 dark:border-cad-dark-line">
            <!-- Hero Theme Background (z-0: di belakang logo 3D z-20) -->
            <div class="pointer-events-none absolute inset-0 z-0 bg-gradient-to-br from-on-secondary-container via-secondary to-on-primary-container dark:from-cad-dark-bg dark:via-cad-dark-card dark:to-on-secondary-container"></div>

            <!-- Hero Foreground Content (z-30: selalu di atas logo 3D z-20) -->
            <div class="relative z-30 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
                <h1 data-reveal="up"
                    class="text-center text-2xl sm:text-4xl md:text-5xl lg:text-6xl font-bold tracking-wider uppercase text-on-primary drop-shadow-[0_4px_16px_rgba(60,17,22,0.55)] mb-8 sm:mb-10 lg:mb-14">
                    EKA MAJU MESININDO
                </h1>

                <!-- 3 Kartu Sesuai Warna Theme app.css -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-5 lg:gap-8">
                    @foreach ($heroPillars as $index => $pillarText)
                        <div data-reveal="up" data-reveal-delay="{{ $index * 90 }}"
                            class="cursor-pointer rounded-2xl bg-on-secondary-container/85 dark:bg-cad-dark-card/90 border border-primary-container/25 dark:border-cad-dark-line hover:border-inverse-primary/60 dark:hover:border-inverse-primary/50 px-5 py-5 sm:px-6 sm:py-6 lg:px-7 lg:py-8 text-center flex items-center justify-center shadow-2xl shadow-on-secondary-container/40 dark:shadow-black/50 backdrop-blur-md transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                            <p class="text-xs sm:text-[13px] lg:text-sm text-on-primary/95 dark:text-inverse-on-surface/90 leading-relaxed font-normal">
                                {{ $pillarText }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ===================================================================
             COMPANY PROFILE STORY
             z-30 di semua ukuran layar agar teks selalu berada DI ATAS logo 3D (z-20)
        =================================================================== -->
        <section id="company-3d-story" class="relative bg-surface dark:bg-cad-dark-bg">
            <div class="relative z-30 max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 pb-6 md:pb-16 lg:pb-24">
                <!-- Anchor transisi tepat di bawah Hero -->
                <div id="emm-anchor-start" class="h-6 md:h-12 lg:h-16" aria-hidden="true"></div>

                <!-- 3 Paragraf (1 Kolom di Handphone dengan logo blur di belakang tengah; Zig-Zag di Tablet & Laptop) -->
                <div class="pt-4 md:pt-4 lg:pt-6 space-y-10 sm:space-y-12 md:space-y-20 lg:space-y-24 xl:space-y-28">
                    @foreach ($chapters as $chapter)
                        @php
                            $textOnRight = $chapter['align'] === 'right';
                        @endphp
                        <article id="profile-chapter-{{ $chapter['number'] }}"
                            data-emm-chapter="{{ $chapter['number'] }}"
                            data-emm-logo-side="{{ $textOnRight ? 'left' : 'right' }}"
                            class="grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8 items-center min-h-[110px] md:min-h-[200px] lg:min-h-[240px]">

                            <div data-reveal="up" data-emm-text-block
                                class="{{ $textOnRight ? 'md:col-start-6 md:col-span-7' : 'md:col-start-1 md:col-span-7' }} space-y-3 sm:space-y-4">
                                @if (!empty($chapter['heading']))
                                    <h2 class="text-2xl sm:text-3xl md:text-4xl lg:text-[42px] font-extrabold tracking-tight text-on-surface dark:text-white leading-tight">
                                        {{ $chapter['heading'] }}
                                    </h2>
                                @endif

                                <p class="text-sm sm:text-[15px] md:text-base lg:text-[17.5px] leading-[1.8] lg:leading-[1.85] text-on-surface-variant dark:text-inverse-on-surface/90 text-left">
                                    {{ $chapter['text'] }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ===================================================================
             KEY METRICS SECTION (Background Putih, Card dengan Garis Atas Theme,
             Logo 3D tampil TAJAM TANPA BLUR di Atas Tengah setelah Company Profile)
        =================================================================== -->
        <section id="company-metrics" class="relative bg-surface dark:bg-cad-dark-bg">
            <div class="relative z-30 max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 pt-4 md:pt-6 pb-16 sm:pb-20 lg:pb-28">
                <!-- Ruang atas tengah tempat logo 3D muncul tajam tanpa blur -->
                <div id="emm-anchor-metrics" class="h-72 sm:h-72 md:h-48 lg:h-56 xl:h-64" aria-hidden="true"></div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 md:gap-6 lg:gap-8">
                    @foreach ($metrics as $index => $metric)
                        <div data-reveal="up" data-reveal-delay="{{ $index * 100 }}" data-emm-text-block
                            class="relative overflow-hidden rounded-2xl bg-surface dark:bg-cad-dark-card border border-outline-variant/50 dark:border-cad-dark-line shadow-md shadow-on-surface/5 dark:shadow-black/30 hover:shadow-lg hover:border-primary/40 dark:hover:border-inverse-primary/40 px-5 py-7 sm:px-5 sm:py-7 md:px-6 md:py-8 lg:px-7 lg:py-9 text-center flex flex-col items-center justify-center transition-all duration-300">
                            <div class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-secondary via-primary to-tertiary dark:from-primary dark:via-inverse-primary dark:to-tertiary"></div>

                            <div class="text-2xl sm:text-3xl md:text-3xl lg:text-[42px] font-extrabold tracking-tight text-primary dark:text-inverse-primary leading-tight mb-2.5 sm:mb-3"
                                data-stat-counter
                                data-stat-target="{{ $metric['target'] }}"
                                data-stat-prefix="{{ $metric['prefix'] }}"
                                data-stat-format="{{ $metric['format'] }}">
                                {{ $metric['display'] }}
                            </div>

                            <p class="text-xs sm:text-[13px] md:text-sm lg:text-[15px] text-on-surface-variant dark:text-inverse-on-surface/85 leading-relaxed max-w-xs mx-auto">
                                {{ $metric['description'] }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ===================================================================
             COMPANY GALLERY SECTION (company1.png - company4.png)
             Di dalam #company-profile-stage dengan z-30 agar logo 3D (z-20)
             terus berputar dengan efek blur di belakang galeri saat scroll
        =================================================================== -->
        <section id="company-gallery" class="relative bg-surface dark:bg-cad-dark-bg">
            <div class="relative z-30 max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 pt-2 pb-16 sm:pb-24">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 sm:gap-5 lg:gap-6">
                    @foreach ($gallery as $index => $item)
                        @php
                            $spanClass = match ($item['layout']) {
                                'wide-top', 'wide-bottom' => 'md:col-span-7',
                                default => 'md:col-span-5',
                            };
                            $heightClass = match ($item['layout']) {
                                'wide-top' => 'aspect-[16/9] md:aspect-auto md:h-64 lg:h-72',
                                'square-top' => 'aspect-[4/3] md:aspect-auto md:h-64 lg:h-72',
                                'portrait-bottom' => 'aspect-[4/5] sm:aspect-[4/3] md:aspect-auto md:h-72 lg:h-80',
                                'wide-bottom' => 'aspect-[16/9] md:aspect-auto md:h-72 lg:h-80',
                                default => 'aspect-[16/9] md:h-72',
                            };
                            $objectClass = match ($item['layout']) {
                                'square-top', 'portrait-bottom' => 'object-cover object-top',
                                default => 'object-cover object-center',
                            };
                        @endphp
                        <figure data-reveal="up" data-reveal-delay="{{ $index * 90 }}" data-emm-text-block
                            class="group relative overflow-hidden rounded-2xl border border-outline-variant/50 dark:border-cad-dark-line bg-elevation-1 dark:bg-cad-dark-card shadow-md shadow-on-surface/5 dark:shadow-black/30 {{ $spanClass }}">
                            <div class="w-full {{ $heightClass }} overflow-hidden">
                                <img src="{{ asset($item['image']) }}"
                                    alt="{{ $item['title'] }} — PT. Eka Maju Mesinindo"
                                    loading="lazy"
                                    class="w-full h-full {{ $objectClass }} transition-transform duration-500 ease-out group-hover:scale-105 select-none" />
                            </div>

                            <figcaption class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent px-5 pt-12 pb-4 opacity-95 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity duration-300">
                                <div class="text-sm sm:text-base font-semibold text-white leading-snug">
                                    {{ $item['title'] }}
                                </div>
                                <p class="text-xs text-white/80 mt-0.5 leading-relaxed">
                                    {{ $item['subtitle'] }}
                                </p>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- ===================================================================
             CORE VALUES SECTION (Desain 2 Kolom Editorial: Kiri Judul + Logo 3D + CTA,
             Kanan Daftar 01-03 dengan Garis Pemisah Tipis di atas Background Kotak-Kotak)
        =================================================================== -->
        <section id="company-core-values"
            class="relative bg-background dark:bg-cad-dark-bg wireframe-grid border-t border-outline-variant/60 dark:border-cad-dark-line">
            <div class="relative z-30 max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-28">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-10 lg:gap-14 items-center">

                    <!-- Kolom Kiri: Heading Core Values + Ruang Logo 3D + Tombol Solusi Leasing -->
                    <div class="md:col-span-5 flex flex-col items-start justify-between">
                        <h2 data-reveal="up" data-emm-text-block
                            class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold tracking-tight text-on-surface dark:text-white leading-none">
                            {{ __('pages.company.core_values_title') }}
                        </h2>

                        <!-- Ruang terbuka lega (atas & bawah tidak mepet) tempat Logo 3D tampil tajam tanpa blur -->
                        <div id="emm-anchor-core-values" class="w-full h-72 sm:h-80 md:h-72 lg:h-88 xl:h-96 my-4 sm:my-6" aria-hidden="true"></div>

                        <!-- Tombol Solusi Leasing (Desktop & Tablet di kolom kiri) -->
                        <div data-reveal="up" data-reveal-delay="150" data-emm-text-block class="hidden md:block">
                            <a href="{{ route('home') }}#pembiayaan"
                                class="inline-flex items-center gap-3 px-7 py-3.5 rounded-xl bg-primary text-on-primary text-sm lg:text-base font-semibold hover:bg-secondary dark:hover:bg-tertiary shadow-lg shadow-primary/30 transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                                <span>{{ __('pages.company.leasing_cta') }}</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Daftar 01, 02, 03 dengan Garis Pemisah Tipis -->
                    <div class="md:col-span-7 divide-y divide-primary/25 dark:divide-inverse-primary/20">
                        @foreach ($coreValues as $index => $value)
                            <div data-reveal="up" data-reveal-delay="{{ $index * 100 }}" data-emm-text-block
                                class="py-7 first:pt-0 last:pb-0 flex items-start gap-5 sm:gap-8">
                                <span class="text-4xl sm:text-5xl font-extrabold tracking-tight text-primary dark:text-inverse-primary leading-none shrink-0 w-14 sm:w-16">
                                    {{ $value['number'] }}
                                </span>
                                <p class="text-[15px] sm:text-base lg:text-lg font-medium text-on-surface dark:text-inverse-on-surface/90 leading-[1.75]">
                                    {{ $value['text'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Tombol Solusi Leasing (Khusus Handphone di bawah daftar 01-03) -->
                    <div data-reveal="up" data-reveal-delay="200" data-emm-text-block class="md:hidden pt-2">
                        <a href="{{ route('home') }}#pembiayaan"
                            class="inline-flex items-center gap-3 px-7 py-3.5 rounded-xl bg-primary text-on-primary text-sm font-semibold hover:bg-secondary shadow-lg shadow-primary/30 transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                            <span>{{ __('pages.company.leasing_cta') }}</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================================================================
             PARTNER MEREK BERLISENSI RESMI (Full Container partner.png)
             relative z-30 + solid background agar logo 3D (z-20) berputar ke tengah
             lalu tertutup penuh di belakang partner.png (tidak terlihat)
        =================================================================== -->
        <section id="company-partners"
            class="relative z-30 bg-surface dark:bg-cad-dark-bg border-t border-outline-variant/60 dark:border-cad-dark-line pt-14 sm:pt-20 pb-8 sm:pb-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8 sm:mb-10">
                <div data-reveal="up" class="text-center">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight uppercase text-on-surface dark:text-white">
                        {{ __('pages.home.partners_title') }}
                    </h2>
                </div>
            </div>

            <div data-reveal="up" data-reveal-delay="100" class="w-full bg-white">
                <img src="{{ asset('images/partner.png') }}"
                    alt="Partner Merek Berlisensi Resmi — PT. Eka Maju Mesinindo"
                    loading="lazy"
                    class="w-full h-auto object-cover block select-none" />
            </div>
        </section>
    </div>
@endsection
