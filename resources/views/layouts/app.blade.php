<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <x-seo-meta
        :title="$seo['title'] ?? 'Eka Maju Mesinindo'"
        :description="$seo['description'] ?? __('site.default_description')"
        :image="$seo['image'] ?? null"
        :type="$seo['type'] ?? 'website'"
        :breadcrumbs="$seo['breadcrumbs'] ?? []"
        :schema="$seo['schema'] ?? null"
    />

    <!-- Cegah flash tema sebelum render pertama -->
    <script>
        (function () {
            try {
                if (localStorage.getItem('ekamaju-theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="preload" href="{{ asset('poppins/Poppins-Regular.ttf') }}" as="font" type="font/ttf" crossorigin />
    <link rel="preload" href="{{ asset('poppins/Poppins-SemiBold.ttf') }}" as="font" type="font/ttf" crossorigin />
    <link rel="preload" href="{{ asset('poppins/poppins.css') }}" as="style" onload="this.onload=null;this.rel='stylesheet'" />
    <noscript><link rel="stylesheet" href="{{ asset('poppins/poppins.css') }}" /></noscript>
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="font-sans antialiased bg-background text-text dark:bg-cad-dark-bg dark:text-inverse-on-surface overflow-x-clip transition-colors duration-300 wireframe-grid">
    <!-- Skip to Main Content (Aksesibilitas Keyboard & Screen Reader) -->
    <a href="#page-main" class="skip-to-content">{{ __('site.skip_to_content') }}</a>

    <!-- Live Announcer untuk Screen Reader -->
    <div id="sr-announcer" class="sr-only" aria-live="polite" aria-atomic="true"></div>

    <!-- Top Progress Bar untuk Transisi Pindah Halaman -->
    <div id="page-transition-bar" aria-hidden="true"
        class="fixed top-0 left-0 z-[200] h-[3px] w-0 bg-gradient-to-r from-primary via-notification to-primary opacity-0 pointer-events-none transition-[width,opacity] duration-300 ease-out">
    </div>

    <x-welcome-splash />

    <!-- Toast Notification Container -->
    <div id="toast-container"
        class="fixed bottom-5 right-5 z-[100] flex flex-col gap-2 max-w-sm w-[calc(100%-2.5rem)] pointer-events-none">
    </div>

    <x-navbar />

    <main id="page-main" tabindex="-1" class="outline-none">
        @yield('content')
    </main>

    <x-footer />

    <x-rfq-modal />

    @php
        $globalSearchMachines = app(\App\Services\MachineCatalogService::class)->searchIndex();
        $clientI18n = [
            'locale' => app()->getLocale(),
            'cart' => __('site.cart'),
        ];
    @endphp
    <script>
        window.__EKAMAJU_SEARCH_MACHINES__ = @json($globalSearchMachines);
        window.__EKAMAJU_I18N__ = @json($clientI18n);
    </script>

    @stack('scripts')
</body>

</html>

