<!-- ===================================================================
     SECTION 02A: VIDEO PROFIL PERUSAHAAN (TEKS KIRI + YOUTUBE FACADE KANAN)
     Zero-cookie click-to-play facade agar tidak memuat 3rd-party cookies & JS YouTube sebelum diklik
=================================================================== -->
<section id="video-perusahaan" class="bg-surface/60 dark:bg-cad-dark-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <!-- Sisi Kiri: Teks Profil & CTA -->
            <div data-reveal="up" class="lg:col-span-5 space-y-4 sm:space-y-5">
                @php $isEn = app()->getLocale() === 'en'; @endphp
                <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-bold tracking-tight text-on-surface dark:text-white leading-tight">
                    {{ $isEn ? 'Trusted Industrial Machinery Partner Since 1982' : 'Mitra Permesinan Industri Terpercaya Sejak 1982' }}
                </h2>

                <p class="text-sm sm:text-base text-on-surface-variant dark:text-outline-variant leading-relaxed">
                    @if ($isEn)
                        Take a closer look at the distribution capabilities, warehouse &amp; workshop facilities, and after-sales support of
                        <strong class="text-on-surface dark:text-white">PT. Eka Maju Mesinindo</strong> serving over
                        30,000 graphic, packaging, carton box, and plastic machine installations across Indonesia.
                    @else
                        Saksikan lebih dekat kapabilitas distribusi, fasilitas gudang &amp; workshop, serta dukungan purna jual
                        <strong class="text-on-surface dark:text-white">PT. Eka Maju Mesinindo</strong> dalam melayani lebih dari
                        30.000 instalasi mesin grafika, pengemas, dus karton, dan plastik di seluruh Indonesia.
                    @endif
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ route('company.profile') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-on-primary text-xs sm:text-sm font-semibold hover:bg-secondary dark:hover:bg-tertiary shadow-md shadow-primary/20 transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                        <span>{{ __('site.footer.company_profile') }}</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </a>
                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border border-outline-variant dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card text-xs sm:text-sm font-semibold text-on-surface dark:text-white hover:border-primary dark:hover:border-inverse-primary transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                        <span>{{ __('site.footer.contact_link') }}</span>
                    </a>
                </div>
            </div>

            <!-- Sisi Kanan: YouTube Facade 16:9 (Zero 3rd-Party Cookies on Load) -->
            <div data-reveal="up" data-reveal-delay="120" class="lg:col-span-7">
                <div id="company-youtube-facade"
                    data-youtube-id="xajI_by3Cg8"
                    class="group relative w-full aspect-video rounded-2xl overflow-hidden border border-outline-variant/70 dark:border-cad-dark-line bg-on-secondary-container shadow-xl shadow-on-surface/10 dark:shadow-black/50">
                    <img src="{{ asset('images/company3.png') }}"
                        alt="PT. Eka Maju Mesinindo — Company Profile Video"
                        width="1280" height="720"
                        loading="lazy" decoding="async"
                        class="w-full h-full object-cover opacity-80 group-hover:scale-105 transition-transform duration-500 ease-out select-none" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-black/20"></div>
                    <button type="button"
                        data-play-youtube
                        aria-label="{{ $isEn ? 'Play PT. Eka Maju Mesinindo Company Profile Video' : 'Putar Video Profil PT. Eka Maju Mesinindo' }}"
                        class="absolute inset-0 w-full h-full flex flex-col items-center justify-center gap-3 text-white cursor-pointer focus:outline-none">
                        <span class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-primary/95 group-hover:bg-primary group-hover:scale-110 active:scale-95 transition-all duration-300 shadow-2xl shadow-black/40 flex items-center justify-center ring-4 ring-white/25">
                            <svg class="w-7 h-7 sm:w-8 sm:h-8 ml-1 text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M8 5v14l11-7z" />
                            </svg>
                        </span>
                        <span class="px-3.5 py-1.5 rounded-full bg-black/55 backdrop-blur-sm text-xs font-semibold tracking-wide text-white">
                            {{ $isEn ? 'Watch Company Profile Video' : 'Tonton Video Profil Perusahaan' }}
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
