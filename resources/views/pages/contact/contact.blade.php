@extends('layouts.app')

@section('content')
    <x-contact.skeleton-contact />

    <!-- ===================================================================
         HEADER: CONTACT US (MINIMALIST)
    =================================================================== -->
    <section class="bg-surface dark:bg-cad-dark-bg border-b border-outline-variant/60 dark:border-cad-dark-line">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div data-reveal="up" class="max-w-2xl space-y-3">
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-on-surface dark:text-white leading-tight">
                    {{ __('pages.contact.title') }}
                </h1>
                <p class="text-sm sm:text-base text-on-surface-variant dark:text-outline-variant leading-relaxed">
                    {{ __('pages.contact.subtitle') }}
                </p>
            </div>
        </div>
    </section>

    <!-- ===================================================================
         DIRECT CONTACT CHANNELS: PENJUALAN, BANTUAN TEKNIS & PERMINTAAN PENAWARAN
    =================================================================== -->
    <section class="bg-background dark:bg-cad-dark-bg wireframe-grid">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-12 sm:space-y-16">

            <!-- 2 Kolom Kontak Utama (Penjualan & Bantuan Teknis) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8">
                <x-contact.channel-card
                    :badge="__('pages.contact.sales_badge')"
                    :title="__('pages.contact.sales_title')"
                    :subtitle="__('pages.contact.sales_subtitle')"
                    :items="$salesContacts"
                    :delay="0"
                />

                <x-contact.channel-card
                    :badge="__('pages.contact.tech_badge')"
                    :title="__('pages.contact.tech_title')"
                    :subtitle="__('pages.contact.tech_subtitle')"
                    :items="$techSupportContacts"
                    :delay="100"
                />
            </div>

            <!-- Form Permintaan Penawaran (Full Width sejajar dengan 2 kartu di atas) -->
            <div data-reveal="up"
                class="rounded-2xl border border-outline-variant/60 dark:border-cad-dark-line bg-surface dark:bg-cad-dark-card p-6 sm:p-8 lg:p-10 shadow-sm">
                <div class="mb-6 pb-5 border-b border-outline-variant/40 dark:border-cad-dark-line">
                    <span class="text-[11px] font-semibold uppercase tracking-widest text-primary dark:text-inverse-primary">
                        {{ __('pages.contact.rfq_eyebrow') }}
                    </span>
                    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-on-surface dark:text-white mt-1">
                        {{ __('pages.contact.rfq_title') }}
                    </h2>
                    <p class="text-xs sm:text-sm text-outline dark:text-outline-variant mt-1">
                        {{ __('pages.contact.rfq_subtitle') }}
                    </p>
                </div>

                <form id="contact-form" class="space-y-4" novalidate>
                    <!-- Nama Kontak -->
                    <div>
                        <label for="contact-name" class="block text-xs font-semibold text-on-surface dark:text-inverse-on-surface mb-1.5">
                            {{ __('pages.contact.name') }} <span class="text-primary">*</span>
                        </label>
                        <input id="contact-name" name="nama_kontak" type="text" required placeholder="{{ __('pages.contact.name_ph') }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-bg text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition" />
                        <p data-error-for="contact-name" class="hidden mt-1.5 text-xs font-medium text-notification dark:text-inverse-primary"></p>
                    </div>

                    <!-- Nomor Telephone & Nomor Handphone -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-telephone" class="block text-xs font-semibold text-on-surface dark:text-inverse-on-surface mb-1.5">
                                {{ __('pages.contact.telephone') }}
                            </label>
                            <input id="contact-telephone" name="nomor_telephone" type="tel" placeholder="(021) xxxxxxx"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-bg text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition" />
                        </div>
                        <div>
                            <label for="contact-handphone" class="block text-xs font-semibold text-on-surface dark:text-inverse-on-surface mb-1.5">
                                {{ __('pages.contact.handphone') }} <span class="text-primary">*</span>
                            </label>
                            <input id="contact-handphone" name="nomor_handphone" type="tel" required placeholder="08xxxxxxxxxx"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-bg text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition" />
                            <p data-error-for="contact-handphone" class="hidden mt-1.5 text-xs font-medium text-notification dark:text-inverse-primary"></p>
                        </div>
                    </div>

                    <!-- Email & Nama Perusahaan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-email" class="block text-xs font-semibold text-on-surface dark:text-inverse-on-surface mb-1.5">
                                {{ __('pages.contact.email') }} <span class="text-primary">*</span>
                            </label>
                            <input id="contact-email" name="email" type="email" required placeholder="nama@perusahaan.co.id"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-bg text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition" />
                            <p data-error-for="contact-email" class="hidden mt-1.5 text-xs font-medium text-notification dark:text-inverse-primary"></p>
                        </div>
                        <div>
                            <label for="contact-company" class="block text-xs font-semibold text-on-surface dark:text-inverse-on-surface mb-1.5">
                                {{ __('pages.contact.company') }} <span class="text-primary">*</span>
                            </label>
                            <input id="contact-company" name="nama_perusahaan" type="text" required placeholder="{{ __('pages.contact.company_ph') }}"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-bg text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition" />
                            <p data-error-for="contact-company" class="hidden mt-1.5 text-xs font-medium text-notification dark:text-inverse-primary"></p>
                        </div>
                    </div>

                    <!-- Alamat Perusahaan -->
                    <div>
                        <label for="contact-address" class="block text-xs font-semibold text-on-surface dark:text-inverse-on-surface mb-1.5">
                            {{ __('pages.contact.address') }}
                        </label>
                        <textarea id="contact-address" name="alamat_perusahaan" rows="2"
                            placeholder="{{ __('pages.contact.address_ph') }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-bg text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition resize-y"></textarea>
                    </div>

                    <!-- Provinsi & Kab/Kota -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-province" class="block text-xs font-semibold text-on-surface dark:text-inverse-on-surface mb-1.5">
                                {{ __('pages.contact.province') }}
                            </label>
                            <select id="contact-province" name="provinsi"
                                data-regions='@json($provinces)'
                                class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-bg text-sm text-on-surface dark:text-white focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition">
                                <option value="">{{ __('pages.contact.select_province') }}</option>
                                @foreach (array_keys($provinces) as $province)
                                    <option value="{{ $province }}">{{ $province }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="contact-city" class="block text-xs font-semibold text-on-surface dark:text-inverse-on-surface mb-1.5">
                                {{ __('pages.contact.city') }}
                            </label>
                            <select id="contact-city" name="kab_kota" disabled
                                class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-elevation-2/80 dark:bg-cad-dark-bg/50 text-sm text-on-surface dark:text-white disabled:text-outline disabled:cursor-not-allowed focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition">
                                <option value="">{{ __('pages.contact.select_province') }}</option>
                            </select>
                        </div>
                    </div>

                    <!-- Kode Produk (Disabled) -->
                    <div>
                        <label for="contact-product-code" class="block text-xs font-semibold text-on-surface dark:text-inverse-on-surface mb-1.5">
                            {{ __('pages.contact.product_code') }}
                        </label>
                        <textarea id="contact-product-code" name="kode_produk" rows="2" disabled
                            placeholder="{{ __('pages.contact.product_code_ph') }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant/60 dark:border-cad-dark-line bg-elevation-2/90 dark:bg-cad-dark-bg/45 text-sm text-on-surface-variant dark:text-outline-variant placeholder-outline/70 cursor-not-allowed select-none resize-none">{{ $productCode }}</textarea>
                    </div>

                    <!-- Perihal (Checkbox) -->
                    <div class="pt-1 flex flex-col sm:flex-row sm:items-start gap-2.5 sm:gap-8">
                        <span class="text-xs font-semibold text-on-surface dark:text-inverse-on-surface sm:w-28 shrink-0 pt-0.5">
                            {{ __('pages.contact.subject') }}
                        </span>
                        <div class="flex flex-col gap-2.5">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer text-sm text-on-surface dark:text-inverse-on-surface select-none">
                                <input type="checkbox" name="perihal[]" value="Minta Penawaran" checked
                                    class="w-4 h-4 rounded border-outline-variant dark:border-cad-dark-line text-primary focus:ring-primary accent-primary" />
                                <span>{{ __('pages.contact.subject_quote') }}</span>
                            </label>
                            <label class="inline-flex items-center gap-2.5 cursor-pointer text-sm text-on-surface dark:text-inverse-on-surface select-none">
                                <input type="checkbox" name="perihal[]" value="Solusi Pembiayaan"
                                    class="w-4 h-4 rounded border-outline-variant dark:border-cad-dark-line text-primary focus:ring-primary accent-primary" />
                                <span>{{ __('pages.contact.subject_finance') }}</span>
                            </label>
                            <p data-error-for="perihal" class="hidden text-xs font-medium text-notification dark:text-inverse-primary"></p>
                        </div>
                    </div>

                    <!-- Pesan -->
                    <div>
                        <label for="contact-message" class="block text-xs font-semibold text-on-surface dark:text-inverse-on-surface mb-1.5">
                            {{ __('pages.contact.message') }}
                        </label>
                        <textarea id="contact-message" name="pesan" rows="3"
                            placeholder="{{ __('pages.contact.message_ph') }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-outline-variant/70 dark:border-cad-dark-line bg-background/60 dark:bg-cad-dark-bg text-sm text-on-surface dark:text-white placeholder-outline focus:outline-none focus:border-primary dark:focus:border-inverse-primary transition resize-y"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-xl bg-primary text-on-primary text-sm font-semibold uppercase tracking-wider hover:bg-secondary dark:hover:bg-tertiary shadow-md shadow-primary/20 transition-all duration-200 ease-out hover:scale-[1.03] active:scale-110">
                            <span>{{ __('pages.contact.submit') }}</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

