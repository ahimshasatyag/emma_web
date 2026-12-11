<!-- Welcome Splash Screen (Tampil hanya saat kunjungan pertama, tidak muncul saat refresh) -->
<div id="welcome-splash"
    class="fixed inset-0 z-[200] flex flex-col items-center justify-center bg-surface dark:bg-cad-dark-bg px-6 transition-opacity duration-500 ease-out"
    aria-hidden="true">
    <div class="flex flex-col items-center gap-7 w-full max-w-xs sm:max-w-sm">
        <!-- Logo PT. Eka Maju Mesinindo -->
        <div class="dark:bg-white/95 dark:px-4 dark:py-2.5 dark:rounded-xl">
            <img src="{{ asset('images/logo-eka.png') }}" alt="PT. Eka Maju Mesinindo"
                class="h-14 sm:h-16 w-auto object-contain select-none" />
        </div>

        <!-- Progress Line -->
        <div class="w-full h-1 rounded-full bg-elevation-3 dark:bg-cad-dark-line overflow-hidden">
            <div id="welcome-progress-bar"
                class="h-full w-0 rounded-full bg-primary dark:bg-inverse-primary transition-[width] duration-300 ease-out">
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        var splash = document.getElementById('welcome-splash');
        if (!splash) return;

        var storageKey = 'ekamaju_welcome_seen';
        var hasSeen = false;

        try {
            hasSeen = sessionStorage.getItem(storageKey) === '1';
        } catch (e) {}

        var isBotOrReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.webdriver === true;

        // Jika sudah pernah tampil atau reduced-motion/crawler, langsung sembunyikan sebelum paint agar LCP instan
        if (hasSeen || isBotOrReduced) {
            window.__ekamajuWelcomeActive = false;
            splash.style.display = 'none';
            splash.remove();
            return;
        }

        // Tandai welcome screen sedang aktif
        window.__ekamajuWelcomeActive = true;

        try {
            sessionStorage.setItem(storageKey, '1');
        } catch (e) {}

        var bar = document.getElementById('welcome-progress-bar');

        requestAnimationFrame(function () {
            if (bar) bar.style.width = '65%';
        });

        setTimeout(function () {
            if (bar) bar.style.width = '100%';
        }, 160);

        setTimeout(function () {
            splash.style.opacity = '0';
            splash.style.pointerEvents = 'none';
            setTimeout(function () {
                splash.remove();
                window.__ekamajuWelcomeActive = false;
                window.dispatchEvent(new CustomEvent('ekamaju:welcome-done'));
            }, 220);
        }, 320);
    })();
</script>
