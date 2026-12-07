<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <x-seo-meta
        :title="$seo['title'] ?? 'Eka Maju Mesinindo'"
        :description="$seo['description'] ?? 'Distribusi mesin grafika, pengemasan, dus karton, dan plastik injeksi berstandar ISO 9001:2015 sejak 1982.'"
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

    <link rel="stylesheet" href="{{ asset('poppins/poppins.css') }}" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="font-sans antialiased bg-background text-text dark:bg-cad-dark-bg dark:text-inverse-on-surface overflow-x-clip transition-colors duration-300 wireframe-grid">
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

    <main id="page-main">
        @yield('content')
    </main>

    <x-footer />

    <x-rfq-modal />

    @php
        $globalSearchMachines = array_map(
            fn (array $m): array => [
                'id' => $m['id'],
                'slug' => $m['slug'] ?? $m['id'],
                'code' => $m['code'],
                'name' => $m['name'],
                'brand' => $m['brand'] ?? '',
                'category' => $m['category'],
                'categoryLabel' => $m['categoryLabel'] ?? '',
                'shortDesc' => $m['shortDesc'] ?? '',
            ],
            app(\App\Services\MachineCatalogService::class)->allMachines(),
        );
    @endphp
    <script>
        window.__EKAMAJU_SEARCH_MACHINES__ = @json($globalSearchMachines);
    </script>

    @stack('scripts')
</body>

</html>

